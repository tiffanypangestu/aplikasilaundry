@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-end mb-10 flex-wrap gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-800 mb-2">Laporan Keuangan & Transaksi</h1>
        <p class="text-slate-500">Menganalisis performa bisnis dan perkembangan laundry Anda.</p>
    </div>
    <div class="flex space-x-3 no-print">
        <a href="{{ route('admin.reports.export', request()->all()) }}" class="bg-emerald-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-emerald-700 transition shadow-lg shadow-emerald-100 flex items-center text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export Excel
        </a>
        <button onclick="window.print()" class="bg-slate-800 text-white px-6 py-3 rounded-2xl font-black hover:bg-slate-900 transition shadow-lg shadow-slate-200 flex items-center text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Export PDF (Cetak)
        </button>
    </div>
</div>

<!-- Filter Box -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-10 no-print">
    <div class="flex flex-col gap-6">
        {{-- Row 1: Quick Filter --}}
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-6">
            <div class="flex items-center space-x-3">
                <label class="text-xs font-black text-slate-400 uppercase">Filter Cepat:</label>
                <div class="flex bg-slate-50 p-1 rounded-xl">
                    <a href="{{ route('admin.reports.index', ['filter' => 'daily']) }}" class="px-4 py-1.5 rounded-lg text-xs font-black {{ $filter == 'daily' && !$startDate ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400' }}">Harian</a>
                    <a href="{{ route('admin.reports.index', ['filter' => 'monthly']) }}" class="px-4 py-1.5 rounded-lg text-xs font-black {{ $filter == 'monthly' && !$startDate ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400' }}">Bulanan</a>
                    <a href="{{ route('admin.reports.index', ['filter' => 'yearly']) }}" class="px-4 py-1.5 rounded-lg text-xs font-black {{ $filter == 'yearly' && !$startDate ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400' }}">Tahunan</a>
                </div>
            </div>

            <input type="hidden" name="filter" value="{{ $filter }}">
            
            <div class="flex items-center space-x-3">
                <label class="text-xs font-black text-slate-400 uppercase">Pilih Tanggal:</label>
                <input type="{{ $filter == 'daily' ? 'date' : ($filter == 'yearly' ? 'number' : 'month') }}" 
                       name="date" value="{{ $date }}"
                       class="rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-black hover:bg-blue-700 transition active:scale-95 text-xs tracking-widest uppercase">
                Terapkan Periode
            </button>
        </form>

        <div class="border-t border-slate-100 pt-4 flex items-center justify-between flex-wrap gap-4">
            {{-- Row 2: Custom Date Range --}}
            <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
                <div class="flex items-center space-x-3">
                    <label class="text-xs font-black text-slate-400 uppercase">Rentang Tanggal:</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" required
                           class="rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
                    <span class="text-xs font-black text-slate-400 uppercase">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" required
                           class="rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
                </div>

                <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-xl font-black hover:bg-slate-900 transition active:scale-95 text-xs tracking-widest uppercase">
                    Terapkan Rentang
                </button>

                @if($startDate || $endDate)
                    <a href="{{ route('admin.reports.index') }}" class="text-xs font-black text-rose-500 hover:underline uppercase tracking-widest">
                        Reset Rentang
                    </a>
                @endif
            </form>
        </div>
    </div>
</div>

{{-- Sub-header info periode --}}
<div class="mb-6 hidden print:block border-b-2 border-slate-250 pb-4">
    <h2 class="text-xl font-black text-slate-800">Laporan Transaksi Laundry</h2>
    <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-wider">
        Periode: 
        @if($startDate && $endDate)
            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
        @else
            @if($filter == 'daily') {{ \Carbon\Carbon::parse($date)->format('d F Y') }}
            @elseif($filter == 'yearly') Tahun {{ $date }}
            @else {{ \Carbon\Carbon::parse($date . '-01')->format('F Y') }}
            @endif
        @endif
    </p>
</div>

<!-- Report Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Pendapatan Lunas</p>
        <h3 class="text-2xl font-black text-slate-850">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Total Transaksi</p>
        <h3 class="text-2xl font-black text-slate-800">{{ $stats['transactions'] }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 italic">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Laundry Selesai</p>
        <div class="flex items-end justify-between">
            <h3 class="text-2xl font-black text-emerald-600">{{ $stats['finished'] }}</h3>
            <span class="text-xs text-slate-350 font-bold font-sans">Success</span>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 italic">
        <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mb-2">Laundry Pending</p>
        <div class="flex items-end justify-between">
            <h3 class="text-2xl font-black text-amber-500">{{ $stats['pending'] }}</h3>
            <span class="text-xs text-slate-350 font-bold font-sans">Dalam antrean</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Chart Container -->
    <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] border border-slate-100">
        <h3 class="text-lg font-black text-slate-800 mb-6">Tren Pendapatan ({{ $chartLabel }})</h3>
        <div class="h-80">
            <canvas id="revenueReportChart"></canvas>
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="bg-white p-8 rounded-[2rem] border border-slate-100">
        <h3 class="text-lg font-black text-slate-800 mb-6">Layanan Terlaris</h3>
        <div class="space-y-6">
            @forelse($bestSelling as $item)
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                    <span class="text-sm font-bold text-slate-700">{{ $item->service->service_name }}</span>
                </div>
                <span class="text-sm font-black text-slate-850">{{ $item->total_orders }} orders</span>
            </div>
            @empty
            <p class="text-slate-400 text-sm italic">Tidak ada transaksi terdaftar.</p>
            @endforelse
        </div>
        
        @if($bestSelling->isNotEmpty())
        <div class="mt-10 p-6 bg-slate-900 rounded-2xl text-white">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Terpopuler</p>
            <p class="text-sm font-bold">{{ $bestSelling->first()->service->service_name }}</p>
        </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueReportChart').getContext('2d');
    const chartData = @json($chartData);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.label),
            datasets: [{
                label: 'Pendapatan',
                data: chartData.map(d => d.amount),
                backgroundColor: '#2563eb',
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10, weight: 'bold' }, callback: v => 'Rp ' + (v/1000) + 'K' } },
                x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } }
            }
        }
    });
</script>
@endsection
