@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">
    <!-- Header Section -->
    <div class="mb-10 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-800 mb-2">Pusat Notifikasi</h1>
            <p class="text-slate-500 font-medium">Informasi terbaru mengenai pesanan dan promo Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            @if($unreadCount > 0)
                <form action="{{ route('customer.notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition-all shadow-sm border border-blue-200">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
            <span class="px-4 py-2.5 bg-slate-100 rounded-xl text-[10px] font-black text-slate-500 uppercase tracking-widest">
                {{ $totalCount }} Total Notifikasi
            </span>
        </div>
    </div>

    <!-- Tabs Filtering -->
    <div class="mb-8 border-b border-slate-100 flex items-center justify-between">
        <div class="flex space-x-6">
            <a href="{{ route('customer.notifications', ['tab' => 'all']) }}" 
               class="pb-4 text-sm font-bold transition-all border-b-2 {{ $tab === 'all' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                Semua Notifikasi 
                <span class="ms-1 px-1.5 py-0.5 text-xs rounded-full {{ $tab === 'all' ? 'bg-blue-100 text-blue-700' : 'bg-slate-150 text-slate-500' }}">
                    {{ $totalCount }}
                </span>
            </a>
            <a href="{{ route('customer.notifications', ['tab' => 'unread']) }}" 
               class="pb-4 text-sm font-bold transition-all border-b-2 {{ $tab === 'unread' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600' }}">
                Belum Dibaca
                <span class="ms-1 px-1.5 py-0.5 text-xs rounded-full {{ $tab === 'unread' ? 'bg-blue-100 text-blue-700' : 'bg-slate-150 text-slate-500' }}">
                    {{ $unreadCount }}
                </span>
            </a>
        </div>
    </div>

    <!-- Notification Cards List -->
    <div class="max-w-4xl mx-auto space-y-4">
        @forelse($notifications as $notification)
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-start group transition-all hover:shadow-md hover:border-blue-100 relative {{ !$notification->is_read ? 'border-l-4 border-l-blue-600' : '' }}">
            
            <!-- Dynamic Status Icon -->
            <div class="w-12 h-12 rounded-2xl flex-shrink-0 flex items-center justify-center mr-6 
                {{ str_contains($notification->status, 'delivered') ? 'bg-green-50 text-green-600' : 
                   (str_contains($notification->status, 'finished') || str_contains($notification->status, 'completed') || str_contains($notification->status, 'ready_for_payment') ? 'bg-emerald-50 text-emerald-600' : 
                   (str_contains($notification->status, 'ironing') || str_contains($notification->status, 'washing') ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600')) }}">
                
                @if(str_contains($notification->status, 'delivered'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                @elseif(str_contains($notification->status, 'finished') || str_contains($notification->status, 'completed') || str_contains($notification->status, 'ready_for_payment'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @elseif(str_contains($notification->status, 'ironing'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707-.707M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @elseif(str_contains($notification->status, 'washing'))
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 9.172V5L8 4z" />
                    </svg>
                @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                @endif
            </div>
            
            <!-- Message Details -->
            <div class="flex-1">
                <div class="flex justify-between items-start mb-1 pr-12">
                    <div>
                        <h3 class="font-black text-slate-800 leading-tight group-hover:text-blue-600 transition-colors inline-flex items-center gap-2">
                            {{ $notification->title }}
                        </h3>
                        @if(!$notification->is_read)
                            <span class="ms-2 px-2 py-0.5 bg-blue-100 text-blue-600 rounded text-[9px] font-black uppercase tracking-tighter">Baru</span>
                        @endif
                    </div>
                    <span class="text-[10px] font-black text-slate-400 whitespace-nowrap ml-4">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-slate-500 font-medium leading-relaxed mt-1">{{ $notification->message }}</p>
                
                <!-- Action Buttons: Tracking / Order Details -->
                @if($notification->order_id)
                    <div class="mt-4 flex items-center gap-3">
                        <a href="{{ route('customer.orders.tracking', $notification->order_id) }}" class="inline-flex items-center px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-xl transition-all shadow-sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                            </svg>
                            Lacak Pesanan
                        </a>
                        <a href="{{ route('customer.orders.show', $notification->order_id) }}" class="inline-flex items-center px-4 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition-all border border-slate-150">
                            Detail Pesanan
                        </a>
                    </div>
                @endif
            </div>

            <!-- Absolute Position Controls (Read / Delete) -->
            <div class="absolute top-6 right-6 flex items-center gap-2">
                @if(!$notification->is_read)
                    <form action="{{ route('customer.notifications.read', $notification->id) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-8 h-8 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-400 hover:text-blue-600 flex items-center justify-center transition-all border border-slate-100" title="Tandai Sudah Dibaca">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </form>
                @endif

                <form action="{{ route('customer.notifications.destroy', $notification->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-8 h-8 rounded-xl bg-slate-50 hover:bg-red-50 text-slate-400 hover:text-red-600 flex items-center justify-center transition-all border border-slate-100" title="Hapus Notifikasi" onclick="return confirm('Apakah Anda yakin ingin menghapus notifikasi ini?')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>

        </div>
        @empty
        <div class="bg-white p-20 rounded-[3rem] border border-slate-100 text-center">
            <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-6 text-4xl">📭</div>
            <h3 class="text-xl font-black text-slate-800 mb-2">Belum Ada Notifikasi</h3>
            <p class="text-slate-400 font-medium">Kami akan memberi tahu Anda jika ada kabar terbaru mengenai pesanan Anda.</p>
        </div>
        @endforelse

        <!-- Pagination -->
        @if($notifications->hasPages())
        <div class="pt-6">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
