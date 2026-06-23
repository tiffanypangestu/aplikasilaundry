@extends('layouts.admin')

@section('content')
<div class="mb-8 flex justify-between items-end">
    <div>
        <h1 class="text-3xl font-black text-slate-800 mb-2">Monitoring Laundry</h1>
        <p class="text-slate-500 font-medium">Pemantauan real-time tahapan proses laundry dan status pembayaran.</p>
    </div>
    <div>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
            Tampilkan Semua Order
        </a>
    </div>
</div>

<!-- Metrics Overview Cards -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    <!-- Menunggu Pembayaran -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'waiting_payment']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'waiting_payment' ? 'border-amber-500 ring-2 ring-amber-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                💳
            </div>
            <span class="text-xs font-black text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">
                {{ $counts['waiting_payment'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Menunggu Bayar</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['waiting_payment'] }}</p>
    </a>

    <!-- Menunggu Verifikasi -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'waiting_verification']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'waiting_verification' ? 'border-sky-500 ring-2 ring-sky-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold">
                🔍
            </div>
            <span class="text-xs font-black text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full">
                {{ $counts['waiting_verification'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Verifikasi</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['waiting_verification'] }}</p>
    </a>

    <!-- Sedang Dicuci -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'washing']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'washing' ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                🫧
            </div>
            <span class="text-xs font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">
                {{ $counts['washing'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dicuci</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['washing'] }}</p>
    </a>

    <!-- Sedang Disetrika -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'ironing']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'ironing' ? 'border-orange-500 ring-2 ring-orange-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-bold">
                👔
            </div>
            <span class="text-xs font-black text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                {{ $counts['ironing'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Disetrika</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['ironing'] }}</p>
    </a>

    <!-- Selesai -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'finished']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'finished' ? 'border-emerald-500 ring-2 ring-emerald-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                ✅
            </div>
            <span class="text-xs font-black text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
                {{ $counts['finished'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['finished'] }}</p>
    </a>

    <!-- Sudah Diambil -->
    <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'delivered']) }}" 
       class="bg-white p-5 rounded-2xl border transition-all hover:shadow-md {{ $statusFilter === 'delivered' ? 'border-green-500 ring-2 ring-green-100' : 'border-slate-100' }}">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center font-bold">
                🎉
            </div>
            <span class="text-xs font-black text-green-600 bg-green-50 px-2 py-0.5 rounded-full">
                {{ $counts['delivered'] }}
            </span>
        </div>
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Diambil</h3>
        <p class="text-xl font-black text-slate-800 mt-1">{{ $counts['delivered'] }}</p>
    </a>
</div>

<!-- Filters Bar -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <form action="{{ route('admin.orders.monitoring') }}" method="GET" class="flex flex-wrap items-center gap-4 w-full">
        <div class="w-full md:w-64">
            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Filter Status Monitoring</label>
            <select name="status_filter" onchange="this.form.submit()" class="w-full rounded-xl border-slate-200 text-sm font-medium focus:border-blue-500 focus:ring-blue-500 transition">
                <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="waiting_payment" {{ $statusFilter === 'waiting_payment' ? 'selected' : '' }}>💳 Menunggu Pembayaran</option>
                <option value="waiting_verification" {{ $statusFilter === 'waiting_verification' ? 'selected' : '' }}>🔍 Menunggu Verifikasi</option>
                <option value="washing" {{ $statusFilter === 'washing' ? 'selected' : '' }}>🫧 Sedang Dicuci</option>
                <option value="ironing" {{ $statusFilter === 'ironing' ? 'selected' : '' }}>👔 Sedang Disetrika</option>
                <option value="finished" {{ $statusFilter === 'finished' ? 'selected' : '' }}>✅ Selesai</option>
                <option value="delivered" {{ $statusFilter === 'delivered' ? 'selected' : '' }}>🎉 Sudah Diambil</option>
            </select>
        </div>
        <div class="ms-auto flex items-center gap-2">
            @if($statusFilter !== 'all')
                <a href="{{ route('admin.orders.monitoring', ['status_filter' => 'all']) }}" class="text-xs font-bold text-slate-400 hover:text-slate-600 transition">
                    Reset Filter
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden text-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Kode Order</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Customer</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Layanan</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Rincian</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Status Proses</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Pembayaran</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-black text-blue-600 text-sm">#{{ $order->order_code }}</span>
                        <span class="block text-[9px] font-black text-slate-400 mt-1 uppercase tracking-wider">Tipe: {{ $order->payment_type }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-700">{{ $order->customer->user->name }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $order->customer->user->phone ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-slate-600">{{ $order->service->service_name }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Estimasi: {{ $order->service->estimated_days }} hari</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-medium">
                        <div>{{ $order->weight }} Kg</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $order->total_pieces }} Pakaian</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                            @if(in_array($order->status, ['waiting_payment'])) bg-amber-50 text-amber-700 border border-amber-100
                            @elseif(in_array($order->status, ['waiting_verification'])) bg-sky-50 text-sky-700 border border-sky-100
                            @elseif(in_array($order->status, ['washing'])) bg-blue-50 text-blue-700 border border-blue-100
                            @elseif(in_array($order->status, ['ironing'])) bg-orange-50 text-orange-700 border border-orange-100
                            @elseif(in_array($order->status, ['ready_for_payment', 'completed', 'finished'])) bg-emerald-50 text-emerald-700 border border-emerald-100
                            @elseif(in_array($order->status, ['delivered'])) bg-green-50 text-green-700 border border-green-100
                            @else bg-slate-50 text-slate-600 border border-slate-100 @endif">
                            
                            @if($order->status == 'waiting_payment') 💳 Menunggu Bayar
                            @elseif($order->status == 'waiting_verification') 🔍 Verifikasi
                            @elseif($order->status == 'washing') 🫧 Dicuci
                            @elseif($order->status == 'ironing') 👔 Disetrika
                            @elseif(in_array($order->status, ['ready_for_payment', 'completed', 'finished'])) ✅ Selesai
                            @elseif($order->status == 'delivered') 🎉 Diambil
                            @else {{ str_replace('_', ' ', $order->status) }} @endif
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-widest
                            @if($order->payment_status == 'paid') bg-green-100 text-green-700
                            @elseif($order->payment_status == 'pending') bg-amber-100 text-amber-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ $order->payment_status }}
                        </span>
                        <div class="font-black text-slate-800 text-sm mt-1.5">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center">
                            <a href="{{ route('admin.orders.show', $order) }}" class="p-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 transition shadow-sm" title="Lihat Detail">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center text-slate-400 italic font-medium">Tidak ada order yang berada dalam status pemantauan ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="p-6 bg-slate-50 border-t border-slate-100">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
