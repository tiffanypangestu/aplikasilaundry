<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard employee dengan statistik operasional real-time.
     */
    public function index(): View
    {
        // Statistik status (4 kartu atas)
        $stats = [
            'pending'   => Order::where('status', 'pending')->count(),
            'washing'   => Order::where('status', 'washing')->count(),
            'ironing'   => Order::where('status', 'ironing')->count(),
            'finished_today' => Order::where('status', 'finished')
                ->whereDate('updated_at', today())
                ->count(),
        ];

        // Pesanan baru menunggu diterima (tabel preview, max 6)
        $pendingOrders = Order::with(['customer.user', 'service'])
            ->where('status', 'pending')
            ->latest()
            ->take(6)
            ->get();

        return view('employee.dashboard', compact('stats', 'pendingOrders'));
    }
}
