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
            'laundryStatuses' => function ($q) {
                $q->with('updatedByUser')->oldest();
            }
        ]);

        return view('admin.orders.show', compact('order'));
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
            ]);

            // Save status history if not pending
            if ($data['status'] !== 'pending') {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $data['status'],
                    'notes'          => 'Status diinisialisasi oleh Admin saat pembuatan.',
                    'updated_by'     => Auth::id(),
                ]);
            }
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
            ]);

            // If status changed, create status history and notification
            if ($oldStatus !== $data['status']) {
                LaundryStatus::create([
                    'order_id'       => $order->id,
                    'process_status' => $data['status'],
                    'notes'          => 'Status diubah oleh Admin.',
                    'updated_by'     => Auth::id(),
                ]);

                // Notify Customer using Laravel Notification
                if ($order->customer && $order->customer->user) {
                    $order->customer->user->notify(new OrderStatusUpdated($order, $data['status']));
                }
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
            $order->update(['payment_status' => $newStatus]);

            // Update payment record if exists
            if ($order->payment) {
                $order->payment->update(['status' => $newStatus]);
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
}
