<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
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
            ->where('status', 'pending')
            ->latest()
            ->get();

        // ── Antrian Aktif (received, washing, ironing, finished) ────────────
        $activeQuery = Order::with(['customer.user', 'service'])
            ->whereNotIn('status', ['pending', 'delivered']);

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
        $validStatuses = ['received', 'washing', 'ironing', 'finished'];
        if ($status !== '' && in_array($status, $validStatuses)) {
            $activeQuery->where('status', $status);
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
        $countQuery = Order::whereNotIn('status', ['pending', 'delivered']);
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
            'finished' => (clone $countQuery)->where('status', 'finished')->count(),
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
                $q->whereIn('status', ['finished', 'delivered'])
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
            if ($statusAkhir === 'finished') {
                $query->where('status', 'finished')->whereNull('deleted_at');
            } elseif ($statusAkhir === 'cancelled') {
                $query->whereNotNull('deleted_at');
            } elseif ($statusAkhir === 'diambil') {
                $query->where('status', 'delivered')->where('delivery_fee', 0)->whereNull('deleted_at');
            } elseif ($statusAkhir === 'diantar') {
                $query->where('status', 'delivered')->where('delivery_fee', '>', 0)->whereNull('deleted_at');
            }
        }

        $statsQuery = Order::withTrashed()
            ->where(function ($q) {
                $q->whereIn('status', ['finished', 'delivered'])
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
            'finished' => (clone $statsQuery)->where('status', 'finished')->whereNull('deleted_at')->count(),
            'cancelled' => (clone $statsQuery)->whereNotNull('deleted_at')->count(),
            'diambil' => (clone $statsQuery)->where('status', 'delivered')->where('delivery_fee', 0)->whereNull('deleted_at')->count(),
            'diantar' => (clone $statsQuery)->where('status', 'delivered')->where('delivery_fee', '>', 0)->whereNull('deleted_at')->count(),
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
        $order->load([
            'customer.user',    // data customer + user
            'service',          // nama layanan, harga, estimasi
            'payment',          // status bayar, metode, bukti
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
        ];

        $achievedStatuses = $order->laundryStatuses->pluck('process_status')->toArray();

        // Tombol aksi next step berdasarkan status saat ini
        $nextStatus = [
            'pending'  => ['value' => 'received', 'label' => 'Terima & Proses', 'color' => 'bg-blue-600 hover:bg-blue-700'],
            'received' => ['value' => 'washing',  'label' => 'Mulai Cuci',     'color' => 'bg-amber-500 hover:bg-amber-600'],
            'washing'  => ['value' => 'ironing',  'label' => 'Mulai Setrika',  'color' => 'bg-orange-500 hover:bg-orange-600'],
            'ironing'  => ['value' => 'finished', 'label' => 'Tandai Selesai', 'color' => 'bg-emerald-600 hover:bg-emerald-700'],
        ];

        return view('employee.orders.show', compact('order', 'stages', 'achievedStatuses', 'nextStatus'));
    }

    /**
     * Update status pesanan ke tahap berikutnya.
     * Mencatat ke laundry_statuses dan membuat notifikasi ke customer.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:received,washing,ironing,finished',
            'notes'  => 'nullable|string|max:500',
        ]);

        $newStatus = $request->status;

        // 1. Update status di tabel orders
        $order->update(['status' => $newStatus]);

        // 2. Catat ke tabel laundry_statuses (riwayat)
        LaundryStatus::create([
            'order_id'       => $order->id,
            'process_status' => $newStatus,
            'notes'          => $request->notes,
            'updated_by'     => Auth::id(),
        ]);

        // 3. Kirim notifikasi ke customer via Laravel Notification
        if ($order->customer && $order->customer->user) {
            $order->customer->user->notify(new OrderStatusUpdated($order, $newStatus));
        }

        $statusLabels = [
            'received' => 'Diterima',
            'washing'  => 'Sedang Dicuci',
            'ironing'  => 'Sedang Disetrika',
            'finished' => 'Selesai',
        ];

        $flash = "Status pesanan #{$order->order_code} diperbarui ke: {$statusLabels[$newStatus]}.";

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
}
