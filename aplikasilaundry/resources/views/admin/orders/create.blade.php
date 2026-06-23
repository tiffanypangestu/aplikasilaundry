@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center mb-8">
        <a href="{{ route('admin.orders.index') }}" class="mr-4 p-2.5 bg-white rounded-xl shadow-sm text-slate-400 hover:text-blue-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-3xl font-black text-slate-800">Buat Pesanan Baru</h1>
            <p class="text-slate-500 mt-1">Buat pesanan laundry laundry secara manual oleh admin.</p>
        </div>
    </div>

    <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm p-8">
        <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Customer Selection --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Customer</label>
                    <select name="customer_id" id="customer_id" required
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('customer_id') border-rose-500 @enderror">
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" data-address="{{ $cust->address }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->user->name }} ({{ $cust->user->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Service Selection --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Layanan Laundry</label>
                    <select name="service_id" required
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('service_id') border-rose-500 @enderror">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($services as $svc)
                            <option value="{{ $svc->id }}" {{ old('service_id') == $svc->id ? 'selected' : '' }}>
                                {{ $svc->service_name }} (Rp {{ number_format($svc->price, 0, ',', '.') }}/Kg)
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Weight --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Berat Cucian (Kg)</label>
                    <input type="number" name="weight" step="0.1" value="{{ old('weight', 1.0) }}" required min="0.1"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('weight') border-rose-500 @enderror">
                    @error('weight') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Pickup Date --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Tanggal Jemput</label>
                    <input type="date" name="pickup_date" value="{{ old('pickup_date', now()->format('Y-m-d')) }}"
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('pickup_date') border-rose-500 @enderror">
                    @error('pickup_date') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Pickup Address --}}
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Alamat Penjemputan</label>
                <textarea name="address" id="address" rows="3" required placeholder="Masukkan alamat lengkap penjemputan..."
                    class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('address') border-rose-500 @enderror">{{ old('address') }}</textarea>
                @error('address') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Catatan Pesanan (Opsional)</label>
                <textarea name="note" rows="2" placeholder="Catatan opsional (misal: lipat rapi, jangan digantung, pisahkan kaos kaki)..."
                    class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700 @error('note') border-rose-500 @enderror">{{ old('note') }}</textarea>
                @error('note') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <hr class="border-slate-100 my-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Status Laundry --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Status Laundry</label>
                    <select name="status" required
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
                        @foreach([
                            'pending' => 'Pending',
                            'waiting_payment' => 'Waiting Payment',
                            'waiting_verification' => 'Waiting Verification',
                            'paid' => 'Paid (Terbayar)',
                            'received' => 'Received (Diterima)',
                            'washing' => 'Washing (Dicuci)',
                            'ironing' => 'Ironing (Disetrika)',
                            'finished' => 'Finished (Selesai)',
                            'ready_for_payment' => 'Ready for Payment',
                            'completed' => 'Completed (Selesai Transaksi)',
                            'cancelled' => 'Cancelled (Dibatalkan)'
                        ] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', 'pending') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tipe Pembayaran --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Tipe Pembayaran</label>
                    <select name="payment_type" required
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
                        <option value="prepaid" {{ old('payment_type', 'prepaid') === 'prepaid' ? 'selected' : '' }}>Prepaid</option>
                        <option value="postpaid" {{ old('payment_type') === 'postpaid' ? 'selected' : '' }}>Postpaid</option>
                    </select>
                </div>

                {{-- Status Pembayaran --}}
                <div>
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Status Pembayaran</label>
                    <select name="payment_status" required
                        class="w-full rounded-xl border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm font-bold text-slate-700">
                        @foreach(['unpaid' => 'Belum Dibayar', 'pending' => 'Menunggu Verifikasi', 'paid' => 'Lunas', 'failed' => 'Gagal / Ditolak'] as $val => $label)
                            <option value="{{ $val }}" {{ old('payment_status', 'unpaid') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6">
                <a href="{{ route('admin.orders.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-2xl font-bold hover:bg-slate-200 transition text-sm">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100 text-sm">
                    Buat Pesanan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const customerSelect = document.getElementById('customer_id');
    const addressTextarea = document.getElementById('address');

    customerSelect.addEventListener('change', function () {
        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        const defaultAddress = selectedOption.getAttribute('data-address');
        if (defaultAddress) {
            addressTextarea.value = defaultAddress;
        } else {
            addressTextarea.value = '';
        }
    });
});
</script>
@endsection
