<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryKu - Solusi Cuci Pakaian Terpercaya</title>
    <meta name="description" content="LaundryKu - Jasa laundry antar jemput profesional dengan layanan cuci, setrika, dan express. Pesan online, kami yang jemput!">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style> body { font-family: 'Plus Jakarta Sans', Inter, sans-serif; } </style>
</head>
<body class="antialiased bg-white text-slate-900">

    <!-- ==================== NAVBAR ==================== -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="#" class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-md">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <div class="text-lg font-black text-slate-800 leading-none">
                            <span class="text-slate-800">Laundry</span><span class="text-blue-600">Ku</span>
                        </div>
                        <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">
                            Bersih, Wangi, Rapi
                        </div>
                    </div>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home"       class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Home</a>
                    <a href="#layanan"    class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Layanan</a>
                    <a href="#keunggulan" class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Keunggulan</a>
                    <a href="#faq"        class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">FAQ</a>
                    <a href="#promo"      class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Promo</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-full text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ==================== HERO ==================== -->
    <section id="home" class="pt-36 pb-24 lg:pt-52 lg:pb-32 bg-gradient-to-b from-blue-50 via-white to-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <span class="inline-flex items-center px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-xs font-black uppercase tracking-widest mb-6">
                        ✨ #1 Laundry Online Terpercaya
                    </span>
                    <h1 class="text-5xl lg:text-7xl font-black text-slate-900 leading-[1.08] mb-6">
                        Bersih & Rapi <br>
                        <span class="text-blue-600">Tanpa Keluar Rumah</span>
                    </h1>
                    <p class="text-lg text-slate-500 mb-10 max-w-lg mx-auto lg:mx-0 leading-relaxed font-medium">
                        Pesan laundry lewat smartphone, kurir kami jemput, dan pakaian Anda kembali wangi dalam sekejap. Simple, cepat, terpercaya.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <a href="{{ route('register') }}" class="px-10 py-4 bg-blue-600 text-white rounded-2xl font-black text-lg hover:bg-blue-700 transition shadow-2xl shadow-blue-200 active:scale-95 text-center">
                            Pesan Sekarang
                        </a>
                        <a href="#layanan" class="px-10 py-4 bg-white text-slate-700 rounded-2xl font-black text-lg hover:bg-slate-50 border border-slate-100 transition text-center">
                            Lihat {{ $services->count() }} Layanan
                        </a>
                    </div>
                    <!-- Trust Badges -->
                    <div class="flex flex-wrap justify-center lg:justify-start gap-6 mt-12 text-slate-400">
                        <span class="flex items-center text-xs font-black"><span class="text-yellow-400 mr-1.5">★★★★★</span> 4.9/5 Rating</span>
                        <span class="flex items-center text-xs font-black">🛡️ Aman & Terpercaya</span>
                        <span class="flex items-center text-xs font-black">⚡ Antar Jemput Gratis</span>
                    </div>
                </div>
                <div class="lg:w-1/2 relative">
                    <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-blue-400/10 rounded-full blur-3xl"></div>
                    <img src="https://img.freepik.com/free-photo/wash-day-full-laundry-basket-with-clean-clothes-on-white-background-generative-ai_1258-150796.jpg"
                        alt="Laundry Illustration"
                        class="rounded-[3rem] shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-500 max-w-md w-full mx-auto">
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== LAYANAN (dari database) ==================== -->
    <section id="layanan" class="pt-28 pb-10 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Pilihan Layanan</span>
                <h2 class="text-3xl lg:text-5xl font-black text-slate-900 mt-3 mb-4">Layanan Laundry Kami</h2>
                <p class="text-slate-500 max-w-xl mx-auto font-medium leading-relaxed">
                    {{ $services->count() }} jenis layanan tersedia, disesuaikan dengan kebutuhan dan anggaran Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                @forelse($services as $service)
                <div class="group bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-blue-100 hover:-translate-y-2 transition-all duration-300">
                    <!-- Icon based on index -->
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mb-6 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        @php
                            $icons = ['👕','👔','👗','👕','🧺','👞'];
                            echo $icons[$loop->index % count($icons)];
                        @endphp
                    </div>
                    <h3 class="text-xl font-black text-slate-900 mb-3">{{ $service->service_name }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">{{ $service->description }}</p>
                    <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                        <div>
                            <span class="text-2xl font-black text-blue-600">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            <span class="text-slate-400 text-xs font-bold"> / Kg</span>
                        </div>
                        <span class="bg-blue-50 text-blue-500 px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest">
                            {{ $service->estimated_days }} Hari
                        </span>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-20 text-slate-400 italic font-medium">
                    Layanan sedang diperbarui. Silakan hubungi kami.
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==================== STATS & TESTIMONIALS ==================== -->
    <section id="keunggulan" class="pt-4 pb-16 bg-white scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Title for Stats --}}
            <div class="text-center mb-16">
                <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Pencapaian & Komitmen</span>
                <h3 class="text-3xl lg:text-4xl font-black text-slate-900 mt-3 mb-4">Kenapa Memilih Layanan Kami?</h3>
                <p class="text-slate-500 max-w-xl mx-auto font-medium text-sm leading-relaxed">
                    Kami senantiasa memberikan kualitas cuci terbaik dengan standar tinggi untuk kenyamanan dan kepuasan pakaian bersih Anda.
                </p>
            </div>

            {{-- Metrics Bar --}}
            <div class="bg-blue-50/50 rounded-3xl p-8 border border-blue-100/50 mb-20">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-4 divide-y lg:divide-y-0 lg:divide-x divide-blue-100/60">
                    {{-- Stat 1 --}}
                    <div class="flex items-center gap-4 justify-center py-2 lg:py-0">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100/80 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">5000+</p>
                            <p class="text-xs font-bold text-slate-500">Pelanggan Puas</p>
                        </div>
                    </div>
                    
                    {{-- Stat 2 --}}
                    <div class="flex items-center gap-4 justify-center pt-4 lg:pt-0 lg:pl-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100/80 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.242.588 1.81l-3.97 2.881a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.88a1 1 0 00-1.178 0l-3.97 2.88c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.88c-.773-.568-.375-1.81.588-1.81h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">4.9/5</p>
                            <p class="text-xs font-bold text-slate-500">Rating Pelanggan</p>
                        </div>
                    </div>
                    
                    {{-- Stat 3 --}}
                    <div class="flex items-center gap-4 justify-center pt-4 lg:pt-0 lg:pl-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100/80 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m-8-4V7l8 4m0 0v10" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">10.000+</p>
                            <p class="text-xs font-bold text-slate-500">Pesanan Selesai</p>
                        </div>
                    </div>
                    
                    {{-- Stat 4 --}}
                    <div class="flex items-center gap-4 justify-center pt-4 lg:pt-0 lg:pl-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-100/80 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-2xl font-black text-slate-900">100%</p>
                            <p class="text-xs font-bold text-slate-500">Aman & Terpercaya</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Testimonials Title --}}
            <div id="faq" class="text-center mb-16 scroll-mt-24">
                <h3 class="text-3xl lg:text-4xl font-black text-slate-900 tracking-tight">Apa Kata Mereka?</h3>
            </div>

            {{-- Testimonial Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                {{-- Card 1 --}}
                <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="flex gap-1 text-yellow-400 mb-4">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed font-semibold italic mb-6">
                            "Pelayanan cepat dan hasil laundry sangat memuaskan! Pakaian bersih, wangi, dan rapi."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-4 border-t border-slate-50">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=150&auto=format&fit=crop" alt="Siti Aisyah" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-sm font-black text-slate-900">Siti Aisyah</h5>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pelanggan Setia</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="flex gap-1 text-yellow-400 mb-4">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed font-semibold italic mb-6">
                            "Harga terjangkau, kualitas terbaik. Langganan terus di LaundryKu!"
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-4 border-t border-slate-50">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&auto=format&fit=crop" alt="Budi Santoso" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-sm font-black text-slate-900">Budi Santoso</h5>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pelanggan Setia</p>
                        </div>
                    </div>
                </div>

                {{-- Card 3 --}}
                <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <div class="flex gap-1 text-yellow-400 mb-4">
                            ★ ★ ★ ★ ★
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed font-semibold italic mb-6">
                            "Laundry express-nya benar-benar membantu banget saat butuh cepat."
                        </p>
                    </div>
                    <div class="flex items-center gap-4 pt-4 border-t border-slate-50">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=150&auto=format&fit=crop" alt="Dewi Lestari" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <h5 class="text-sm font-black text-slate-900">Dewi Lestari</h5>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pelanggan Setia</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slider indicators --}}
            <div class="flex justify-center gap-2 mt-10">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
                <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span>
            </div>

        </div>
    </section>



    <!-- ==================== PROMO ==================== -->
    <section id="promo" class="py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[3rem] p-12 lg:p-20 relative overflow-hidden flex flex-col lg:flex-row items-center shadow-2xl shadow-blue-200">
                <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                <div class="lg:w-2/3 relative z-10 mb-10 lg:mb-0">
                    <span class="inline-block bg-white/20 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest mb-4">Promo Terbatas</span>
                    <h2 class="text-4xl lg:text-5xl font-black text-white mb-6 leading-tight">
                        Member Baru Dapat <br>
                        Diskon <span class="text-yellow-300 text-6xl">20%</span>
                    </h2>
                    <p class="text-blue-100 text-lg mb-8 max-w-md font-medium leading-relaxed">
                        Khusus untuk pesanan pertama Anda. Gunakan kode promo
                        <span class="bg-blue-900/40 px-3 py-1 rounded-lg font-black text-white">LAUNDRYOKE</span> saat checkout.
                    </p>
                    <a href="{{ route('register') }}" class="inline-block bg-white text-blue-600 px-10 py-4 rounded-2xl font-black text-lg hover:bg-blue-50 transition shadow-xl active:scale-95">
                        Daftar &amp; Klaim Promo
                    </a>
                </div>
                <div class="lg:w-1/3 text-center relative z-10">
                    <div class="inline-block bg-white/15 backdrop-blur-sm px-8 py-10 rounded-[2rem] border border-white/20">
                        <p class="text-white text-xs font-black uppercase tracking-widest mb-2 opacity-70">Berlaku Hingga</p>
                        <p class="text-white text-4xl font-black">31 Des</p>
                        <p class="text-blue-200 text-2xl font-black">{{ date('Y') }}</p>
                        <p class="text-yellow-300 text-xs font-black mt-4 uppercase">Terbatas!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CTA ==================== -->
    <section class="py-28 bg-slate-50">
        <div class="max-w-3xl mx-auto px-4 text-center">
            <h2 class="text-4xl lg:text-5xl font-black text-slate-900 mb-6 leading-tight">
                Siap Coba LaundryKu <span class="text-blue-600">Hari Ini?</span>
            </h2>
            <p class="text-slate-500 text-lg mb-12 font-medium leading-relaxed">
                Ribuan pelanggan sudah mempercayai kami. Bergabung sekarang dan rasakan kemudahannya.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="px-12 py-5 bg-blue-600 text-white rounded-2xl font-black text-xl hover:bg-blue-700 transition shadow-2xl shadow-blue-200 active:scale-95">
                    Daftar Akun Gratis
                </a>
                <a href="https://wa.me/628123456789" target="_blank" class="px-12 py-5 bg-emerald-500 text-white rounded-2xl font-black text-xl hover:bg-emerald-600 transition shadow-2xl shadow-emerald-100 active:scale-95">
                    💬 Chat WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <div class="lg:col-span-1">
                    <a href="#" class="flex items-center space-x-2 text-2xl font-extrabold text-blue-600 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                            <x-application-logo class="w-5 h-5 text-white" />
                        </div>
                        <span class="text-slate-800">Laundry<span class="text-blue-600">Ku</span></span>
                    </a>
                    <p class="text-slate-500 text-sm leading-relaxed mb-6 font-medium">Solusi laundry online terbaik untuk gaya hidup modern. Praktis, terpercaya, dan berkualitas.</p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition text-xs font-black">IG</a>
                        <a href="#" class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition text-xs font-black">FB</a>
                        <a href="#" class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition text-xs font-black">TW</a>
                    </div>
                </div>
                <div>
                    <h5 class="text-slate-900 font-black text-xs uppercase tracking-widest mb-5">Navigasi</h5>
                    <ul class="space-y-3 text-sm font-bold text-slate-500">
                        <li><a href="#home" class="hover:text-blue-600 transition">Beranda</a></li>
                        <li><a href="#layanan" class="hover:text-blue-600 transition">{{ $services->count() }} Daftar Layanan</a></li>
                        <li><a href="#keunggulan" class="hover:text-blue-600 transition">Keunggulan Kami</a></li>
                        <li><a href="#faq" class="hover:text-blue-600 transition">FAQ</a></li>
                        <li><a href="#promo" class="hover:text-blue-600 transition">Promo Member</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="text-slate-900 font-black text-xs uppercase tracking-widest mb-5">Layanan Kami</h5>
                    <ul class="space-y-3 text-sm font-bold text-slate-500">
                        @foreach($services->take(4) as $service)
                        <li><a href="#layanan" class="hover:text-blue-600 transition">{{ $service->service_name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h5 class="text-slate-900 font-black text-xs uppercase tracking-widest mb-5">Kantor Kami</h5>
                    <p class="text-slate-500 text-sm leading-relaxed font-medium mb-5">Jl. Laundry Bersih No. 123,<br>Jakarta Selatan, 12345</p>
                    <div class="p-4 bg-blue-50 rounded-2xl flex items-center">
                        <span class="text-xl mr-3">📞</span>
                        <div>
                            <p class="text-[9px] font-black text-blue-400 uppercase tracking-widest">Layanan 24 Jam</p>
                            <p class="text-sm font-black text-blue-900">021-1234-5678</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-8 border-t border-slate-100 text-center text-slate-400 text-xs font-bold">
                &copy; {{ date('Y') }} LaundryKu. Seluruh Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

</body>
</html>
