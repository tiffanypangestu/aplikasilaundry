@extends('layouts.employee')

@section('content')
@php
    $steps = [
        'received' => ['label' => 'Received', 'desc' => 'Menunggu diproses'],
        'washing'  => ['label' => 'Washing',  'desc' => 'Sedang dicuci'],
        'ironing'  => ['label' => 'Ironing',  'desc' => 'Sedang disetrika'],
        'finished' => ['label' => 'Finished', 'desc' => 'Selesai'],
    ];

    $stageKeys = ['received', 'washing', 'ironing', 'finished'];
    
    // Determine base route to preserve active state (Proses Laundry vs Status Laundry)
    $isStatusPage = isset($isStatusPage) && $isStatusPage;
    $baseRoute = $isStatusPage ? 'employee.orders.status' : 'employee.orders.index';
@endphp

<div class="px-2 pb-16">

    {{-- Top Header Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            @if($isStatusPage)
                <h1 class="text-2xl font-black text-slate-800 leading-tight">Status Laundry</h1>
                <p class="text-slate-400 text-sm mt-0.5">Pantau status pengerjaan laundry pelanggan secara real-time.</p>
            @else
                <h1 class="text-2xl font-black text-slate-800 leading-tight">Proses Laundry</h1>
                <p class="text-slate-400 text-sm mt-0.5">Kelola dan perbarui proses pengerjaan laundry.</p>
            @endif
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

    {{-- Filter Form --}}
    <form method="GET" action="{{ route($baseRoute) }}" id="filterForm" class="mb-8">
        @if($search)
            <input type="hidden" name="search" value="{{ $search }}">
        @endif

        <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">
            
            {{-- Tabs on the Left --}}
            <div class="flex flex-wrap items-center gap-2">
                {{-- Semua --}}
                <a href="{{ route($baseRoute, array_filter(['search' => $search, 'service_id' => $serviceId, 'date' => $date], fn($v) => $v !== '')) }}"
                   class="px-4 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition duration-200 border flex items-center gap-1.5
                   @if($status === '') bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100/50
                   @else bg-white text-slate-500 border-slate-200 hover:border-slate-300 @endif">
                    <span>Semua ({{ $counts['all'] }})</span>
                </a>
                
                {{-- Received --}}
                <a href="{{ route($baseRoute, array_filter(['search' => $search, 'status' => 'received', 'service_id' => $serviceId, 'date' => $date], fn($v) => $v !== '')) }}"
                   class="px-4 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition duration-200 border flex items-center gap-1.5
                   @if($status === 'received') bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100/50
                   @else bg-white text-slate-500 border-slate-200 hover:border-slate-300 @endif">
                    <span>Received ({{ $counts['received'] }})</span>
                </a>

                {{-- Washing --}}
                <a href="{{ route($baseRoute, array_filter(['search' => $search, 'status' => 'washing', 'service_id' => $serviceId, 'date' => $date], fn($v) => $v !== '')) }}"
                   class="px-4 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition duration-200 border flex items-center gap-1.5
                   @if($status === 'washing') bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100/50
                   @else bg-white text-slate-500 border-slate-200 hover:border-slate-300 @endif">
                    <span>Washing ({{ $counts['washing'] }})</span>
                </a>

                {{-- Ironing --}}
                <a href="{{ route($baseRoute, array_filter(['search' => $search, 'status' => 'ironing', 'service_id' => $serviceId, 'date' => $date], fn($v) => $v !== '')) }}"
                   class="px-4 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition duration-200 border flex items-center gap-1.5
                   @if($status === 'ironing') bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100/50
                   @else bg-white text-slate-500 border-slate-200 hover:border-slate-300 @endif">
                    <span>Ironing ({{ $counts['ironing'] }})</span>
                </a>

                {{-- Finished --}}
                <a href="{{ route($baseRoute, array_filter(['search' => $search, 'status' => 'finished', 'service_id' => $serviceId, 'date' => $date], fn($v) => $v !== '')) }}"
                   class="px-4 py-2.5 rounded-full text-xs font-black uppercase tracking-wider transition duration-200 border flex items-center gap-1.5
                   @if($status === 'finished') bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100/50
                   @else bg-white text-slate-500 border-slate-200 hover:border-slate-300 @endif">
                    <span>Finished ({{ $counts['finished'] }})</span>
                </a>
            </div>

            {{-- Inputs on the Right --}}
            <div class="flex flex-wrap items-end gap-3 w-full xl:w-auto">
                {{-- Date Picker --}}
                <div class="flex flex-col gap-1.5 w-full sm:w-44">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal</span>
                    <input type="date"
                           name="date"
                           id="dateInput"
                           value="{{ $date }}"
                           placeholder="Pilih tanggal"
                           class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-200">
                </div>

                {{-- Service Select --}}
                <div class="flex flex-col gap-1.5 w-full sm:w-48">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Layanan</span>
                    <select name="service_id"
                            id="serviceSelect"
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-xs font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-200">
                        <option value="">Semua Layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" {{ $serviceId == $service->id ? 'selected' : '' }}>
                                {{ $service->service_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Reset Button --}}
                <a href="{{ route($baseRoute) }}"
                   class="px-5 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-2xl text-xs font-black flex items-center gap-1.5 transition duration-200 self-stretch sm:self-auto justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3"/>
                    </svg>
                    Reset Filter
                </a>
            </div>

        </div>
    </form>

    {{-- Main Queue Card List Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-4">
            <thead>
                <tr>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Order</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelanggan</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Layanan</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Berat</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Tahapan Proses</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest">Estimasi Selesai</th>
                    <th class="px-6 py-1 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                @php
                    $currentStepIndex = array_search($order->status, $stageKeys);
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
                                <p class="font-black text-slate-800 text-sm">
                                    #{{ $order->order_code }}
                                </p>
                                <span class="inline-block text-[9px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded mt-1.5 uppercase tracking-wider">
                                     {{ $order->delivery_fee > 0 ? 'Antar Jemput' : 'Diambil Sendiri' }}
                                </span>
                                <span class="inline-block text-[9px] font-black {{ $order->isPrepaid() ? 'text-purple-600 bg-purple-50' : 'text-amber-600 bg-amber-50' }} px-2 py-0.5 rounded mt-1.5 uppercase tracking-wider">
                                     {{ $order->payment_type }}
                                </span>
                                @if($order->isPrepaid() && $order->payment_status !== 'paid')
                                <span class="inline-block text-[9px] font-black text-rose-600 bg-rose-50 px-2 py-0.5 rounded mt-1.5 uppercase tracking-wider">
                                     Belum Lunas
                                </span>
                                @endif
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
                        <p class="text-xs text-slate-400 font-bold mt-1.5">{{ number_format($order->weight, 0) }} Kg</p>
                    </td>

                    {{-- Berat --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm">{{ number_format($order->weight, 0) }} Kg</p>
                    </td>

                    {{-- Tahapan Proses --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <div class="flex flex-col items-center">
                            {{-- Status Label at the top --}}
                            <span class="text-[10px] font-black uppercase tracking-wider mb-2.5
                                @if($order->status === 'received') text-blue-600
                                @elseif($order->status === 'washing') text-amber-500
                                @elseif($order->status === 'ironing') text-purple-600
                                @elseif($order->status === 'finished') text-emerald-600
                                @else text-slate-600 @endif">
                                {{ ucfirst($order->status) }}
                            </span>

                            {{-- Timeline Circles & Arrow connectors --}}
                            <div class="flex items-center gap-1.5 mb-1.5">
                                @foreach($stageKeys as $idx => $key)
                                    @php
                                        $isActive = $idx <= $currentStepIndex;
                                        $isCurrent = $idx === $currentStepIndex;
                                    @endphp
                                    @if($idx > 0)
                                        @php
                                            $arrowColor = ($idx <= $currentStepIndex) ? 'text-emerald-500' : 'text-slate-200';
                                        @endphp
                                        <div class="{{ $arrowColor }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center transition-all duration-300
                                        @if($idx < $currentStepIndex)
                                            border-emerald-200 bg-emerald-50 text-emerald-500
                                        @elseif($idx == $currentStepIndex)
                                            @if($key === 'received') border-blue-500 bg-blue-50 text-blue-500
                                            @elseif($key === 'washing') border-amber-500 bg-amber-50 text-amber-500
                                            @elseif($key === 'ironing') border-purple-500 bg-purple-50 text-purple-600
                                            @elseif($key === 'finished') border-emerald-500 bg-emerald-50 text-emerald-500
                                            @endif
                                        @else
                                            border-slate-100 bg-slate-50/50 text-slate-300
                                        @endif">
                                        @if($idx < $currentStepIndex)
                                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            @if($key === 'received')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            @elseif($key === 'washing')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <circle cx="12" cy="13" r="4" stroke="currentColor" stroke-width="2"/>
                                                    <circle cx="8" cy="6" r="1" fill="currentColor"/>
                                                    <line x1="12" y1="6" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            @elseif($key === 'ironing')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 18H5a2 2 0 01-2-2V9.5a2.5 2.5 0 012.5-2.5h7.32a3 3 0 012.63 1.56l2.18 3.82A2 2 0 0118.89 15H17M13 7V5.5A1.5 1.5 0 0011.5 4h-4"/>
                                                </svg>
                                            @elseif($key === 'finished')
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                                </svg>
                                            @endif
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            {{-- Description at the bottom --}}
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-wide">
                                {{ $steps[$order->status]['desc'] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </td>

                    {{-- Estimasi Selesai --}}
                    <td class="bg-white px-6 py-5 border-y border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <p class="font-black text-slate-800 text-sm">
                            {{ $order->created_at->addDays($order->service->estimated_days)->translatedFormat('d M Y') }}
                        </p>
                        <p class="text-[10px] text-slate-400 font-bold mt-1.5">
                            {{ $order->created_at->addDays($order->service->estimated_days)->format('H:i') }} WIB
                        </p>
                    </td>

                    {{-- Aksi --}}
                    <td class="bg-white px-6 py-5 rounded-r-[1.8rem] border-y border-r border-slate-100 shadow-sm transition-all duration-200 group-hover:shadow-md">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('employee.orders.show', [$order, 'flow' => $isStatusPage ? 'status' : 'proses', 'mode' => 'detail']) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 hover:border-slate-300 transition duration-150 active:scale-95 shadow-sm">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                            @if(!in_array($order->status, ['finished', 'ready_for_payment', 'completed', 'delivered']))
                            <a href="{{ route('employee.orders.show', [$order, 'flow' => $isStatusPage ? 'status' : 'proses', 'mode' => 'update']) }}"
                               class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition duration-150 shadow-md shadow-blue-200">
                                Update Status
                            </a>
                            @else
                            <button type="button" disabled class="px-4 py-2 bg-slate-50 border border-slate-200 text-slate-400 rounded-xl text-xs font-black flex items-center gap-1">
                                ✓ Selesai
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="bg-white px-6 py-16 text-center rounded-[2rem] border border-slate-100 shadow-sm">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-lg">
                                📋
                            </div>
                            <p class="text-slate-500 font-black text-sm">Tidak ada pesanan aktif.</p>
                            <p class="text-slate-400 text-xs font-medium mt-1">Seluruh antrian laundry kosong atau tidak cocok dengan filter.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination & Bottom Tip --}}
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
        {{-- Displaying info text --}}
        <div class="text-xs font-bold text-slate-400 order-2 sm:order-1">
            @if($orders->total() > 0)
                Menampilkan {{ $orders->firstItem() }}-{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
            @else
                Menampilkan 0 pesanan
            @endif
        </div>

        {{-- Pagination links --}}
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
        <span>Klik "Update Status" untuk mengubah tahapan proses laundry.</span>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceSelect = document.getElementById('serviceSelect');
    const dateInput = document.getElementById('dateInput');

    // Auto-submit saat select/date berubah
    serviceSelect?.addEventListener('change', function () {
        document.getElementById('filterForm').submit();
    });
    dateInput?.addEventListener('change', function () {
        document.getElementById('filterForm').submit();
    });
});
</script>
@endsection
