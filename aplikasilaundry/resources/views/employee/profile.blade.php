@extends('layouts.employee')

@section('content')
<div class="px-2 pb-16">

    {{-- Top Header Bar --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 leading-tight">Profil Pegawai</h1>
            <p class="text-slate-400 text-sm mt-0.5">Kelola informasi profil dan akun Anda.</p>
        </div>
        
        {{-- Bell & Profile --}}
        <div class="flex items-center gap-6 self-start md:self-auto">
            {{-- Notification Bell --}}
            <div class="relative">
                <a href="{{ route('employee.notifications') }}"
                   class="block p-2.5 bg-white border border-slate-100 rounded-full shadow-sm text-slate-500 hover:text-blue-600 hover:scale-105 transition duration-200 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </a>
                @php
                    $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded-full text-[9px] font-black flex items-center justify-center border-2 border-white">
                        {{ $unreadCount }}
                    </span>
                @endif
            </div>

            {{-- Profile Header Widget --}}
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff&size=80" 
                     alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                <div class="text-left">
                    <p class="text-sm font-black text-slate-800 leading-none">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-400 font-bold mt-1">Pegawai Laundry</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Success and Error Alerts --}}
    @if (session('status') === 'profile-updated')
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-4 flex items-center gap-3 text-sm font-bold shadow-sm">
            ✓ Profil berhasil diperbarui.
        </div>
    @endif
    @if (session('status') === 'password-updated')
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl px-6 py-4 flex items-center gap-3 text-sm font-bold shadow-sm">
            ✓ Password berhasil diubah.
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl px-6 py-4 space-y-1 text-sm font-bold shadow-sm">
            @foreach($errors->all() as $error)
                <p>✗ {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Main Layout Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        
        {{-- LEFT COLUMN: Avatar & Profile summary + Emergency Contact --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Profile Card --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center">
                {{-- Avatar --}}
                <div class="relative mb-5 flex justify-center">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff&size=150" 
                         alt="Avatar" class="w-28 h-28 rounded-full border-4 border-slate-50 shadow-md">
                    <span class="absolute bottom-0 right-1 p-2 bg-blue-600 rounded-full text-white border-2 border-white cursor-pointer hover:scale-105 transition duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                </div>
                
                <h3 class="text-base font-black text-slate-800 leading-tight mb-1 text-center">{{ $user->name }}</h3>
                <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest text-center">{{ $user->employee->position ?? 'Pegawai Laundry' }}</p>
                
                {{-- Detail Fields --}}
                <div class="w-full border-t border-slate-100 pt-5 mt-5 space-y-3.5 text-xs font-bold">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">ID Pegawai</span>
                        <span class="text-slate-800">PGW-{{ sprintf('%04d', $user->id) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Tanggal Bergabung</span>
                        <span class="text-slate-800">{{ $user->created_at->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Jabatan</span>
                        <span class="text-slate-800">{{ $user->employee->position ?? 'Operator Laundry' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Peran</span>
                        <span class="text-slate-800">Pegawai</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Status Akun</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-600">
                            Aktif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Emergency Contact Card --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Kontak Darurat
                </h4>
                
                <div class="space-y-3.5 text-xs font-bold">
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-20 flex-shrink-0">Nama</span>
                        <span class="text-slate-700 text-right flex-1">Dewi Pratiwi</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-20 flex-shrink-0">Hubungan</span>
                        <span class="text-slate-700 text-right flex-1">Istri</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-slate-400 w-20 flex-shrink-0">No. Telepon</span>
                        <span class="text-slate-700 text-right flex-1">0812-3018-7891</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN: Profile forms --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- Card 1: Informasi Pribadi Form --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="text-sm font-black text-slate-800 leading-tight">Informasi Pribadi</h4>
                        <p class="text-[10px] text-slate-400 font-bold mt-0.5">Edit dan perbarui data profil diri Anda.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf @method('patch')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Name --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="nameInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap</label>
                            <input type="text" name="name" id="nameInput" value="{{ old('name', $user->name) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>

                        {{-- Phone --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="phoneInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">No. Telepon</label>
                            <input type="text" name="phone" id="phoneInput" value="{{ old('phone', $user->phone) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>

                        {{-- Email --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="emailInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</label>
                            <input type="email" name="email" id="emailInput" value="{{ old('email', $user->email) }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>

                        {{-- Place/Date of birth --}}
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tempat, Tanggal Lahir</label>
                            <input type="text" readonly value="Bandung, 15 Mei 1996"
                                   class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-400 cursor-not-allowed focus:outline-none">
                        </div>

                        {{-- Gender --}}
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Jenis Kelamin</label>
                            <input type="text" readonly value="Laki-laki"
                                   class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-400 cursor-not-allowed focus:outline-none">
                        </div>

                        {{-- Alamat --}}
                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Alamat Tempat Tinggal</label>
                            <textarea readonly rows="2"
                                      class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-400 cursor-not-allowed focus:outline-none">Jl. Sukajadi No. 15, Sukajadi, Kec. Sukajadi, Kota Bandung, Jawa Barat 40161</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end pt-3">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-black shadow-md shadow-blue-200 transition duration-150 active:scale-95">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Card 2: Informasi Akun (Password Update) --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <div>
                    <h4 class="text-sm font-black text-slate-800 leading-tight mb-1">Keamanan & Informasi Akun</h4>
                    <p class="text-[10px] text-slate-400 font-bold mb-6">Ubah kata sandi akun operasional Anda.</p>
                </div>

                <div class="space-y-4 mb-6 pb-6 border-b border-slate-100 text-xs font-bold">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Username</span>
                        <span class="text-slate-700">{{ strtolower(str_replace(' ', '', $user->name)) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Terakhir Login</span>
                        <span class="text-slate-700">{{ now()->format('d M Y, H:i') }} WIB</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf @method('put')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Current Password --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="currentPasswordInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Password Sekarang</label>
                            <input type="password" name="current_password" id="currentPasswordInput" required autocomplete="current-password"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>

                        {{-- New Password --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="newPasswordInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Password Baru</label>
                            <input type="password" name="password" id="newPasswordInput" required autocomplete="new-password"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>

                        {{-- Confirm Password --}}
                        <div class="flex flex-col gap-1.5">
                            <label for="confirmPasswordInput" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" id="confirmPasswordInput" required autocomplete="new-password"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 transition duration-150">
                        </div>
                    </div>

                    <div class="flex justify-end pt-3">
                        <button type="submit" 
                                class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-black shadow-md shadow-slate-100 transition duration-150 active:scale-95">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
        
    </div>

    {{-- Activity Summary Row (Ringkasan Aktivitas) --}}
    <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Ringkasan Aktivitas</h4>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        {{-- Card 1 --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-800 leading-none mb-1">{{ $stats['processed'] }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Pesanan Diproses</p>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-800 leading-none mb-1">{{ $stats['finished'] }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Pesanan Selesai</p>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-800 leading-none mb-1">2j 35m</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Rata-rata Proses</p>
            </div>
        </div>

        {{-- Card 4 --}}
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.969 0 1.371 1.24.588 1.81l-3.97 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.888a1 1 0 00-1.176 0l-3.97 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.97-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-800 leading-none mb-1">4.8 / 5</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Rating Pelanggan</p>
            </div>
        </div>
    </div>

</div>
@endsection
