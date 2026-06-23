@extends('layouts.customer')

@section('content')
@php
    $statusConfig = [
        ''                     => ['label' => 'Semua',               'badge' => 'bg-slate-100 text-slate-600',        'row' => ''],
        'pending'              => ['label' => 'Pending',             'badge' => 'bg-gray-100 text-gray-500',          'row' => 'bg-gray-100 text-gray-500'],
        'waiting_payment'      => ['label' => 'Menunggu Bayar',      'badge' => 'bg-rose-100 text-rose-600',          'row' => 'bg-rose-100 text-rose-600'],
        'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'badge' => 'bg-amber-100 text-amber-600',        'row' => 'bg-amber-100 text-amber-600'],
        'paid'                 => ['label' => 'Lunas',               'badge' => 'bg-blue-100 text-blue-600',          'row' => 'bg-blue-100 text-blue-600'],
        'received'             => ['label' => 'Diterima',            'badge' => 'bg-blue-100 text-blue-600',          'row' => 'bg-blue-100 text-blue-600'],
        'washing'              => ['label' => 'Dicuci',              'badge' => 'bg-amber-100 text-amber-600',        'row' => 'bg-amber-100 text-amber-600'],
        'ironing'              => ['label' => 'Disetrika',           'badge' => 'bg-orange-100 text-orange-600',      'row' => 'bg-orange-100 text-orange-600'],
        'finished'             => ['label' => 'Selesai',             'badge' => 'bg-emerald-100 text-emerald-600',    'row' => 'bg-emerald-100 text-emerald-600'],
        'ready_for_payment'    => ['label' => 'Siap Bayar',          'badge' => 'bg-emerald-100 text-emerald-600',    'row' => 'bg-emerald-100 text-emerald-600'],
        'completed'            => ['label' => 'Selesai Transaksi',   'badge' => 'bg-green-600 text-white',            'row' => 'bg-green-600 text-white'],
        'cancelled'            => ['label' => 'Dibatalkan',          'badge' => 'bg-red-100 text-red-600',            'row' => 'bg-red-100 text-red-600'],
    ];
@endphp

