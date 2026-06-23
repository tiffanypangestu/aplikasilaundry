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
        $validStatuses = ['pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'cancelled'];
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
            'status'       => $request->payment_type === 'prepaid' ? 'waiting_payment' : 'pending',
            'payment_status' => 'unpaid',
            'payment_type' => $request->payment_type,
            'total_pieces' => $request->total_pieces ?? 0,
        ]);

        // Simpan rincian pakaian ke tabel order_items
        if ($request->filled('items') && is_array($request->items)) {
            $itemsData = [];
            foreach ($request->items as $item) {
                if (!empty($item['item_name']) && isset($item['quantity'])) {
                    $itemsData[] = [
                        'item_name' => $item['item_name'],
                        'quantity'  => (int) $item['quantity'],
                        'notes'     => $item['notes'] ?? null,
                    ];
                }
            }
            if (!empty($itemsData)) {
                $order->items()->createMany($itemsData);
            }
        }

        // Catat status awal ke riwayat laundry_statuses
        \App\Models\LaundryStatus::create([
            'order_id'       => $order->id,
            'process_status' => $order->status, // 'pending' atau 'waiting_payment'
            'notes'          => 'Pesanan baru dibuat oleh customer.',
            'updated_by'     => Auth::id(),
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', "Pesanan #{$orderCode} berhasil dibuat!");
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
            'items',                  // rincian pakaian (order_items)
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
    public function payment(Order $order, \App\Services\MidtransService $midtransService): View
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Jika postpaid dan belum finished/ready_for_payment/completed, tidak boleh bayar dulu
        if ($order->isPostpaid() && !in_array($order->status, ['finished', 'ready_for_payment', 'completed'])) {
            abort(403, 'Pembayaran postpaid baru dapat dilakukan setelah laundry selesai.');
        }

        // Eager load service (untuk tampilkan tagihan) dan payment (jika sudah ada)
        $order->load(['service', 'payment']);

        $snapToken = null;
        if ($order->payment_status !== 'paid') {
            if ($order->payment && $order->payment->snap_token) {
                $snapToken = $order->payment->snap_token;
            } else {
                $snapData = $midtransService->getSnapToken($order);
                if ($snapData) {
                    $snapToken = $snapData['token'];
                    
                    $referenceId = $order->order_code . '-' . time();
                    Payment::updateOrCreate(
                        ['order_id' => $order->id],
                        [
                            'amount'         => $order->total,
                            'payment_method' => 'midtrans',
                            'snap_token'     => $snapToken,
                            'transaction_id' => $referenceId,
                            'payment_status' => 'pending',
                        ]
                    );

                    $order->update(['payment_status' => 'pending']);
                }
            }
        }

        return view('customer.orders.payment', compact('order', 'snapToken'));
    }

    /**
     * Membuat invoice Xendit dan redirect customer ke Xendit Invoice page.
     */
    public function xenditCheckout(Order $order, \App\Services\XenditService $xenditService): RedirectResponse
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Jika postpaid dan belum finished/ready_for_payment/completed, tidak boleh bayar dulu
        if ($order->isPostpaid() && !in_array($order->status, ['finished', 'ready_for_payment', 'completed'])) {
            return redirect()->back()->with('error', 'Pembayaran postpaid baru dapat dilakukan setelah laundry selesai.');
        }

        // Cek jika sudah lunas/terverifikasi
        if (in_array($order->payment_status, ['paid', 'verified'])) {
            return redirect()->route('customer.orders.show', $order)->with('error', 'Pesanan ini sudah lunas.');
        }

        // Cek jika sudah ada payment record dengan Xendit invoice_url
        if ($order->payment && $order->payment->payment_method === 'xendit' && $order->payment->invoice_url) {
            return redirect($order->payment->invoice_url);
        }

        // Buat Xendit invoice baru
        $invoiceData = $xenditService->createInvoice($order);
        if ($invoiceData) {
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount'         => $order->total,
                    'payment_method' => 'xendit',
                    'transaction_id' => $invoiceData['id'],
                    'invoice_url'    => $invoiceData['invoice_url'],
                    'payment_status' => 'pending',
                ]
            );

            $order->update(['payment_status' => 'pending']);

            return redirect($invoiceData['invoice_url']);
        }

        return redirect()->back()->with('error', 'Gagal terhubung dengan layanan Xendit. Silakan coba lagi.');
    }



    /**
     * Simpan bukti pembayaran ke Storage dan update status ke pending.
     */
    public function storePayment(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->customer_id !== Auth::user()->customer?->id, 403);

        // Guard: jika postpaid dan belum finished/ready_for_payment/completed, tolak pembayaran
        if ($order->isPostpaid() && !in_array($order->status, ['finished', 'ready_for_payment', 'completed'])) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Pembayaran postpaid baru dapat dilakukan setelah laundry selesai.');
        }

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

        // Update status pembayaran & status order di tabel orders
        $updateData = [
            'payment_status' => 'pending',
        ];

        if ($order->payment_type === 'prepaid') {
            $updateData['status'] = 'waiting_verification';
        }

        $order->update($updateData);

        // Catat status baru ke riwayat laundry_statuses jika status order berubah
        if ($order->payment_type === 'prepaid') {
            \App\Models\LaundryStatus::create([
                'order_id'       => $order->id,
                'process_status' => 'waiting_verification',
                'notes'          => 'Bukti pembayaran diunggah oleh customer. Menunggu verifikasi.',
                'updated_by'     => Auth::id(),
            ]);
        }

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan memverifikasi dalam 10–15 menit.');
    }
}
