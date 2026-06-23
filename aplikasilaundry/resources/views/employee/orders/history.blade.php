@extends('layouts.employee')

@section('content')
<div class="px-2 pb-16">

    {{-- Top Header Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 leading-tight">Riwayat Proses</h1>
            <p class="text-slate-400 text-sm mt-0.5">Lihat riwayat pesanan yang telah diproses.</p>
        </div>
        
        {{-- Bell & Profile --}}
        <div class="flex items-center gap-6 self-start md:self-auto">
            {{-- Notification Bell --}}
            <div class="relative">
                <a href="{{ route('employee.notifications') }}"
                   class="block p-2.5 bg-white border border-slate-100 rounded-full shadow-sm text-slate-500 hover:text-blue-600 hover:scale-105 transition duration-200 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </a>
                @php
                    $unreadNotifCount = Auth::user()->notifications()->where('is_read', false)->count();
                @endphp
                @if($unreadNotifCount > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded-full text-[9px] font-black flex items-center justify-center border-2 border-white">
                        {{ $unreadNotifCount }}
                    </span>
                @endif
            </div>

            {{-- User Info --}}
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff&size=80" 
                     alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                <div class="text-left">
                    <p class="text-sm font-black text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Pegawai Laundry</p>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Filter Card Section --}}
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm mb-6">
        <form method="GET" action="{{ route('employee.orders.history') }}" id="filterForm">
            <input type="hidden" name="status_akhir" id="statusAkhirInput" value="{{ $statusAkhir }}">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                {{-- Date Range --}}
                <div class="lg:col-span-4 grid grid-cols-2 gap-2">
                    <div class="flex flex-col gap-1.5">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Mulai Tanggal</span>
                        <input type="date" name="start_date" id="startDateInput" value="{{ $startDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Sampai Tanggal</span>
                        <input type="date" name="end_date" id="endDateInput" value="{{ $endDate }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                    </div>
                </div>

                {{-- Status Dropdown --}}
                <div class="lg:col-span-2 flex flex-col gap-1.5">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Akhir</span>
                    <select name="status_akhir_select" id="statusSelect" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        <option value="all" {{ $statusAkhir === '' || $statusAkhir === 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="completed" {{ $statusAkhir === 'completed' ? 'selected' : '' }}>Selesai Transaksi</option>
                        <option value="cancelled" {{ $statusAkhir === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="diambil" {{ $statusAkhir === 'diambil' ? 'selected' : '' }}>Diambil</option>
                        <option value="diantar" {{ $statusAkhir === 'diantar' ? 'selected' : '' }}>Diantar</option>
                    </select>
                </div>

                {{-- Layanan Dropdown --}}
                <div class="lg:col-span-2 flex flex-col gap-1.5">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Layanan</span>
                    <select name="service_id" id="serviceSelect" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        <option value="">Semua Layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $serviceId == $service->id ? 'selected' : '' }}>
                                {{ $service->service_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Search Box --}}
                <div class="lg:col-span-3 flex flex-col gap-1.5">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Cari Pesanan</span>
                    <div class="relative w-full">
                        <input type="text"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari kode order / nama..."
                               class="w-full pl-3 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-black text-slate-700 placeholder:text-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        <button type="submit" class="absolute right-2 top-2 text-slate-400 hover:text-blue-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Reset Filter Button --}}
                <div class="lg:col-span-1">
                    <a href="{{ route('employee.orders.history') }}"
                       class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-black flex items-center justify-center gap-1 transition duration-150">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3"/>
                        </svg>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Stats Cards Row --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-6">
        
        {{-- Card: Semua --}}
        <div onclick="filterByStatus('all')" 
             class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm cursor-pointer transition duration-150 hover:shadow-md
             {{ $statusAkhir === '' || $statusAkhir === 'all' ? 'ring-2 ring-blue-600 bg-blue-50/20' : '' }}">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Semua</p>
            <h3 class="text-3xl font-black text-blue-600">{{ $counts['all'] }}</h3>
        </div>

        {{-- Card: Completed --}}
        <div onclick="filterByStatus('completed')" 
             class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm cursor-pointer transition duration-150 hover:shadow-md flex items-center justify-between
             {{ $statusAkhir === 'completed' ? 'ring-2 ring-emerald-500 bg-emerald-50/20' : '' }}">
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Selesai Transaksi</p>
                <h3 class="text-3xl font-black text-emerald-600">{{ $counts['completed'] }}</h3>
            </div>
            <div class="w-9 h-9 rounded-full bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-500 flex-shrink-0">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>

        {{-- Card: Dibatalkan --}}
        <div onclick="filterByStatus('cancelled')" 
             class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm cursor-pointer transition duration-150 hover:shadow-md flex items-center justify-between
             {{ $statusAkhir === 'cancelled' ? 'ring-2 ring-red-500 bg-red-50/20' : '' }}">
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Dibatalkan</p>
                <h3 class="text-3xl font-black text-red-600">{{ $counts['cancelled'] }}</h3>
            </div>
            <div class="w-9 h-9 rounded-full bg-red-50 border border-red-100 flex items-center justify-center text-red-500 flex-shrink-0">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
        </div>

        {{-- Card: Diambil --}}
        <div onclick="filterByStatus('diambil')" 
             class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm cursor-pointer transition duration-150 hover:shadow-md flex items-center justify-between
             {{ $statusAkhir === 'diambil' ? 'ring-2 ring-blue-500 bg-blue-50/20' : '' }}">
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Diambil</p>
                <h3 class="text-3xl font-black text-blue-600">{{ $counts['diambil'] }}</h3>
            </div>
            <div class="w-9 h-9 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-500 flex-shrink-0">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
        </div>

        {{-- Card: Diantar --}}
        <div onclick="filterByStatus('diantar')" 
             class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm cursor-pointer transition duration-150 hover:shadow-md flex items-center justify-between
             {{ $statusAkhir === 'diantar' ? 'ring-2 ring-purple-600 bg-purple-50/20' : '' }}">
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Diantar</p>
                <h3 class="text-3xl font-black text-purple-600">{{ $counts['diantar'] }}</h3>
            </div>
            <div class="w-9 h-9 rounded-full bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600 flex-shrink-0">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4m9 11h6a2 2 0 002-2v-4a2 2 0 00-2-2h-3l-3-3H9"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- Main Queue Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-4">
            <thead>
                <tr>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Order</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelanggan</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Layanan</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Berat</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Akhir</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal Selesai</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pegawai</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $isCancelled = $order->trashed();
                    $completionLog = $order->laundryStatuses()->where('process_status', 'finished')->first();
                    $completionDate = $isCancelled ? $order->deleted_at : ($completionLog ? $completionLog->created_at : $order->updated_at);
                    
                    $latestLog = $order->laundryStatuses()->latest()->first();
                    $processedBy = $latestLog && $latestLog->updatedByUser ? $latestLog->updatedByUser->name : '—';
                @endphp
                <tr class="group">
                    {{-- Order --}}
                    <td class="bg-white px-6 py-5 rounded-l-[1.8rem] border-y border-l border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-black text-slate-800 text-sm">#{{ $order->order_code }}</p>
                                <span class="block text-[9px] text-slate-400 font-bold mt-1.5">{{ $order->created_at->format('d M Y - H:i') }}</span>
                            </div>
                        </div>
                    </td>

                    {{-- Pelanggan --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm leading-none">{{ $order->customer->user->name }}</p>
                        <p class="text-xs text-slate-400 font-bold mt-1.5">{{ $order->customer->user->phone ?? '—' }}</p>
                    </td>

                    {{-- Layanan --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm leading-none">{{ $order->service->service_name }}</p>
                        <p class="text-xs text-slate-400 font-bold mt-1.5">{{ round($order->weight) }} Item</p>
                    </td>

                    {{-- Berat --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm">{{ number_format($order->weight, 0) }} Kg</p>
                    </td>

                    {{-- Status Akhir --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        @if($isCancelled)
                            <span class="block text-[9px] font-black text-red-600 bg-red-50 px-2 py-0.5 rounded w-max uppercase tracking-wider">Dibatalkan</span>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Dibatalkan oleh pelanggan</span>
                        @elseif($order->status === 'completed')
                            @if($order->delivery_fee > 0)
                                <span class="block text-[9px] font-black text-purple-600 bg-purple-50 px-2 py-0.5 rounded w-max uppercase tracking-wider">Diantar</span>
                                <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Diantar ke pelanggan</span>
                            @else
                                <span class="block text-[9px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded w-max uppercase tracking-wider">Diambil</span>
                                <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Diambil pelanggan</span>
                            @endif
                        @elseif($order->status === 'finished')
                            <span class="block text-[9px] font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded w-max uppercase tracking-wider">Finished</span>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Selesai</span>
                        @else
                            <span class="block text-[9px] font-black text-slate-500 bg-slate-50 px-2 py-0.5 rounded w-max uppercase tracking-wider">{{ $order->status }}</span>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5">Proses berakhir</span>
                        @endif
                    </td>

                    {{-- Tanggal Selesai --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm">{{ $completionDate->format('d M Y') }}</p>
                        <p class="text-[10px] text-slate-400 font-bold mt-1.5">{{ $completionDate->format('H:i') }}</p>
                    </td>

                    {{-- Pegawai --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-700 text-sm leading-none">{{ $processedBy }}</p>
                    </td>

                    {{-- Aksi --}}
                    <td class="bg-white px-6 py-5 rounded-r-[1.8rem] border-y border-r border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('employee.orders.show', $order) }}" 
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 hover:border-slate-300 transition duration-150 active:scale-95 shadow-sm">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                            @if(!$isCancelled && in_array($order->status, ['finished', 'completed']))
                                <button type="button" 
                                        onclick="alert('Mencetak struk untuk pesanan #{{ $order->order_code }}...')" 
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 hover:border-slate-300 transition duration-150 active:scale-95 shadow-sm">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    Cetak
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="bg-white px-6 py-16 text-center rounded-[2rem] border border-slate-100 shadow-sm">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-lg">
                                📋
                            </div>
                            <p class="text-slate-500 font-black text-sm">Tidak ada riwayat pesanan.</p>
                            <p class="text-slate-400 text-xs font-medium mt-1">Belum ada pesanan yang diselesaikan/dibatalkan yang cocok dengan filter.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination & Stats Info --}}
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="text-xs font-bold text-slate-400 order-2 sm:order-1">
            @if($orders->total() > 0)
                Menampilkan {{ $orders->firstItem() }}-{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            @else
                Menampilkan 0 pesanan
            @endif
        </div>
        <div class="order-1 sm:order-2">
            @if($orders->hasPages())
                {{ $orders->links() }}
            @endif
        </div>
    </div>

    {{-- Bottom info tip box --}}
    <div class="mt-8 flex items-center gap-2.5 bg-blue-50/60 text-blue-700 px-5 py-3 rounded-2xl text-xs font-bold border border-blue-100/50">
        <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>Riwayat proses hanya menampilkan pesanan yang telah selesai, dibatalkan, diambil, atau diantar.</span>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('serviceSelect');
    const statusSelect = document.getElementById('statusSelect');
    const startDateInput = document.getElementById('startDateInput');
    const endDateInput = document.getElementById('endDateInput');

    // Auto submit on dropdown / date filter change
    serviceSelect?.addEventListener('change', () => document.getElementById('filterForm').submit());
    statusSelect?.addEventListener('change', function () {
        document.getElementById('statusAkhirInput').value = statusSelect.value;
        document.getElementById('filterForm').submit();
    });
    startDateInput?.addEventListener('change', () => document.getElementById('filterForm').submit());
    endDateInput?.addEventListener('change', () => document.getElementById('filterForm').submit());
});

function filterByStatus(statusVal) {
    document.getElementById('statusAkhirInput').value = statusVal;
    document.getElementById('filterForm').submit();
}
</script>
@endsection
