@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">
    
    {{-- ── 1. GREETING HEADER ── --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800">
                Selamat Datang, <span class="text-blue-600">{{ Auth::user()->name }}</span> 👋
            </h1>
            <p class="text-slate-500 font-medium mt-1">Kelola pesanan laundry Anda dengan mudah dan praktis.</p>
        </div>
        <div>
            <a href="{{ route('customer.orders.create') }}" 
               class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-black text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex items-center gap-2 active:scale-95">
                <span>➕</span> PESAN LAUNDRY BARU
            </a>
        </div>
    </div>

    {{-- ── 2. METRICS OVERVIEW CARDS (4 COLUMNS) ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        {{-- Card 1: Total Order --}}
        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Order</p>
                <p class="text-2xl font-black text-slate-800 mt-0.5">{{ $stats['total'] }}</p>
                <p class="text-[10px] font-bold text-slate-400">Semua Pesanan</p>
            </div>
        </div>

        {{-- Card 2: Laundry Diproses --}}
        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Laundry Diproses</p>
                <p class="text-2xl font-black text-slate-800 mt-0.5">{{ $stats['processing'] }}</p>
                <p class="text-[10px] font-bold text-slate-400">Sedang Dikerjakan</p>
            </div>
        </div>

        {{-- Card 3: Laundry Selesai --}}
        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Laundry Selesai</p>
                <p class="text-2xl font-black text-slate-800 mt-0.5">{{ $stats['finished'] }}</p>
                <p class="text-[10px] font-bold text-slate-400">Selesai &amp; Diambil</p>
            </div>
        </div>

        {{-- Card 4: Total Pembayaran --}}
        <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5 hover:shadow-md transition">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Pembayaran</p>
                <p class="text-xl font-black text-slate-800 mt-0.5">Rp {{ number_format($stats['total_payment'], 0, ',', '.') }}</p>
                <p class="text-[10px] font-bold text-slate-400">Total Transaksi</p>
            </div>
        </div>
    </div>

    {{-- ── 3. DETAILED SPLIT LAYOUT ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        
        {{-- LEFT COLUMN: Pesanan Terakhir Table --}}
        <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-8 border-b border-slate-50 flex justify-between items-center">
                    <h2 class="text-xl font-black text-slate-800">Pesanan Terakhir</h2>
                    <a href="{{ route('customer.orders.index') }}" class="text-sm font-black text-blue-600 hover:text-blue-700 flex items-center gap-1">
                        Lihat Semua <span class="text-xs">&gt;</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                <th class="px-8 py-4">Kode Order</th>
                                <th class="px-8 py-4">Layanan</th>
                                <th class="px-8 py-4">Tanggal</th>
                                <th class="px-8 py-4 text-center">Status</th>
                                <th class="px-8 py-4">Total</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($recentOrders as $order)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-5 font-black text-slate-700">
                                     #{{ $order->order_code }}
                                     <span class="block text-[9px] font-black text-slate-400 mt-1 uppercase tracking-wider">{{ $order->payment_type }}</span>
                                 </td>
                                <td class="px-8 py-5 text-sm font-bold text-slate-600">{{ $order->service->service_name ?? '—' }}</td>
                                <td class="px-8 py-5 text-xs font-bold text-slate-500">
                                    {{ $order->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="px-3.5 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-wider
                                        @if(in_array($order->status, ['pending', 'waiting_payment'])) bg-slate-100 text-slate-500
                                        @elseif(in_array($order->status, ['waiting_verification', 'ironing'])) bg-amber-50 text-amber-600
                                        @elseif(in_array($order->status, ['received', 'washing', 'paid'])) bg-blue-50 text-blue-600
                                        @elseif(in_array($order->status, ['finished', 'ready_for_payment', 'completed'])) bg-emerald-50 text-emerald-600
                                        @else bg-rose-50 text-rose-600 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 font-black text-slate-800">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <a href="{{ route('customer.orders.show', $order->id) }}" 
                                       class="inline-flex w-8 h-8 rounded-full border border-slate-200 items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition">
                                        &gt;
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-8 py-20 text-center text-slate-400 italic font-medium">
                                    Anda belum memiliki pesanan aktif.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Donut Chart + Support --}}
        <div class="lg:col-span-1 space-y-6">
            
            {{-- Donut Chart Card --}}
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between">
                <h4 class="text-sm font-black text-slate-800 uppercase tracking-wider mb-6">Status Laundry Saya</h4>
                
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    {{-- Chart Canvas --}}
                    <div class="relative w-36 h-36 flex-shrink-0">
                        <canvas id="statusDonutChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-black text-slate-800">{{ $stats['total'] }}</span>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total</span>
                        </div>
                    </div>

                    {{-- Dynamic Legend --}}
                    @php
                        $tot = $stats['total'] ?: 1;
                        $pct_processing = round(($stats['chart_processing'] / $tot) * 100);
                        $pct_finished   = round(($stats['chart_finished'] / $tot) * 100);
                        $pct_pending    = round(($stats['chart_pending_payment'] / $tot) * 100);
                        $pct_failed     = round(($stats['chart_failed'] / $tot) * 100);
                    @endphp
                    <div class="flex-grow space-y-3 w-full">
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-bold text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                                <span>Diproses</span>
                            </div>
                            <span class="font-black text-slate-800">{{ $stats['chart_processing'] }} <span class="text-slate-400 font-medium">({{ $pct_processing }}%)</span></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-bold text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span>Selesai</span>
                            </div>
                            <span class="font-black text-slate-800">{{ $stats['chart_finished'] }} <span class="text-slate-400 font-medium">({{ $pct_finished }}%)</span></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-bold text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                <span>Menunggu Bayar</span>
                            </div>
                            <span class="font-black text-slate-800">{{ $stats['chart_pending_payment'] }} <span class="text-slate-400 font-medium">({{ $pct_pending }}%)</span></span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2 font-bold text-slate-600">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                <span>Gagal/Batal</span>
                            </div>
                            <span class="font-black text-slate-800">{{ $stats['chart_failed'] }} <span class="text-slate-400 font-medium">({{ $pct_failed }}%)</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Support Card --}}
            <div class="bg-blue-50/50 p-6 rounded-[2.5rem] border border-blue-100/50 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 text-xl">
                    🎧
                </div>
                <div class="min-w-0">
                    <h5 class="text-sm font-black text-slate-800">Butuh Bantuan?</h5>
                    <p class="text-xs text-slate-500 mt-1 font-medium leading-relaxed">Hubungi customer service kami jika ada pertanyaan.</p>
                    <a href="https://wa.me/628123456789" target="_blank"
                       class="mt-4 inline-flex items-center justify-center bg-blue-600 text-white text-xs font-black px-6 py-2.5 rounded-xl hover:bg-blue-700 transition active:scale-95 shadow-md shadow-blue-200">
                        Hubungi Kami
                    </a>
                </div>
            </div>

        </div>
    </div>

    {{-- ── 4. MARKETING BENEFITS FOOTER ROW ── --}}
    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
        <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-6">Kenapa LaundryKu?</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Benefit 1 --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-lg">🛡️</div>
                <div>
                    <h6 class="text-xs font-black text-slate-800">Aman &amp; Terpercaya</h6>
                    <p class="text-[11px] text-slate-400 mt-1 font-medium leading-relaxed">Kami menjaga setiap pakaian Anda dengan sepenuh hati.</p>
                </div>
            </div>
            {{-- Benefit 2 --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-lg">⏱️</div>
                <div>
                    <h6 class="text-xs font-black text-slate-800">Cepat &amp; Tepat Waktu</h6>
                    <p class="text-[11px] text-slate-400 mt-1 font-medium leading-relaxed">Pengerjaan cepat dengan hasil yang memuaskan.</p>
                </div>
            </div>
            {{-- Benefit 3 --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-lg">💰</div>
                <div>
                    <h6 class="text-xs font-black text-slate-800">Harga Terjangkau</h6>
                    <p class="text-[11px] text-slate-400 mt-1 font-medium leading-relaxed">Harga bersahabat dengan kualitas terbaik.</p>
                </div>
            </div>
            {{-- Benefit 4 --}}
            <div class="flex gap-4 items-start">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 text-lg">👗</div>
                <div>
                    <h6 class="text-xs font-black text-slate-800">Bersih, Wangi &amp; Rapi</h6>
                    <p class="text-[11px] text-slate-400 mt-1 font-medium leading-relaxed">Pakaian bersih, wangi, dan rapi setiap saat.</p>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ── 5. CHARTJS DONUT CONFIGURATION ── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('statusDonutChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Diproses', 'Selesai', 'Menunggu Bayar', 'Gagal/Batal'],
            datasets: [{
                data: [
                    {{ $stats['chart_processing'] }},
                    {{ $stats['chart_finished'] }},
                    {{ $stats['chart_pending_payment'] }},
                    {{ $stats['chart_failed'] }}
                ],
                backgroundColor: [
                    '#3b82f6', // blue-500
                    '#10b981', // emerald-500
                    '#f59e0b', // amber-500
                    '#f43f5e'  // rose-500
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            cutout: '75%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // We use our own custom HTML legend
                },
                tooltip: {
                    enabled: true
                }
            }
        }
    });
});
</script>
@endsection
