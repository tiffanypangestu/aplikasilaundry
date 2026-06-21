<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:300,400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Print Stylesheet -->
    <style>
        @media print {
            aside, header, footer, .no-print, [class*="no-print"] {
                display: none !important;
            }
            body, .flex-1, main, .flex {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                overflow: visible !important;
                height: auto !important;
                width: 100% !important;
                display: block !important;
            }
            .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
                box-shadow: none !important;
            }
            .border {
                border-color: #cbd5e1 !important;
            }
            canvas {
                max-width: 100% !important;
                height: auto !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Component -->
        <x-sidebar />

        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Header/Navbar (Optional for Sidebar layout) -->
            <header class="bg-white shadow-sm h-16 flex items-center px-8 md:hidden">
                 <button class="text-slate-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </button>
                <div class="ml-4 flex items-center space-x-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white">
                        <x-application-logo class="w-5 h-5 text-white" />
                    </div>
                    <span class="font-extrabold text-lg text-slate-800">Laundry<span class="text-blue-600">Ku</span></span>
                </div>
            </header>

            <main class="p-8 pb-16">
                <!-- Alerts -->
                <x-alert-success />
                <x-alert-error />

                @yield('content')
            </main>

            <x-footer />
        </div>
    </div>
</body>
</html>
