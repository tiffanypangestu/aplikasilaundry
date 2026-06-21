@extends('layouts.customer')

@section('content')
@php
    /**
     * Definisi urutan & metadata setiap tahap.
     * Kunci = nilai enum di tabel laundry_statuses.process_status.
     */
    $stages = [
        'received' => [
            'step'  => 1,
            'label' => 'Diterima',
            'desc'  => 'Pakaian telah diterima oleh petugas laundry.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>',
            'color' => 'blue',
        ],
        'washing' => [
            'step'  => 2,
            'label' => 'Dicuci',
            'desc'  => 'Pakaian sedang dalam proses pencucian.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>',
            'color' => 'amber',
        ],
        'ironing' => [
            'step'  => 3,
            'label' => 'Disetrika',
            'desc'  => 'Pakaian bersih sedang disetrika dengan rapi.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
            'color' => 'orange',
        ],
        'finished' => [
            'step'  => 4,
            'label' => 'Selesai',
            'desc'  => 'Pakaian siap diambil atau diantar.',
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
            'color' => 'emerald',
        ],
    ];

    // Kumpulkan status yang SUDAH tercatat di laundry_statuses (eager loaded)
    $achievedStatuses = $order->laundryStatuses->pluck('process_status')->toArray();

    // Cari tahap terakhir yang sudah dicapai
    $latestAchievedStep = 0;
    foreach ($stages as $key => $info) {
        if (in_array($key, $achievedStatuses)) {
            $latestAchievedStep = $info['step'];
        }
    }

    // Hitung estimasi selesai: pickup_date + estimated_days layanan
    $estimasiSelesai = null;
    if ($order->pickup_date && $order->service?->estimated_days) {
        $estimasiSelesai = \Carbon\Carbon::parse($order->pickup_date)
            ->addDays($order->service->estimated_days);
    }

    // Warna progress bar (% dari 4 tahap)
    $progressPercent = $latestAchievedStep > 0
        ? min(100, round(($latestAchievedStep / 4) * 100))
        : 0;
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
                 style="width: {{ $progressPercent > 0 ? 'calc(' . $progressPercent . '% * 0.8)' : '0%' }}">
            </div>

            {{-- Nodes --}}
            <div class="relative flex justify-between px-[10%]">
                @foreach($stages as $stageKey => $stage)
                @php
                    $isAchieved = in_array($stageKey, $achievedStatuses);
                    $isCurrent  = $latestAchievedStep === $stage['step'];
                    // Cari data aktual dari laundry_statuses untuk stage ini
                    $stageRecord = $order->laundryStatuses->firstWhere('process_status', $stageKey);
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
                    <span class="text-slate-400 text-sm font-bold">Status Proses</span>
                    @php
                        $currentStageInfo = $latestAchievedStep > 0
                            ? collect($stages)->firstWhere('step', $latestAchievedStep)
                            : null;
                    @endphp
                    @if($currentStageInfo)
                        <span class="font-black text-blue-400 uppercase text-xs tracking-widest">
                            {{ $currentStageInfo['label'] }}
                        </span>
                    @else
                        <span class="font-black text-slate-500 text-xs uppercase tracking-widest">
                            Menunggu Penjemputan
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             KOLOM KANAN: Timeline Riwayat Lengkap
        ══════════════════════════════════════════ --}}
        <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
            <h3 class="text-xl font-black text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">
                Riwayat Update Status
            </h3>

            <div class="relative">
                @if($order->laundryStatuses->isNotEmpty())

                {{-- Garis vertikal timeline --}}
                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-slate-100"></div>

                <div class="space-y-8 relative">

                    {{-- Semua update dari DB (oldest → newest = kronologis) --}}
                    @foreach($order->laundryStatuses as $statusRecord)
                    @php
                        $sInfo = $stages[$statusRecord->process_status] ?? [
                            'label' => $statusRecord->process_status,
                            'color' => 'slate',
                            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        ];
                        $isLatest = $loop->last;

                        $colorMap = [
                            'blue'    => ['dot' => 'bg-blue-600',    'ring' => 'ring-blue-100',    'label' => 'text-blue-600',    'badge' => 'bg-blue-100 text-blue-700'],
                            'amber'   => ['dot' => 'bg-amber-500',   'ring' => 'ring-amber-100',   'label' => 'text-amber-600',   'badge' => 'bg-amber-100 text-amber-700'],
                            'orange'  => ['dot' => 'bg-orange-500',  'ring' => 'ring-orange-100',  'label' => 'text-orange-600',  'badge' => 'bg-orange-100 text-orange-700'],
                            'emerald' => ['dot' => 'bg-emerald-500', 'ring' => 'ring-emerald-100', 'label' => 'text-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-700'],
                            'slate'   => ['dot' => 'bg-slate-400',   'ring' => 'ring-slate-100',   'label' => 'text-slate-600',   'badge' => 'bg-slate-100 text-slate-600'],
                        ];
                        $colors = $colorMap[$sInfo['color']] ?? $colorMap['slate'];
                    @endphp
                    <div class="flex items-start">

                        {{-- Dot dengan icon --}}
                        <div class="w-8 h-8 rounded-full {{ $colors['dot'] }} z-10 flex-shrink-0 flex items-center justify-center
                            {{ $isLatest ? 'ring-4 ' . $colors['ring'] . ' shadow-md' : '' }}">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {!! $sInfo['icon'] !!}
                            </svg>
                        </div>

                        {{-- Konten --}}
                        <div class="ml-5 flex-1">
                            <div class="flex items-start justify-between gap-2 flex-wrap">
                                <div>
                                    <p class="font-black text-slate-800 leading-tight flex items-center gap-2">
                                        {{ $sInfo['label'] }}
                                        @if($isLatest)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $colors['badge'] }}">
                                            <span class="w-1 h-1 rounded-full bg-current animate-pulse"></span>
                                            Terkini
                                        </span>
                                        @endif
                                    </p>
                                    @if($statusRecord->updatedByUser)
                                    <p class="text-[10px] text-slate-400 font-bold mt-0.5">
                                        oleh {{ $statusRecord->updatedByUser->name }}
                                    </p>
                                    @endif
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">
                                        {{ $statusRecord->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-bold">
                                        {{ $statusRecord->created_at->format('H:i') }} WIB
                                    </p>
                                </div>
                            </div>

                            {{-- Deskripsi default tahap --}}
                            <p class="text-slate-500 text-xs mt-1.5 font-medium leading-relaxed">
                                {{ $sInfo['desc'] ?? '' }}
                            </p>

                            {{-- Catatan dari petugas (jika ada) --}}
                            @if($statusRecord->notes)
                            <div class="mt-2 px-3 py-2 bg-slate-50 rounded-xl border border-slate-100">
                                <p class="text-slate-600 text-xs font-medium italic leading-relaxed">
                                    "{{ $statusRecord->notes }}"
                                </p>
                            </div>
                            @endif

                            {{-- Waktu relatif --}}
                            <p class="text-[10px] text-slate-300 font-bold mt-2">
                                {{ $statusRecord->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                    {{-- Entry awal: Pesanan dibuat --}}
                    <div class="flex items-start">
                        <div class="w-8 h-8 rounded-full bg-slate-200 z-10 flex-shrink-0 flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div class="ml-5 flex-1">
                            <div class="flex items-start justify-between gap-2 flex-wrap">
                                <p class="font-black text-slate-500">Pesanan Dibuat</p>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                        {{ $order->created_at->format('d M Y') }}
                                    </p>
                                    <p class="text-[10px] text-slate-300 font-bold">
                                        {{ $order->created_at->format('H:i') }} WIB
                                    </p>
                                </div>
                            </div>
                            <p class="text-slate-400 text-xs mt-1 font-medium">
                                Pesanan #{{ $order->order_code }} berhasil ditempatkan.
                            </p>
                        </div>
                    </div>

                </div>

                @else
                {{-- Belum ada update dari petugas --}}
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-slate-400 font-black text-sm">Menunggu Konfirmasi</p>
                    <p class="text-slate-300 text-xs font-medium mt-1">
                        Petugas akan memperbarui status setelah pakaian dijemput.
                    </p>
                </div>
                @endif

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
