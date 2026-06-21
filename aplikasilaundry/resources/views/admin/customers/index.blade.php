@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-black text-slate-800">Manajemen Customer</h1>
        <p class="text-slate-500 mt-1">Kelola data pelanggan dan riwayat transaksi mereka.</p>
    </div>
    <a href="{{ route('admin.customers.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
        + Tambah Customer Baru
    </a>
</div>

<!-- Filter & Search -->
<div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 mb-8">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="Cari nama, email, telepon, atau alamat..." 
                class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 transition">
        </div>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-slate-900 transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="text-slate-400 hover:text-slate-600 font-bold text-sm">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden text-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Customer</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">No. Telepon</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Alamat</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Total Pesanan</th>
                    <th class="px-8 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($customers as $cust)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-8 py-5">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center font-black mr-4 shadow-sm border border-blue-100">
                                {{ substr($cust->user->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <p class="font-black text-slate-800">{{ $cust->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $cust->user->email ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-slate-600 font-medium">
                        {{ $cust->user->phone ?? '-' }}
                    </td>
                    <td class="px-8 py-5 text-slate-600 font-bold max-w-xs truncate">
                        {{ $cust->address }}
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-lg text-xs font-black">
                            {{ $cust->orders_count }} Pesanan
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex justify-center space-x-3">
                            <a href="{{ route('admin.customers.edit', $cust) }}" class="p-2 bg-amber-50 text-amber-500 rounded-lg hover:bg-amber-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.customers.destroy', $cust) }}" method="POST" onsubmit="return confirm('Hapus data customer ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center text-slate-400 italic">Tidak ada data customer.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="p-6 bg-slate-50 border-t border-slate-100">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
