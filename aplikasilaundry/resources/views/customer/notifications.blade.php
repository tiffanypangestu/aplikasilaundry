@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-slate-800 mb-2">Pusat Notifikasi</h1>
            <p class="text-slate-500 font-medium">Informasi terbaru mengenai pesanan dan promo Anda.</p>
        </div>
        <div class="hidden md:block">
            <span class="px-4 py-2 bg-slate-100 rounded-xl text-[10px] font-black text-slate-400 uppercase tracking-widest">
                {{ auth()->user()->notifications()->count() }} Total Notifikasi
            </span>
        </div>
    </div>

    <div class="max-w-4xl mx-auto space-y-4">
        @forelse($notifications as $notification)
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-start group transition-all hover:shadow-md hover:border-blue-100 {{ !$notification->is_read ? 'border-l-4 border-l-blue-600' : '' }}">
            <div class="w-12 h-12 rounded-2xl flex-shrink-0 flex items-center justify-center mr-6 
                {{ str_contains($notification->title, 'Selesai') ? 'bg-emerald-50 text-emerald-600' : 
                   (str_contains($notification->title, 'Status') ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-400') }}">
                @if(str_contains($notification->title, 'Selesai'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @elseif(str_contains($notification->title, 'Status'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @endif
            </div>
            
            <div class="flex-1">
                <div class="flex justify-between items-start mb-1">
                    <h3 class="font-black text-slate-800 leading-tight group-hover:text-blue-600 transition-colors">{{ $notification->title }}</h3>
                    <span class="text-[10px] font-black text-slate-400 whitespace-nowrap ml-4">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ $notification->message }}</p>
                
                @if(!$notification->is_read)
                    <span class="inline-block mt-2 px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[10px] font-black uppercase tracking-tighter">Baru</span>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white p-20 rounded-[3rem] border border-slate-100 text-center">
            <div class="w-20 h-20 bg-slate-50 text-slate-200 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">📭</div>
            <h3 class="text-xl font-black text-slate-800 mb-2">Belum Ada Notifikasi</h3>
            <p class="text-slate-400 font-medium">Kami akan memberi tahu Anda jika ada kabar terbaru mengenai pesanan Anda.</p>
        </div>
        @endforelse

        @if($notifications->hasPages())
        <div class="pt-6">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
