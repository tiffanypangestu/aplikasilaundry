@extends('layouts.customer')

@section('content')
@if($snapToken)
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endif
<div class="px-4 pb-24">

    {{-- Header --}}
    <div class="flex items-center mb-10">
        <a href="{{ route('customer.orders.show', $order) }}"
           class="mr-4 p-2.5 bg-white rounded-xl shadow-sm text-slate-400 hover:text-blue-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-800">Pembayaran</h1>
            <p class="text-slate-500 font-medium italic">
                Selesaikan pembayaran untuk pesanan
                <span class="text-blue-600 font-black">#{{ $order->order_code }}</span>
            </p>
        </div>
    </div>

    {{-- Flash error --}}
    @if(session('error'))
    <div class="mb-6 max-w-4xl mx-auto bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl px-6 py-4 flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="font-bold text-sm">{{ session('error') }}</p>
    </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="mb-6 max-w-4xl mx-auto bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl px-6 py-4">
        <p class="font-black text-sm mb-2">⚠ Terdapat kesalahan:</p>
        <ul class="list-disc list-inside text-sm font-medium space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="max-w-4xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- ══════════════════════════════
                 KOLOM KIRI: Info Tagihan
            ══════════════════════════════ --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-7">

                {{-- Total Tagihan --}}
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Tagihan</p>
                    <h2 class="text-4xl font-black text-slate-900">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </h2>
                    <p class="text-xs text-slate-400 font-medium mt-1">
                        {{ $order->service->service_name }} × {{ $order->weight }} Kg
                    </p>
                </div>

                {{-- Info Rekening Transfer --}}
                <div class="p-5 bg-blue-50 rounded-2xl border border-blue-100 space-y-3">
                    <h4 class="text-xs font-black text-blue-900 uppercase tracking-widest mb-1">
                        Rekening Transfer
                    </h4>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-blue-600">Bank BCA</span>
                        <span class="font-black text-blue-900 text-sm tracking-widest">1234-5678-90</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-blue-600">Atas Nama</span>
                        <span class="font-black text-blue-900 text-xs uppercase tracking-wide">PT Laundry Indonesia</span>
                    </div>
                    <div class="pt-1 border-t border-blue-100">
                        <p class="text-[10px] text-blue-500 font-bold leading-relaxed">
                            Sertakan kode pesanan <span class="text-blue-900">#{{ $order->order_code }}</span>
                            pada keterangan transfer.
                        </p>
                    </div>
                </div>

                {{-- Status Pembayaran Saat Ini --}}
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Status Pembayaran</p>
                    @php
                        $psMap = [
                            'unpaid'  => ['label' => 'Belum Dibayar',          'class' => 'bg-rose-100 text-rose-600'],
                            'pending' => ['label' => 'Menunggu Verifikasi',    'class' => 'bg-amber-100 text-amber-600'],
                            'paid'    => ['label' => 'Lunas ✓',               'class' => 'bg-emerald-100 text-emerald-600'],
                            'failed'  => ['label' => 'Ditolak — Upload Ulang', 'class' => 'bg-red-100 text-red-600'],
                        ];
                        $ps = $psMap[$order->payment_status] ?? ['label' => $order->payment_status, 'class' => 'bg-slate-100 text-slate-500'];
                    @endphp
                    <span class="inline-block px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $ps['class'] }}">
                        {{ $ps['label'] }}
                    </span>
                </div>

                {{-- Bukti yang sudah diupload sebelumnya --}}
                @if($order->payment && $order->payment->proof_image)
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Bukti Dikirim Sebelumnya</p>
                    <img src="{{ Storage::disk('public')->url($order->payment->proof_image) }}"
                         alt="Bukti Pembayaran"
                         class="w-full rounded-xl object-cover max-h-52 border border-slate-200">
                    <p class="text-[10px] text-slate-400 font-medium mt-2 text-center">
                        Diupload {{ $order->payment->updated_at->format('d M Y, H:i') }} WIB
                    </p>
                </div>
                @endif

            </div>

            {{-- ══════════════════════════════
                 KOLOM KANAN: Form Upload
            ══════════════════════════════ --}}
            <div class="bg-slate-900 p-8 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-48 h-48 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

                @if($order->payment_status === 'paid')
                {{-- Sudah lunas: tampilkan pesan, bukan form --}}
                <div class="relative flex flex-col items-center justify-center h-full py-12 text-center">
                    <div class="w-20 h-20 rounded-full bg-emerald-500/20 flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-white mb-2">Pembayaran Lunas!</h3>
                    <p class="text-slate-400 text-sm font-medium leading-relaxed">
                        Pembayaran untuk pesanan ini telah dikonfirmasi oleh admin.
                    </p>
                    <a href="{{ route('customer.orders.show', $order) }}"
                       class="mt-6 inline-block bg-emerald-600 text-white px-6 py-3 rounded-xl font-black text-sm hover:bg-emerald-700 transition">
                        Lihat Detail Pesanan
                    </a>
                </div>

                @else
                @if($snapToken)
                {{-- Pembayaran Instan via Midtrans --}}
                <div class="mb-5 p-6 bg-slate-800 rounded-3xl border border-slate-700 space-y-3">
                    <h4 class="text-xs font-black text-blue-400 uppercase tracking-widest">
                        💳 Pembayaran Instan (Midtrans)
                    </h4>
                    <p class="text-[11px] text-slate-400 font-medium leading-relaxed">
                        Bayar secara otomatis menggunakan QRIS (GoPay, OVO), Transfer Bank (Virtual Account) tanpa menutup halaman ini.
                    </p>
                    <button type="button"
                            id="payWithMidtransBtn"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-2xl font-black text-sm transition shadow-lg shadow-blue-900/40 active:scale-95 flex items-center justify-center gap-2">
                        Bayar via Midtrans
                    </button>
                </div>
                @endif

                {{-- Pembayaran Instan via Xendit --}}
                <div class="mb-8 p-6 bg-slate-800 rounded-3xl border border-slate-700 space-y-3">
                    <h4 class="text-xs font-black text-purple-400 uppercase tracking-widest">
                        💳 Pembayaran Instan (Xendit)
                    </h4>
                    <p class="text-[11px] text-slate-400 font-medium leading-relaxed">
                        Bayar dengan aman menggunakan Virtual Account, QRIS, E-Wallet, atau gerai retail (Alfamart) melalui tagihan Xendit.
                    </p>
                    <a href="{{ route('customer.orders.xendit-checkout', $order) }}"
                       class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3.5 rounded-2xl font-black text-sm transition shadow-lg shadow-purple-900/40 active:scale-95 flex items-center justify-center gap-2">
                        Bayar via Xendit
                    </a>
                </div>

                {{-- Divider --}}
                <div class="relative flex items-center justify-center my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-700/60"></div>
                    </div>
                    <span class="relative px-4 bg-slate-900 text-slate-500 text-[10px] font-black uppercase tracking-[0.2em]">
                        atau upload bukti manual
                    </span>
                </div>

                {{-- Form upload bukti --}}
                <h3 class="relative text-xl font-black mb-8 italic">Konfirmasi Pembayaran</h3>

                <form action="{{ route('customer.orders.payment.store', $order) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="relative space-y-6"
                      id="paymentForm">
                    @csrf

                    {{-- Pilih Metode Pembayaran --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">
                            Metode Pembayaran
                        </label>
                        <select name="payment_method"
                                id="payment_method"
                                class="w-full bg-slate-800 border border-slate-700 rounded-2xl px-5 py-4 text-white font-bold focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                🏦 Bank Transfer
                            </option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                                💵 Cash on Delivery / Pickup
                            </option>
                            <option value="qris" {{ old('payment_method') == 'qris' ? 'selected' : '' }}>
                                📱 QRIS
                            </option>
                            <option value="ewallet" {{ old('payment_method') == 'ewallet' ? 'selected' : '' }}>
                                💳 E-Wallet
                            </option>
                        </select>
                    </div>

                    {{-- Upload Bukti Pembayaran --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">
                            Bukti Pembayaran <span class="text-rose-400">*</span>
                            <span class="normal-case font-medium text-slate-500 ml-1">(JPG/PNG/WEBP, maks. 2 MB)</span>
                        </label>

                        {{-- Drop Zone --}}
                        <div class="relative group" id="dropZone">
                            <input type="file"
                                   name="proof_of_payment"
                                   id="proof_of_payment"
                                   accept="image/jpeg,image/jpg,image/png,image/webp"
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                   required>
                            <div id="dropZoneUI"
                                 class="border-2 border-dashed border-slate-700 rounded-2xl p-8 flex flex-col items-center justify-center text-center group-hover:border-blue-500 transition-all duration-200 min-h-[140px]">
                                <svg id="uploadIcon" class="w-10 h-10 text-slate-600 mb-3 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <p id="dropZoneText" class="text-xs font-bold text-slate-500 group-hover:text-slate-300 transition-colors">
                                    Klik atau seret gambar ke sini
                                </p>
                                <p class="text-[10px] text-slate-600 mt-1">JPG, PNG, WEBP — maks. 2 MB</p>
                            </div>
                        </div>

                        {{-- Preview gambar yang dipilih --}}
                        <div id="previewContainer" class="hidden mt-4">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Preview</p>
                            <div class="relative">
                                <img id="previewImage"
                                     src=""
                                     alt="Preview Bukti"
                                     class="w-full rounded-xl object-cover max-h-52 border-2 border-slate-700">
                                <button type="button"
                                        id="removePreview"
                                        class="absolute top-2 right-2 w-7 h-7 bg-rose-600 rounded-full flex items-center justify-center hover:bg-rose-700 transition shadow-lg">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <p id="fileName" class="text-[10px] text-slate-500 font-bold mt-2 truncate"></p>
                        </div>
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit"
                            id="submitBtn"
                            class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-blue-700 transition shadow-xl shadow-blue-900/50 active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        KIRIM BUKTI PEMBAYARAN
                    </button>

                    <p class="text-[10px] text-center text-slate-500 font-bold uppercase tracking-[0.2em]">
                        Verifikasi dalam 10–15 menit kerja
                    </p>
                </form>
                @endif

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input          = document.getElementById('proof_of_payment');
    const dropZoneUI     = document.getElementById('dropZoneUI');
    const dropZoneText   = document.getElementById('dropZoneText');
    const uploadIcon     = document.getElementById('uploadIcon');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage   = document.getElementById('previewImage');
    const fileNameEl     = document.getElementById('fileName');
    const removeBtn      = document.getElementById('removePreview');

    if (!input) return; // halaman sudah paid, tidak ada form

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(1) + ' MB';
    }

    function showPreview(file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImage.src = e.target.result;
            previewContainer.classList.remove('hidden');
            fileNameEl.textContent = file.name + ' (' + formatBytes(file.size) + ')';
            dropZoneText.textContent = '✓ File dipilih — klik untuk ganti';
            dropZoneUI.classList.add('border-blue-500', 'border-solid');
            dropZoneUI.classList.remove('border-dashed', 'border-slate-700');
        };
        reader.readAsDataURL(file);
    }

    function resetPreview() {
        previewImage.src = '';
        previewContainer.classList.add('hidden');
        fileNameEl.textContent = '';
        dropZoneText.textContent = 'Klik atau seret gambar ke sini';
        dropZoneUI.classList.remove('border-blue-500', 'border-solid');
        dropZoneUI.classList.add('border-dashed', 'border-slate-700');
        // Reset input file
        input.value = '';
    }

    // Saat file dipilih
    input.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            showPreview(this.files[0]);
        }
    });

    // Tombol hapus preview
    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            resetPreview();
        });
    }

    // Drag & drop visual feedback
    const dropZone = document.getElementById('dropZone');
    if (dropZone) {
        ['dragenter', 'dragover'].forEach(ev => {
            dropZone.addEventListener(ev, e => {
                e.preventDefault();
                dropZoneUI.classList.add('border-blue-500', 'bg-slate-800/50');
            });
        });
        ['dragleave', 'drop'].forEach(ev => {
            dropZone.addEventListener(ev, e => {
                e.preventDefault();
                dropZoneUI.classList.remove('border-blue-500', 'bg-slate-800/50');
            });
        });
    }
    // Integrasi Midtrans
    const payBtn = document.getElementById('payWithMidtransBtn');
    if (payBtn) {
        payBtn.addEventListener('click', function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    window.location.href = "{{ route('customer.orders.show', $order) }}?payment=success";
                },
                onPending: function(result){
                    window.location.reload();
                },
                onError: function(result){
                    window.location.reload();
                },
                onClose: function(){
                    // user closed popup
                }
            });
        });
    }
});
</script>
@endsection
