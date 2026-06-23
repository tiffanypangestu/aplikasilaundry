<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $customer = Auth::user()->customer;

        // Guard: if no customer profile exists yet
        if (!$customer) {
            return view('dashboard', [
                'stats'        => [
                    'total' => 0, 
                    'processing' => 0, 
                    'finished' => 0, 
                    'total_payment' => 0,
                    'chart_processing' => 0,
                    'chart_finished' => 0,
                    'chart_pending_payment' => 0,
                    'chart_failed' => 0
                ],
                'recentOrders' => collect(),
                'latestOrder'  => null,
            ]);
        }

        $customerId = $customer->id;

        // All stats in separate, optimised queries
        $stats = [
            'total' => Order::where('customer_id', $customerId)->count(),

            'processing' => Order::where('customer_id', $customerId)
                ->whereIn('status', ['pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing'])
                ->count(),

            'finished' => Order::where('customer_id', $customerId)
                ->whereIn('status', ['finished', 'ready_for_payment', 'completed'])
                ->count(),

            'total_payment' => Order::where('customer_id', $customerId)
                ->where('payment_status', 'paid')
                ->sum('total'),

            'chart_processing' => Order::where('customer_id', $customerId)
                ->whereIn('status', ['pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing'])
                ->count(),

            'chart_finished' => Order::where('customer_id', $customerId)
                ->whereIn('status', ['finished', 'ready_for_payment', 'completed'])
                ->count(),

            'chart_pending_payment' => Order::where('customer_id', $customerId)
                ->where('status', '!=', 'cancelled')
                ->where('payment_status', '!=', 'paid')
                ->where(function ($q) {
                    $q->where('payment_type', 'prepaid')
                      ->orWhere(function ($sq) {
                          $sq->where('payment_type', 'postpaid')
                             ->whereIn('status', ['finished', 'ready_for_payment', 'completed']);
                      });
                })
                ->count(),

            'chart_failed' => Order::where('customer_id', $customerId)
                ->where('payment_status', 'failed')
                ->count(),
        ];

        // 5 most recent orders with eager-loaded service
        $recentOrders = Order::where('customer_id', $customerId)
            ->with('service')
            ->latest()
            ->take(5)
            ->get();

        // Fetch latest order with details for dashboard
        $latestOrder = Order::where('customer_id', $customerId)
            ->with(['customer.user', 'service', 'payment', 'laundryStatuses.updatedByUser'])
            ->latest()
            ->first();

        return view('dashboard', compact('stats', 'recentOrders', 'latestOrder'));
    }
}
