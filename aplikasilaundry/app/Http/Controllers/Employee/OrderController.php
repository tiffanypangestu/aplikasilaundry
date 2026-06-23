<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\HandoverVerification;
use App\Models\Order;
use App\Models\LaundryStatus;
use App\Notifications\OrderStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar antrean untuk menu Status Laundry.
     */
    public function statusIndex(Request $request): View
    {
        $request->merge(['is_status_page' => true]);
        return $this->index($request);
    }

    /**
     * Daftar pesanan aktif yang perlu diproses oleh karyawan.
     * Mendukung search (kode pesanan / nama customer) dan filter status.
     */
    public function index(Request $request): View
    {
        $isStatusPage = $request->get('is_status_page', false);
        $search = trim($request->get('search', ''));
        $status = $request->get('status', '');
        $serviceId = $request->get('service_id', '');
        $date = $request->get('date', '');

        // ── Pesanan Pending (menunggu diterima) ─────────────────────────────
        $pendingOrders = Order::with(['customer.user', 'service'])
            ->where(function ($q) {
                $q->where(function ($sq) {
                    $sq->where('payment_type', 'postpaid')
                       ->where('status', 'pending');
                })->orWhere(function ($sq) {
                    $sq->where('payment_type', 'prepaid')
                       ->whereIn('payment_status', ['paid', 'verified'])
                       ->where('status', 'paid');
                });
            })
            ->latest()
            ->get();

        // ── Antrian Aktif ───────────────────────────────────────────────────
        $activeQuery = Order::with(['customer.user', 'service'])
            ->whereIn('status', ['received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed'])
            ->where(function ($q) {
                $q->where('payment_type', 'postpaid')
                  ->orWhere(function ($sq) {
                      $sq->where('payment_type', 'prepaid')
                         ->whereIn('payment_status', ['paid', 'verified']);
                  });
            });

        // Search: kode pesanan ATAU nama customer
        if ($search !== '') {
            $activeQuery->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status (hanya nilai valid untuk antrian aktif)
        $validStatuses = ['received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed'];
        if ($status !== '' && in_array($status, $validStatuses)) {
            if ($status === 'finished') {
                $activeQuery->whereIn('status', ['finished', 'ready_for_payment', 'completed']);
            } else {
                $activeQuery->where('status', $status);
            }
        }

        // Filter service
        if ($serviceId !== '') {
            $activeQuery->where('service_id', $serviceId);
        }

        // Filter date
        if ($date !== '') {
            $activeQuery->whereDate('pickup_date', $date);
        }

        // Dynamic counts for status tabs based on search, date, service filters
        $countQuery = Order::whereIn('status', ['received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed'])
            ->where(function ($q) {
                $q->where('payment_type', 'postpaid')
                  ->orWhere(function ($sq) {
                      $sq->where('payment_type', 'prepaid')
                         ->whereIn('payment_status', ['paid', 'verified']);
                  });
            });
        if ($search !== '') {
            $countQuery->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        if ($serviceId !== '') {
            $countQuery->where('service_id', $serviceId);
        }
        if ($date !== '') {
            $countQuery->whereDate('pickup_date', $date);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'received' => (clone $countQuery)->where('status', 'received')->count(),
            'washing' => (clone $countQuery)->where('status', 'washing')->count(),
            'ironing' => (clone $countQuery)->where('status', 'ironing')->count(),
            'finished' => (clone $countQuery)->whereIn('status', ['finished', 'ready_for_payment', 'completed'])->count(),
            'ready_for_payment' => (clone $countQuery)->where('status', 'ready_for_payment')->count(),
        ];

        // Fetch all active services for the dropdown filter
        $services = \App\Models\Service::active()->get();

        $orders = $activeQuery->latest()
            ->paginate(5)
            ->appends($request->only(['search', 'status', 'service_id', 'date']));

        return view('employee.orders.index', compact('orders', 'pendingOrders', 'search', 'status', 'serviceId', 'date', 'counts', 'services', 'isStatusPage'));
    }

    /**
     * Tampilkan riwayat pesanan yang telah selesai diproses / dibatalkan.
     */
    public function history(Request $request): \Illuminate\View\View
    {
        $search = trim($request->get('search', ''));
        $statusAkhir = $request->get('status_akhir', '');
        $serviceId = $request->get('service_id', '');
        $startDate = $request->get('start_date', '');
        $endDate = $request->get('end_date', '');

        $query = Order::withTrashed()
            ->with(['customer.user', 'service', 'laundryStatuses.updatedByUser'])
            ->where(function ($q) {
                $q->whereIn('status', ['completed', 'cancelled', 'delivered'])
                  ->orWhereNotNull('deleted_at');
            });

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($serviceId !== '') {
            $query->where('service_id', $serviceId);
        }

        if ($startDate !== '') {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate !== '') {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($statusAkhir !== '' && $statusAkhir !== 'all') {
            if ($statusAkhir === 'completed') {
                $query->whereIn('status', ['completed', 'delivered'])->whereNull('deleted_at');
            } elseif ($statusAkhir === 'cancelled') {
                $query->where(function($q) {
                    $q->where('status', 'cancelled')->orWhereNotNull('deleted_at');
                });
            } elseif ($statusAkhir === 'diambil') {
                $query->whereIn('status', ['completed', 'delivered'])->where('delivery_fee', 0)->whereNull('deleted_at');
            } elseif ($statusAkhir === 'diantar') {
                $query->whereIn('status', ['completed', 'delivered'])->where('delivery_fee', '>', 0)->whereNull('deleted_at');
            }
        }

        $statsQuery = Order::withTrashed()
            ->where(function ($q) {
                $q->whereIn('status', ['completed', 'cancelled', 'delivered'])
                  ->orWhereNotNull('deleted_at');
            });

        if ($search !== '') {
            $statsQuery->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        if ($serviceId !== '') {
            $statsQuery->where('service_id', $serviceId);
        }
        if ($startDate !== '') {
            $statsQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate !== '') {
            $statsQuery->whereDate('created_at', '<=', $endDate);
        }

        $counts = [
            'all' => (clone $statsQuery)->count(),
            'completed' => (clone $statsQuery)->whereIn('status', ['completed', 'delivered'])->whereNull('deleted_at')->count(),
            'cancelled' => (clone $statsQuery)->where(function($q) {
                $q->where('status', 'cancelled')->orWhereNotNull('deleted_at');
            })->count(),
            'diambil' => (clone $statsQuery)->whereIn('status', ['completed', 'delivered'])->where('delivery_fee', 0)->whereNull('deleted_at')->count(),
            'diantar' => (clone $statsQuery)->whereIn('status', ['completed', 'delivered'])->where('delivery_fee', '>', 0)->whereNull('deleted_at')->count(),
        ];

        $services = \App\Models\Service::active()->get();

        $orders = $query->latest()
            ->paginate(5)
            ->appends($request->only(['search', 'status_akhir', 'service_id', 'start_date', 'end_date']));

        return view('employee.orders.history', compact('orders', 'counts', 'services', 'search', 'statusAkhir', 'serviceId', 'startDate', 'endDate'));
    }

    /**
     * Detail satu pesanan — eager load semua relasi yang diperlukan.
     */
    public function show(Order $order): View
    {
        if (!$order->canBeProcessed()) {
            abort(403, 'Akses ditolak. Pesanan prepaid belum dibayar.');
        }

        $order->load([
            'customer.user',    // data customer + user
            'service',          // nama layanan, harga, estimasi
            'payment',          // status bayar, metode, bukti
            'items',            // rincian pakaian (order_items)
            'handoverVerifications.verifiedBy', // log serah terima
            'laundryStatuses' => function ($q) {
                $q->with('updatedByUser')->oldest(); // kronologis
            },
        ]);

        // Definisi tahap untuk progress bar
        $stages = [
            'received' => ['step' => 1, 'label' => 'Diterima'],
            'washing'  => ['step' => 2, 'label' => 'Dicuci'],
            'ironing'  => ['step' => 3, 'label' => 'Disetrika'],
            'finished' => ['step' => 4, 'label' => 'Selesai'],
            'completed' => ['step' => 5, 'label' => 'Selesai Transaksi'],
        ];

        $achievedStatuses = $order->laundryStatuses->pluck('process_status')->toArray();

        // Tombol aksi next step berdasarkan status saat ini
        if ($order->isPrepaid()) {
            $nextStatus = [
                'paid'      => ['value' => 'received',  'label' => 'Terima & Proses',        'color' => 'bg-blue-600 hover:bg-blue-700'],
                'received'  => ['value' => 'washing',   'label' => 'Mulai Cuci',              'color' => 'bg-amber-500 hover:bg-amber-600'],
                'washing'   => ['value' => 'ironing',   'label' => 'Mulai Setrika',           'color' => 'bg-orange-500 hover:bg-orange-600'],
                'ironing'   => ['value' => 'finished',  'label' => 'Tandai Selesai',          'color' => 'bg-emerald-600 hover:bg-emerald-700'],
                'finished'  => ['value' => 'completed', 'label' => 'Selesaikan Transaksi',    'color' => 'bg-green-600 hover:bg-green-700'],
                'completed' => ['value' => 'delivered', 'label' => 'Tandai Terkirim/Diambil', 'color' => 'bg-teal-600 hover:bg-teal-700'],
            ];
        } else {
            $nextStatus = [
                'pending'           => ['value' => 'received',          'label' => 'Terima & Proses',        'color' => 'bg-blue-600 hover:bg-blue-700'],
                'received'          => ['value' => 'washing',           'label' => 'Mulai Cuci',              'color' => 'bg-amber-500 hover:bg-amber-600'],
                'washing'           => ['value' => 'ironing',           'label' => 'Mulai Setrika',           'color' => 'bg-orange-500 hover:bg-orange-600'],
                'ironing'           => ['value' => 'finished',          'label' => 'Tandai Selesai',          'color' => 'bg-emerald-600 hover:bg-emerald-700'],
                'finished'          => ['value' => 'ready_for_payment', 'label' => 'Tagih Pembayaran',        'color' => 'bg-blue-600 hover:bg-blue-700'],
                'paid'              => ['value' => 'completed',         'label' => 'Selesaikan Transaksi',    'color' => 'bg-green-600 hover:bg-green-700'],
                'completed'         => ['value' => 'delivered',         'label' => 'Tandai Terkirim/Diambil', 'color' => 'bg-teal-600 hover:bg-teal-700'],
            ];
        }

        return view('employee.orders.show', compact('order', 'stages', 'achievedStatuses', 'nextStatus'));
    }

    /**
     * Update status pesanan ke tahap berikutnya.
     * Mencatat ke laundry_statuses dan membuat notifikasi ke customer.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:received,washing,ironing,finished,ready_for_payment,completed,delivered,cancelled',
            'notes'  => 'nullable|string|max:500',
        ]);

        $newStatus = $request->status;

        // Resolve finished status based on payment_type
        if ($newStatus === 'finished') {
            if ($order->payment_type === 'postpaid') {
                $newStatus = 'ready_for_payment';
            } elseif ($order->payment_type === 'prepaid') {
                $newStatus = 'completed';
            }
        }

        if (!$order->canProceedToStatus($newStatus)) {
            return back()->with('error', "Pesanan #{$order->order_code} bertipe Prepaid dan belum dilunasi. Tidak dapat memproses laundry.");
        }

        // 1. Update status di tabel orders
        $order->update(['status' => $newStatus]);

        // 2. Catat ke tabel laundry_statuses (riwayat)
        LaundryStatus::create([
            'order_id'       => $order->id,
            'process_status' => $newStatus,
            'notes'          => $request->notes,
            'updated_by'     => Auth::id(),
        ]);

        // 3. Kirim notifikasi ke customer via Laravel Notification (ditangani otomatis oleh model event Order)


        $statusLabels = [
            'received'          => 'Diterima',
            'washing'           => 'Sedang Dicuci',
            'ironing'           => 'Sedang Disetrika',
            'finished'          => 'Selesai',
            'ready_for_payment' => 'Menunggu Pembayaran',
            'completed'         => 'Selesai Transaksi',
            'delivered'         => 'Terkirim / Diambil',
            'cancelled'         => 'Dibatalkan',
        ];

        $flash = "Status pesanan #{$order->order_code} diperbarui ke: " . ($statusLabels[$newStatus] ?? $newStatus) . ".";

        // Jika submit dari halaman detail → redirect kembali ke detail
        if ($request->filled('from_detail')) {
            return redirect()->route('employee.orders.show', [
                'order' => $order->id,
                'flow'  => $request->get('flow', 'proses'),
                'mode'  => $request->get('mode', 'update')
            ])->with('success', $flash);
        }

        return back()->with('success', $flash);
    }

    /**
     * Simpan verifikasi serah terima laundry (masuk/keluar).
     * Pegawai menghitung pieces aktual dan membandingkan dengan expected.
     */
    public function storeHandover(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'type'          => 'required|in:masuk,keluar',
            'actual_pieces' => 'required|integer|min:0|max:9999',
            'notes'         => 'nullable|string|max:500',
        ], [
            'type.required'          => 'Tipe serah terima wajib dipilih.',
            'type.in'                => 'Tipe tidak valid.',
            'actual_pieces.required' => 'Jumlah pieces wajib diisi.',
            'actual_pieces.integer'  => 'Jumlah pieces harus berupa angka.',
            'actual_pieces.min'      => 'Jumlah pieces tidak boleh negatif.',
        ]);

        $expected = $order->total_pieces ?? $order->items->sum('quantity');
        $actual   = (int) $request->actual_pieces;
        $isMatch  = ($actual === $expected);

        HandoverVerification::create([
            'order_id'        => $order->id,
            'verified_by'     => Auth::id(),
            'type'            => $request->type,
            'expected_pieces' => $expected,
            'actual_pieces'   => $actual,
            'is_match'        => $isMatch,
            'notes'           => $request->notes,
        ]);

        $typeLabel = $request->type === 'masuk' ? 'Masuk' : 'Keluar';

        if ($isMatch) {
            $flash = "✅ Verifikasi Serah Terima {$typeLabel} berhasil. Jumlah sesuai: {$actual} pcs.";
        } else {
            $diff  = $actual - $expected;
            $sign  = $diff > 0 ? '+' : '';
            $flash = "⚠️ Verifikasi Serah Terima {$typeLabel} dicatat. Selisih: {$sign}{$diff} pcs (expected: {$expected}, actual: {$actual}).";
        }

        return redirect()->route('employee.orders.show', [
            'order' => $order->id,
            'mode'  => request('mode', 'update'),
            'flow'  => request('flow', 'proses'),
        ])->with($isMatch ? 'success' : 'warning', $flash);
    }

    /**
     * Halaman riwayat status lengkap untuk satu pesanan.
     * Menampilkan seluruh log perubahan status dari laundry_statuses.
     */
    public function statusHistory(Order $order): View
    {
        $order->load([
            'customer.user',
            'service',
            'items',
            'laundryStatuses' => function ($q) {
                $q->with('updatedByUser')->oldest();
            },
        ]);

        return view('employee.orders.status_history', compact('order'));
    }
}
