<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'KostPlace') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body class="font-sans antialiased text-slate-900 min-h-screen">

    <div class="flex min-h-screen">

        <!-- Sidebar Component -->
        <livewire:sidebar />

        <!-- Main Content Area -->
        <div class="flex-1 md:ml-72 flex flex-col min-h-screen transition-all duration-300">

            <header class="glass-header sticky top-0 z-30 h-20 flex items-center">
                <div class="w-full flex items-center justify-between px-4 sm:px-6 lg:px-8">

                    <!-- Nama Halaman Dinamis -->
                    <div class="pl-12 md:pl-0">
                        <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight tracking-tight">
                            @if (isset($header))
                                {{ $header }}
                            @else
                                @yield('page_title', 'Dashboard')
                            @endif
                        </h2>
                    </div>

                    <!-- User Profile Info -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        @auth
                            <livewire:header.header />

                            <!-- Profile Dropdown -->
                            <div x-data="{ open: false }" @click.away="open = false" class="relative">
                                <button @click="open = !open"
                                    class="h-10 w-10 sm:h-11 sm:w-11 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-lg shadow-blue-500/30 border-2 border-white ring-2 ring-blue-100 transition-all hover:scale-105 cursor-pointer">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                                     class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50"
                                     style="display: none;">

                                    <!-- User Info -->
                                    <div class="px-4 py-3 border-b border-slate-100 bg-gradient-to-r from-slate-50/80 to-white">
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-[11px] font-medium text-slate-400">{{ Auth::user()->email }}</p>
                                    </div>

                                    <!-- Menu Items -->
                                    <div class="py-1.5">
                                        <a href="{{ route('profil') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            Profil Saya
                                        </a>
                                        @if(Auth::user()->role !== 'admin')
                                        <a href="{{ route('penjual.barang') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                            Toko Saya
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors px-3 py-2">Masuk</a>
                            <a href="{{ route('register') }}" class="btn-primary text-sm px-4 py-2">Daftar</a>
                        @endauth
                    </div>

                </div>
            </header>

            @auth
            @if(auth()->user()->role === 'user')
            @if (empty(auth()->user()->no_hp) || empty(auth()->user()->no_rekening) || empty(auth()->user()->atas_nama))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-20">
                    <div class="bg-gradient-to-r from-rose-50 to-orange-50 border border-rose-200 p-4 sm:p-5 rounded-2xl flex flex-col md:flex-row md:items-center justify-between shadow-md gap-4">
                        <div class="flex items-start md:items-center gap-3 md:gap-4">
                            <div class="p-2 bg-rose-100 rounded-full flex-shrink-0">
                                <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-medium text-rose-800 leading-relaxed">
                                <span class="font-black text-rose-900">Tindakan Diperlukan!</span> Anda belum melengkapi
                                Data Pencairan (No HP, Rekening, & Atas Nama). Informasi ini <span class="font-bold underline">wajib</span> agar Admin dapat mentransfer uang penjualan ke rekening Anda.
                            </p>
                        </div>
                        <a href="{{ route('profil') }}" class="btn-danger w-full md:w-auto">
                            Lengkapi Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endif
            @endif
            @endauth

            <!-- Flash Message for redirects -->
            @if (session()->has('message'))
                <div id="flash-message" data-type="success" data-message="{{ session('message') }}" class="hidden"></div>
            @endif

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8 flex-1 flex flex-col w-full space-y-6">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="border-t border-slate-200/60 bg-white/80 backdrop-blur-sm py-4 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                    <span>&copy; {{ date('Y') }} {{ config('app.name', 'KostPlace') }}. All rights reserved.</span>
                    {{-- <span>Built with <span class="text-rose-400">&hearts;</span> for final project</span> --}}
                </div>
            </footer>

        </div>
    </div>

    @livewireScripts
</body>

</html>
