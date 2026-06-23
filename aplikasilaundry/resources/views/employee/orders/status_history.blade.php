@extends('layouts.employee')

@section('content')
@php
    use App\Models\LaundryStatus;
    $config    = LaundryStatus::statusConfig();
    $statuses  = $order->laundryStatuses;
    $totalSteps = $statuses->count();

    // Warna Tailwind per status
    $colorMap = [
        'slate'   => ['bg' => 'bg-slate-100',   'text' => 'text-slate-600',   'ring' => 'ring-slate-200',   'dot' => 'bg-slate-400',   'badge' => 'bg-slate-100 text-slate-600'],
        'amber'   => ['bg' => 'bg-amber-50',     'text' => 'text-amber-700',   'ring' => 'ring-amber-200',   'dot' => 'bg-amber-400',   'badge' => 'bg-amber-100 text-amber-700'],
        'blue'    => ['bg' => 'bg-blue-50',      'text' => 'text-blue-700',    'ring' => 'ring-blue-200',    'dot' => 'bg-blue-500',    'badge' => 'bg-blue-100 text-blue-700'],
        'indigo'  => ['bg' => 'bg-indigo-50',    'text' => 'text-indigo-700',  'ring' => 'ring-indigo-200',  'dot' => 'bg-indigo-500',  'badge' => 'bg-indigo-100 text-indigo-700'],
        'orange'  => ['bg' => 'bg-orange-50',    'text' => 'text-orange-700',  'ring' => 'ring-orange-200',  'dot' => 'bg-orange-400',  'badge' => 'bg-orange-100 text-orange-700'],
        'teal'    => ['bg' => 'bg-teal-50',      'text' => 'text-teal-700',    'ring' => 'ring-teal-200',    'dot' => 'bg-teal-500',    'badge' => 'bg-teal-100 text-teal-700'],
        'purple'  => ['bg' => 'bg-purple-50',    'text' => 'text-purple-700',  'ring' => 'ring-purple-200',  'dot' => 'bg-purple-500',  'badge' => 'bg-purple-100 text-purple-700'],
        'emerald' => ['bg' => 'bg-emerald-50',   'text' => 'text-emerald-700', 'ring' => 'ring-emerald-200', 'dot' => 'bg-emerald-500', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'green'   => ['bg' => 'bg-green-50',     'text' => 'text-green-700',   'ring' => 'ring-green-200',   'dot' => 'bg-green-600',   'badge' => 'bg-green-100 text-green-700'],
        'rose'    => ['bg' => 'bg-rose-50',      'text' => 'text-rose-700',    'ring' => 'ring-rose-200',    'dot' => 'bg-rose-500',    'badge' => 'bg-rose-100 text-rose-700'],
    ];
@endphp

<div class="px-2 pb-16">

    {{-- ── Header ── --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('employee.orders.show', $order) }}"
               class="p-2.5 bg-white border border-slate-100 rounded-xl shadow-sm text-slate-400 hover:text-blue-600 hover:scale-105 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-black text-slate-800 leading-tight">Riwayat Status Laundry</h1>
                <p class="text-slate-400 text-sm mt-0.5">
                    Pesanan <span class="font-black text-blue-600">#{{ $order->order_code }}</span>
                    · {{ $order->customer->user->name }}
                </p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('employee.orders.receipt', $order) }}" target="_blank"
               class="flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-black hover:bg-slate-50 shadow-sm transition active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Struk
            </a>
            <a href="{{ route('employee.orders.show', ['order' => $order->id, 'mode' => 'update']) }}"
               class="flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 shadow-md shadow-blue-200 transition active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Update Status
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- ── LEFT: Ringkasan Order ── --}}
        <div class="lg:col-span-4 space-y-5">

            {{-- Info Order Card --}}
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-5">Info Pesanan</h3>

                {{-- Status Badge --}}
                @php
                    $curColor  = $colorMap[$config[$order->status]['color'] ?? 'slate'] ?? $colorMap['slate'];
                    $curLabel  = $config[$order->status]['label'] ?? ucfirst($order->status);
                @endphp
                <div class="flex items-center gap-3 p-4 rounded-2xl border {{ $curColor['ring'] }} ring-1 {{ $curColor['bg'] }} mb-5">
                    <div class="w-2.5 h-2.5 rounded-full {{ $curColor['dot'] }} flex-shrink-0"></div>
                    <div>
                        <p class="text-[9px] font-black {{ $curColor['text'] }} uppercase tracking-widest">Status Saat Ini</p>
                        <p class="font-black {{ $curColor['text'] }} text-sm mt-0.5">{{ $curLabel }}</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Layanan</span>
                        <span class="font-black text-slate-800">{{ $order->service->service_name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Berat</span>
                        <span class="font-black text-slate-800">{{ $order->weight }} Kg</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Total Pieces</span>
                        <span class="font-black text-blue-600">{{ $order->total_pieces ?? $order->items->sum('quantity') }} pcs</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Tipe Bayar</span>
                        <span class="font-black text-slate-800 uppercase">{{ $order->payment_type }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Total Tagihan</span>
                        <span class="font-black text-blue-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-400 font-bold">Dibuat</span>
                        <span class="font-black text-slate-800">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Daftar Pakaian (jika ada) --}}
            @if($order->items && $order->items->count() > 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Daftar Pakaian</h3>
                <div class="space-y-2">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center px-3 py-2.5 bg-slate-50 rounded-xl">
                        <span class="text-xs font-bold text-slate-700">{{ $item->item_name }}</span>
                        <span class="text-xs font-black text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg">{{ $item->quantity }} pcs</span>
                    </div>
                    @endforeach
                    <div class="flex justify-between items-center px-3 py-2.5 border-t border-slate-100 mt-1 pt-3">
                        <span class="text-xs font-black text-slate-500 uppercase tracking-widest">Total</span>
                        <span class="font-black text-blue-600">{{ $order->items->sum('quantity') }} pcs</span>
                    </div>
                </div>
            </div>
            @endif

            {{-- Statistik Riwayat --}}
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Statistik</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-slate-50 rounded-2xl p-4 text-center border border-slate-100">
                        <p class="text-2xl font-black text-slate-800">{{ $totalSteps }}</p>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">Total Log</p>
                    </div>
                    <div class="bg-slate-50 rounded-2xl p-4 text-center border border-slate-100">
                        @php
                            $lastLog   = $statuses->last();
                            $firstLog  = $statuses->first();
                            $durationH = $firstLog && $lastLog
                                ? $firstLog->created_at->diffInHours($lastLog->created_at)
                                : 0;
                        @endphp
                        <p class="text-2xl font-black text-slate-800">{{ $durationH }}</p>
                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">Jam Total</p>
                    </div>
                </div>
                @if($firstLog && $lastLog && $firstLog->id !== $lastLog->id)
                <div class="mt-3 bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Durasi Proses</p>
                    <p class="font-black text-slate-800 text-xs">{{ $firstLog->created_at->format('d M Y H:i') }}</p>
                    <p class="text-[9px] text-slate-400 font-bold my-1">→</p>
                    <p class="font-black text-slate-800 text-xs">{{ $lastLog->created_at->format('d M Y H:i') }}</p>
                </div>
                @endif
            </div>

        </div>

        {{-- ── RIGHT: Timeline Riwayat Status ── --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">

                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-sm font-black text-slate-800">Timeline Perubahan Status</h3>
                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1.5 rounded-full border border-slate-100">
                        {{ $totalSteps }} entri
                    </span>
                </div>

                @if($statuses->count() === 0)
                <div class="text-center py-16">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="font-black text-slate-400">Belum ada riwayat status.</p>
                    <p class="text-xs text-slate-300 font-bold mt-1">Riwayat akan muncul setelah status pertama dicatat.</p>
                </div>
                @else

                {{-- Progress bar step indicator --}}
                @php
                    $stepOrder = ['pending','waiting_payment','waiting_verification','paid','received','washing','ironing','finished','ready_for_payment','completed','delivered'];
                    $achievedSet = $statuses->pluck('process_status')->unique()->toArray();
                    $lastAchievedIdx = -1;
                    foreach ($stepOrder as $si => $sv) {
                        if (in_array($sv, $achievedSet)) $lastAchievedIdx = $si;
                    }
                @endphp
                <div class="mb-8 overflow-x-auto pb-2">
                    <div class="flex items-center gap-0 min-w-max">
                        @foreach($stepOrder as $si => $sv)
                            @php
                                $achieved = in_array($sv, $achievedSet);
                                $isCurrent = ($order->status === $sv);
                                $sc = $colorMap[$config[$sv]['color'] ?? 'slate'] ?? $colorMap['slate'];
                            @endphp
                            <div class="flex items-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center border-2 transition
                                        {{ $isCurrent ? 'border-blue-500 bg-blue-500 shadow-md shadow-blue-200' : ($achieved ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 bg-white') }}">
                                        @if($achieved && !$isCurrent)
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @elseif($isCurrent)
                                            <div class="w-2.5 h-2.5 bg-white rounded-full"></div>
                                        @else
                                            <div class="w-2 h-2 bg-slate-200 rounded-full"></div>
                                        @endif
                                    </div>
                                    <p class="text-[8px] font-black mt-1 w-14 text-center leading-tight
                                        {{ $isCurrent ? 'text-blue-600' : ($achieved ? 'text-emerald-600' : 'text-slate-300') }}">
                                        {{ $config[$sv]['label'] ?? $sv }}
                                    </p>
                                </div>
                                @if(!$loop->last)
                                    <div class="w-6 h-0.5 mx-0.5 mt-[-14px]
                                        {{ $si < $lastAchievedIdx ? 'bg-emerald-300' : 'bg-slate-100' }}"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Vertical Timeline --}}
                <div class="relative">
                    {{-- Garis vertikal --}}
                    <div class="absolute left-[22px] top-0 bottom-8 w-0.5 bg-gradient-to-b from-blue-100 via-slate-100 to-transparent"></div>

                    <div class="space-y-0">
                        @foreach($statuses->sortByDesc('created_at') as $idx => $log)
                            @php
                                $isFirst  = $loop->first;  // sortByDesc → first = latest
                                $isLast   = $loop->last;
                                $sc       = $config[$log->process_status] ?? ['label' => ucfirst($log->process_status), 'color' => 'slate', 'icon' => ''];
                                $c        = $colorMap[$sc['color']] ?? $colorMap['slate'];
                            @endphp

                            <div class="relative flex gap-5 pb-8 group">
                                {{-- Timeline dot --}}
                                <div class="flex-shrink-0 z-10">
                                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center ring-4 ring-white
                                        {{ $isFirst ? 'bg-blue-600 shadow-lg shadow-blue-100' : $c['bg'] . ' ' . $c['ring'] . ' ring-1' }}">
                                        <svg class="w-5 h-5 {{ $isFirst ? 'text-white' : $c['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $sc['icon'] }}"/>
                                        </svg>
                                    </div>
                                </div>

                                {{-- Content --}}
                                <div class="flex-1 bg-white border rounded-2xl px-5 py-4 shadow-sm hover:shadow-md transition-shadow duration-200
                                    {{ $isFirst ? 'border-blue-200 bg-blue-50/20' : 'border-slate-100' }}">

                                    <div class="flex items-start justify-between gap-3 flex-wrap">
                                        <div>
                                            {{-- Badge status --}}
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $c['badge'] }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $c['dot'] }}"></span>
                                                {{ $sc['label'] }}
                                            </span>
                                            @if($isFirst)
                                                <span class="ml-2 inline-block text-[9px] font-black uppercase tracking-widest text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-100">Terbaru</span>
                                            @endif
                                        </div>

                                        {{-- Waktu --}}
                                        <div class="text-right flex-shrink-0">
                                            <p class="text-[10px] font-black text-slate-500">{{ $log->created_at->format('d M Y') }}</p>
                                            <p class="text-sm font-black text-slate-800">{{ $log->created_at->format('H:i') }} WIB</p>
                                            @if(!$isFirst)
                                                @php
                                                    $prev = $statuses->sortByDesc('created_at')->values()->get($loop->index - 1);
                                                    $diffMin = $prev ? $log->created_at->diffInMinutes($prev->created_at) : null;
                                                @endphp
                                                @if($diffMin !== null)
                                                    <p class="text-[9px] font-bold text-slate-300 mt-0.5">
                                                        +{{ $diffMin >= 60 ? round($diffMin/60, 1).'j' : $diffMin.'m' }} dari sebelumnya
                                                    </p>
                                                @endif
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Catatan --}}
                                    @if($log->notes)
                                    <div class="mt-3 flex items-start gap-2 bg-slate-50 rounded-xl px-3 py-2.5 border border-slate-100">
                                        <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                        </svg>
                                        <p class="text-xs font-bold text-slate-600 italic leading-relaxed">"{{ $log->notes }}"</p>
                                    </div>
                                    @endif

                                    {{-- Pegawai --}}
                                    @if($log->updatedByUser)
                                    <div class="mt-3 flex items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($log->updatedByUser->name) }}&background=e2e8f0&color=475569&size=32"
                                             alt="{{ $log->updatedByUser->name }}"
                                             class="w-5 h-5 rounded-full border border-slate-200 flex-shrink-0">
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            oleh <span class="text-slate-600">{{ $log->updatedByUser->name }}</span>
                                        </p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
