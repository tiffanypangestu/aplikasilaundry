@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">

    {{-- Header --}}
    <div class="flex items-center mb-10">
        <a href="{{ route('customer.orders.index') }}"
           class="mr-4 p-2.5 bg-white rounded-xl shadow-sm text-slate-400 hover:text-blue-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-800">Detail Pesanan</h1>
            <p class="text-slate-500 font-medium">Informasi lengkap transaksi
                <span class="text-blue-600 font-black">#{{ $order->order_code }}</span>
            </p>
        </div>
    </div>

    {{-- Flash success --}}
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-4 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ============================================================
             KOLOM KIRI (2/3): Info Order, Layanan, Customer, Pembayaran
        ============================================================== --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- ── 1. STATUS & KODE PESANAN ── --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-[5rem]"></div>
                <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Status Pesanan</p>
                        @php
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
                                'cancelled'            => ['label' => 'Dibatalkan',            'class' => 'bg-red-100 text-red-700 border border-red-200'],
                            ];
                            $statusInfo = $statusMap[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-100 text-slate-500'];
                        @endphp
                        <span class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest {{ $statusInfo['class'] }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                            {{ $statusInfo['label'] }}
                        </span>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Kode Pesanan</p>
                        <h4 class="text-2xl font-black text-slate-900">#{{ $order->order_code }}</h4>
                        <p class="text-xs text-slate-400 font-medium mt-0.5">
                            Dibuat {{ $order->created_at->format('d M Y, H:i') }} WIB
                        </p>
                    </div>
                </div>
            </div>

            {{-- ── 2. DATA LAYANAN ── --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Layanan Laundry
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Layanan</p>
                        <p class="font-black text-slate-800">{{ $order->service->service_name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Harga per Kg</p>
                        <p class="font-black text-slate-800">Rp {{ number_format($order->service->price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Estimasi Selesai</p>
                        <p class="font-black text-slate-800">{{ $order->service->estimated_days }} Hari</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Berat Cucian</p>
                        <p class="font-black text-slate-800">{{ $order->weight }} Kg</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Pieces</p>
                        <p class="font-black text-blue-600 text-xl">{{ $order->total_pieces ?? 0 }} <span class="text-xs text-slate-400 font-bold">pcs</span></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal Jemput</p>
                        <p class="font-black text-slate-800">
                            {{ $order->pickup_date ? $order->pickup_date->format('d F Y') : '-' }}
                        </p>
                    </div>
                    @if($order->note)
                    <div class="col-span-2 sm:col-span-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Catatan</p>
                        <p class="font-medium text-slate-600 italic text-sm">"{{ $order->note }}"</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ── 2b. DAFTAR PAKAIAN ── --}}
            @if($order->items && $order->items->count() > 0)
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Daftar Pakaian
                </h3>

                {{-- Table --}}
                <div class="overflow-hidden rounded-2xl border border-slate-100">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-5 py-3 text-left text-[9px] font-black text-slate-400 uppercase tracking-widest w-10">#</th>
                                <th class="px-5 py-3 text-left text-[9px] font-black text-slate-400 uppercase tracking-widest">Jenis Pakaian</th>
                                <th class="px-5 py-3 text-right text-[9px] font-black text-slate-400 uppercase tracking-widest w-24">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($order->items as $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-5 py-3.5">
                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 text-[9px] font-black flex items-center justify-center">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-700">{{ $item->item_name }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="inline-block bg-blue-50 text-blue-600 font-black text-xs px-3 py-1 rounded-lg">
                                        {{ $item->quantity }} pcs
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t border-slate-200">
                                <td colspan="2" class="px-5 py-3.5 text-xs font-black text-slate-500 uppercase tracking-widest">Total</td>
                                <td class="px-5 py-3.5 text-right">
                                    <span class="font-black text-blue-600 text-base">{{ $order->items->sum('quantity') }} pcs</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            @endif

            {{-- ── 3. DATA CUSTOMER ── --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Data Customer
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama Lengkap</p>
                        <p class="font-black text-slate-800">{{ $order->customer->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Email</p>
                        <p class="font-bold text-slate-700">{{ $order->customer->user->email }}</p>
                    </div>
                    @if($order->customer->user->phone)
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">No. Telepon</p>
                        <p class="font-bold text-slate-700">{{ $order->customer->user->phone }}</p>
                    </div>
                    @endif
                    <div class="{{ $order->customer->user->phone ? '' : 'sm:col-span-2' }}">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alamat Penjemputan</p>
                        <p class="font-bold text-slate-700 leading-relaxed">{{ $order->address }}</p>
                    </div>
                </div>
            </div>

            {{-- ── 4. RINCIAN BIAYA & PEMBAYARAN ── --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Rincian Biaya & Pembayaran
                </h3>

                {{-- Breakdown biaya --}}
                <div class="space-y-3 mb-6">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-bold">
                            {{ $order->service->service_name }} × {{ $order->weight }} Kg
                        </span>
                        <span class="font-black text-slate-800">
                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-500 font-bold">Biaya Antar-Jemput</span>
                        <span class="font-black text-emerald-600">
                            @if($order->delivery_fee > 0)
                                Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                            @else
                                Gratis
                            @endif
                        </span>
                    </div>
                    <div class="border-t border-slate-100 pt-3 flex justify-between items-center">
                        <span class="font-black text-slate-800 uppercase tracking-wide text-sm">Total Tagihan</span>
                        <span class="text-2xl font-black text-blue-600">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Status & detail pembayaran --}}
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                    @php
                        $payStatusMap = [
                            'unpaid'  => ['label' => 'Belum Dibayar', 'class' => 'bg-rose-100 text-rose-700 border border-rose-200'],
                            'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-700 border border-amber-200'],
                            'paid'    => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700 border border-emerald-200'],
                            'failed'  => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-700 border border-red-200'],
                        ];
                        $ps = $payStatusMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-slate-100 text-slate-700'];
                    @endphp

                    <div class="flex items-center justify-between mb-2">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tipe Pembayaran</p>
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600">
                            {{ $order->payment_type }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Pembayaran</p>
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $ps['class'] }}">
                            {{ $ps['label'] }}
                        </span>
                    </div>

                    @if($order->payment)
                    <div class="space-y-2 text-sm border-t border-slate-200 pt-4">
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-bold">Metode Pembayaran</span>
                            <span class="font-black text-slate-800 capitalize">
                                {{ str_replace('_', ' ', $order->payment->payment_method) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-bold">Jumlah Dibayar</span>
                            <span class="font-black text-slate-800">
                                Rp {{ number_format($order->payment->amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-bold">Diupload Pada</span>
                            <span class="font-black text-slate-800">
                                {{ $order->payment->created_at->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        @if($order->payment->proof_image)
                        <div class="pt-3">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Bukti Pembayaran</p>
                            <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank"
                               class="inline-flex items-center gap-2 text-blue-600 font-bold text-xs hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat Bukti Transfer
                            </a>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-4 border-t border-slate-200 mt-2">
                        <p class="text-slate-400 text-sm font-medium italic">Belum ada data pembayaran.</p>
                        @if($order->payment_status === 'unpaid')
                            @if($order->isPrepaid() || in_array($order->status, ['finished', 'ready_for_payment', 'completed']))
                            <a href="{{ route('customer.orders.payment', $order) }}"
                               class="mt-3 inline-block bg-blue-600 text-white px-6 py-2.5 rounded-xl text-xs font-black shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                                Bayar Sekarang
                            </a>
                            @else
                            <div class="mt-3 bg-amber-50 text-amber-700 rounded-xl px-4 py-2.5 text-xs font-black text-center">
                                Pembayaran dilakukan setelah laundry selesai.
                            </div>
                            @endif
                        @endif
                    </div>
                    @endif
                </div>
            </div>

        </div>{{-- /kolom kiri --}}

        {{-- ============================================================
             KOLOM KANAN (1/3): Timeline Riwayat Proses + CTA
        ============================================================== --}}
        <div class="space-y-6">

            {{-- ── 5. RIWAYAT STATUS LAUNDRY ── --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-blue-900/20">
                <h3 class="text-lg font-black mb-8 italic border-l-4 border-blue-500 pl-4">Riwayat Proses</h3>

                <div class="relative">
                    {{-- Garis vertikal timeline --}}
                    <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-slate-800"></div>

                    <div class="space-y-8 relative">

                        {{-- Status dari tabel laundry_statuses (eager loaded) --}}
                        @forelse($order->laundryStatuses as $history)
                        @php
                            $processMap = [
                                'pending'              => ['label' => 'Pesanan Dibuat',        'color' => 'bg-gray-400'],
                                'waiting_payment'      => ['label' => 'Menunggu Pembayaran',   'color' => 'bg-rose-500'],
                                'waiting_verification' => ['label' => 'Menunggu Verifikasi',   'color' => 'bg-amber-400'],
                                'paid'                 => ['label' => 'Pembayaran Lunas',      'color' => 'bg-emerald-500'],
                                'received'             => ['label' => 'Diterima Laundry',      'color' => 'bg-blue-600'],
                                'washing'              => ['label' => 'Sedang Dicuci',         'color' => 'bg-amber-500'],
                                'ironing'              => ['label' => 'Sedang Disetrika',      'color' => 'bg-orange-500'],
                                'finished'             => ['label' => 'Selesai Diproses',      'color' => 'bg-emerald-500'],
                                'ready_for_payment'    => ['label' => 'Siap Dibayar',          'color' => 'bg-amber-500'],
                                'completed'            => ['label' => 'Selesai Transaksi',     'color' => 'bg-green-600'],
                                'cancelled'            => ['label' => 'Pesanan Dibatalkan',    'color' => 'bg-red-600'],
                            ];
                            $pInfo = $processMap[$history->process_status] ?? ['label' => $history->process_status, 'color' => 'bg-slate-500'];
                        @endphp
                        <div class="flex items-start">
                            <div class="w-6 h-6 rounded-full {{ $pInfo['color'] }} border-4 border-slate-900 relative z-10 flex-shrink-0 mt-0.5"></div>
                            <div class="ml-5">
                                <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest mb-0.5">
                                    {{ $history->created_at->format('H:i • d M Y') }} WIB
                                </p>
                                <p class="font-black text-white text-sm">{{ $pInfo['label'] }}</p>
                                @if($history->notes)
                                <p class="text-slate-400 text-xs mt-1 italic font-medium leading-relaxed">
                                    "{{ $history->notes }}"
                                </p>
                                @endif
                                @if($history->updatedByUser)
                                <p class="text-slate-600 text-[10px] mt-1 font-bold uppercase tracking-widest">
                                    oleh {{ $history->updatedByUser->name }}
                                </p>
                                @endif
                            </div>
                        </div>
                        @empty
                        {{-- tidak ada riwayat update status --}}
                        @endforelse

                        {{-- Entry awal: pesanan dibuat --}}
                        <div class="flex items-start">
                            <div class="w-6 h-6 rounded-full bg-slate-700 border-4 border-slate-900 relative z-10 flex-shrink-0 mt-0.5"></div>
                            <div class="ml-5">
                                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-0.5">
                                    {{ $order->created_at->format('H:i • d M Y') }} WIB
                                </p>
                                <p class="font-black text-slate-500 text-sm">Pesanan Dibuat</p>
                                <p class="text-slate-700 text-[10px] mt-1 font-bold uppercase tracking-widest">
                                    oleh {{ $order->customer->user->name }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── CTA: Bayar / Lacak ── --}}
            <div class="space-y-3">
                @if($order->payment_status === 'unpaid' && ($order->isPrepaid() || in_array($order->status, ['finished', 'ready_for_payment', 'completed'])))
                <a href="{{ route('customer.orders.payment', $order) }}"
                   class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white py-4 rounded-2xl font-black text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-200 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Bayar Sekarang
                </a>
                @endif

                <a href="{{ route('customer.orders.tracking', $order) }}"
                   class="w-full flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 py-4 rounded-2xl font-black text-sm hover:bg-slate-50 transition shadow-sm active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    Lacak Pesanan
                </a>
            </div>

            {{-- ── Bantuan ── --}}
            <div class="bg-blue-50 p-6 rounded-[2rem] border border-blue-100 text-center">
                <p class="text-blue-900 font-black mb-1 text-sm">Butuh Bantuan?</p>
                <p class="text-blue-600/70 text-xs font-medium mb-4 leading-relaxed">
                    Hubungi admin jika ada ketidaksesuaian data pada pesanan Anda.
                </p>
                <a href="https://wa.me/" target="_blank"
                   class="inline-block bg-blue-600 text-white px-6 py-2.5 rounded-xl text-xs font-black shadow-lg shadow-blue-200 hover:bg-blue-700 transition">
                    Chat WhatsApp
                </a>
            </div>

        </div>{{-- /kolom kanan --}}

    </div>
</div>
@endsection
