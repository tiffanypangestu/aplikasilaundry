@extends('layouts.employee')

@section('content')
@php
    $stageKeys = ['received', 'washing', 'ironing', 'finished', 'delivered'];
    $statusLogs = $order->laundryStatuses->keyBy('process_status');
    
    $currentStatusKey = $order->status;
    if (in_array($currentStatusKey, ['completed', 'ready_for_payment'])) {
        $currentStatusKey = 'finished';
    }
    $currentStepIndex = array_search($currentStatusKey, $stageKeys);

    $mode = request('mode', 'update');
    $flow = request('flow', 'proses');

    // Determine back route based on flow
    $backRoute = ($flow === 'status') ? route('employee.orders.status') : route('employee.orders.index');

    // Handover data
    $hvMasuk  = $order->handoverVerifications->where('type', 'masuk')->last();
    $hvKeluar = $order->handoverVerifications->where('type', 'keluar')->last();
    $expectedPieces = $order->total_pieces ?? $order->items->sum('quantity');
@endphp

<div class="px-2 pb-16">

    {{-- Flash Alerts --}}
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-5 py-4 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif
    @if(session('warning'))
    <div class="mb-6 bg-amber-50 border border-amber-300 text-amber-800 rounded-2xl px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <p class="font-bold text-sm">{{ session('warning') }}</p>
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl px-5 py-4 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <p class="font-bold text-sm">{{ session('error') }}</p>
    </div>
    @endif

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
                    <h1 class="text-2xl font-black text-slate-800 leading-tight">Perbarui Status</h1>
                    <p class="text-slate-400 text-sm mt-0.5">Pesanan #{{ $order->order_code }}</p>
                @endif
            </div>
        </div>

        {{-- Right-side action buttons (only shown in update mode) --}}
        @if($mode !== 'detail')
        <div class="flex items-center gap-2 flex-shrink-0">
            @if(!in_array($order->status, ['delivered', 'cancelled']))
            <a href="{{ route('employee.orders.show', ['order' => $order->id, 'mode' => 'update']) }}"
               class="flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 shadow-md shadow-blue-200 transition active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Update Status
            </a>
            @endif
            
            {{-- Riwayat Status --}}
            <a href="{{ route('employee.orders.status-history', $order) }}"
               class="flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 shadow-sm transition active:scale-95">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Riwayat Status
            </a>
        </div>
        @endif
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
                            {{ $order->delivery_fee > 0 ? 'Antar-Jemput' : 'Diambil Sendiri' }}
                        </span>
                    </div>
                </div>

                {{-- Details List --}}
                <div class="space-y-3.5 text-xs font-bold">
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-28 flex-shrink-0">Tipe Bayar</span>
                        <span class="inline-block text-[9px] font-black {{ $order->isPrepaid() ? 'text-purple-600 bg-purple-50' : 'text-amber-600 bg-amber-50' }} px-2 py-0.5 rounded uppercase tracking-wider text-right">{{ $order->payment_type }}</span>
                    </div>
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
                        <span class="text-slate-400 w-28 flex-shrink-0">Total Pieces</span>
                        <span class="font-black text-blue-600 text-right flex-1">{{ $order->total_pieces ?? 0 }} pcs</span>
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

            {{-- 1b. Daftar Pakaian (Checklist Serah Terima) --}}
            @if($order->items && $order->items->count() > 0)
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Daftar Pakaian</h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-1">Checklist serah terima saat menerima cucian</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Pieces</p>
                        <p class="text-2xl font-black text-blue-600 leading-none mt-0.5">{{ $order->total_pieces ?? $order->items->sum('quantity') }}</p>
                    </div>
                </div>

                {{-- Checklist Header --}}
                <div class="flex items-center gap-3 px-3 py-2 bg-slate-50 rounded-xl mb-2">
                    <div class="w-6 flex-shrink-0"></div>
                    <div class="flex-1 text-[9px] font-black text-slate-400 uppercase tracking-widest">Jenis Pakaian</div>
                    <div class="w-16 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Jumlah</div>
                    <div class="w-12 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Cek</div>
                </div>

                {{-- Checklist Items --}}
                <div class="space-y-1.5" id="itemChecklist">
                    @foreach($order->items as $idx => $item)
                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl border border-slate-100 hover:bg-slate-50/60 transition-all duration-150 item-check-row"
                         data-idx="{{ $idx }}">
                        {{-- Row number --}}
                        <div class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 text-[9px] font-black flex items-center justify-center flex-shrink-0 row-num">
                            {{ $loop->iteration }}
                        </div>
                        {{-- Item name --}}
                        <div class="flex-1 text-xs font-bold text-slate-700 item-name">{{ $item->item_name }}</div>
                        {{-- Quantity badge --}}
                        <div class="w-16 text-center">
                            <span class="inline-block bg-blue-50 text-blue-600 font-black text-xs px-2.5 py-1 rounded-lg">{{ $item->quantity }} pcs</span>
                        </div>
                        {{-- Checkbox --}}
                        <div class="w-12 flex justify-center">
                            <label class="relative cursor-pointer select-none" title="Tandai sudah dicek">
                                <input type="checkbox" class="sr-only item-checkbox" onchange="toggleItemCheck(this, {{ $idx }})">
                                <div class="w-6 h-6 rounded-lg border-2 border-slate-200 bg-white flex items-center justify-center transition-all duration-200 check-box-ui hover:border-blue-400">
                                    <svg class="w-3.5 h-3.5 text-white check-icon hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Summary Bar --}}
                <div class="mt-4 flex items-center justify-between bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-400" id="checkProgressDot"></div>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest" id="checkProgressText">0 / {{ $order->items->count() }} item dicek</span>
                    </div>
                    <button type="button" onclick="checkAllItems()" id="checkAllBtn"
                            class="text-[10px] font-black text-blue-600 hover:text-blue-700 uppercase tracking-widest transition">
                        Centang Semua
                    </button>
                </div>

                @if($order->note)
                <div class="mt-4 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">
                    <p class="text-[9px] font-black text-amber-600 uppercase tracking-widest mb-1">📝 Catatan Customer</p>
                    <p class="text-xs font-bold text-amber-700 leading-relaxed italic">"{{ $order->note }}"</p>
                </div>
                @endif
            </div>
            @endif

            {{-- 2. Tahapan Proses Vertical Timeline --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Tahapan Proses</h3>

                <div class="relative pl-6 space-y-6 mb-6">
                    {{-- Vertical line --}}
                    <div class="absolute left-3.5 top-2 bottom-2 w-0.5 bg-slate-100"></div>

                    @foreach($stageKeys as $idx => $key)
                        @php
                            $isReached = $statusLogs->has($key) || 
                                         ($key === 'finished' && ($statusLogs->has('completed') || $statusLogs->has('ready_for_payment')));
                            $isCurrent = $currentStatusKey === $key;
                            $log = $statusLogs->get($key) ?? ($key === 'finished' ? ($statusLogs->get('completed') ?? $statusLogs->get('ready_for_payment')) : null);
                            
                            $stageTitles = [
                                'received' => 'Received (Diterima)',
                                'washing'  => 'Washing (Mencuci)',
                                'ironing'  => 'Ironing (Setrika)',
                                'finished' => 'Finished (Selesai)',
                                'delivered' => 'Delivered (Terkirim/Diambil)',
                            ];
                            
                            $stageDescs = [
                                'received' => 'Pesanan telah diterima',
                                'washing'  => 'Sedang dicuci',
                                'ironing'  => 'Sedang disetrika',
                                'finished' => 'Selesai diproses',
                                'delivered' => 'Pakaian telah diserahkan',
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
                                    @elseif($key === 'delivered')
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

                        @if($order->isPrepaid() && $order->payment_status !== 'paid')
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-4 flex items-start gap-2.5">
                            <span class="text-lg">⚠</span>
                            <div>
                                <p class="font-black text-xs">Pesanan Prepaid Belum Dilunasi</p>
                                <p class="text-[10px] font-bold mt-1 leading-relaxed text-rose-600">Pembayaran harus diverifikasi (Lunas) oleh Admin terlebih dahulu sebelum cucian dapat dicuci atau diproses lanjut.</p>
                            </div>
                        </div>
                        @endif

                        {{-- Radio Options Group --}}
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Pilih Status*</p>
                            
                            <div class="space-y-3.5">
                                @foreach([
                                    'received' => ['title' => 'Received (Diterima)', 'desc' => 'Pesanan telah diterima dari pelanggan'],
                                    'washing'  => ['title' => 'Washing (Mencuci)', 'desc' => 'Proses pencucian sedang berlangsung'],
                                    'ironing'  => ['title' => 'Ironing (Setrika)', 'desc' => 'Proses penyetrikaan sedang berlangsung'],
                                    'finished' => ['title' => 'Finished (Selesai)', 'desc' => 'Laundry selesai dan siap diantar/diambil'],
                                    'delivered' => ['title' => 'Delivered (Terkirim/Diambil)', 'desc' => 'Pakaian telah diserahkan ke pelanggan'],
                                ] as $key => $opt)
                                    @php
                                        $isSelected = $order->status === $key;
                                        $isDisabled = (!$order->canProceedToStatus($key) || ($key === 'delivered' && !in_array($order->status, ['completed', 'ready_for_payment', 'finished']))) && !$isSelected;
                                    @endphp
                                    <label class="relative flex items-center p-4 bg-white border rounded-2xl transition duration-150
                                        {{ $isDisabled ? 'opacity-50 border-slate-100 bg-slate-50 cursor-not-allowed' : ($isSelected ? 'border-blue-600 bg-blue-50/20 shadow-sm shadow-blue-50 cursor-pointer' : 'border-slate-200 cursor-pointer hover:bg-slate-50/50') }}">
                                        
                                        <input type="radio" name="status" value="{{ $key }}" {{ $isSelected ? 'checked' : '' }} {{ $isDisabled ? 'disabled' : '' }} class="w-4.5 h-4.5 text-blue-600 border-slate-300 focus:ring-blue-500 mr-4">

                                        <div class="w-8.5 h-8.5 rounded-full flex items-center justify-center mr-3.5 flex-shrink-0
                                            @if($key === 'received') bg-emerald-50 text-emerald-500 border border-emerald-100
                                            @elseif($key === 'washing') bg-blue-50 text-blue-500 border border-blue-100
                                            @elseif($key === 'ironing') bg-purple-50 text-purple-600 border border-purple-100
                                            @elseif($key === 'finished') bg-emerald-50 text-emerald-500 border border-emerald-100
                                            @elseif($key === 'delivered') bg-green-50 text-green-600 border border-green-100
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
                                            @elseif($key === 'delivered')
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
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

            {{-- ══════════════════════════════════════
                 PANEL VERIFIKASI SERAH TERIMA
            ══════════════════════════════════════ --}}
            @if($expectedPieces > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mt-6">

                {{-- Header Panel --}}
                <div class="px-6 pt-6 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-800">Verifikasi Serah Terima</h3>
                            <p class="text-[10px] font-bold text-slate-400 mt-0.5">Catat jumlah pakaian masuk & keluar untuk keamanan laundry</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-5">

                    {{-- Ringkasan Pieces: Masuk vs Keluar --}}
                    <div class="grid grid-cols-3 gap-3">
                        {{-- Expected --}}
                        <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 text-center">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Dari Order</p>
                            <p class="text-2xl font-black text-slate-700">{{ $expectedPieces }}</p>
                            <p class="text-[9px] font-bold text-slate-400">pcs</p>
                        </div>
                        {{-- Masuk --}}
                        <div class="rounded-2xl p-4 border text-center {{ $hvMasuk ? ($hvMasuk->is_match ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200') : 'bg-slate-50 border-slate-100' }}">
                            <p class="text-[9px] font-black {{ $hvMasuk ? ($hvMasuk->is_match ? 'text-emerald-500' : 'text-amber-600') : 'text-slate-400' }} uppercase tracking-widest mb-1">Masuk</p>
                            <p class="text-2xl font-black {{ $hvMasuk ? ($hvMasuk->is_match ? 'text-emerald-600' : 'text-amber-600') : 'text-slate-300' }}">
                                {{ $hvMasuk ? $hvMasuk->actual_pieces : '—' }}
                            </p>
                            <p class="text-[9px] font-bold {{ $hvMasuk ? 'text-slate-400' : 'text-slate-300' }}">pcs</p>
                        </div>
                        {{-- Keluar --}}
                        <div class="rounded-2xl p-4 border text-center {{ $hvKeluar ? ($hvKeluar->is_match ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200') : 'bg-slate-50 border-slate-100' }}">
                            <p class="text-[9px] font-black {{ $hvKeluar ? ($hvKeluar->is_match ? 'text-emerald-500' : 'text-rose-500') : 'text-slate-400' }} uppercase tracking-widest mb-1">Keluar</p>
                            <p class="text-2xl font-black {{ $hvKeluar ? ($hvKeluar->is_match ? 'text-emerald-600' : 'text-rose-600') : 'text-slate-300' }}">
                                {{ $hvKeluar ? $hvKeluar->actual_pieces : '—' }}
                            </p>
                            <p class="text-[9px] font-bold {{ $hvKeluar ? 'text-slate-400' : 'text-slate-300' }}">pcs</p>
                        </div>
                    </div>

                    {{-- Warning selisih --}}
                    @if($hvMasuk && !$hvMasuk->is_match)
                    <div class="flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-2xl px-4 py-3.5">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <div>
                            <p class="font-black text-xs text-amber-800">⚠ Selisih Pakaian Masuk</p>
                            <p class="text-[10px] font-bold text-amber-700 mt-1 leading-relaxed">
                                Expected <span class="font-black">{{ $hvMasuk->expected_pieces }} pcs</span>, diterima <span class="font-black">{{ $hvMasuk->actual_pieces }} pcs</span>
                                — selisih <span class="font-black">{{ $hvMasuk->actual_pieces - $hvMasuk->expected_pieces > 0 ? '+' : '' }}{{ $hvMasuk->actual_pieces - $hvMasuk->expected_pieces }} pcs</span>.
                            </p>
                            @if($hvMasuk->notes)<p class="text-[10px] italic text-amber-600 mt-1">"{{ $hvMasuk->notes }}"</p>@endif
                        </div>
                    </div>
                    @endif

                    @if($hvKeluar && !$hvKeluar->is_match)
                    <div class="flex items-start gap-3 bg-rose-50 border border-rose-200 rounded-2xl px-4 py-3.5">
                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        </svg>
                        <div>
                            <p class="font-black text-xs text-rose-800">🚨 Selisih Pakaian Keluar</p>
                            <p class="text-[10px] font-bold text-rose-700 mt-1 leading-relaxed">
                                Expected <span class="font-black">{{ $hvKeluar->expected_pieces }} pcs</span>, dikembalikan <span class="font-black">{{ $hvKeluar->actual_pieces }} pcs</span>
                                — selisih <span class="font-black">{{ $hvKeluar->actual_pieces - $hvKeluar->expected_pieces > 0 ? '+' : '' }}{{ $hvKeluar->actual_pieces - $hvKeluar->expected_pieces }} pcs</span>.
                            </p>
                            @if($hvKeluar->notes)<p class="text-[10px] italic text-rose-600 mt-1">"{{ $hvKeluar->notes }}"</p>@endif
                        </div>
                    </div>
                    @endif

                    {{-- Form Input Verifikasi --}}
                    <form action="{{ route('employee.orders.handover.store', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="mode" value="{{ $mode }}">
                        <input type="hidden" name="flow" value="{{ $flow }}">

                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Catat Verifikasi Baru</p>

                        {{-- Tipe: Masuk / Keluar --}}
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2.5 p-3.5 border-2 rounded-xl cursor-pointer transition-all
                                {{ old('type') === 'masuk' ? 'border-indigo-500 bg-indigo-50/50' : 'border-slate-200 hover:border-indigo-300' }}" id="labelMasuk">
                                <input type="radio" name="type" value="masuk" class="sr-only" onchange="setTypeStyle()" {{ old('type', '') === '' || old('type') === 'masuk' ? '' : '' }}>
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black text-slate-800">Serah Terima Masuk</span>
                                    <span class="block text-[9px] font-bold text-slate-400">Diterima dari customer</span>
                                </div>
                            </label>
                            <label class="flex items-center gap-2.5 p-3.5 border-2 rounded-xl cursor-pointer transition-all
                                {{ old('type') === 'keluar' ? 'border-rose-400 bg-rose-50/50' : 'border-slate-200 hover:border-rose-300' }}" id="labelKeluar">
                                <input type="radio" name="type" value="keluar" class="sr-only" onchange="setTypeStyle()" >
                                <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-xs font-black text-slate-800">Serah Terima Keluar</span>
                                    <span class="block text-[9px] font-bold text-slate-400">Dikembalikan ke customer</span>
                                </div>
                            </label>
                        </div>

                        {{-- Jumlah Pieces Aktual --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">
                                Jumlah Pieces Aktual <span class="text-slate-300">/ Expected: {{ $expectedPieces }} pcs</span>
                            </label>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50 w-36">
                                    <button type="button" onclick="adjustPieces(-1)" class="w-10 h-11 flex items-center justify-center font-black text-slate-500 hover:bg-slate-100 transition select-none">−</button>
                                    <input type="number" name="actual_pieces" id="actualPieces"
                                           value="{{ old('actual_pieces', $expectedPieces) }}"
                                           min="0" max="9999"
                                           class="w-16 h-11 border-0 bg-transparent text-center font-black text-slate-800 focus:ring-0 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none text-sm"
                                           oninput="updateMatchPreview()">
                                    <button type="button" onclick="adjustPieces(1)" class="w-10 h-11 flex items-center justify-center font-black text-slate-500 hover:bg-slate-100 transition select-none">+</button>
                                </div>
                                {{-- Live match indicator --}}
                                <div id="matchPreview" class="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-black"></div>
                            </div>
                        </div>

                        {{-- Catatan (jika ada selisih) --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Jelaskan jika ada selisih..."
                                      class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition resize-none">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-3 bg-indigo-600 text-white rounded-xl text-xs font-black hover:bg-indigo-700 shadow-md shadow-indigo-200 transition active:scale-95">
                            Simpan Verifikasi
                        </button>
                    </form>

                    {{-- Riwayat Log Verifikasi --}}
                    @if($order->handoverVerifications->count() > 0)
                    <div class="border-t border-slate-100 pt-5">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Riwayat Verifikasi</p>
                        <div class="space-y-2">
                            @foreach($order->handoverVerifications->sortByDesc('created_at') as $hv)
                            <div class="flex items-start gap-3 px-4 py-3 rounded-xl border {{ $hv->is_match ? 'bg-emerald-50/50 border-emerald-100' : 'bg-amber-50/50 border-amber-200' }}">
                                <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 {{ $hv->is_match ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                    @if($hv->is_match)
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-black uppercase tracking-wider {{ $hv->type === 'masuk' ? 'text-indigo-600' : 'text-rose-500' }}">
                                            {{ $hv->type === 'masuk' ? '↓ Masuk' : '↑ Keluar' }}
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-400">{{ $hv->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                    <p class="text-xs font-bold text-slate-700 mt-0.5">
                                        {{ $hv->actual_pieces }} pcs
                                        <span class="font-medium text-slate-400">/ expected {{ $hv->expected_pieces }} pcs</span>
                                        @if(!$hv->is_match)
                                            <span class="text-amber-600 font-black">({{ $hv->actual_pieces - $hv->expected_pieces > 0 ? '+' : '' }}{{ $hv->actual_pieces - $hv->expected_pieces }})</span>
                                        @endif
                                    </p>
                                    @if($hv->notes)
                                        <p class="text-[10px] italic text-slate-400 mt-0.5">"{{ $hv->notes }}"</p>
                                    @endif
                                    @if($hv->verifiedBy)
                                        <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mt-1">oleh {{ $hv->verifiedBy->name }}</p>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>{{-- /p-6 --}}
            </div>
            @endif

        </div>{{-- /kolom kanan --}}

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ── Character counter ──
    const notesTextarea = document.getElementById('notesTextarea');
    const charCounter = document.getElementById('charCounter');
    notesTextarea?.addEventListener('input', function() {
        charCounter.innerText = `${notesTextarea.value.length}/200`;
    });

    // ── File input label update ──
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

// ── Checklist Pakaian ──
const totalItems = document.querySelectorAll('.item-checkbox').length;
let checkedItems = 0;

function updateProgress() {
    const progressText = document.getElementById('checkProgressText');
    const progressDot  = document.getElementById('checkProgressDot');
    const checkAllBtn  = document.getElementById('checkAllBtn');
    if (!progressText) return;

    progressText.textContent = `${checkedItems} / ${totalItems} item dicek`;

    if (checkedItems === totalItems && totalItems > 0) {
        progressDot.classList.remove('bg-emerald-400');
        progressDot.classList.add('bg-emerald-500');
        progressText.classList.add('text-emerald-600');
        progressText.classList.remove('text-slate-500');
        if (checkAllBtn) checkAllBtn.textContent = 'Reset';
    } else {
        progressDot.classList.add('bg-emerald-400');
        progressDot.classList.remove('bg-emerald-500');
        progressText.classList.remove('text-emerald-600');
        progressText.classList.add('text-slate-500');
        if (checkAllBtn) checkAllBtn.textContent = 'Centang Semua';
    }
}

function toggleItemCheck(checkbox, idx) {
    const row    = checkbox.closest('.item-check-row');
    const boxUI  = checkbox.closest('label').querySelector('.check-box-ui');
    const icon   = checkbox.closest('label').querySelector('.check-icon');
    const name   = row.querySelector('.item-name');
    const numBadge = row.querySelector('.row-num');

    if (checkbox.checked) {
        checkedItems++;
        // Style: checked state
        row.classList.add('bg-emerald-50/60', 'border-emerald-200');
        row.classList.remove('border-slate-100');
        boxUI.classList.add('bg-emerald-500', 'border-emerald-500');
        boxUI.classList.remove('border-slate-200');
        icon.classList.remove('hidden');
        name.classList.add('line-through', 'text-slate-400');
        name.classList.remove('text-slate-700');
        numBadge.classList.add('bg-emerald-100', 'text-emerald-600');
        numBadge.classList.remove('bg-slate-100', 'text-slate-500');
    } else {
        checkedItems--;
        // Style: unchecked state
        row.classList.remove('bg-emerald-50/60', 'border-emerald-200');
        row.classList.add('border-slate-100');
        boxUI.classList.remove('bg-emerald-500', 'border-emerald-500');
        boxUI.classList.add('border-slate-200');
        icon.classList.add('hidden');
        name.classList.remove('line-through', 'text-slate-400');
        name.classList.add('text-slate-700');
        numBadge.classList.remove('bg-emerald-100', 'text-emerald-600');
        numBadge.classList.add('bg-slate-100', 'text-slate-500');
    }
    updateProgress();
}

function checkAllItems() {
    const allChecked = checkedItems === totalItems;
    document.querySelectorAll('.item-checkbox').forEach(function(cb, i) {
        if (allChecked) {
            cb.checked = false;
        } else {
            cb.checked = true;
        }
        toggleItemCheck(cb, i);
    });
    // After toggling all, recount
    checkedItems = allChecked ? 0 : totalItems;
    updateProgress();
}

updateProgress();

// ── Verifikasi Serah Terima ──
const expectedPcs = parseInt('{{ $expectedPieces }}') || 0;

function adjustPieces(delta) {
    const input = document.getElementById('actualPieces');
    if (!input) return;
    const val = parseInt(input.value) || 0;
    const newVal = Math.max(0, val + delta);
    input.value = newVal;
    updateMatchPreview();
}

function updateMatchPreview() {
    const input   = document.getElementById('actualPieces');
    const preview = document.getElementById('matchPreview');
    if (!input || !preview) return;

    const actual = parseInt(input.value) || 0;
    const diff   = actual - expectedPcs;

    if (actual === expectedPcs) {
        preview.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-black bg-emerald-50 text-emerald-600 border border-emerald-200';
        preview.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg> Sesuai`;
    } else {
        const sign = diff > 0 ? '+' : '';
        preview.className = 'flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-black bg-amber-50 text-amber-700 border border-amber-200';
        preview.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"/></svg> Selisih ${sign}${diff}`;
    }
}

function setTypeStyle() {
    const masukRadio  = document.querySelector('input[name="type"][value="masuk"]');
    const keluarRadio = document.querySelector('input[name="type"][value="keluar"]');
    const labelMasuk  = document.getElementById('labelMasuk');
    const labelKeluar = document.getElementById('labelKeluar');

    if (!masukRadio || !keluarRadio) return;

    if (masukRadio.checked) {
        labelMasuk.classList.add('border-indigo-500', 'bg-indigo-50');
        labelMasuk.classList.remove('border-slate-200');
        labelKeluar.classList.remove('border-rose-400', 'bg-rose-50');
        labelKeluar.classList.add('border-slate-200');
    } else {
        labelKeluar.classList.add('border-rose-400', 'bg-rose-50');
        labelKeluar.classList.remove('border-slate-200');
        labelMasuk.classList.remove('border-indigo-500', 'bg-indigo-50');
        labelMasuk.classList.add('border-slate-200');
    }
}

// Init preview on load
updateMatchPreview();
</script>
@endsection
