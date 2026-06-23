@extends('layouts.admin')

@section('content')
<div class="mb-8 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-800">Business Dashboard</h1>
        <p class="text-slate-500 font-medium mt-1">Selamat datang kembali, <span class="font-black text-blue-600">{{ Auth::user()->name }}</span>. Berikut ringkasan bisnis Anda.</p>
    </div>
    <div class="flex items-center space-x-3">
        <div class="text-right hidden md:block">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Pendapatan Hari Ini</p>
            <p class="text-xl font-black text-emerald-600">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-blue-700 transition-all shadow-lg shadow-blue-100 text-sm">
            Lihat Laporan
        </a>
    </div>
</div>

<!-- Primary Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Total Customer -->
    <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Customer</p>
            <h3 class="text-4xl font-black text-slate-900 mt-1">{{ $stats['total_customer'] }}</h3>
            <p class="text-[10px] text-slate-400 font-bold mt-3 uppercase tracking-widest">Pelanggan Aktif</p>
        </div>
    </div>

    <!-- Total Pegawai -->
    <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pegawai</p>
            <h3 class="text-4xl font-black text-slate-900 mt-1">{{ $stats['total_employee'] }}</h3>
            <p class="text-[10px] text-slate-400 font-bold mt-3 uppercase tracking-widest">Staf Operasional</p>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pesanan</p>
            <h3 class="text-4xl font-black text-slate-900 mt-1">{{ $stats['total_order'] }}</h3>
            <div class="flex items-center space-x-2 mt-3">
                <span class="text-[9px] bg-amber-100 text-amber-600 px-2 py-0.5 rounded font-black uppercase">{{ $stats['pending_orders'] }} Pending</span>
            </div>
        </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="bg-slate-900 p-7 rounded-[2rem] shadow-lg relative overflow-hidden group hover:shadow-xl transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-blue-900/50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-12 h-12 bg-blue-900/60 text-blue-400 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pendapatan</p>
            <h3 class="text-2xl font-black text-white mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
            <p class="text-[10px] text-emerald-400 font-black mt-3 uppercase tracking-widest">
                ↑ Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }} hari ini
            </p>
        </div>
    </div>
</div>

<!-- Financial & Order Type Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
    <!-- Order Prepaid -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Order Prepaid</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['order_prepaid'] }}</h3>
            <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-widest">Bayar di Awal</p>
        </div>
    </div>

    <!-- Order Postpaid -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-sky-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 bg-sky-100 text-sky-600 rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Order Postpaid</p>
            <h3 class="text-3xl font-black text-slate-900 mt-1">{{ $stats['order_postpaid'] }}</h3>
            <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-widest">Bayar di Akhir</p>
        </div>
    </div>

    <!-- Pembayaran Pending -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-rose-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Pembayaran Pending</p>
            <h3 class="text-3xl font-black text-rose-600 mt-1">{{ $stats['payment_pending'] }}</h3>
            <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-widest">Butuh Verifikasi</p>
        </div>
    </div>

    <!-- Pembayaran Verified -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Pembayaran Verified</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $stats['payment_verified'] }}</h3>
            <p class="text-[9px] text-slate-400 font-bold mt-2 uppercase tracking-widest">Telah Diverifikasi</p>
        </div>
    </div>

    <!-- Pendapatan (Lunas) -->
    <div class="bg-blue-600 p-6 rounded-[2rem] shadow-md relative overflow-hidden group hover:shadow-lg transition-all hover:-translate-y-1 text-white">
        <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-blue-700 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="relative z-10">
            <div class="w-10 h-10 bg-blue-500 text-white rounded-xl flex items-center justify-center mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <p class="text-[9px] font-black text-blue-200 uppercase tracking-widest">Pendapatan (Lunas)</p>
            <h3 class="text-lg font-black text-white mt-1">Rp {{ number_format($stats['pendapatan'], 0, ',', '.') }}</h3>
            <p class="text-[9px] text-blue-100 font-bold mt-2 uppercase tracking-widest">Total Uang Masuk</p>
        </div>
    </div>
</div>

