@extends('layouts.employee')

@section('content')
<div class="px-2 pb-16">

    {{-- Top Header Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 leading-tight">Notifikasi</h1>
            <p class="text-slate-400 text-sm mt-0.5 font-medium">Informasi terbaru terkait pesanan dan proses laundry.</p>
        </div>
        
        {{-- Bell & Profile Widget --}}
        <div class="flex items-center gap-6 self-start md:self-auto">
            <div class="relative">
                <a href="{{ route('employee.notifications') }}"
                   class="block p-2.5 bg-white border border-slate-100 rounded-full shadow-sm text-slate-500 hover:text-blue-600 hover:scale-105 transition duration-200 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                </a>
                @if($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded-full text-[9px] font-black flex items-center justify-center border-2 border-white shadow-sm">
                        {{ $unreadCount }}
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff&size=80" 
                     alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                <div class="text-left">
                    <p class="text-sm font-black text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Pegawai Laundry</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Container Card --}}
    <div class="bg-white border border-slate-200/60 rounded-[1.5rem] p-6 shadow-sm">
        
        {{-- Filters and Actions Row --}}
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 border-b border-slate-200/60 pb-0 mb-6">
            {{-- Tabs --}}
            <div class="flex items-center gap-6 -mb-[1px]">
                <a href="{{ route('employee.notifications', ['tab' => 'all', 'type' => $type, 'per_page' => $notifications->perPage()]) }}"
                   class="pb-4 text-xs font-bold transition duration-200 flex items-center gap-2 border-b-2
                   @if($tab === 'all') text-blue-600 border-blue-600 @else text-slate-400 hover:text-slate-600 border-transparent @endif">
                    Semua
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold transition duration-200
                        @if($tab === 'all') bg-blue-600 text-white @else bg-slate-100 text-slate-500 @endif">
                        {{ $totalCount }}
                    </span>
                </a>
                
                <a href="{{ route('employee.notifications', ['tab' => 'unread', 'type' => $type, 'per_page' => $notifications->perPage()]) }}"
                   class="pb-4 text-xs font-bold transition duration-200 flex items-center gap-2 border-b-2
                   @if($tab === 'unread') text-blue-600 border-blue-600 @else text-slate-400 hover:text-slate-600 border-transparent @endif">
                    Belum Dibaca
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold transition duration-200
                        @if($unreadCount > 0) bg-red-500 text-white @else bg-slate-100 text-slate-500 @endif">
                        {{ $unreadCount }}
                    </span>
                </a>
            </div>

            {{-- Dropdown Filter & Mark Read Actions --}}
            <div class="flex flex-wrap items-center gap-3 pb-4 xl:pb-0 w-full xl:w-auto justify-between sm:justify-start">
                {{-- Type Filter Form --}}
                <form action="{{ route('employee.notifications') }}" method="GET" id="typeFilterForm" class="w-full sm:w-44">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <input type="hidden" name="per_page" value="{{ $notifications->perPage() }}">
                    <div class="relative">
                        <select name="type" 
                                onchange="document.getElementById('typeFilterForm').submit()"
                                class="w-full appearance-none pl-4 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500/10 focus:border-blue-500 transition duration-200 cursor-pointer">
                            <option value="">Semua Jenis</option>
                            <option value="pesanan_masuk" {{ $type === 'pesanan_masuk' ? 'selected' : '' }}>Pesanan Masuk</option>
                            <option value="pickup" {{ $type === 'pickup' ? 'selected' : '' }}>Pickup</option>
                            <option value="proses_laundry" {{ $type === 'proses_laundry' ? 'selected' : '' }}>Proses Laundry</option>
                            <option value="perubahan_status" {{ $type === 'perubahan_status' ? 'selected' : '' }}>Perubahan Status</option>
                            <option value="selesai" {{ $type === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="pembayaran" {{ $type === 'pembayaran' ? 'selected' : '' }}>Pembayaran</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>
                </form>

                {{-- Mark All Read --}}
                <form action="{{ route('employee.notifications.markAllRead') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" 
                            class="w-full px-4 py-2.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 transition duration-200 shadow-sm active:scale-95">
                        <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        </div>

        {{-- Notifications Cards List --}}
        <div class="space-y-4">
            @forelse($notifications as $notif)
                @php
                    $titleLower = strtolower($notif->title);
                    $config = [
                        'icon_class' => 'bg-slate-50 text-slate-500 border border-slate-100',
                        'badge_text' => 'Umum',
                        'badge_class' => 'bg-slate-100 text-slate-650',
                        'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 11.513 1.293l-.042.02v.328a.75.75 0 00.328.626l.07.042a.75.75 0 11-.784 1.285l-.07-.042a2.25 2.25 0 01-1.042-1.878v-.416a.75.75 0 01.986-.714zM12 9a.75.75 0 100-1.5.75.75 0 000 1.5zm9 3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                    ];

                    if (str_contains($titleLower, 'pesanan') || str_contains($titleLower, 'baru')) {
                        $config = [
                            'icon_class' => 'bg-blue-50 text-blue-600 border border-blue-100/50',
                            'badge_text' => 'Pesanan Masuk',
                            'badge_class' => 'bg-blue-50 text-blue-600',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>'
                        ];
                    } elseif (str_contains($titleLower, 'pickup') || str_contains($titleLower, 'jemput')) {
                        $config = [
                            'icon_class' => 'bg-emerald-50 text-emerald-600 border border-emerald-100/50',
                            'badge_text' => 'Pickup',
                            'badge_class' => 'bg-blue-50 text-blue-600',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.129-1.125V11.25M3 14.25h15v3m-15-3V4.875A1.125 1.125 0 014.125 3.75h8.25c.621 0 1.125.504 1.125 1.125V14.25m0-10.5h3.375a1.125 1.125 0 011.125 1.125V14.25m-17.25 4.5h15"/></svg>'
                        ];
                    } elseif (str_contains($titleLower, 'proses') || str_contains($titleLower, 'mencuci')) {
                        $config = [
                            'icon_class' => 'bg-purple-50 text-purple-600 border border-purple-100/50',
                            'badge_text' => 'Proses Laundry',
                            'badge_class' => 'bg-purple-50 text-purple-600',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-12 0a3 3 0 01-3-3V6.75a3 3 0 013-3h12a3 3 0 013 3v10.5a3 3 0 01-3 3m-12 0h12m-9-12.75h.008v.008H9V7.5zm3 0h.008v.008H12V7.5zm3 0h.008v.008H15V7.5zm-6 8.25a3 3 0 106 0 3 3 0 00-6 0z"/></svg>'
                        ];
                    } elseif (str_contains($titleLower, 'perubahan') || str_contains($titleLower, 'status') || str_contains($titleLower, 'ironing')) {
                        $config = [
                            'icon_class' => 'bg-orange-50 text-orange-600 border border-orange-100/50',
                            'badge_text' => 'Perubahan Status',
                            'badge_class' => 'bg-blue-50 text-blue-600',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12c0-1.232-.046-2.453-.138-3.662a4.006 4.006 0 00-3.7-3.7 48.656 48.656 0 00-7.324 0 4.006 4.006 0 00-3.7 3.7C4.547 9.547 4.5 10.768 4.5 12h15zm0 0c0 1.232-.046 2.453-.138 3.662a4.006 4.006 0 01-3.7 3.7 48.656 48.656 0 01-7.324 0 4.006 4.006 0 01-3.7-3.7C4.547 14.453 4.5 13.232 4.5 12h15z"/></svg>'
                        ];
                    } elseif (str_contains($titleLower, 'selesai') || str_contains($titleLower, 'finished')) {
                        $config = [
                            'icon_class' => 'bg-emerald-50 text-emerald-600 border border-emerald-100/50',
                            'badge_text' => 'Selesai',
                            'badge_class' => 'bg-slate-100 text-slate-500',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>'
                        ];
                    } elseif (str_contains($titleLower, 'bayar') || str_contains($titleLower, 'konfirmasi') || str_contains($titleLower, 'pembayaran')) {
                        $config = [
                            'icon_class' => 'bg-amber-50 text-amber-600 border border-amber-100/50',
                            'badge_text' => 'Pembayaran',
                            'badge_class' => 'bg-blue-50 text-blue-600',
                            'svg' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>'
                        ];
                    }
                @endphp
                
                {{-- Card Item --}}
                <div class="group p-5 border rounded-2xl transition-all duration-300 flex items-center justify-between gap-4 shadow-sm
                    @if(!$notif->is_read) bg-blue-50/20 border-blue-100/50 hover:bg-blue-50/30 @else bg-white border-slate-100 hover:shadow-md @endif">
                    
                    {{-- Left part: dot, icon & text content --}}
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        {{-- Unread dot --}}
                        <div class="w-3 flex-shrink-0 flex items-center justify-center">
                            @if(!$notif->is_read)
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            @endif
                        </div>

                        {{-- Icon --}}
                        <div class="w-11 h-11 rounded-full flex items-center justify-center flex-shrink-0 {{ $config['icon_class'] }}">
                            {!! $config['svg'] !!}
                        </div>

                        {{-- Title, Message, Badge --}}
                        <div class="flex-1 min-w-0 ml-3">
                            <h4 class="font-bold text-slate-800 text-sm leading-tight mb-1">
                                {{ $notif->title }}
                            </h4>
                            <p class="text-xs text-slate-500 font-medium leading-normal mb-2">{{ $notif->message }}</p>
                            <span class="inline-block text-[9px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider {{ $config['badge_class'] }}">
                                {{ $config['badge_text'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Right part: Time, Status & Actions --}}
                    <div class="flex items-center gap-6 flex-shrink-0">
                        <div class="text-right">
                            <p class="text-[10px] font-medium text-slate-400 mb-1.5">
                                @if($notif->created_at->isToday())
                                    {{ $notif->created_at->format('H:i') }}
                                @elseif($notif->created_at->isYesterday())
                                    Kemarin, {{ $notif->created_at->format('H:i') }}
                                @else
                                    {{ $notif->created_at->translatedFormat('d M Y, H:i') }}
                                @endif
                            </p>

                            <div class="flex items-center justify-end gap-1.5">
                                @if(!$notif->is_read)
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                    <span class="text-[10px] font-bold text-blue-600">Belum Dibaca</span>
                                @else
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    <span class="text-[10px] font-bold text-slate-400">Dibaca</span>
                                @endif
                            </div>
                        </div>

                        {{-- Ellipsis Dropdown Action --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" 
                                    class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-lg transition duration-150 active:scale-90">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                                </svg>
                            </button>
                            
                            <div x-show="open" 
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-1 w-32 bg-white border border-slate-100 rounded-xl shadow-lg py-1 z-20"
                                 style="display: none;">
                                @if(!$notif->is_read)
                                    <form action="{{ route('employee.notifications.read', $notif) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" 
                                                class="w-full text-left px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('employee.notifications.destroy', $notif) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="w-full text-left px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white px-6 py-16 text-center rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex flex-col items-center">
                        <div class="w-14 h-14 rounded-full bg-slate-50 flex items-center justify-center mb-3 text-lg">
                            🔔
                        </div>
                        <p class="text-slate-500 font-bold text-sm">Tidak ada notifikasi.</p>
                        <p class="text-slate-400 text-xs font-medium mt-1">Anda sudah melihat semua kabar terbaru.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Bottom Pagination & Per Page Selector --}}
        @if($notifications->total() > 0)
            <div class="mt-8 flex flex-col md:flex-row items-center justify-between gap-4 pt-5 border-t border-slate-100">
                <div class="text-xs font-bold text-slate-400 order-2 md:order-1">
                    Menampilkan {{ $notifications->firstItem() }} - {{ $notifications->lastItem() }} dari {{ $notifications->total() }} notifikasi
                </div>
                
                {{-- Custom Pagination --}}
                <div class="flex items-center gap-1.5 justify-center order-1 md:order-2">
                    @if($notifications->onFirstPage())
                        <span class="w-8 h-8 flex items-center justify-center border border-slate-100 rounded-lg text-slate-300 cursor-not-allowed text-xs font-bold">&lt;</span>
                    @else
                        <a href="{{ $notifications->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 text-xs font-bold transition">&lt;</a>
                    @endif

                    @foreach(range(1, $notifications->lastPage()) as $p)
                        @if($p == $notifications->currentPage())
                            <span class="w-8 h-8 flex items-center justify-center bg-blue-600 text-white rounded-lg text-xs font-bold shadow-sm shadow-blue-200">{{ $p }}</span>
                        @else
                            <a href="{{ $notifications->url($p) }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 hover:bg-slate-50 text-slate-655 rounded-lg text-xs font-bold transition">{{ $p }}</a>
                        @endif
                    @endforeach

                    @if($notifications->hasMorePages())
                        <a href="{{ $notifications->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center border border-slate-200 rounded-lg text-slate-650 hover:bg-slate-50 text-xs font-bold transition">&gt;</a>
                    @else
                        <span class="w-8 h-8 flex items-center justify-center border border-slate-100 rounded-lg text-slate-300 cursor-not-allowed text-xs font-bold">&gt;</span>
                    @endif
                </div>

                {{-- Per Page Dropdown selector --}}
                <div class="flex items-center gap-2 order-3">
                    <span class="text-xs font-medium text-slate-400">Tampilkan</span>
                    <div class="relative">
                        <select onchange="const url = new URL(window.location.href); url.searchParams.set('per_page', this.value); url.searchParams.set('page', 1); window.location.href = url.toString();"
                                class="appearance-none pl-3 pr-8 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500/10 focus:border-blue-500 transition cursor-pointer">
                            <option value="6" {{ $notifications->perPage() == 6 ? 'selected' : '' }}>6</option>
                            <option value="12" {{ $notifications->perPage() == 12 ? 'selected' : '' }}>12</option>
                            <option value="24" {{ $notifications->perPage() == 24 ? 'selected' : '' }}>24</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>
                    <span class="text-xs font-medium text-slate-400">per halaman</span>
                </div>
            </div>
        @endif

    </div>

</div>
@endsection
