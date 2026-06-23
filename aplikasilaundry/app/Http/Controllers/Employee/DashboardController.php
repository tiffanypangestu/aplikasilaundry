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
            'pending'   => Order::where(function ($q) {
                $q->where(function ($sq) {
                    $sq->where('payment_type', 'postpaid')
                       ->where('status', 'pending');
                })->orWhere(function ($sq) {
                    $sq->where('payment_type', 'prepaid')
                       ->whereIn('payment_status', ['paid', 'verified'])
                       ->where('status', 'paid');
                });
            })->count(),
            'washing'   => Order::where('status', 'washing')
                ->where(function ($q) {
                    $q->where('payment_type', 'postpaid')
                      ->orWhere(function ($sq) {
                          $sq->where('payment_type', 'prepaid')
                             ->whereIn('payment_status', ['paid', 'verified']);
                      });
                })->count(),
            'ironing'   => Order::where('status', 'ironing')
                ->where(function ($q) {
                    $q->where('payment_type', 'postpaid')
                      ->orWhere(function ($sq) {
                          $sq->where('payment_type', 'prepaid')
                             ->whereIn('payment_status', ['paid', 'verified']);
                      });
                })->count(),
            'finished_today' => Order::where('status', 'finished')
                ->whereDate('updated_at', today())
                ->where(function ($q) {
                    $q->where('payment_type', 'postpaid')
                      ->orWhere(function ($sq) {
                          $sq->where('payment_type', 'prepaid')
                             ->whereIn('payment_status', ['paid', 'verified']);
                      });
                })->count(),
        ];

        // Pesanan baru menunggu diterima (tabel preview, max 6)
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
            ->take(6)
            ->get();

        return view('employee.dashboard', compact('stats', 'pendingOrders'));
    }
}
