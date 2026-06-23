@extends('layouts.admin')

@section('content')
<div class="px-4 pb-24">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-10 flex-wrap gap-4">
        <div class="flex items-center">
            <a href="{{ route('admin.orders.index') }}"
               class="mr-4 p-2.5 bg-white rounded-xl shadow-sm text-slate-400 hover:text-blue-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-black text-slate-800">Detail Transaksi</h1>
                <p class="text-slate-500 font-medium">Pengelolaan pesanan global
                    <span class="text-blue-600 font-black">#{{ $order->order_code }}</span>
                </p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank"
               class="bg-white border border-slate-200 text-slate-700 px-5 py-3 rounded-2xl font-bold hover:bg-slate-50 transition flex items-center gap-1.5 text-sm shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Struk
            </a>
            <a href="{{ route('admin.orders.edit', $order) }}" class="bg-slate-800 text-white px-5 py-3 rounded-2xl font-bold hover:bg-slate-900 transition flex items-center gap-1.5 text-sm shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Pesanan
            </a>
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
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Status Laundry</p>
                        @php
                            $statusMap = [
                                'pending'   => ['label' => 'Pending (Menunggu)', 'class' => 'bg-gray-100 text-gray-500'],
                                'waiting_payment' => ['label' => 'Waiting Payment', 'class' => 'bg-slate-100 text-slate-500'],
                                'waiting_verification' => ['label' => 'Waiting Verification', 'class' => 'bg-amber-100 text-amber-700'],
                                'paid'      => ['label' => 'Paid (Terbayar)',  'class' => 'bg-blue-50 text-blue-500'],
                                'received'  => ['label' => 'Received (Diterima)',  'class' => 'bg-blue-100 text-blue-600'],
                                'washing'   => ['label' => 'Washing (Dicuci)',     'class' => 'bg-amber-100 text-amber-600'],
                                'ironing'   => ['label' => 'Ironing (Disetrika)',  'class' => 'bg-orange-100 text-orange-600'],
                                'finished'  => ['label' => 'Finished (Selesai)',   'class' => 'bg-emerald-100 text-emerald-600'],
                                'ready_for_payment' => ['label' => 'Ready for Payment', 'class' => 'bg-teal-100 text-teal-600'],
                                'completed' => ['label' => 'Completed (Selesai Transaksi)', 'class' => 'bg-green-600 text-white'],
                                'cancelled' => ['label' => 'Cancelled (Dibatalkan)', 'class' => 'bg-red-100 text-red-600'],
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
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal Jemput</p>
                        <p class="font-black text-slate-800">
                            {{ $order->pickup_date ? $order->pickup_date->format('d F Y') : '-' }}
                        </p>
                    </div>
                    @if($order->note)
                    <div class="col-span-2 sm:col-span-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Catatan Pelanggan</p>
                        <p class="font-medium text-slate-600 italic text-sm">"{{ $order->note }}"</p>
                    </div>
                    @endif
                </div>
            </div>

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

                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                    @php
                        $payStatusMap = [
                            'unpaid'  => ['label' => 'Belum Dibayar', 'class' => 'bg-rose-100 text-rose-600'],
                            'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-100 text-amber-600'],
                            'paid'    => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-600'],
                            'failed'  => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-600'],
                        ];
                        $ps = $payStatusMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-slate-100 text-slate-500'];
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
                        <div class="pt-4 border-t border-slate-150 mt-3">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Bukti Transfer Pelanggan</p>
                            <div class="mb-3 max-w-sm rounded-xl overflow-hidden border border-slate-200 bg-white p-2">
                                <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Transfer" class="w-full h-auto rounded-lg">
                            </div>
                            <a href="{{ asset('storage/' . $order->payment->proof_image) }}" target="_blank"
                               class="inline-flex items-center gap-2 text-blue-600 font-bold text-xs hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Buka Gambar Bukti di Tab Baru &rarr;
                            </a>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-4 border-t border-slate-200 mt-2">
                        <p class="text-slate-400 text-sm font-medium italic">Belum ada data pembayaran.</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>{{-- /kolom kiri --}}

        {{-- ============================================================
             KOLOM KANAN (1/3): Verifikasi Pembayaran & Riwayat Proses
        ============================================================== --}}
        <div class="space-y-6">

            {{-- ── 5. AKSI VERIFIKASI PEMBAYARAN ── --}}
            @if($order->payment_status === 'pending')
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-2 h-full bg-amber-500"></div>
                <h3 class="text-lg font-black text-slate-800 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Verifikasi Pembayaran
                </h3>
                <p class="text-slate-500 text-xs font-bold leading-relaxed mb-6">
                    Customer telah mengupload bukti transfer. Mohon cocokkan nominal tagihan dengan rekening koran sebelum menyetujui.
                </p>

                <div class="flex flex-col gap-3">
                    {{-- Form Setujui --}}
                    <form action="{{ route('admin.orders.payment.verify', $order) }}" method="POST">
                        @csrf @method('PATCH')
                        <input type="hidden" name="payment_status" value="paid">
                        <button type="submit"
                                class="w-full py-3 bg-emerald-600 text-white font-black text-xs tracking-widest uppercase rounded-2xl transition active:scale-95 shadow-md shadow-emerald-100 flex items-center justify-center gap-1.5">
                            ✓ Setujui Pembayaran (Lunas)
                        </button>
                    </form>

                    {{-- Form Tolak --}}
                    <form action="{{ route('admin.orders.payment.verify', $order) }}" method="POST" onsubmit="return confirm('Tolak bukti transfer customer?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="payment_status" value="failed">
                        <button type="submit"
                                class="w-full py-3 bg-rose-50 text-rose-600 hover:bg-rose-100 font-black text-xs tracking-widest uppercase rounded-2xl transition active:scale-95 flex items-center justify-center gap-1.5">
                            ✗ Tolak Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            @endif

            {{-- ── 6. TIMELINE RIWAYAT STATUS LAUNDRY ── --}}
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-xl">
                <h3 class="text-lg font-black mb-8 italic border-l-4 border-blue-500 pl-4">Riwayat Proses</h3>

                <div class="relative">
                    {{-- Garis vertikal timeline --}}
                    <div class="absolute left-3 top-0 bottom-0 w-0.5 bg-slate-800"></div>

                    <div class="space-y-8 relative">

                        @forelse($order->laundryStatuses as $history)
                        @php
                             $processMap = [
                                'pending'   => ['label' => 'Pesanan Dibuat', 'color' => 'bg-gray-500'],
                                'waiting_payment' => ['label' => 'Menunggu Pembayaran', 'color' => 'bg-slate-400'],
                                'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'color' => 'bg-amber-500'],
                                'paid'      => ['label' => 'Pembayaran Diterima', 'color' => 'bg-blue-500'],
                                'received'  => ['label' => 'Diterima Laundry', 'color' => 'bg-blue-600'],
                                'washing'   => ['label' => 'Sedang Dicuci',    'color' => 'bg-amber-500'],
                                'ironing'   => ['label' => 'Sedang Disetrika', 'color' => 'bg-orange-500'],
                                'finished'  => ['label' => 'Selesai Diproses', 'color' => 'bg-emerald-500'],
                                'ready_for_payment' => ['label' => 'Siap untuk Pembayaran', 'color' => 'bg-teal-500'],
                                'completed' => ['label' => 'Selesai Transaksi', 'color' => 'bg-green-600'],
                                'cancelled' => ['label' => 'Pesanan Dibatalkan', 'color' => 'bg-red-500'],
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
                                    oleh {{ $order->customer->user->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>{{-- /kolom kanan --}}

    </div>
</div>
@endsection
