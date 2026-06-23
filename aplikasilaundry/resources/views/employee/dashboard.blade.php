@extends('layouts.employee')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-800 mb-1">Halo, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-slate-500 font-medium">Berikut ringkasan operasional laundry hari ini.</p>
        </div>
        <div class="hidden md:block text-right">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tanggal Hari Ini</p>
            <p class="text-sm font-black text-slate-700">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>
</div>

<!-- Statistik Operasional -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Pesanan Baru -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="relative z-10 flex items-center">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-blue-600 group-hover:text-white transition-all">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Pesanan Baru</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $stats['pending'] }}</h3>
            </div>
        </div>
        <div class="relative z-10 mt-4 pt-4 border-t border-slate-50">
            <a href="{{ route('employee.orders.index') }}" class="text-[10px] font-black text-blue-500 uppercase tracking-widest hover:text-blue-700">Lihat Antrean &rarr;</a>
        </div>
    </div>

    <!-- Sedang Dicuci -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="relative z-10 flex items-center">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 01-.586 1.414l-5 5c-.126.126-.2.288-.2.464V20l5-1 1-5h.586a2 2 0 011.414.586L21 21"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Sedang Dicuci</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $stats['washing'] }}</h3>
            </div>
        </div>
        <div class="relative z-10 mt-4 pt-4 border-t border-slate-50">
            <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Dalam proses cuci</span>
        </div>
    </div>

    <!-- Sedang Disetrika -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
        <div class="absolute inset-0 bg-gradient-to-br from-amber-50/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="relative z-10 flex items-center">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-amber-600 group-hover:text-white transition-all">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Sedang Disetrika</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $stats['ironing'] }}</h3>
            </div>
        </div>
        <div class="relative z-10 mt-4 pt-4 border-t border-slate-50">
            <span class="text-[10px] font-black text-amber-400 uppercase tracking-widest">Tahap finishing</span>
        </div>
    </div>

    <!-- Selesai -->
    <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-lg transition-all">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        <div class="relative z-10 flex items-center">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Selesai Hari Ini</p>
                <h3 class="text-4xl font-black text-slate-900">{{ $stats['finished_today'] }}</h3>
            </div>
        </div>
        <div class="relative z-10 mt-4 pt-4 border-t border-slate-50">
            <span class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">Siap diambil/kirim</span>
        </div>
    </div>
</div>

<!-- Antrean Pesanan Baru -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden mb-10">
    <div class="p-8 border-b border-slate-50 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-black text-slate-800">Antrean Pesanan Masuk</h2>
            <p class="text-xs text-slate-400 font-bold mt-1 italic">Terima dan mulai proses pesanan di bawah ini</p>
        </div>
        <a href="{{ route('employee.orders.index') }}" class="text-sm font-black text-blue-600 hover:text-blue-700 transition flex items-center">
            Lihat Semua <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pesanan</th>
                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer</th>
                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Masuk</th>
                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Berat</th>
                    <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pendingOrders as $order)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-8 py-5">
                        <p class="font-black text-blue-600 hover:underline">
                            <a href="{{ route('employee.orders.show', $order) }}">#{{ $order->order_code }}</a>
                        </p>
                        <span class="inline-block text-[9px] font-black {{ $order->isPrepaid() ? 'text-purple-600 bg-purple-50' : 'text-amber-600 bg-amber-50' }} px-2 py-0.5 rounded mt-1.5 uppercase tracking-wider">
                            {{ $order->payment_type }}
                        </span>
                        <p class="text-xs text-slate-400 font-medium mt-1 italic">{{ $order->service->service_name }}</p>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($order->customer->user->name) }}&background=e2e8f0&color=475569&size=40" 
                                class="w-8 h-8 rounded-full mr-3">
                            <span class="font-bold text-slate-700 text-sm">{{ $order->customer->user->name }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-sm text-slate-500 italic font-medium">{{ $order->created_at->diffForHumans() }}</td>
                    <td class="px-8 py-5 text-center">
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-black">{{ $order->weight }} Kg</span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-center">
                            <form action="{{ route('employee.orders.status.update', $order) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="received">
                                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-[10px] font-black hover:bg-blue-700 shadow-lg shadow-blue-100 transition active:scale-95 uppercase tracking-widest">
                                    Terima &amp; Proses
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="text-4xl mb-4">✅</div>
                            <p class="font-black text-slate-400 italic">Semua antrean sudah diproses!</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
