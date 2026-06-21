@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-black text-slate-800">Global Order Management</h1>
    <p class="text-slate-500">Overview of all transactions and laundry processing.</p>
</div>

<!-- Filter & Search -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Search Order Code or Customer Name..." 
                class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition">
        </div>
        <div class="w-48">
            <select name="status" class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition">
                <option value="">All Statuses</option>
                @foreach(['pending', 'received', 'washing', 'ironing', 'finished', 'delivered'] as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-slate-900 transition">
            Apply Filters
        </button>
    </form>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden text-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Order ID</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Customer</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Service</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Total</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px]">Status</th>
                    <th class="px-6 py-4 font-black text-slate-400 uppercase tracking-widest text-[10px] text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-black text-blue-600">#{{ $order->order_code }}</td>
                    <td class="px-6 py-4 font-bold text-slate-700">{{ $order->customer->user->name }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $order->service->service_name }}</td>
                    <td class="px-6 py-4 font-black text-slate-900 text-base">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest
                             @if($order->status == 'pending') bg-gray-100 text-gray-500
                            @elseif($order->status == 'received') bg-blue-100 text-blue-600
                            @elseif($order->status == 'washing' || $order->status == 'ironing') bg-amber-100 text-amber-600
                            @elseif($order->status == 'finished') bg-green-100 text-green-600
                            @else bg-emerald-600 text-white @endif">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('admin.orders.show', $order) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400 italic font-medium">No orders found matching criteria.</td>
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