<!-- Charts + Table Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Revenue Chart -->
    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h3 class="text-xl font-black text-slate-800">Tren Pendapatan</h3>
                <p class="text-xs text-slate-400 font-bold mt-1 italic">7 hari terakhir</p>
            </div>
            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Revenue</span>
        </div>
        <div style="height: 260px">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Transaction Chart -->
    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h3 class="text-xl font-black text-slate-800">Volume Transaksi</h3>
                <p class="text-xs text-slate-400 font-bold mt-1 italic">7 hari terakhir</p>
            </div>
            <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Transaksi</span>
        </div>
        <div style="height: 260px">
            <canvas id="transactionChart"></canvas>
        </div>
    </div>

    <!-- Status Doughnut -->
    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="mb-6">
            <h3 class="text-xl font-black text-slate-800">Status Laundry</h3>
            <p class="text-xs text-slate-400 font-bold mt-1 italic">Distribusi pesanan saat ini</p>
        </div>
        <div class="h-48 flex items-center justify-center">
            <canvas id="statusChart"></canvas>
        </div>
        <div class="mt-6 space-y-3">
            <div class="flex justify-between items-center text-[11px] font-black">
                <span class="flex items-center text-slate-500"><span class="w-3 h-3 bg-gray-300 rounded-full mr-2"></span>Pending</span>
                <span class="text-slate-700">{{ $stats['pending_orders'] }}</span>
            </div>
            <div class="flex justify-between items-center text-[11px] font-black">
                <span class="flex items-center text-slate-500"><span class="w-3 h-3 bg-blue-400 rounded-full mr-2"></span>Diproses</span>
                <span class="text-slate-700">{{ $stats['processing_orders'] }}</span>
            </div>
            <div class="flex justify-between items-center text-[11px] font-black">
                <span class="flex items-center text-slate-500"><span class="w-3 h-3 bg-emerald-400 rounded-full mr-2"></span>Selesai</span>
                <span class="text-slate-700">{{ $stats['finished_orders'] }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders & Top Services -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Orders Table -->
    <div class="lg:col-span-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center">
            <h3 class="text-lg font-black text-slate-800">Pesanan Terbaru</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-black text-blue-600 hover:underline uppercase tracking-widest">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Order</th>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer</th>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Total</th>
                        <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($recentOrders as $order)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-black text-blue-600 text-xs">#{{ $order->order_code }}</p>
                            <p class="text-[10px] text-slate-400 font-medium">{{ $order->service->service_name ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-700 text-xs">{{ $order->customer->user->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-black text-slate-900 text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest
                                @if($order->status == 'pending') bg-gray-100 text-gray-500
                                @elseif($order->status == 'received') bg-blue-100 text-blue-600
                                @elseif(in_array($order->status, ['washing','ironing'])) bg-amber-100 text-amber-600
                                @elseif($order->status == 'finished') bg-emerald-100 text-emerald-600
                                @else bg-green-600 text-white @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Services -->
    <div class="bg-slate-900 rounded-[2rem] p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-600/10 rounded-full blur-3xl"></div>
        <h3 class="text-lg font-black mb-6 italic">Layanan Terlaris</h3>
        <div class="space-y-4 relative z-10">
            @foreach($topServices as $i => $item)
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <span class="w-6 h-6 bg-blue-900 text-blue-400 text-[10px] font-black rounded-lg flex items-center justify-center mr-3 flex-shrink-0">{{ $i+1 }}</span>
                    <span class="text-sm font-bold text-slate-200 truncate">{{ $item->service->service_name ?? 'N/A' }}</span>
                </div>
                <span class="text-[10px] font-black text-blue-400 ml-4 whitespace-nowrap">{{ $item->total_orders }}x</span>
            </div>
            @endforeach
        </div>

        <div class="mt-8 pt-8 border-t border-slate-800 relative z-10">
            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest mb-2">Layanan Aktif</p>
            <p class="text-3xl font-black text-white">{{ $stats['total_service'] }}</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const revenueData = @json($revenueData);
    
    // Revenue Line Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.date),
            datasets: [{
                label: 'Pendapatan',
                data: revenueData.map(d => d.amount),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                fill: true, tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2, pointRadius: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f8fafc' }, ticks: { font: { size: 10, weight: 'bold' }, callback: v => 'Rp ' + (v/1000) + 'K' } },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });

    // Transaction Line Chart
    new Chart(document.getElementById('transactionChart'), {
        type: 'line',
        data: {
            labels: revenueData.map(d => d.date),
            datasets: [{
                label: 'Transaksi',
                data: revenueData.map(d => d.count),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.08)',
                fill: true, tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2, pointRadius: 4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: '#f8fafc' }, 
                    ticks: { 
                        font: { size: 10, weight: 'bold' }, 
                        stepSize: 1, 
                        callback: v => v + ' Order' 
                    } 
                },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });

    // Status Doughnut Chart
    const statusDist = @json($statusDistribution);
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusDist),
            datasets: [{
                data: Object.values(statusDist),
                backgroundColor: ['#d1d5db', '#60a5fa', '#fbbf24', '#34d399', '#10b981'],
                borderWidth: 0, hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            cutout: '72%'
        }
    });
</script>
@endsection