<div class="px-4 pb-24">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Riwayat Pesanan</h1>
            <p class="text-slate-500 font-medium italic mt-1">
                Rekapitulasi seluruh aktivitas laundry Anda.
                @if($orders->total() > 0)
                <span class="text-slate-400 font-bold not-italic">
                    ({{ $orders->total() }} pesanan ditemukan)
                </span>
                @endif
            </p>
        </div>
        <a href="{{ route('customer.orders.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-blue-700 transition shadow-lg shadow-blue-100 group flex-shrink-0">
            <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Pesanan Baru
        </a>
    </div>

    {{-- ── Search + Filter ── --}}
    <form method="GET" action="{{ route('customer.orders.index') }}" id="filterForm">
        <div class="flex flex-col md:flex-row gap-3 mb-6">

            {{-- Search box --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       id="searchInput"
                       value="{{ $search }}"
                       placeholder="Cari kode pesanan atau nama layanan…"
                       class="w-full pl-12 pr-10 py-3.5 bg-white border border-slate-200 rounded-2xl font-bold text-slate-700 text-sm placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition shadow-sm">
                @if($search)
                <a href="{{ route('customer.orders.index', array_filter(['status' => $status])) }}"
                   class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-300 hover:text-slate-500 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif

                {{-- hidden status agar tidak hilang saat submit search --}}
                @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
                @endif
            </div>

            {{-- Tombol search (mobile) --}}
            <button type="submit"
                    class="md:hidden w-full bg-blue-600 text-white py-3.5 rounded-2xl font-black text-sm hover:bg-blue-700 transition">
                Cari
            </button>
        </div>

        {{-- Filter chip status --}}
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($statusConfig as $val => $cfg)
            <a href="{{ route('customer.orders.index', array_filter(['search' => $search, 'status' => $val], fn($v) => $v !== '')) }}"
               class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition border
               @if($status === $val)
                   bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-200
               @else
                   bg-white text-slate-500 border-slate-200 hover:border-blue-300 hover:text-blue-600
               @endif">
                {{ $cfg['label'] }}
            </a>
            @endforeach
        </div>
    </form>

    {{-- ── Tabel Pesanan ── --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">

        {{-- Info hasil filter --}}
        @if($search || $status)
        <div class="px-8 py-4 bg-blue-50 border-b border-blue-100 flex items-center justify-between gap-4">
            <p class="text-xs font-bold text-blue-700 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                </svg>
                Filter aktif:
                @if($search) <span class="px-2 py-0.5 bg-blue-100 rounded-lg">{{ $search }}</span> @endif
                @if($status) <span class="px-2 py-0.5 bg-blue-100 rounded-lg capitalize">{{ $statusConfig[$status]['label'] ?? $status }}</span> @endif
            </p>
            <a href="{{ route('customer.orders.index') }}"
               class="text-xs font-black text-blue-600 hover:text-blue-800 transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Reset Filter
            </a>
        </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kode Order</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Tanggal</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Layanan</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Berat</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Total Tagihan</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $order)
                    @php $rowStatus = $statusConfig[$order->status] ?? $statusConfig['']; @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">

                        {{-- Kode Order --}}
                        <td class="px-8 py-5">
                            <span class="font-black text-blue-600 text-sm">#{{ $order->order_code }}</span>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-8 py-5">
                            <p class="text-sm font-bold text-slate-700">{{ $order->created_at->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-0.5">{{ $order->created_at->format('H:i') }} WIB</p>
                        </td>

                        {{-- Layanan --}}
                        <td class="px-8 py-5">
                            <span class="text-sm font-black text-slate-800">{{ $order->service->service_name }}</span>
                        </td>

                        {{-- Berat --}}
                        <td class="px-8 py-5 text-center">
                            <span class="px-3 py-1 bg-slate-100 rounded-lg text-xs font-black text-slate-600">
                                {{ $order->weight }} Kg
                            </span>
                        </td>

                        {{-- Total --}}
                        <td class="px-8 py-5">
                            <p class="text-base font-black text-slate-900">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                            {{-- Badge payment status --}}
                            @if($order->payment_status === 'unpaid')
                            <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest">Belum Dibayar</span>
                            @elseif($order->payment_status === 'pending')
                            <span class="text-[9px] font-black text-amber-500 uppercase tracking-widest">Menunggu Verifikasi</span>
                            @elseif($order->payment_status === 'paid')
                            <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">Lunas ✓</span>
                            @endif
                        </td>

                        {{-- Status Proses --}}
                        <td class="px-8 py-5 text-center">
                            <span class="px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $rowStatus['row'] ?: 'bg-slate-100 text-slate-500' }}">
                                {{ $rowStatus['label'] }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-8 py-5">
                            <div class="flex justify-center items-center gap-2">
                                {{-- Detail --}}
                                <a href="{{ route('customer.orders.show', $order) }}"
                                   title="Lihat Detail"
                                   class="p-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>

                                {{-- Bayar (hanya jika belum bayar dan (prepaid atau postpaid yang sudah selesai/ready)) --}}
                                @if($order->payment_status === 'unpaid' && ($order->isPrepaid() || in_array($order->status, ['finished', 'ready_for_payment', 'completed'])))
                                <a href="{{ route('customer.orders.payment', $order) }}"
                                   title="Bayar Sekarang"
                                   class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </a>
                                @endif

                                {{-- Lacak --}}
                                <a href="{{ route('customer.orders.tracking', $order) }}"
                                   title="Lacak Status"
                                   class="p-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                </div>
                                @if($search || $status)
                                <p class="text-slate-500 font-black text-sm">Tidak ada pesanan yang cocok.</p>
                                <p class="text-slate-400 text-xs font-medium mt-1">Coba ubah kata kunci atau filter yang digunakan.</p>
                                <a href="{{ route('customer.orders.index') }}"
                                   class="mt-4 text-xs font-black text-blue-600 hover:underline">
                                    Tampilkan semua pesanan
                                </a>
                                @else
                                <p class="text-slate-500 font-black text-sm">Belum ada pesanan.</p>
                                <p class="text-slate-400 text-xs font-medium mt-1">Buat pesanan pertama Anda sekarang!</p>
                                <a href="{{ route('customer.orders.create') }}"
                                   class="mt-4 inline-flex items-center gap-1.5 text-xs font-black text-blue-600 hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Buat Pesanan Baru
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Pagination ── --}}
        @if($orders->hasPages())
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
            {{-- Info halaman --}}
            <p class="text-xs text-slate-400 font-bold">
                Menampilkan
                <span class="text-slate-600">{{ $orders->firstItem() }}–{{ $orders->lastItem() }}</span>
                dari
                <span class="text-slate-600">{{ $orders->total() }}</span>
                pesanan
            </p>
            {{-- Link pagination --}}
            <div class="pagination-wrapper">
                {{ $orders->links() }}
            </div>
        </div>
        @else
        {{-- Tidak ada pagination tapi ada data --}}
        @if($orders->count() > 0)
        <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
            <p class="text-xs text-slate-400 font-bold text-center">
                Menampilkan semua {{ $orders->total() }} pesanan
            </p>
        </div>
        @endif
        @endif

    </div>
</div>

<script>
// Auto-submit form saat search dibersihkan dengan tombol X
// (sudah ditangani link, tapi ini untuk UX keyboard: tekan Escape)
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    // Submit form saat user menekan Enter
    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('filterForm').submit();
        }
    });

    // Auto-submit dengan debounce saat mengetik
    let debounceTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 500);
    });
});
</script>
@endsection
