@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">

    {{-- ── 1. TITLE HEADER ── --}}
    <div class="mb-10">
        <h1 class="text-3xl font-black text-slate-800">Buat Pesanan Laundry</h1>
        <p class="text-slate-500 font-medium mt-1">Pilih layanan, isi detail cucian, dan buat pesanan Anda.</p>
    </div>

    {{-- ── 2. PROGRESS STEP BAR ── --}}
    <div class="flex items-center justify-start gap-4 md:gap-6 mb-10 text-xs font-black text-slate-400 overflow-x-auto pb-3">
        <div class="flex items-center gap-2 text-blue-600 flex-shrink-0">
            <span class="w-6 h-6 rounded-full bg-blue-600 text-white flex items-center justify-center text-[10px] font-black">1</span>
            <span>Pilih Layanan</span>
        </div>
        <div class="h-0.5 w-8 bg-slate-100 flex-shrink-0"></div>
        <div class="flex items-center gap-2 text-slate-700 flex-shrink-0">
            <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center text-[10px] font-black">2</span>
            <span>Detail Cucian</span>
        </div>
        <div class="h-0.5 w-8 bg-slate-100 flex-shrink-0"></div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-[10px] font-black">3</span>
            <span>Ringkasan</span>
        </div>
        <div class="h-0.5 w-8 bg-slate-100 flex-shrink-0"></div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-[10px] font-black">4</span>
            <span>Konfirmasi</span>
        </div>
    </div>

    {{-- ── ALERT ERROR VALIDATION ── --}}
    @if($errors->any())
    <div class="mb-8 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl p-5">
        <p class="font-black text-sm mb-2">⚠ Perbaiki kesalahan berikut:</p>
        <ul class="list-disc list-inside text-xs font-semibold space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- ── 3. FORM MAIN GRID ── --}}
    <form action="{{ route('customer.orders.store') }}" method="POST" id="orderForm">
        @csrf
        
        <div class="flex flex-col lg:flex-row gap-10">
            
            {{-- LEFT COLUMN: Forms --}}
            <div class="lg:w-2/3 space-y-8">
                
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
                    
                    {{-- Select Service Cards --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 ml-1">Pilih Layanan</label>
                        @if($services->isEmpty())
                            <p class="text-slate-400 italic text-xs">Belum ada layanan aktif saat ini.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @php
                                    $descriptions = [
                                        'Cuci Kering'  => 'Dicuci dengan mesin modern dan dikeringkan.',
                                        'Cuci Setrika' => 'Cuci bersih dan rapi siap pakai.',
                                        'Express'      => 'Layanan cepat 1 hari selesai.',
                                    ];
                                    $icons = [
                                        'Cuci Kering'  => '🧺',
                                        'Cuci Setrika' => '👔',
                                        'Express'      => '⚡',
                                    ];
                                @endphp
                                @foreach($services as $service)
                                <label class="service-card relative flex flex-col p-6 rounded-[2rem] border-2 cursor-pointer transition-all select-none
                                    {{ old('service_id') == $service->id ? 'border-blue-600 bg-blue-50/20 shadow-lg shadow-blue-50/50' : 'border-slate-100 hover:bg-slate-50' }}">
                                    
                                    {{-- Radio input hidden --}}
                                    <input type="radio" name="service_id" value="{{ $service->id }}"
                                           data-price="{{ $service->price }}"
                                           data-name="{{ $service->service_name }}"
                                           data-estimated="{{ $service->estimated_days }}"
                                           class="sr-only service-radio"
                                           {{ old('service_id') == $service->id ? 'checked' : '' }}
                                           required>
                                    
                                    {{-- Checkmark icon top right --}}
                                    <div class="absolute top-4 right-4 w-5 h-5 rounded-full border-2 border-slate-200 flex items-center justify-center bg-white transition-all checkmark-badge
                                        {{ old('service_id') == $service->id ? 'bg-blue-600 border-blue-600' : 'border-slate-200' }}">
                                        <svg class="w-3 h-3 text-white checkmark-svg {{ old('service_id') == $service->id ? '' : 'hidden' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>

                                    {{-- Service icon --}}
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4">
                                        {{ $icons[$service->service_name] ?? '👕' }}
                                    </div>

                                    <h4 class="font-black text-slate-800 leading-tight">{{ $service->service_name }}</h4>
                                    <p class="text-[11px] text-slate-400 mt-2 font-medium leading-relaxed flex-grow">
                                        {{ $descriptions[$service->service_name] ?? $service->description }}
                                    </p>
                                    <p class="text-sm font-black text-blue-600 mt-4">
                                        Rp{{ number_format($service->price, 0, ',', '.') }}<span class="text-slate-400 text-[10px] font-bold"> / kg</span>
                                    </p>
                                </label>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Weight input & Date Picker --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Weight increment / decrement --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Berat Cucian (Kg)</label>
                            <div class="flex items-center gap-3">
                                <div class="flex items-center border border-slate-200 rounded-2xl overflow-hidden bg-slate-50 w-36">
                                    <button type="button" id="btnMinus" class="w-10 h-12 flex items-center justify-center font-black text-slate-500 hover:bg-slate-100 transition active:scale-90 select-none">-</button>
                                    <input type="number" name="weight" id="weight" step="1" min="1" max="100" value="{{ old('weight', 5) }}" 
                                           class="w-16 h-12 border-0 bg-transparent text-center font-black text-slate-800 focus:ring-0 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                    <button type="button" id="btnPlus" class="w-10 h-12 flex items-center justify-center font-black text-slate-500 hover:bg-slate-100 transition active:scale-90 select-none">+</button>
                                </div>
                                <span class="bg-blue-50 text-blue-600 rounded-xl px-3 py-1.5 text-xs font-black uppercase tracking-wider">Minimal 1kg</span>
                            </div>
                        </div>

                        {{-- Date Pickup --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Tanggal Pickup</label>
                            <div class="relative">
                                <input type="date" name="pickup_date" id="pickup_date"
                                       value="{{ old('pickup_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full px-5 py-3 border border-slate-200 rounded-2xl font-black text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                            </div>
                        </div>
                    </div>

                    {{-- Address Pickup --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Alamat Pickup</label>
                        <select name="pickup_address" id="pickup_address"
                                class="w-full px-5 py-4 border border-slate-200 rounded-2xl font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                            <option value="{{ auth()->user()->customer?->address }}">{{ auth()->user()->customer?->address }}</option>
                        </select>
                    </div>

                    {{-- Tipe Pembayaran --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Tipe Pembayaran</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Prepaid Card --}}
                            <label class="relative flex items-center p-5 bg-white border border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-50 transition duration-150 payment-type-card" id="cardPrepaid">
                                <input type="radio" name="payment_type" value="prepaid" class="w-4.5 h-4.5 text-blue-600 border-slate-300 focus:ring-blue-500 mr-4" {{ old('payment_type', 'prepaid') === 'prepaid' ? 'checked' : '' }} required>
                                <div>
                                    <span class="block text-xs font-black text-slate-800 leading-none">Bayar Sekarang</span>
                                    <span class="block text-[10px] text-slate-400 font-bold mt-2 leading-relaxed">Cucian baru akan dicuci setelah pembayaran Anda diverifikasi oleh admin.</span>
                                </div>
                            </label>
                            {{-- Postpaid Card --}}
                            <label class="relative flex items-center p-5 bg-white border border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-50 transition duration-150 payment-type-card" id="cardPostpaid">
                                <input type="radio" name="payment_type" value="postpaid" class="w-4.5 h-4.5 text-blue-600 border-slate-300 focus:ring-blue-500 mr-4" {{ old('payment_type') === 'postpaid' ? 'checked' : '' }}>
                                <div>
                                    <span class="block text-xs font-black text-slate-800 leading-none">Bayar Setelah Laundry Selesai</span>
                                    <span class="block text-[10px] text-slate-400 font-bold mt-2 leading-relaxed">Cucian langsung diproses. Pembayaran wajib dilunasi setelah laundry selesai.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Daftar Pakaian --}}
                    <div class="border-t border-slate-100 pt-6">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Daftar Pakaian</label>
                        <p class="text-xs text-slate-400 font-bold mb-4 ml-1">Masukkan rincian pakaian untuk menghindari risiko tertukar atau hilang.</p>
                        
                        <div id="itemsContainer" class="space-y-3">
                            {{-- Baris item pakaian akan dimasukkan di sini oleh JS --}}
                        </div>

                        <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50 p-5 rounded-2xl border border-slate-100">
                            <button type="button" id="btnAddItem" class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-5 py-2.5 rounded-xl text-xs font-black hover:bg-blue-600 hover:text-white transition shadow-sm select-none">
                                <span>➕</span> Tambah Pakaian
                            </button>
                            <div class="text-right">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Total Pieces</span>
                                <span class="text-xl font-black text-slate-800" id="displayTotalPieces">0</span>
                                <input type="hidden" name="total_pieces" id="total_pieces" value="0">
                            </div>
                        </div>
                    </div>

                    {{-- Additional Notes --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Contoh: Pakaian kerja, kemeja putih, dan celana bahan. Harap setrika rapi."
                                  class="w-full px-5 py-4 border border-slate-200 rounded-2xl font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition resize-none">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Bottom Navigation Buttons --}}
                    <div class="pt-6 border-t border-slate-100 flex justify-between items-center gap-4">
                        <a href="{{ route('dashboard') }}" 
                           class="inline-flex items-center justify-center gap-2 border border-slate-200 text-slate-600 text-xs font-black px-6 py-4 rounded-2xl hover:bg-slate-50 transition active:scale-95">
                            ← Kembali
                        </a>
                        <button type="submit" id="submitBtn" 
                                class="bg-blue-600 text-white px-8 py-4 rounded-2xl font-black text-xs hover:bg-blue-700 transition shadow-lg shadow-blue-100 flex items-center gap-2 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                            Lanjutkan →
                        </button>
                    </div>

                </div>

            </div>

            {{-- RIGHT COLUMN: Order Summary Card --}}
            <div class="lg:w-1/3">
                <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm flex flex-col justify-between sticky top-24">
                    <div>
                        <h3 class="text-lg font-black text-slate-800 mb-6 border-l-4 border-blue-600 pl-4">Ringkasan Pesanan</h3>
                        
                        {{-- Basket Image --}}
                        <div class="bg-slate-50 rounded-2xl p-6 flex justify-center mb-6 text-5xl">
                            🧺
                        </div>

                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center text-xs font-bold text-slate-500">
                                <span>Layanan</span>
                                <span class="font-black text-slate-800 text-right" id="summaryServiceName">— Pilih layanan</span>
                            </div>
                            <div class="flex justify-between items-center text-xs font-bold text-slate-500">
                                <span>Berat</span>
                                <span class="font-black text-slate-800"><span id="summaryWeight">5</span> Kg</span>
                            </div>
                            <div class="flex justify-between items-center text-xs font-bold text-slate-500">
                                <span>Harga / Kg</span>
                                <span class="font-black text-slate-800" id="summaryPricePerKg">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center text-xs font-bold text-slate-500">
                                <span>Subtotal</span>
                                <span class="font-black text-slate-800" id="summarySubtotal">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center text-xs font-bold text-slate-500 pb-4 border-b border-slate-100">
                                <span>Biaya Pickup</span>
                                <span class="font-black text-slate-800" id="summaryDeliveryFee">Rp 5.000</span>
                            </div>

                            <div class="pt-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Total Pembayaran</span>
                                <span class="text-3xl font-black text-blue-600 mt-1 block" id="summaryTotal">Rp 5.000</span>
                            </div>
                        </div>

                        {{-- Estimation banner --}}
                        <div id="estimationBanner" class="hidden bg-blue-50/50 border border-blue-100/50 rounded-2xl p-4 flex items-start gap-3 mb-6">
                            <span class="text-lg">📅</span>
                            <div>
                                <p class="text-[9px] font-black text-blue-400 uppercase tracking-widest">Estimasi Selesai</p>
                                <p class="text-xs font-black text-slate-800 mt-0.5" id="summaryEstimationText">—</p>
                            </div>
                        </div>

                        {{-- Security Banner --}}
                        <div class="bg-emerald-50/30 border border-emerald-100/50 rounded-2xl p-4 flex items-center gap-3">
                            <span class="text-emerald-500 text-lg">🛡️</span>
                            <p class="text-[10px] font-bold text-slate-500">Pesanan Anda dijamin aman dan tepat waktu.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const serviceRadios  = document.querySelectorAll('.service-radio');
    const weightInput    = document.getElementById('weight');
    const btnMinus       = document.getElementById('btnMinus');
    const btnPlus        = document.getElementById('btnPlus');
    const submitBtn      = document.getElementById('submitBtn');
    const pickupDate     = document.getElementById('pickup_date');

    const elServiceName  = document.getElementById('summaryServiceName');
    const elPricePerKg   = document.getElementById('summaryPricePerKg');
    const elWeight       = document.getElementById('summaryWeight');
    const elSubtotal     = document.getElementById('summarySubtotal');
    const elTotal        = document.getElementById('summaryTotal');
    const estBanner      = document.getElementById('estimationBanner');
    const estText        = document.getElementById('summaryEstimationText');

    const deliveryFee = 5000;

    function formatRupiah(number) {
        return 'Rp' + Math.round(number).toLocaleString('id-ID');
    }

    function formatDateIndonesian(dateString) {
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const date = new Date(dateString);
        if (isNaN(date)) return '—';
        return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }

    function updateSummary() {
        const selectedRadio = document.querySelector('.service-radio:checked');
        const weight = parseFloat(weightInput.value) || 0;

        // Reset visual cards styling
        document.querySelectorAll('.service-card').forEach(card => {
            card.classList.remove('border-blue-600', 'bg-blue-50/20', 'shadow-lg', 'shadow-blue-50/50');
            card.classList.add('border-slate-100');
            card.querySelector('.checkmark-badge').classList.remove('bg-blue-600', 'border-blue-600');
            card.querySelector('.checkmark-badge').classList.add('border-slate-200');
            card.querySelector('.checkmark-svg').classList.add('hidden');
        });

        elWeight.textContent = weight;

        if (selectedRadio) {
            const price     = parseFloat(selectedRadio.dataset.price) || 0;
            const name      = selectedRadio.dataset.name || '';
            const estDays   = parseInt(selectedRadio.dataset.estimated) || 1;
            const subtotal  = price * weight;
            const totalBill = subtotal + deliveryFee;

            // Update Summary Text
            elServiceName.textContent = name;
            elPricePerKg.textContent  = formatRupiah(price);
            elSubtotal.textContent    = formatRupiah(subtotal);
            elTotal.textContent       = formatRupiah(totalBill);

            // Calculate Estimated completion
            const pickup = pickupDate.value ? new Date(pickupDate.value) : new Date();
            pickup.setDate(pickup.getDate() + estDays);
            
            estText.textContent = `${formatDateIndonesian(pickup)} (${estDays} Hari)`;
            estBanner.classList.remove('hidden');

            // Apply selected card styling
            const selectedCard = selectedRadio.closest('.service-card');
            selectedCard.classList.add('border-blue-600', 'bg-blue-50/20', 'shadow-lg', 'shadow-blue-50/50');
            selectedCard.classList.remove('border-slate-100');
            selectedCard.querySelector('.checkmark-badge').classList.add('bg-blue-600', 'border-blue-600');
            selectedCard.querySelector('.checkmark-badge').classList.remove('border-slate-200');
            selectedCard.querySelector('.checkmark-svg').classList.remove('hidden');

            // Enable submit
            submitBtn.disabled = false;
        } else {
            elServiceName.textContent = '— Pilih layanan';
            elPricePerKg.textContent  = 'Rp0';
            elSubtotal.textContent    = 'Rp0';
            elTotal.textContent       = formatRupiah(deliveryFee);
            estBanner.classList.add('hidden');
            submitBtn.disabled        = true;
        }
    }

    // Weight Increment/Decrement Handlers
    btnMinus.addEventListener('click', function () {
        const current = parseInt(weightInput.value) || 1;
        if (current > 1) {
            weightInput.value = current - 1;
            updateSummary();
        }
    });

    btnPlus.addEventListener('click', function () {
        const current = parseInt(weightInput.value) || 0;
        weightInput.value = current + 1;
        updateSummary();
    });

    serviceRadios.forEach(radio => radio.addEventListener('change', updateSummary));
    weightInput.addEventListener('input', updateSummary);
    pickupDate.addEventListener('change', updateSummary);

    function updatePaymentTypeCards() {
        document.querySelectorAll('.payment-type-card').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio.checked) {
                card.classList.add('border-blue-600', 'bg-blue-50/20', 'shadow-lg', 'shadow-blue-50/50');
                card.classList.remove('border-slate-200');
            } else {
                card.classList.remove('border-blue-600', 'bg-blue-50/20', 'shadow-lg', 'shadow-blue-50/50');
                card.classList.add('border-slate-200');
            }
        });
    }

    // Daftar Pakaian (Dynamic rows)
    const itemsContainer = document.getElementById('itemsContainer');
    const btnAddItem = document.getElementById('btnAddItem');
    const displayTotalPieces = document.getElementById('displayTotalPieces');
    const hiddenTotalPieces = document.getElementById('total_pieces');
    let itemIndex = 0;

    function createItemRow(itemName = '', qty = 1) {
        const index = itemIndex++;
        const row = document.createElement('div');
        row.className = 'flex items-center gap-3 item-row bg-slate-50/50 p-4 rounded-2xl border border-slate-100 transition-all';
        row.innerHTML = `
            <div class="flex-1">
                <input type="text" name="items[${index}][item_name]" value="${itemName}" placeholder="Contoh: Kaos, Celana, Jaket" required
                       class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl font-bold text-slate-700 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
            </div>
            <div class="w-32 flex items-center border border-slate-200 rounded-xl bg-white overflow-hidden">
                <button type="button" class="w-8 h-9 flex items-center justify-center font-black text-slate-500 hover:bg-slate-50 btn-qty-minus select-none">-</button>
                <input type="number" name="items[${index}][quantity]" value="${qty}" min="1" max="100" required
                       class="w-16 h-9 border-0 bg-transparent text-center font-black text-slate-800 focus:ring-0 focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none text-xs qty-input">
                <button type="button" class="w-8 h-9 flex items-center justify-center font-black text-slate-500 hover:bg-slate-50 btn-qty-plus select-none">+</button>
            </div>
            <button type="button" class="p-2.5 text-rose-500 hover:bg-rose-50 rounded-xl transition btn-remove-row">
                🗑️
            </button>
        `;

        // Quantity Minus
        row.querySelector('.btn-qty-minus').addEventListener('click', function() {
            const input = row.querySelector('.qty-input');
            const val = parseInt(input.value) || 1;
            if (val > 1) {
                input.value = val - 1;
                calculateTotalPieces();
            }
        });

        // Quantity Plus
        row.querySelector('.btn-qty-plus').addEventListener('click', function() {
            const input = row.querySelector('.qty-input');
            const val = parseInt(input.value) || 0;
            input.value = val + 1;
            calculateTotalPieces();
        });

        row.querySelector('.qty-input').addEventListener('input', calculateTotalPieces);

        row.querySelector('.btn-remove-row').addEventListener('click', function() {
            row.remove();
            calculateTotalPieces();
        });

        itemsContainer.appendChild(row);
        calculateTotalPieces();
    }

    function calculateTotalPieces() {
        let total = 0;
        document.querySelectorAll('.qty-input').forEach(input => {
            total += parseInt(input.value) || 0;
        });
        displayTotalPieces.textContent = total;
        hiddenTotalPieces.value = total;
    }

    btnAddItem.addEventListener('click', () => createItemRow('', 1));

    // Tambahkan 1 baris pertama secara default
    createItemRow('', 1);

    updatePaymentTypeCards();

    // Initial load call
    updateSummary();
});
</script>
@endsection
