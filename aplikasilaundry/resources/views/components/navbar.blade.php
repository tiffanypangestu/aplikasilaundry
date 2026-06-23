<nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-sm">
                            <x-application-logo class="w-5 h-5 text-white" />
                        </div>
                        <div>
                            <div class="text-base font-black text-slate-800 leading-none">
                                <span class="text-slate-800">Laundry</span><span class="text-blue-600">Ku</span>
                            </div>
                            <div class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">
                                Bersih, Wangi, Rapi
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        @if(Auth::user()->role === 'customer')
                            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.orders.create')" :active="request()->routeIs('customer.orders.create')">
                                {{ __('Pesan Laundry') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.orders.index')" :active="request()->routeIs('customer.orders.index')">
                                {{ __('Pesanan Saya') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.orders.latest')" :active="request()->routeIs('customer.orders.latest') || request()->routeIs('customer.orders.show') || request()->routeIs('customer.orders.tracking') || request()->routeIs('customer.orders.payment')">
                                {{ __('Detail Pesanan') }}
                            </x-nav-link>
                            <x-nav-link :href="route('customer.notifications')" :active="request()->routeIs('customer.notifications')" class="relative">
                                {{ __('Notifikasi') }}
                                @if(Auth::user()->notifications()->unread()->count() > 0)
                                    <span class="ms-1.5 px-2 py-0.5 text-xs font-bold bg-blue-100 text-blue-700 rounded-full">
                                        {{ Auth::user()->notifications()->unread()->count() }}
                                    </span>
                                @endif
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Masuk</a>
                    <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
