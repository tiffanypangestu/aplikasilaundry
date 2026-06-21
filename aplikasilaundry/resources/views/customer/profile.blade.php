@extends('layouts.customer')

@section('content')
<div class="px-4 pb-24">

    {{-- ── Header ── --}}
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-black text-slate-800">Profil Saya</h1>
        <p class="text-slate-500 font-medium mt-1">Kelola informasi akun dan keamanan Anda.</p>
    </div>

    {{-- ══ FLASH MESSAGES ══ --}}
    @if(session('success_profile'))
    <div class="max-w-5xl mx-auto mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-bold flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        {{ session('success_profile') }}
    </div>
    @endif

    @if(session('success_password'))
    <div class="max-w-5xl mx-auto mb-6 bg-blue-50 border border-blue-200 text-blue-700 px-6 py-4 rounded-2xl font-bold flex items-center gap-3">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        {{ session('success_password') }}
    </div>
    @endif

    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ══════════════════════════════════════════
             KOLOM KIRI — Kartu Profil + Statistik
        ══════════════════════════════════════════ --}}
        <div class="lg:col-span-1 space-y-6">

            {{-- Avatar & Info --}}
            <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col items-center text-center">
                {{-- Avatar dari UI-Avatars --}}
                <div class="relative mb-5">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff&size=200&bold=true"
                         alt="Avatar {{ $user->name }}"
                         class="w-28 h-28 rounded-full border-4 border-white shadow-xl">
                    <div class="absolute bottom-1 right-1 w-5 h-5 bg-emerald-500 border-2 border-white rounded-full"></div>
                </div>
                <h2 class="text-xl font-black text-slate-800 leading-tight">{{ $user->name }}</h2>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mt-1">Customer</p>

                {{-- Info rows --}}
                <div class="mt-6 w-full space-y-3">
                    <div class="p-3 bg-slate-50 rounded-2xl flex items-center gap-3 text-left">
                        <span class="text-base">📧</span>
                        <div class="min-w-0">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Email</p>
                            <p class="text-xs font-bold text-slate-700 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-2xl flex items-center gap-3 text-left">
                        <span class="text-base">📞</span>
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Telepon</p>
                            <p class="text-xs font-bold text-slate-700">{{ $user->phone ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-2xl flex items-start gap-3 text-left">
                        <span class="text-base mt-0.5">📍</span>
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Alamat</p>
                            <p class="text-xs font-bold text-slate-700 leading-relaxed">{{ $user->customer?->address ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik Pesanan --}}
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Statistik Pesanan</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-xs font-bold text-slate-500">Total Pesanan</span>
                        <span class="text-lg font-black text-slate-800">{{ $stats['total_orders'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-50">
                        <span class="text-xs font-bold text-slate-500">Sedang Diproses</span>
                        <span class="text-lg font-black text-amber-600">{{ $stats['pending_orders'] }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-xs font-bold text-slate-500">Selesai</span>
                        <span class="text-lg font-black text-emerald-600">{{ $stats['finished_orders'] }}</span>
                    </div>
                </div>
                <a href="{{ route('customer.orders.index') }}"
                   class="mt-4 w-full inline-flex items-center justify-center gap-2 border border-slate-200 text-slate-600 text-xs font-black py-2.5 rounded-xl hover:bg-slate-50 transition">
                    Lihat Riwayat Pesanan
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        </div>

        {{-- ══════════════════════════════════════════
             KOLOM KANAN — Form Edit + Ganti Password
        ══════════════════════════════════════════ --}}
        <div class="lg:col-span-2 space-y-8">

            {{-- ── SECTION 1: Edit Data Profil ── --}}
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm" id="edit-profil">
                <h3 class="text-xl font-black text-slate-800 mb-8 border-l-4 border-blue-600 pl-4">
                    Edit Data Profil
                </h3>

                <form action="{{ route('customer.profile.update') }}"
                      method="POST"
                      class="space-y-6">
                    @csrf
                    @method('PATCH')

                    {{-- Error bag profil --}}
                    @if($errors->hasAny(['name','email','phone','address']))
                    <div class="bg-rose-50 border border-rose-200 rounded-2xl px-5 py-4">
                        <p class="text-xs font-black text-rose-600 mb-2">⚠ Perbaiki kesalahan berikut:</p>
                        <ul class="list-disc list-inside text-xs text-rose-600 font-medium space-y-1">
                            @foreach(['name','email','phone','address'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Nama & Email --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                                Nama Lengkap <span class="text-rose-400">*</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition
                                       @error('name') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                            @error('name')
                            <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                                Email <span class="text-rose-400">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full px-5 py-3.5 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition
                                       @error('email') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                            @error('email')
                            <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Nomor Telepon --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Nomor Telepon <span class="text-rose-400">*</span>
                        </label>
                        <input type="text"
                               name="phone"
                               id="phone"
                               value="{{ old('phone', $user->phone) }}"
                               placeholder="Contoh: 0812-3456-7890"
                               class="w-full px-5 py-3.5 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition
                                   @error('phone') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                        @error('phone')
                        <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Alamat Penjemputan <span class="text-rose-400">*</span>
                        </label>
                        <textarea name="address"
                                  id="address"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap termasuk RT/RW, kelurahan, kecamatan…"
                                  class="w-full px-5 py-3.5 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition resize-none
                                      @error('address') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">{{ old('address', $user->customer?->address) }}</textarea>
                        @error('address')
                        <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit"
                                class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black hover:bg-blue-700 transition shadow-lg shadow-blue-100 active:scale-95 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            SIMPAN PERUBAHAN
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── SECTION 2: Ganti Password ── --}}
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm" id="ganti-password">
                <h3 class="text-xl font-black text-slate-800 mb-2 border-l-4 border-slate-800 pl-4">
                    Ganti Password
                </h3>
                <p class="text-xs text-slate-400 font-medium mb-8 ml-5">
                    Password minimal 8 karakter, harus mengandung huruf besar, huruf kecil, dan angka.
                </p>

                <form action="{{ route('customer.profile.password') }}"
                      method="POST"
                      class="space-y-5">
                    @csrf
                    @method('PATCH')

                    {{-- Error bag password --}}
                    @if($errors->hasAny(['current_password','password']))
                    <div class="bg-rose-50 border border-rose-200 rounded-2xl px-5 py-4">
                        <p class="text-xs font-black text-rose-600 mb-2">⚠ Perbaiki kesalahan berikut:</p>
                        <ul class="list-disc list-inside text-xs text-rose-600 font-medium space-y-1">
                            @foreach(['current_password','password'] as $field)
                                @error($field)
                                    <li>{{ $message }}</li>
                                @enderror
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Password Saat Ini --}}
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                            Password Saat Ini <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <input type="password"
                                   name="current_password"
                                   id="current_password"
                                   class="w-full px-5 py-3.5 pr-12 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition
                                       @error('current_password') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                            <button type="button" onclick="togglePassword('current_password', this)"
                                    class="absolute inset-y-0 right-4 flex items-center text-slate-300 hover:text-slate-500 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                        <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru & Konfirmasi --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                                Password Baru <span class="text-rose-400">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       name="password"
                                       id="new_password"
                                       class="w-full px-5 py-3.5 pr-12 rounded-2xl border font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition
                                           @error('password') border-rose-400 bg-rose-50 @else border-slate-200 @enderror">
                                <button type="button" onclick="togglePassword('new_password', this)"
                                        class="absolute inset-y-0 right-4 flex items-center text-slate-300 hover:text-slate-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                            <p class="mt-1 text-xs text-rose-500 font-bold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">
                                Konfirmasi Password <span class="text-rose-400">*</span>
                            </label>
                            <div class="relative">
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="w-full px-5 py-3.5 pr-12 rounded-2xl border border-slate-200 font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition">
                                <button type="button" onclick="togglePassword('password_confirmation', this)"
                                        class="absolute inset-y-0 right-4 flex items-center text-slate-300 hover:text-slate-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Indikator kekuatan password --}}
                    <div id="strengthWrapper" class="hidden">
                        <div class="flex gap-1.5 mb-1">
                            <div class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors" id="bar1"></div>
                            <div class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors" id="bar2"></div>
                            <div class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors" id="bar3"></div>
                            <div class="h-1.5 flex-1 rounded-full bg-slate-200 transition-colors" id="bar4"></div>
                        </div>
                        <p id="strengthLabel" class="text-[10px] font-black text-slate-400"></p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button type="submit"
                                class="bg-slate-800 text-white px-10 py-4 rounded-2xl font-black hover:bg-slate-900 transition shadow-lg shadow-slate-200 active:scale-95 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            GANTI PASSWORD
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
// ── Toggle show/hide password ──────────────────────────
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.classList.toggle('text-blue-500', isPassword);
    btn.classList.toggle('text-slate-300', !isPassword);
}

// ── Indikator kekuatan password ───────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const pwInput       = document.getElementById('new_password');
    const strengthWrap  = document.getElementById('strengthWrapper');
    const bars          = [
        document.getElementById('bar1'),
        document.getElementById('bar2'),
        document.getElementById('bar3'),
        document.getElementById('bar4'),
    ];
    const label = document.getElementById('strengthLabel');

    if (!pwInput) return;

    pwInput.addEventListener('input', function () {
        const val = this.value;
        if (!val) {
            strengthWrap.classList.add('hidden');
            return;
        }
        strengthWrap.classList.remove('hidden');

        let score = 0;
        if (val.length >= 8)              score++;
        if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val))            score++;
        if (/[^a-zA-Z0-9]/.test(val))    score++;

        const colors = ['bg-rose-400', 'bg-amber-400', 'bg-yellow-400', 'bg-emerald-500'];
        const labels = ['Sangat Lemah', 'Lemah', 'Cukup', 'Kuat'];
        const textColors = ['text-rose-500', 'text-amber-500', 'text-yellow-500', 'text-emerald-600'];

        bars.forEach((bar, i) => {
            bar.className = 'h-1.5 flex-1 rounded-full transition-colors ';
            bar.className += i < score ? colors[score - 1] : 'bg-slate-200';
        });

        label.className = 'text-[10px] font-black ' + textColors[score - 1];
        label.textContent = score > 0 ? labels[score - 1] : '';
    });
});
</script>
@endsection
