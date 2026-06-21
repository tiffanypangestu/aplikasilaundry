@extends('layouts.employee')

@section('content')
@php
    $stageKeys = ['received', 'washing', 'ironing', 'finished'];
    $statusLogs = $order->laundryStatuses->keyBy('process_status');
    $currentStepIndex = array_search($order->status, $stageKeys);

    $mode = request('mode', 'update');
    $flow = request('flow', 'proses');

    // Determine back route based on flow
    $backRoute = ($flow === 'status') ? route('employee.orders.status') : route('employee.orders.index');
@endphp

<div class="px-2 pb-16">

    {{-- Header Top Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        {{-- Back button + Title --}}
        <div class="flex items-center">
            <a href="{{ $backRoute }}"
               class="mr-4 p-2.5 bg-white border border-slate-100 rounded-xl shadow-sm text-slate-400 hover:text-blue-600 hover:scale-105 transition duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                @if($mode === 'detail')
                    <h1 class="text-2xl font-black text-slate-800 leading-tight">Detail Pesanan</h1>
                    <p class="text-slate-400 text-sm mt-0.5">Lihat rincian detail pesanan pelanggan secara lengkap.</p>
                @else
                    <h1 class="text-2xl font-black text-slate-800 leading-tight">Update Status Laundry</h1>
                    <p class="text-slate-400 text-sm mt-0.5">Perbarui status proses laundry sesuai dengan tahap pengerjaan.</p>
                @endif
            </div>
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

    {{-- Two Columns Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- LEFT COLUMN: Informasi Pesanan & Tahapan Proses --}}
        <div class="lg:col-span-5 space-y-6">

            {{-- 1. Informasi Pesanan --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-5">Informasi Pesanan</h3>
                
                {{-- Order Header Box --}}
                <div class="flex items-center gap-3.5 pb-5 border-b border-slate-100 mb-5">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5.5 h-5.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-black text-slate-800 text-sm">#{{ $order->order_code }}</h4>
                        <span class="inline-block text-[9px] font-black text-blue-600 bg-blue-50 px-2 py-0.5 rounded mt-1.5 uppercase tracking-wider">
                            {{ $order->delivery_fee > 0 ? 'Antar-Jemput' : 'Diantar' }}
                        </span>
                    </div>
                </div>

                {{-- Details List --}}
                <div class="space-y-3.5 text-xs font-bold">
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Pelanggan</span>
                        <span class="text-slate-700 text-right flex-1">{{ $order->customer->user->name }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">No. Telepon</span>
                        <span class="text-slate-700 text-right flex-1">{{ $order->customer->user->phone ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Layanan</span>
                        <span class="text-slate-700 text-right flex-1">{{ $order->service->service_name }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Berat Cucian</span>
                        <span class="text-slate-700 text-right flex-1">{{ number_format($order->weight, 0) }} Kg</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Jumlah Item</span>
                        <span class="text-slate-700 text-right flex-1">{{ round($order->weight) }} Item</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Tanggal Order</span>
                        <span class="text-slate-700 text-right flex-1">{{ $order->created_at->format('d M Y - H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Alamat</span>
                        <span class="text-slate-600 text-right flex-1 leading-normal">{{ $order->address }}</span>
                    </div>
                </div>
            </div>

            {{-- 2. Tahapan Proses Vertical Timeline --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Tahapan Proses</h3>

                <div class="relative pl-6 space-y-6 mb-6">
                    {{-- Vertical line --}}
                    <div class="absolute left-3.5 top-2 bottom-2 w-0.5 bg-slate-100"></div>

                    @foreach($stageKeys as $idx => $key)
                        @php
                            $isReached = $statusLogs->has($key);
                            $isCurrent = $order->status === $key;
                            $log = $statusLogs->get($key);
                            
                            $stageTitles = [
                                'received' => 'Received (Diterima)',
                                'washing'  => 'Washing (Mencuci)',
                                'ironing'  => 'Ironing (Setrika)',
                                'finished' => 'Finished (Selesai)',
                            ];
                            
                            $stageDescs = [
                                'received' => 'Pesanan telah diterima',
                                'washing'  => 'Sedang dicuci',
                                'ironing'  => 'Sedang disetrika',
                                'finished' => 'Selesai',
                            ];
                        @endphp
                        
                        <div class="flex items-start relative gap-4">
                            
                            {{-- Circle Indicator --}}
                            <div class="w-7 h-7 rounded-full border-2 flex items-center justify-center flex-shrink-0 relative z-10
                                @if($isReached && !$isCurrent)
                                    border-emerald-200 bg-emerald-50 text-emerald-500
                                @elseif($isCurrent)
                                    @if($key === 'received') border-blue-500 bg-blue-50 text-blue-500
                                    @elseif($key === 'washing') border-blue-500 bg-blue-50 text-blue-500
                                    @elseif($key === 'ironing') border-purple-500 bg-purple-50 text-purple-600
                                    @elseif($key === 'finished') border-emerald-500 bg-emerald-50 text-emerald-500
                                    @endif
                                @else
                                    border-slate-200 bg-slate-50 text-slate-300
                                @endif">
                                
                                @if($isReached && !$isCurrent)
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

                            {{-- Text & Date --}}
                            <div class="flex-1 flex justify-between gap-4">
                                <div>
                                    <span class="block text-xs font-black text-slate-800 leading-none">{{ $stageTitles[$key] }}</span>
                                    <span class="block text-[10px] text-slate-400 font-bold mt-1.5 uppercase tracking-wide">
                                        @if($isReached)
                                            {{ $log->notes ?? $stageDescs[$key] }}
                                        @else
                                            Belum diproses
                                        @endif
                                    </span>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="text-[10px] font-black text-slate-400">
                                        @if($isReached)
                                            {{ $log->created_at->format('d M Y - H:i') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Alert Catatan Info Box --}}
                <div class="flex items-start gap-2.5 bg-blue-50/60 text-blue-700 px-4 py-3 rounded-2xl text-[11px] font-bold border border-blue-100/50 leading-relaxed">
                    <svg class="w-4 h-4 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span><strong>Catatan:</strong> Pastikan untuk memperbarui status sesuai dengan kondisi pengerjaan cucian agar pelanggan mendapatkan informasi yang akurat.</span>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="lg:col-span-7">

            @if($mode === 'detail')
                {{-- Detail Pembayaran & Rincian Biaya --}}
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-2 border-b border-slate-100 pb-4">
                        <svg class="w-4.5 h-4.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                        Detail Pembayaran & Rincian Biaya
                    </h3>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-400">{{ $order->service->service_name }} × {{ number_format($order->weight, 0) }} Kg</span>
                            <span class="text-slate-800">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-400">Biaya Antar-Jemput</span>
                            <span class="text-emerald-600 font-extrabold">
                                @if($order->delivery_fee > 0)
                                    Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                                @else
                                    Gratis
                                @endif
                            </span>
                        </div>
                        <div class="border-t border-slate-100 pt-4 flex justify-between items-center text-xs font-bold">
                            <span class="text-slate-800 uppercase tracking-wide">Total Tagihan</span>
                            <span class="text-xl font-black text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100 space-y-4">
                        @php
                            $payStatusMap = [
                                'unpaid'  => ['label' => 'Belum Dibayar', 'class' => 'bg-rose-100 text-rose-600'],
                                'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-600'],
                                'paid'    => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-600'],
                                'failed'  => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-600'],
                            ];
                            $ps = $payStatusMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-slate-100 text-slate-500'];
                        @endphp

                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-400">Status Pembayaran</span>
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $ps['class'] }}">
                                {{ $ps['label'] }}
                            </span>
                        </div>

                        @if($order->payment)
                            <div class="space-y-3.5 text-xs font-bold border-t border-slate-200/60 pt-4">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Metode Pembayaran</span>
                                    <span class="text-slate-800 capitalize">
                                        {{ str_replace('_', ' ', $order->payment->payment_method) }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Jumlah Dibayar</span>
                                    <span class="text-slate-800">
                                        Rp {{ number_format($order->payment->amount, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Diupload Pada</span>
                                    <span class="text-slate-800">
                                        {{ $order->payment->created_at->format('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                                @if($order->payment->proof_image)
                                    <div class="pt-4 border-t border-slate-200/60 mt-3">
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Bukti Transfer Pelanggan</p>
                                        <div class="mb-3 max-w-sm rounded-xl overflow-hidden border border-slate-200 bg-white p-2">
                                            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Transfer" class="w-full h-auto rounded-lg">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="text-center py-2 border-t border-slate-200/60 pt-4">
                                <p class="text-slate-400 text-xs font-bold italic">Belum ada data pembayaran.</p>
                            </div>
                        @endif
                    </div>

                    {{-- Form Actions Buttons for Detail --}}
                    <div class="flex justify-end gap-3 pt-2">
                        <a href="{{ $backRoute }}" 
                           class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 shadow-md shadow-blue-200 transition duration-150 active:scale-95">
                            Kembali
                        </a>
                    </div>
                </div>

            @else
                {{-- Perbarui Status Form --}}
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Perbarui Status</h3>
                    <p class="text-xs text-slate-400 font-bold mb-6">Pilih status saat ini dan tambahkan catatan jika diperlukan.</p>

                    <form action="{{ route('employee.orders.status.update', $order) }}" method="POST" class="space-y-6">
                        @csrf @method('PATCH')
                        <input type="hidden" name="from_detail" value="1">
                        <input type="hidden" name="flow" value="{{ $flow }}">
                        <input type="hidden" name="mode" value="{{ $mode }}">

                        {{-- Radio Options Group --}}
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Pilih Status*</p>
                            
                            <div class="space-y-3.5">
                                @foreach([
                                    'received' => ['title' => 'Received (Diterima)', 'desc' => 'Pesanan telah diterima dari pelanggan'],
                                    'washing'  => ['title' => 'Washing (Mencuci)', 'desc' => 'Proses pencucian sedang berlangsung'],
                                    'ironing'  => ['title' => 'Ironing (Setrika)', 'desc' => 'Proses penyetrikaan sedang berlangsung'],
                                    'finished' => ['title' => 'Finished (Selesai)', 'desc' => 'Laundry selesai dan siap diantar/diambil'],
                                ] as $key => $opt)
                                    @php
                                        $isSelected = $order->status === $key;
                                    @endphp
                                    <label class="relative flex items-center p-4 bg-white border rounded-2xl cursor-pointer hover:bg-slate-50/50 transition duration-150
                                        {{ $isSelected ? 'border-blue-600 bg-blue-50/20 shadow-sm shadow-blue-50' : 'border-slate-200' }}">
                                        
                                        <input type="radio" name="status" value="{{ $key }}" {{ $isSelected ? 'checked' : '' }} class="w-4.5 h-4.5 text-blue-600 border-slate-300 focus:ring-blue-500 mr-4">

                                        <div class="w-8.5 h-8.5 rounded-full flex items-center justify-center mr-3.5 flex-shrink-0
                                            @if($key === 'received') bg-emerald-50 text-emerald-500 border border-emerald-100
                                            @elseif($key === 'washing') bg-blue-50 text-blue-500 border border-blue-100
                                            @elseif($key === 'ironing') bg-purple-50 text-purple-600 border border-purple-100
                                            @elseif($key === 'finished') bg-emerald-50 text-emerald-500 border border-emerald-100
                                            @endif">
                                            @if($key === 'received')
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @elseif($key === 'washing')
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <rect x="4" y="3" width="16" height="18" rx="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <circle cx="12" cy="13" r="4" stroke="currentColor" stroke-width="2"/>
                                                    <circle cx="8" cy="6" r="1" fill="currentColor"/>
                                                    <line x1="12" y1="6" x2="16" y2="6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            @elseif($key === 'ironing')
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 18H5a2 2 0 01-2-2V9.5a2.5 2.5 0 012.5-2.5h7.32a3 3 0 012.63 1.56l2.18 3.82A2 2 0 0118.89 15H17M13 7V5.5A1.5 1.5 0 0011.5 4h-4"/>
                                                </svg>
                                            @elseif($key === 'finished')
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="flex-1">
                                            <span class="block text-xs font-black text-slate-800 leading-none">{{ $opt['title'] }}</span>
                                            <span class="block text-[10px] text-slate-400 font-bold mt-1.5 uppercase tracking-wide">{{ $opt['desc'] }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Textarea Catatan --}}
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Catatan Pegawai</label>
                            <textarea name="notes" 
                                      id="notesTextarea" 
                                      maxlength="200" 
                                      rows="3" 
                                      placeholder="Tulis catatan jika ada..." 
                                      class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150 placeholder:text-slate-300"></textarea>
                            <div class="flex justify-between items-center mt-1.5 px-1">
                                <span class="text-[9px] font-bold text-slate-400">Maksimal 200 karakter</span>
                                <span class="text-[9px] font-bold text-slate-400" id="charCounter">0/200</span>
                            </div>
                        </div>

                        {{-- Lampiran --}}
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Lampiran (Opsional)</label>
                            <div class="flex items-center gap-3">
                                <input type="file" name="attachment" id="attachmentInput" class="hidden" accept="image/*">
                                <button type="button" 
                                        onclick="document.getElementById('attachmentInput').click()" 
                                        class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 hover:border-slate-300 transition duration-150 active:scale-95 flex items-center gap-1.5 shadow-sm">
                                    Pilih File
                                </button>
                                <span class="text-xs font-bold text-slate-400 truncate" id="fileLabel">Tidak ada file dipilih</span>
                            </div>
                            <span class="block text-[9px] text-slate-400 font-bold mt-1.5 uppercase tracking-wide">Format: JPG, PNG, JPEG (Maks. 2MB)</span>
                        </div>

                        {{-- Terakhir Diperbarui Log Box --}}
                        @php
                            $latestStatus = $order->laundryStatuses()->latest()->first();
                        @endphp
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 flex justify-between items-center">
                            <div>
                                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Terakhir Diperbarui</p>
                                <p class="font-black text-slate-700 text-xs mt-1">
                                    {{ $latestStatus ? $latestStatus->created_at->format('d M Y - H:i') : $order->created_at->format('d M Y - H:i') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Oleh</p>
                                <p class="font-black text-slate-700 text-xs mt-1">
                                    {{ $latestStatus && $latestStatus->updatedByUser ? $latestStatus->updatedByUser->name : ($order->customer->user ? $order->customer->user->name : 'Sistem') }}
                                </p>
                            </div>
                        </div>

                        {{-- Form Actions Buttons --}}
                        <div class="flex justify-end gap-3 pt-2">
                            <a href="{{ $backRoute }}" 
                               class="px-6 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 hover:border-slate-300 transition duration-150 active:scale-95">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 shadow-md shadow-blue-200 transition duration-150 active:scale-95">
                                Simpan Status
                            </button>
                        </div>

                    </form>
                </div>
            @endif

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter
    const notesTextarea = document.getElementById('notesTextarea');
    const charCounter = document.getElementById('charCounter');
    notesTextarea?.addEventListener('input', function() {
        charCounter.innerText = `${notesTextarea.value.length}/200`;
    });

    // File input label update
    const attachmentInput = document.getElementById('attachmentInput');
    const fileLabel = document.getElementById('fileLabel');
    attachmentInput?.addEventListener('change', function() {
        if (attachmentInput.files && attachmentInput.files.length > 0) {
            fileLabel.innerText = attachmentInput.files[0].name;
        } else {
            fileLabel.innerText = 'Tidak ada file dipilih';
        }
    });
});
</script>
@endsection
