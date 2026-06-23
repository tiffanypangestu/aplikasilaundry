@extends('layouts.customer')

@section('content')
@php
    // Kumpulkan status yang SUDAH tercatat di laundry_statuses (eager loaded, oldest order)
    $allLogs = $order->laundryStatuses;
    $logStatuses = $allLogs->pluck('process_status')->toArray();

    // Map each of the 5 visual stages to their actual log/status detection:
    // 1. Pesanan Diterima: achieved if we have any of: pending, waiting_payment, waiting_verification, paid, received (or any later stage)
    $hasReceived = !empty(array_intersect(['pending', 'waiting_payment', 'waiting_verification', 'paid', 'received', 'washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'delivered'], $logStatuses));
    $receivedLog = $allLogs->firstWhere('process_status', 'received') 
        ?? $allLogs->firstWhere('process_status', 'paid') 
        ?? $allLogs->firstWhere('process_status', 'waiting_verification')
        ?? $allLogs->firstWhere('process_status', 'waiting_payment')
        ?? $allLogs->firstWhere('process_status', 'pending');

    // 2. Sedang Dicuci: achieved if washing, ironing, finished, ready_for_payment, completed, delivered
    $hasWashing = !empty(array_intersect(['washing', 'ironing', 'finished', 'ready_for_payment', 'completed', 'delivered'], $logStatuses));
    $washingLog = $allLogs->firstWhere('process_status', 'washing');

    // 3. Sedang Disetrika: achieved if ironing, finished, ready_for_payment, completed, delivered
    $hasIroning = !empty(array_intersect(['ironing', 'finished', 'ready_for_payment', 'completed', 'delivered'], $logStatuses));
    $ironingLog = $allLogs->firstWhere('process_status', 'ironing');

    // 4. Selesai: achieved if finished, ready_for_payment, completed, delivered
    $hasFinished = !empty(array_intersect(['finished', 'ready_for_payment', 'completed', 'delivered'], $logStatuses));
    $finishedLog = $allLogs->firstWhere('process_status', 'completed') 
        ?? $allLogs->firstWhere('process_status', 'ready_for_payment') 
        ?? $allLogs->firstWhere('process_status', 'finished');

    // 5. Diantar: achieved if delivered
    $hasDelivered = in_array('delivered', $logStatuses);
    $deliveredLog = $allLogs->firstWhere('process_status', 'delivered');

    $stages = [
        'received' => [
            'step'        => 1,
            'label'       => 'Pesanan Diterima',
            'desc'        => 'Pakaian telah diterima oleh petugas laundry.',
            'icon'        => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
            'color'       => 'blue',
            'is_achieved' => $hasReceived,
            'log'         => $receivedLog,
        ],
        'washing' => [
            'step'        => 2,
            'label'       => 'Sedang Dicuci',
            'desc'        => 'Pakaian sedang dalam proses pencucian.',
            'icon'        => 'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12',
            'color'       => 'amber',
            'is_achieved' => $hasWashing,
            'log'         => $washingLog,
        ],
        'ironing' => [
            'step'        => 3,
            'label'       => 'Sedang Disetrika',
            'desc'        => 'Pakaian bersih sedang disetrika dengan rapi.',
            'icon'        => 'M19 18H5a2 2 0 01-2-2V9.5a2.5 2.5 0 012.5-2.5h7.32a3 3 0 012.63 1.56l2.18 3.82A2 2 0 0118.89 15H17M13 7V5.5A1.5 1.5 0 0011.5 4h-4',
            'color'       => 'orange',
            'is_achieved' => $hasIroning,
            'log'         => $ironingLog,
        ],
        'finished' => [
            'step'        => 4,
            'label'       => 'Selesai',
            'desc'        => 'Pakaian siap diambil atau diantar.',
            'icon'        => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'color'       => 'emerald',
            'is_achieved' => $hasFinished,
            'log'         => $finishedLog,
        ],
        'delivered' => [
            'step'        => 5,
            'label'       => 'Diantar',
            'desc'        => 'Pakaian telah diserahkan ke pelanggan.',
            'icon'        => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4',
            'color'       => 'green',
            'is_achieved' => $hasDelivered,
            'log'         => $deliveredLog,
        ],
    ];

    // Cari tahap terakhir yang sudah dicapai
    $latestAchievedStep = 0;
    foreach ($stages as $key => $info) {
        if ($info['is_achieved']) {
            $latestAchievedStep = $info['step'];
        }
    }

    // Hitung estimasi selesai: pickup_date + estimated_days layanan
    $estimasiSelesai = null;
    if ($order->pickup_date && $order->service?->estimated_days) {
        $estimasiSelesai = \Carbon\Carbon::parse($order->pickup_date)
            ->addDays($order->service->estimated_days);
    }

    // Warna progress bar (% dari 5 tahap)
    $progressPercent = $latestAchievedStep > 0
        ? min(100, round(($latestAchievedStep / 5) * 100))
        : 0;

    $metodePembayaran = strtoupper($order->payment_type);
    if ($order->payment) {
        $metodePembayaran .= ' (' . strtoupper(str_replace('_', ' ', $order->payment->payment_method)) . ')';
    }

    $payStatusMap = [
        'unpaid'  => ['label' => 'Belum Dibayar', 'class' => 'bg-rose-100 text-rose-700 border border-rose-200'],
        'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-700 border border-amber-200'],
        'paid'    => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700 border border-emerald-200'],
        'failed'  => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-700 border border-red-200'],
    ];
    $ps = $payStatusMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-slate-100 text-slate-700'];

    $statusMap = [
        'pending'              => ['label' => 'Pending (Antrean)',     'class' => 'bg-slate-100 text-slate-700 border border-slate-200'],
        'waiting_payment'      => ['label' => 'Menunggu Pembayaran',   'class' => 'bg-rose-100 text-rose-700 border border-rose-200'],
        'waiting_verification' => ['label' => 'Menunggu Verifikasi',   'class' => 'bg-amber-100 text-amber-700 border border-amber-200'],
        'paid'                 => ['label' => 'Pembayaran Lunas',      'class' => 'bg-blue-100 text-blue-700 border border-blue-200'],
        'received'             => ['label' => 'Diterima Laundry',      'class' => 'bg-indigo-100 text-indigo-700 border border-indigo-200'],
        'washing'              => ['label' => 'Sedang Dicuci',         'class' => 'bg-sky-100 text-sky-700 border border-sky-200'],
        'ironing'              => ['label' => 'Sedang Disetrika',      'class' => 'bg-orange-100 text-orange-700 border border-orange-200'],
        'finished'             => ['label' => 'Selesai Laundry',       'class' => 'bg-teal-100 text-teal-700 border border-teal-200'],
        'ready_for_payment'    => ['label' => 'Siap Dibayar',          'class' => 'bg-purple-100 text-purple-700 border border-purple-200'],
        'completed'            => ['label' => 'Transaksi Selesai',     'class' => 'bg-emerald-100 text-emerald-700 border border-emerald-200'],
        'delivered'            => ['label' => 'Terkirim / Diambil',    'class' => 'bg-green-100 text-green-700 border border-green-200'],
        'cancelled'            => ['label' => 'Dibatalkan',            'class' => 'bg-rose-100 text-rose-700 border border-rose-200'],
    ];
    $statusInfo = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-700'];
@endphp

<div class="px-4 pb-24">

    {{-- Header --}}
    <div class="flex items-center mb-10">
        <a href="{{ route('customer.orders.show', $order) }}"
           class="mr-4 p-2.5 bg-white rounded-xl shadow-sm text-slate-400 hover:text-blue-600 transition border border-slate-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Status Laundry</h1>
            <p class="text-slate-500 font-medium italic">
                Pantau proses pesanan
                <span class="text-blue-600 font-black">#{{ $order->order_code }}</span>
            </p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════
         PROGRESS BAR HORIZONTAL (4 Tahap)
    ══════════════════════════════════════════ --}}
    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm mb-8 overflow-x-auto">
        <div class="relative min-w-[360px]">

            {{-- Track background --}}
            <div class="absolute top-5 left-[10%] right-[10%] h-1 bg-slate-100 rounded-full"></div>

            {{-- Track progress (aktif) --}}
            <div class="absolute top-5 left-[10%] h-1 bg-blue-600 rounded-full transition-all duration-700"
                 style="width: {{ $latestAchievedStep > 1 ? (($latestAchievedStep - 1) / 4) * 80 : 0 }}%">
            </div>

            {{-- Nodes --}}
            <div class="relative flex justify-between px-[10%]">
                @foreach($stages as $stageKey => $stage)
                @php
                    $isAchieved = $stage['is_achieved'];
                    $isCurrent  = $latestAchievedStep === $stage['step'];
                    $stageRecord = $stage['log'];
                @endphp
                <div class="flex flex-col items-center">
                    {{-- Node circle --}}
                    <div class="w-10 h-10 rounded-full flex items-center justify-center z-10 transition-all duration-500 text-sm font-black
                        @if($isCurrent)
                            bg-blue-600 text-white shadow-lg shadow-blue-200 ring-4 ring-blue-100
                        @elseif($isAchieved)
                            bg-blue-600 text-white shadow-md shadow-blue-200
                        @else
                            bg-slate-100 text-slate-400
                        @endif">
                        @if($isAchieved && !$isCurrent)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        @elseif($isCurrent)
                            <span class="animate-pulse">{{ $stage['step'] }}</span>
                        @else
                            {{ $stage['step'] }}
                        @endif
                    </div>

                    {{-- Label --}}
                    <p class="mt-3 text-xs font-black uppercase tracking-widest text-center
                        @if($isAchieved) text-blue-600 @else text-slate-400 @endif">
                        {{ $stage['label'] }}
                    </p>

                    {{-- Waktu pencapaian --}}
                    @if($stageRecord)
                    <p class="mt-1 text-[9px] text-slate-400 font-bold text-center leading-tight">
                        {{ $stageRecord->created_at->format('d M') }}<br>
                        {{ $stageRecord->created_at->format('H:i') }}
                    </p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        {{-- ══════════════════════════════════════════
             KOLOM KIRI: Info Pesanan & Estimasi
        ══════════════════════════════════════════ --}}
        <div class="bg-slate-900 rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden group">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>

            {{-- Estimasi selesai --}}
            <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-2 italic">
                Estimasi Selesai
            </p>
            @if($estimasiSelesai)
                <h2 class="text-3xl font-black mb-2">
                    {{ $estimasiSelesai->translatedFormat('d F Y') }}
                </h2>
                <p class="text-slate-500 text-xs font-bold mb-8">
                    {{ $estimasiSelesai->diffForHumans() }}
                    @if($order->laundryStatuses->where('process_status', 'finished')->isNotEmpty())
                        <span class="ml-1 text-emerald-400">✓ Sudah selesai</span>
                    @endif
                </p>
            @else
                <h2 class="text-xl font-black text-slate-500 mb-8 italic">Belum tersedia</h2>
            @endif

            {{-- Info pesanan --}}
            <div class="space-y-0 divide-y divide-slate-800">
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Layanan</span>
                    <span class="font-black text-blue-100 text-sm">{{ $order->service->service_name }}</span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Berat Cucian</span>
                    <span class="font-black text-blue-100">{{ $order->weight }} Kg</span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Tanggal Jemput</span>
                    <span class="font-black text-blue-100 text-sm">
                        {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : '-' }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Metode Pembayaran</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-blue-900/40 text-blue-300 border border-blue-800/60">
                        {{ $metodePembayaran }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Status Pembayaran</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $ps['class'] }}">
                        {{ $ps['label'] }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-4">
                    <span class="text-slate-400 text-sm font-bold">Status Laundry</span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $statusInfo['class'] }}">
                        {{ $statusInfo['label'] }}
                    </span>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             KOLOM KANAN: Timeline Riwayat Lengkap
        ══════════════════════════════════════════ --}}
        <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-xl font-black text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">
                Timeline Status Laundry
            </h3>

            <div class="relative">
                {{-- Garis vertikal timeline --}}
                <div class="absolute left-[17px] top-2 bottom-8 w-0.5 bg-slate-100"></div>

                <div class="space-y-8 relative">
                    @foreach($stages as $key => $info)
                        @php
                            $isDone = $info['is_achieved'];
                            // Determine color mapping
                            $colorMap = [
                                'blue'    => ['dot' => 'bg-blue-600',    'ring' => 'ring-blue-100',    'text' => 'text-blue-600',    'badge' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                'amber'   => ['dot' => 'bg-amber-500',   'ring' => 'ring-amber-100',   'text' => 'text-amber-600',   'badge' => 'bg-amber-50 text-amber-700 border-amber-100'],
                                'purple'  => ['dot' => 'bg-purple-600',  'ring' => 'ring-purple-100',  'text' => 'text-purple-600',  'badge' => 'bg-purple-50 text-purple-700 border-purple-100'],
                                'orange'  => ['dot' => 'bg-orange-500',  'ring' => 'ring-orange-100',  'text' => 'text-orange-600',  'badge' => 'bg-orange-50 text-orange-700 border-orange-100'],
                                'emerald' => ['dot' => 'bg-emerald-500', 'ring' => 'ring-emerald-100', 'text' => 'text-emerald-600', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-100'],
                                'green'   => ['dot' => 'bg-green-600',   'ring' => 'ring-green-100',   'text' => 'text-green-600',   'badge' => 'bg-green-50 text-green-700 border-green-100'],
                                'slate'   => ['dot' => 'bg-slate-400',   'ring' => 'ring-slate-100',   'text' => 'text-slate-600',   'badge' => 'bg-slate-50 text-slate-600 border-slate-200'],
                            ];
                            $colors = $isDone ? ($colorMap[$info['color']] ?? $colorMap['slate']) : $colorMap['slate'];
                        @endphp
                        
                        <div class="flex items-start">
                            {{-- Dot dengan icon --}}
                            <div class="w-9 h-9 rounded-full z-10 flex-shrink-0 flex items-center justify-center transition-all duration-300
                                 {{ $isDone ? $colors['dot'] . ' ring-4 ' . $colors['ring'] : 'bg-slate-100 text-slate-300' }}">
                                @if($isDone)
                                    <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    <svg class="w-4.5 h-4.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $info['icon'] }}"/>
                                    </svg>
                                @endif
                            </div>

                            {{-- Konten --}}
                            <div class="ml-5 flex-1">
                                <div class="flex items-start justify-between gap-2 flex-wrap">
                                    <div>
                                        <p class="font-black text-sm leading-tight transition-colors duration-300
                                             {{ $isDone ? 'text-slate-800' : 'text-slate-400' }}">
                                            {{ $info['label'] }}
                                        </p>
                                        @if($isDone && $info['log']->updatedByUser)
                                            <p class="text-[9px] text-slate-400 font-bold mt-0.5 uppercase tracking-widest">
                                                oleh {{ $info['log']->updatedByUser->name }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        @if($isDone)
                                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                                                {{ $info['log']->created_at->format('d M Y') }}
                                            </p>
                                            <p class="text-[10px] text-slate-400 font-bold">
                                                {{ $info['log']->created_at->format('H:i') }} WIB
                                            </p>
                                        @else
                                            <span class="inline-block text-[9px] font-black text-slate-300 uppercase tracking-widest bg-slate-50 border border-slate-100 px-2 py-0.5 rounded-full">
                                                Menunggu
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Deskripsi default tahap --}}
                                <p class="text-xs mt-1.5 font-medium leading-relaxed
                                     {{ $isDone ? 'text-slate-500' : 'text-slate-300 italic' }}">
                                    {{ $info['desc'] }}
                                </p>

                                {{-- Catatan dari petugas (jika ada) --}}
                                @if($isDone && $info['log']->notes)
                                    <div class="mt-2 px-3 py-2 bg-slate-50 rounded-xl border border-slate-100">
                                        <p class="text-slate-600 text-xs font-medium italic leading-relaxed">
                                            "{{ $info['log']->notes }}"
                                        </p>
                                    </div>
                                @endif
                                
                                @if($isDone)
                                    <p class="text-[9px] text-slate-300 font-bold mt-1">
                                        {{ $info['log']->created_at->diffForHumans() }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>

    {{-- CTA Bottom --}}
    <div class="mt-8 flex flex-col sm:flex-row gap-4">
        <a href="{{ route('customer.orders.show', $order) }}"
           class="flex-1 flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 py-4 rounded-2xl font-black text-sm hover:bg-slate-50 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Detail Pesanan
        </a>
        @if($order->payment_status === 'unpaid')
        <a href="{{ route('customer.orders.payment', $order) }}"
           class="flex-1 flex items-center justify-center gap-2 bg-blue-600 text-white py-4 rounded-2xl font-black text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
            Bayar Sekarang
        </a>
        @endif
    </div>

</div>
@endsection
