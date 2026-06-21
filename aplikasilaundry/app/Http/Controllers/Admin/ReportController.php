<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Tampilkan laporan analitik laundry.
     */
    public function index(Request $request): View
    {
        $filter    = $request->get('filter', 'monthly');
        $date      = $request->get('date', now()->format('Y-m'));
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');

        $query = Order::query();

        // Cek jika filter tanggal kustom (date range) aktif
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $groupBy    = DB::raw('DATE(created_at)');
            $chartLabel = 'Tanggal';
        } else {
            if ($filter == 'daily') {
                $date = $request->get('date', now()->format('Y-m-d'));
                $query->whereDate('created_at', $date);
                $groupBy    = DB::raw('HOUR(created_at)');
                $chartLabel = 'Jam';
            } elseif ($filter == 'yearly') {
                $date = $request->get('date', now()->format('Y'));
                $query->whereYear('created_at', $date);
                $groupBy    = DB::raw('MONTH(created_at)');
                $chartLabel = 'Bulan';
            } else {
                // Monthly
                $date = $request->get('date', now()->format('Y-m'));
                $query->whereYear('created_at', substr($date, 0, 4))
                      ->whereMonth('created_at', substr($date, 5, 2));
                $groupBy    = DB::raw('DATE(created_at)');
                $chartLabel = 'Tanggal';
            }
        }

        // Statistik ringkasan
        $stats = [
            'revenue'      => (clone $query)->where('payment_status', 'paid')->sum('total'), // Pendapatan real dari lunas
            'transactions' => (clone $query)->count(),
            'finished'     => (clone $query)->where('status', 'finished')->count(),
            'pending'      => (clone $query)->where('status', 'pending')->count(),
        ];

        // Layanan Terlaris (Top 5)
        $bestSelling = (clone $query)
            ->select('service_id', DB::raw('count(*) as total_orders'))
            ->groupBy('service_id')
            ->with('service')
            ->orderBy('total_orders', 'desc')
            ->take(5)
            ->get();

        // Data Grafik Tren Pendapatan
        $chartData = (clone $query)
            ->select($groupBy . ' as label', DB::raw('SUM(total) as amount'))
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        return view('admin.reports.index', compact('stats', 'bestSelling', 'chartData', 'filter', 'date', 'startDate', 'endDate', 'chartLabel'));
    }

    /**
     * Ekspor laporan ke format Excel (CSV).
     */
    public function exportCsv(Request $request)
    {
        $filter    = $request->get('filter', 'monthly');
        $date      = $request->get('date', now()->format('Y-m'));
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');

        $query = Order::with('customer.user', 'service');

        // Gunakan filter yang sama dengan halaman utama
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } else {
            if ($filter == 'daily') {
                $query->whereDate('created_at', $date);
            } elseif ($filter == 'yearly') {
                $query->whereYear('created_at', $date);
            } else {
                $query->whereYear('created_at', substr($date, 0, 4))
                      ->whereMonth('created_at', substr($date, 5, 2));
            }
        }

        $orders = $query->get();

        $filename = "laporan-laundry-" . ($startDate && $endDate ? "{$startDate}-ke-{$endDate}" : "{$filter}-{$date}") . ".csv";
        $headers  = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Kode Pesanan', 'Pelanggan', 'Layanan', 'Total Harga', 'Status Laundry', 'Status Pembayaran', 'Tanggal Masuk'];

        $callback = function () use ($orders, $columns) {
            $file = fopen('php://output', 'w');

            // Tambahkan UTF-8 BOM agar terbaca rapi oleh Excel secara otomatis
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, $columns);
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_code,
                    $order->customer->user->name ?? '-',
                    $order->service->service_name ?? '-',
                    $order->total,
                    ucfirst($order->status),
                    ucfirst($order->payment_status),
                    $order->created_at->format('Y-m-d H:i:s')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
