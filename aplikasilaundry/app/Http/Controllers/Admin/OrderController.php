<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Models\Customer;
use App\Models\LaundryStatus;
use App\Http\Requests\StoreAdminOrderRequest;
use App\Http\Requests\UpdateAdminOrderRequest;
use App\Notifications\OrderStatusUpdated;
use App\Notifications\PaymentVerified;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Order::with(['customer.user', 'service']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        $order->load([
            'customer.user',
            'service',
            'payment',
            'items',
            'laundryStatuses' => function ($q) {
                $q->with('updatedByUser')->oldest();
            }
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Tampilkan halaman struk cetak pesanan.
     */
    public function receipt(Order $order): View
    {
        $order->load([
            'customer.user',
            'service',
            'payment',
            'items',
        ]);

        return view('orders.receipt', compact('order'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $customers = Customer::with('user')->latest()->get();
        $services  = Service::where('status', 'active')->latest()->get();
        return view('admin.orders.create', compact('customers', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdminOrderRequest $request): RedirectResponse
    {
        $data    = $request->validated();
        $service = Service::findOrFail($data['service_id']);

        // Generate Order Code automatically
        $orderCode = 'ORD-' . strtoupper(uniqid());

        // Calculate pricing
        $subtotal    = $service->price * $data['weight'];
        $deliveryFee = 0; // Default free or calculated
        $total       = $subtotal + $deliveryFee;

        DB::transaction(function () use ($data, $orderCode, $subtotal, $deliveryFee, $total) {
            $order = Order::create([
                'order_code'     => $orderCode,
                'customer_id'    => $data['customer_id'],
                'service_id'     => $data['service_id'],
                'weight'         => $data['weight'],
                'pickup_date'    => $data['pickup_date'],
                'address'        => $data['address'],
                'note'           => $data['note'],
                'subtotal'       => $subtotal,
                'delivery_fee'   => $deliveryFee,
                'total'          => $total,
                'status'         => $data['status'],
                'payment_status' => $data['payment_status'],
                'payment_type'   => $data['payment_type'],
            ]);

            LaundryStatus::create([
                'order_id'       => $order->id,
                'process_status' => $order->status,
                'notes'          => 'Pesanan baru dibuat oleh Admin.',
                'updated_by'     => Auth::id(),
            ]);
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order): View
    {
        $order->load(['customer.user', 'service']);
        $customers = Customer::with('user')->latest()->get();
        $services  = Service::where('status', 'active')->latest()->get();
        return view('admin.orders.edit', compact('order', 'customers', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAdminOrderRequest $request, Order $order): RedirectResponse
    {
        $data    = $request->validated();
        $service = Service::findOrFail($data['service_id']);

        $subtotal    = $service->price * $data['weight'];
        $deliveryFee = $order->delivery_fee; // Keep original delivery fee
        $total       = $subtotal + $deliveryFee;

        DB::transaction(function () use ($data, $order, $subtotal, $total) {
            $oldStatus = $order->status;

            $order->update([
                'customer_id'    => $data['customer_id'],
                'service_id'     => $data['service_id'],
                'weight'         => $data['weight'],
                'pickup_date'    => $data['pickup_date'],
                'address'        => $data['address'],
                'note'           => $data['note'],
                'subtotal'       => $subtotal,
                'total'          => $total,
                'status'         => $data['status'],
                'payment_status' => $data['payment_status'],
                'payment_type'   => $data['payment_type'],
            ]);

            // If status changed, create status history and notification
            if ($oldStatus !== $data['status']) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $data['status'],
                    'notes'          => 'Status diubah oleh Admin.',
                    'updated_by'     => Auth::id(),
                ]);

                // Notify Customer using Laravel Notification (handled automatically by Order model event)
            }
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();
        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    /**
     * Verifikasi Pembayaran Customer
     */
    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'payment_status' => 'required|in:paid,failed',
        ]);

        $newStatus = $request->payment_status;

        DB::transaction(function () use ($order, $newStatus) {
            $oldStatus = $order->status;
            $updatedStatus = $oldStatus;

            if ($newStatus === 'paid') {
                $updateData = [
                    'payment_status' => 'paid',
                ];

                if ($order->payment_type === 'prepaid') {
                    $updateData['status'] = 'paid';
                    $updatedStatus = 'paid';
                } elseif ($order->payment_type === 'postpaid' && in_array($order->status, ['finished', 'ready_for_payment'])) {
                    $updateData['status'] = 'completed';
                    $updatedStatus = 'completed';
                } else {
                    $updateData['status'] = 'paid';
                    $updatedStatus = 'paid';
                }

                $order->update($updateData);
            } else {
                $statusTarget = $order->payment_type === 'prepaid' ? 'waiting_payment' : 'ready_for_payment';
                $order->update([
                    'payment_status' => 'failed',
                    'status' => $statusTarget,
                ]);
                $updatedStatus = $statusTarget;
            }

            // Update payment record if exists
            if ($order->payment) {
                $order->payment->update(['payment_status' => $newStatus === 'paid' ? 'verified' : 'rejected']);
            }

            // Log status change to laundry_statuses if changed
            if ($oldStatus !== $updatedStatus) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $updatedStatus,
                    'notes'          => $newStatus === 'paid' 
                        ? 'Pembayaran diverifikasi oleh Admin. Status diperbarui.' 
                        : 'Pembayaran gagal/ditolak oleh Admin. Status dikembalikan.',
                    'updated_by'     => Auth::id(),
                ]);
            }

            // Notify Customer using Laravel Notification
            if ($order->customer && $order->customer->user) {
                $order->customer->user->notify(new PaymentVerified($order, $newStatus));
            }
        });

        $flash = $newStatus === 'paid'
            ? "Pembayaran pesanan #{$order->order_code} disetujui (Lunas)."
            : "Pembayaran pesanan #{$order->order_code} ditolak.";

        return back()->with('success', $flash);
    }

    /**
     * Halaman Monitoring Laundry untuk Admin.
     */
    public function monitoring(Request $request): View
    {
        $statusFilter = $request->get('status_filter', 'all');

        // Rekap jumlah order per status monitoring
        $counts = [
            'waiting_payment'      => Order::where('status', 'waiting_payment')->count(),
            'waiting_verification' => Order::where('status', 'waiting_verification')->count(),
            'washing'              => Order::where('status', 'washing')->count(),
            'ironing'              => Order::where('status', 'ironing')->count(),
            'finished'             => Order::whereIn('status', ['ready_for_payment', 'completed', 'finished', 'paid'])->count(),
            'delivered'            => Order::where('status', 'delivered')->count(),
            'total'                => Order::count(),
        ];

        $query = Order::with(['customer.user', 'service'])->latest();

        // Terapkan filter status monitoring
        if ($statusFilter !== 'all') {
            if ($statusFilter === 'finished') {
                $query->whereIn('status', ['ready_for_payment', 'completed', 'finished', 'paid']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.monitoring', compact('orders', 'counts', 'statusFilter'));
    }
}
