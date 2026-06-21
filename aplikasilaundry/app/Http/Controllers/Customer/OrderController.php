<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Service;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Daftar riwayat pesanan milik customer yang sedang login.
     * Mendukung search (kode pesanan / nama layanan) dan filter status.
     */
    public function index(Request $request): View
    {
        $search = trim($request->get('search', ''));
        $status = $request->get('status', '');

        $query = Auth::user()->customer->orders()
            ->with('service')
            ->latest();

        // Filter: search berdasarkan kode pesanan ATAU nama layanan
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('service', function ($sq) use ($search) {
                      $sq->where('service_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter: berdasarkan status pesanan
        $validStatuses = ['pending', 'received', 'washing', 'ironing', 'finished', 'delivered'];
        if ($status !== '' && in_array($status, $validStatuses)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->appends($request->only(['search', 'status']));

        return view('customer.orders.index', compact('orders', 'search', 'status'));
    }

    /**
     * Tampilkan form buat pesanan baru beserta daftar layanan aktif.
     */
    public function create(): View
    {
        $services = Service::active()->get();

        return view('customer.orders.create', compact('services'));
    }

    /**
     * Simpan pesanan baru ke database.
     * - Ambil harga dari tabel services (tidak dari input form).
     * - Hitung subtotal = price × weight.
     * - Hitung total    = subtotal + delivery_fee.
     * - Generate order_code otomatis: LDR-YYYYMMDD-XXXX.
     */
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        // Ambil service dari DB (harga tidak boleh dari user input)
        $service = Service::findOrFail($request->service_id);

        // Kalkulasi otomatis
        $weight       = (float) $request->weight;
        $subtotal     = $service->price * $weight;
        $deliveryFee  = 5000.00; // Biaya pickup Rp 5.000
        $total        = $subtotal + $deliveryFee;

        // Generate kode unik: LDR-20260619-A1B2
        do {
            $orderCode = 'LDR-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_code', $orderCode)->exists());

        $order = Order::create([
            'order_code'   => $orderCode,
            'customer_id'  => Auth::user()->customer->id,
            'service_id'   => $service->id,
            'weight'       => $weight,
            'pickup_date'  => $request->pickup_date,
            'address'      => $request->pickup_address,
            'note'         => $request->notes,
            'subtotal'     => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total'        => $total,
            'status'       => 'pending',
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', "Pesanan #{$orderCode} berhasil dibuat! Kurir kami akan segera menjemput cucian Anda.");
    }

    /**
     * Redirect to the latest order's detail page.
     */
    public function latest(): RedirectResponse
    {
        $customer = Auth::user()->customer;
        if (!$customer) {
            return redirect()->route('dashboard')->with('error', 'Profil pelanggan belum lengkap.');
        }

        $latestOrder = $customer->orders()->latest()->first();

        if (!$latestOrder) {
            return redirect()->route('customer.orders.index')->with('info', 'Anda belum memiliki pesanan.');
        }

        return redirect()->route('customer.orders.show', $latestOrder);
    }

    /**
     * Detail satu pesanan dengan eager loading semua relasi.
     */
    public function show(Order $order): View
    {
        // Pastikan hanya pemilik pesanan yang bisa akses
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Eager load semua relasi yang dibutuhkan halaman detail
        $order->load([
            'customer.user',          // data customer + nama user
            'service',                // data layanan (nama, harga, estimasi)
            'payment',                // data pembayaran (metode, status, bukti)
            'laundryStatuses' => function ($q) {
                $q->with('updatedByUser')->latest();
            },
        ]);

        return view('customer.orders.show', compact('order'));
    }

    /**
     * Halaman tracking status pesanan.
     * Eager load service + laundryStatuses (urut oldest agar timeline kronologis).
     */
    public function tracking(Order $order): View
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        $order->load([
            'service',
            'laundryStatuses' => function ($q) {
                // oldest() = ascending → urutan kronologis untuk timeline
                $q->with('updatedByUser')->oldest();
            },
        ]);

        return view('customer.orders.tracking', compact('order'));
    }

    /**
     * Halaman form upload bukti pembayaran.
     * Load relasi payment agar bisa cek status & tampilkan bukti yang sudah diupload.
     */
    public function payment(Order $order): View
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Eager load service (untuk tampilkan tagihan) dan payment (jika sudah ada)
        $order->load(['service', 'payment']);

        return view('customer.orders.payment', compact('order'));
    }

    /**
     * Simpan bukti pembayaran ke Storage dan update status ke pending.
     *
     * Alur:
     * 1. Validasi input (method + file gambar).
     * 2. Guard: jika sudah 'paid', tolak re-submit.
     * 3. Jika ada file baru DAN sudah ada file lama → hapus file lama dari Storage.
     * 4. Simpan file baru ke disk 'public', folder 'payment-proofs'.
     * 5. Upsert tabel payments (updateOrCreate).
     * 6. Update kolom payment_status di tabel orders → 'pending'.
     * 7. Redirect ke halaman detail dengan pesan sukses.
     */
    public function storePayment(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Guard: jika pembayaran sudah dikonfirmasi lunas, blokir re-submit
        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Pembayaran pesanan ini sudah dikonfirmasi lunas.');
        }

        // Validasi input
        $request->validate([
            'payment_method'   => 'required|in:cash,bank_transfer,qris,ewallet',
            'proof_of_payment' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'payment_method.required'   => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'         => 'Metode pembayaran tidak valid.',
            'proof_of_payment.required' => 'Bukti pembayaran wajib diupload.',
            'proof_of_payment.image'    => 'File harus berupa gambar.',
            'proof_of_payment.mimes'    => 'Format yang diizinkan: JPG, JPEG, PNG, WEBP.',
            'proof_of_payment.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        // Hapus file lama dari Storage jika ada dan sedang di-replace
        $existingPayment = $order->payment;
        if ($existingPayment && $existingPayment->proof_image) {
            Storage::disk('public')->delete($existingPayment->proof_image);
        }

        // Upload file ke Storage::disk('public') / storage/app/public/payment-proofs/
        // Nama file: proof_{order_id}_{timestamp}.{ext}  → mencegah caching lama
        $file      = $request->file('proof_of_payment');
        $filename  = 'proof_' . $order->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $proofPath = $file->storeAs('payment-proofs', $filename, 'public');

        // Upsert tabel payments
        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'amount'         => $order->total,
                'payment_method' => $request->payment_method,
                'proof_image'    => $proofPath,
                'payment_status' => 'pending',
            ]
        );

        // Update status pembayaran di tabel orders
        $order->update(['payment_status' => 'pending']);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan memverifikasi dalam 10–15 menit.');
    }
}
