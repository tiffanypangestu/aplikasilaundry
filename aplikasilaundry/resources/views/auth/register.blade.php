<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - LaundryApp</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="antialiased bg-slate-50 min-h-screen py-12 flex flex-col justify-center sm:px-6 lg:px-8 relative overflow-hidden">
    
    <!-- Decorative background -->
    <div class="absolute top-0 left-0 w-full h-full pointer-events-none overflow-hidden -z-10">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 -left-24 w-80 h-80 bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-xl relative z-10">
        <div class="text-center mb-10">
            <a href="{{ url('/') }}" class="text-3xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                LaundryApp
            </a>
            <h2 class="mt-6 text-2xl font-black text-slate-900 tracking-tight">Daftar Akun Baru</h2>
            <p class="mt-2 text-sm text-slate-500 font-medium italic">Nikmati kemudahan laundry antar jemput</p>
        </div>

        <div class="bg-white py-10 px-4 shadow-2xl shadow-blue-900/5 sm:rounded-[2.5rem] sm:px-12 border border-white">
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="John Doe">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="john@example.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nomor Telepon</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="0812XXXXXXXX">
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Pickup</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}" required
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="Jl. Merdeka No. 123">
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password"
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="appearance-none block w-full px-5 py-4 border border-slate-100 rounded-2xl placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-slate-700 font-bold"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full flex justify-center py-4 px-4 border border-transparent rounded-2xl shadow-xl shadow-blue-200 text-lg font-black text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all active:scale-95">
                        DAFTAR SEKARANG
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-8 border-t border-slate-50 text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-black text-blue-600 hover:text-blue-500 transition">
                        Masuk Ke Akun
                    </a>
                </p>
            </div>
        </div>
        
        <p class="mt-8 text-center text-xs text-slate-400 font-bold uppercase tracking-widest">
            &copy; {{ date('Y') }} LaundryApp - Solusi Praktis Keluarga
        </p>
    </div>
</body>
</html>
