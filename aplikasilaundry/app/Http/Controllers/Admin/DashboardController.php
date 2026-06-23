<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_customer'   => Customer::count(),
            'total_employee'   => Employee::count(),
            'total_order'      => Order::count(),
            'total_revenue'    => Order::where('status', 'completed')->sum('total'),
            'pending_orders'   => Order::whereIn('status', ['pending', 'waiting_payment', 'waiting_verification', 'paid'])->count(),
            'processing_orders'=> Order::whereIn('status', ['received', 'washing', 'ironing', 'finished', 'ready_for_payment'])->count(),
            'finished_orders'  => Order::where('status', 'completed')->count(),
            'total_service'    => Service::active()->count(),
            'revenue_today'    => Order::whereDate('created_at', today())->sum('total'),
            'orders_today'     => Order::whereDate('created_at', today())->count(),
            'order_prepaid'    => Order::where('payment_type', 'prepaid')->count(),
            'order_postpaid'   => Order::where('payment_type', 'postpaid')->count(),
            'payment_pending'  => Order::where('payment_status', 'pending')->count(),
            'payment_verified' => Order::where('payment_status', 'paid')->count(),
            'pendapatan'       => Order::where('payment_status', 'paid')->sum('total'),
        ];

        // Revenue last 7 days (for line chart)
        $revenueData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as amount'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Order status distribution (for doughnut chart)
        $statusDistribution = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');

        // Top 5 best selling services
        $topServices = Order::select('service_id', DB::raw('count(*) as total_orders'), DB::raw('SUM(total) as revenue'))
            ->with('service')
            ->groupBy('service_id')
            ->orderByDesc('total_orders')
            ->take(5)
            ->get();

        // Recent orders
        $recentOrders = Order::with(['customer.user', 'service'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'revenueData', 'statusDistribution', 'topServices', 'recentOrders'
        ));
    }
}
