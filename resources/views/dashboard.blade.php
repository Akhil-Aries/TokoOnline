@extends('layouts.app')

@section('title', 'Beranda Toko')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/50 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar-dark
        fixed inset-y-0 left-0 w-72 bg-gradient-to-b from-indigo-700 to-indigo-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-40 lg:z-auto">
        <!-- Header Sidebar -->
        <div class="flex items-center justify-between px-6 py-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">{{ config('app.name', 'FormLogin') }}</h1>
                    <p class="text-xs text-indigo-200">Toko Online</p>
                </div>
            </div>
            <button id="close-sidebar" class="lg:hidden text-indigo-200 hover:text-white transition p-1">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigasi Sidebar -->
        <nav class="px-4 py-6 space-y-1 overflow-y-auto" style="max-height: calc(100vh - 150px);">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg bg-white/15 text-white font-medium transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
                </svg>
                Beranda Toko
            </a>

            <div class="pt-4">
                <p class="px-4 pb-2 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Menu Utama</p>
                <div class="space-y-1">
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-indigo-100 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil Saya
                    </a>
                    <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-indigo-100 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Pengaturan
                    </a>
                    <a href="{{ route('activities') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-indigo-100 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Aktivitas
                    </a>
                </div>
            </div>

            <div class="pt-4">
                <p class="px-4 pb-2 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Lainnya</p>
                <div class="space-y-1">
                    <a href="{{ route('help') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-indigo-100 hover:bg-white/10 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 0a3 3 0 11-4.243 4.243 3 3 0 014.243-4.243zM3 21a9 9 0 0118 0" />
                        </svg>
                        Bantuan
                    </a>
                </div>
            </div>

            <div class="pt-4">
                <p class="px-4 pb-2 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Aksi</p>
                <div class="space-y-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-200 hover:bg-red-500/20 hover:text-red-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Footer Sidebar -->
        <div class="absolute bottom-0 inset-x-0 px-6 py-5 border-t border-white/10">
            <p class="text-xs text-indigo-300">&copy; {{ date('Y') }} {{ config('app.name', 'FormLogin') }}</p>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="lg:pl-72">
        <!-- Top Navigation -->
        <header class="bg-white dark:bg-gray-900 shadow-sm sticky top-0 z-20">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center gap-4">
                    <button id="open-sidebar" class="lg:hidden text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition p-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">Beranda Toko</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- Notifikasi -->
                    <button class="relative p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full pulse-ring"></span>
                    </button>

                    <!-- Profil Dropdown -->
                    <div class="relative" id="profile-menu">
                        <button id="profile-button"
                            class="flex items-center gap-3 p-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                            <div
                                class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm uppercase">
                                {{ substr($user->name, 0, 2) }}
                            </div>
                            <div class="hidden sm:block text-left">
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 leading-tight">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 leading-tight">{{ $user->email }}</p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div id="profile-dropdown"
                            class="hidden absolute right-0 top-full mt-2 w-56 bg-white dark:bg-gray-800 rounded-xl shadow-lg ring-1 ring-gray-200 dark:ring-gray-700 py-2 z-[9999] pointer-events-auto">
                            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700">
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Profil Saya
                                </a>
                                <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Pengaturan
                                </a>
                            </div>
                            <div class="border-t border-gray-100 dark:border-gray-700 py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/40 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="p-4 sm:p-6 lg:p-8">
            @if (session('success'))
            <div data-auto-dismiss
                class="mb-6 flex items-center gap-3 bg-emerald-50 dark:bg-emerald-900/40 dark:border-emerald-800 dark:text-emerald-300 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            @endif

            @if (session('error'))
            <div data-auto-dismiss
                class="mb-6 flex items-center gap-3 bg-red-50 dark:bg-red-900/40 dark:border-red-800 dark:text-red-300 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            @endif

            @if ($errors->any())
            <div data-auto-dismiss
                class="mb-6 flex items-center gap-3 bg-red-50 dark:bg-red-900/40 dark:border-red-800 dark:text-red-300 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- Hero / Welcome -->
            <div
                class="fade-in-up fade-in-visible relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 dark:from-indigo-700 dark:via-indigo-800 dark:to-indigo-900 text-white p-6 sm:p-8 mb-8">
                <div
                    class="absolute top-0 right-0 w-64 h-64 bg-white/10 dark:bg-white/5 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3">
                </div>
                <div
                    class="absolute bottom-0 left-1/3 w-48 h-48 bg-purple-400/20 dark:bg-indigo-400/10 rounded-full blur-3xl -translate-y-1/3">
                </div>
                <div class="relative z-10">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-medium">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Toko Online Aktif
                        </span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold mb-2">Selamat Datang, {{ $user->name }}! 👋</h2>
                    <p class="text-indigo-100 text-sm sm:text-base max-w-2xl">
                        Kelola produk toko Anda dengan mudah. Tambahkan produk baru, atur harga dan stok,
                        lalu biarkan pelanggan membelinya langsung dari beranda ini.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="#daftar-produk"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 backdrop-blur text-white rounded-lg font-semibold text-sm hover:bg-white/25 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistik Singkat -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="fade-in-up fade-in-visible bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Produk</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $products->count() }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="fade-in-up fade-in-visible bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Stok</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">{{ $products->sum('stock') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="fade-in-up fade-in-visible bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Nilai Stok</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100 mt-1">Rp {{ number_format($products->sum(fn($p) => $p->price * $p->stock), 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tambah Produk Button -->
            <div class="fade-in-up fade-in-visible mb-8">
                <button type="button" data-open-modal
                    class="w-full inline-flex items-center justify-center gap-3 px-4 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-semibold text-sm transition shadow-sm border-2 border-dashed border-indigo-300 dark:border-indigo-700 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Produk Baru
                </button>
            </div>

            <!-- Daftar Produk -->
            <div id="daftar-produk" class="fade-in-up fade-in-visible">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">Daftar Produk</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Klik tombol "Beli" untuk membeli produk</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-semibold">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        {{ $products->count() }} Produk
                    </span>
                </div>

                @if ($products->isEmpty())
                <div class="bg-white dark:bg-gray-900 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700 p-12 text-center">
                    <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1">Belum Ada Produk</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Tambahkan produk pertama Anda dengan klik tombol di bawah.</p>
                    <button type="button" data-open-modal
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Produk Sekarang
                    </button>
                </div>
                @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach ($products as $product)
                    <div class="group bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                        <!-- Gambar / Placeholder Produk (1:1) -->
                        <div class="relative aspect-square bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 dark:from-indigo-900/40 dark:via-purple-900/40 dark:to-pink-900/40 flex items-center justify-center overflow-hidden">
                            @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                            <svg class="w-16 h-16 text-indigo-300 dark:text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @endif
                            @if ($product->stock <= 0)
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-red-500 text-white text-xs font-bold shadow-sm">
                                Stok Habis
                            </span>
                            @elseif ($product->stock <= 5)
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-amber-500 text-white text-xs font-bold shadow-sm">
                                Sisa {{ $product->stock }}
                            </span>
                            @else
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-emerald-500 text-white text-xs font-bold shadow-sm">
                                Tersedia
                            </span>
                            @endif
                        </div>

                        <!-- Detail Produk -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-sm mb-1 line-clamp-1">{{ $product->name }}</h3>
                            <p class="text-lg font-bold text-indigo-600 dark:text-indigo-400 mb-2">{{ $product->formatted_price }}</p>

                            <div class="flex items-center justify-between mb-2">
                                <span class="inline-flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    Stok: <span class="font-semibold {{ $product->stock <= 0 ? 'text-red-500' : ($product->stock <= 5 ? 'text-amber-500' : 'text-emerald-500') }}">{{ $product->stock }}</span>
                                </span>
                            </div>
                            <div class="mb-3 space-y-1">
                                <p class="text-[10px] text-gray-400 dark:text-gray-500 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Dibuat: {{ $product->created_at->format('d M Y, H:i') }}
                                </p>
                                @if ($product->updated_at && $product->updated_at->gt($product->created_at))
                                <p class="text-[10px] text-blue-400 dark:text-blue-500 flex items-center gap-1">
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Diedit: {{ $product->updated_at->format('d M Y, H:i') }}
                                </p>
                                @endif
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="flex gap-2">
                                <button type="button" data-edit-product
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-image="{{ $product->image_url }}"
                                    data-route="{{ route('products.update', $product) }}"
                                    title="Edit produk"
                                    class="inline-flex items-center justify-center px-3 py-2.5 rounded-lg font-semibold text-sm transition border border-blue-200 dark:border-blue-800 text-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form method="POST" action="{{ route('products.buy', $product) }}" class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg font-semibold text-sm transition
                                        {{ $product->stock <= 0
                                            ? 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500 cursor-not-allowed'
                                            : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm' }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        {{ $product->stock <= 0 ? 'Stok Habis' : 'Beli' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk "{{ $product->name }}"?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        title="Hapus produk"
                                        class="inline-flex items-center justify-center px-3 py-2.5 rounded-lg font-semibold text-sm transition border border-red-200 dark:border-red-800 text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Riwayat Aktivitas Terbaru -->
            <div id="aktivitas" class="fade-in-up fade-in-visible mt-10">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">Riwayat Aktivitas</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perubahan terbaru pada produk toko Anda</p>
                    </div>
                    <a href="{{ route('activities') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-lg transition">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                <!-- Statistik Aktivitas (5 kartu kecil) -->
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-6">
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 leading-tight">{{ $stats['products_added'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Ditambahkan</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 leading-tight">{{ $stats['products_sold'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Terjual</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 leading-tight">{{ $stats['out_of_stock'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Stok Habis</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 leading-tight">{{ $stats['products_updated'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Diedit</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-red-100 dark:bg-red-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100 leading-tight">{{ $stats['products_deleted'] }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Dihapus</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Aktivitas Terbaru -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                    @if ($activities->isEmpty())
                    <div class="p-10 text-center">
                        <div class="w-14 h-14 mx-auto rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-3">
                            <svg class="w-7 h-7 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada aktivitas produk. Mulai dengan menambahkan produk pertama!</p>
                    </div>
                    @else
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($activities as $activity)
                        @php
                        $type = $activity->type;
                        $colors = [
                        'product_added' => ['bg-emerald-100 dark:bg-emerald-900/40', 'text-emerald-600 dark:text-emerald-400', 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800'],
                        'product_sold' => ['bg-indigo-100 dark:bg-indigo-900/40', 'text-indigo-600 dark:text-indigo-400', 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800'],
                        'product_out_of_stock' => ['bg-amber-100 dark:bg-amber-900/40', 'text-amber-600 dark:text-amber-400', 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800'],
                        'product_deleted' => ['bg-red-100 dark:bg-red-900/40', 'text-red-600 dark:text-red-400', 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300 border-red-200 dark:border-red-800'],
                        'product_updated' => ['bg-blue-100 dark:bg-blue-900/40', 'text-blue-600 dark:text-blue-400', 'bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800'],
                        ];
                        $c = $colors[$type] ?? $colors['product_added'];

                        $icons = [
                        'product_added' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />',
                        'product_sold' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />',
                        'product_out_of_stock' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
                        'product_deleted' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />',
                        'product_updated' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />',
                        ];

                        $labels = [
                        'product_added' => 'Ditambahkan',
                        'product_sold' => 'Terjual',
                        'product_out_of_stock' => 'Stok Habis',
                        'product_deleted' => 'Dihapus',
                        'product_updated' => 'Diedit',
                        ];
                        @endphp
                        <div class="px-5 py-3.5 flex items-start gap-3 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <div class="w-9 h-9 rounded-full {{ $c[0] }} flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 {{ $c[1] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $icons[$type] ?? $icons['product_added'] !!}
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full border {{ $c[2] }}">
                                        {{ $labels[$type] ?? 'Aktivitas' }}
                                    </span>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">
                                        {{ $activity->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $activity->description }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div id="product-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-modal="true" role="dialog">
    <!-- Backdrop -->
    <div id="modal-backdrop" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

    <!-- Konten Modal -->
    <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
        <div id="modal-panel"
            class="relative w-full max-w-2xl bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 transform transition-all duration-300 scale-95 opacity-0">
            
            <!-- Header Modal -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">Tambah Produk Baru</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Isi form di bawah untuk menambahkan produk ke toko</p>
                    </div>
                </div>
                <button type="button" id="modal-close-btn"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-5" id="product-form">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Produk -->
                        <div class="sm:col-span-2">
                            <label for="modal-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Produk</label>
                            <input type="text" id="modal-name" name="name" value="{{ old('name') }}" required
                                placeholder="Contoh: Kaos Polos"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            @error('name')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="modal-price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Harga (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 dark:text-gray-500 text-sm font-medium">Rp</span>
                                <input type="text" id="modal-price" name="price" value="{{ old('price') }}" required
                                    inputmode="numeric" placeholder="100.000"
                                    data-price-input
                                    class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            </div>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Contoh: 25000 → Rp25.000</p>
                            @error('price')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label for="modal-stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Stok</label>
                            <input type="number" id="modal-stock" name="stock" value="{{ old('stock') }}" required
                                min="0" step="1" placeholder="10"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            @error('stock')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Upload Gambar Produk (1:1) -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 pt-2 border-t border-gray-100 dark:border-gray-800">
                        <!-- Preview Kotak 1:1 -->
                        <div id="image-preview-container"
                            class="relative w-24 h-24 sm:w-28 sm:h-28 aspect-square rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 overflow-hidden flex items-center justify-center shrink-0 transition-all duration-300">
                            <div id="image-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[10px] font-medium">1:1</span>
                            </div>
                            <img id="image-preview" src="" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
                        </div>

                        <div class="flex-1 w-full">
                            <label for="modal-image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gambar Produk <span class="text-gray-400 dark:text-gray-500 font-normal">(opsional, 1:1)</span></label>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <label for="modal-image"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border-2 border-dashed border-indigo-300 dark:border-indigo-700 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-sm font-semibold hover:bg-indigo-100 dark:hover:bg-indigo-900/50 hover:border-indigo-400 dark:hover:border-indigo-600 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    Pilih Gambar
                                </label>
                                <input type="file" id="modal-image" name="image" accept="image/jpeg,image/png,image/webp"
                                    data-image-input class="hidden">
                                <button type="button" id="image-remove"
                                    class="hidden inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus Gambar
                                </button>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-500">Format: JPG, PNG, WebP • Maks 2MB • Gambar 1:1 direkomendasikan</p>
                            @error('image')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer Modal -->
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 rounded-b-2xl bg-gray-50 dark:bg-gray-800/50">
                <button type="button" id="modal-cancel-btn"
                    class="px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Batal
                </button>
                <button type="submit" form="product-form"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold text-sm transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    Tambahkan Produk
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<div id="edit-product-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-modal="true" role="dialog">
    <!-- Backdrop -->
    <div id="edit-modal-backdrop" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

    <!-- Konten Modal -->
    <div class="relative min-h-full flex items-center justify-center p-4 sm:p-6">
        <div id="edit-modal-panel"
            class="relative w-full max-w-2xl bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 transform transition-all duration-300 scale-95 opacity-0">

            <!-- Header Modal -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">Edit Produk</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui nama, harga, stok, atau gambar produk</p>
                    </div>
                </div>
                <button type="button" id="edit-modal-close-btn"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-5 max-h-[70vh] overflow-y-auto">
                <form method="POST" action="" enctype="multipart/form-data" class="space-y-5" id="edit-product-form">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Nama Produk -->
                        <div class="sm:col-span-2">
                            <label for="edit-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Produk</label>
                            <input type="text" id="edit-name" name="name" required
                                placeholder="Contoh: Kaos Polos"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            @error('name')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="edit-price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Harga (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 dark:text-gray-500 text-sm font-medium">Rp</span>
                                <input type="text" id="edit-price" name="price" required
                                    inputmode="numeric" placeholder="100.000"
                                    data-edit-price-input
                                    class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            </div>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">Contoh: 25000 → Rp25.000</p>
                            @error('price')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label for="edit-stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Stok</label>
                            <input type="number" id="edit-stock" name="stock" required
                                min="0" step="1" placeholder="10"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition placeholder-gray-400 dark:placeholder-gray-500">
                            @error('stock')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Upload Gambar Produk (1:1) -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 pt-2 border-t border-gray-100 dark:border-gray-800">
                        <!-- Preview Kotak 1:1 -->
                        <div id="edit-image-preview-container"
                            class="relative w-24 h-24 sm:w-28 sm:h-28 aspect-square rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800 overflow-hidden flex items-center justify-center shrink-0 transition-all duration-300">
                            <div id="edit-image-placeholder" class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 dark:text-gray-500">
                                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[10px] font-medium">1:1</span>
                            </div>
                            <img id="edit-image-preview" src="" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover">
                        </div>

                        <div class="flex-1 w-full">
                            <label for="edit-image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Gambar Produk <span class="text-gray-400 dark:text-gray-500 font-normal">(opsional, 1:1)</span></label>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <label for="edit-image"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border-2 border-dashed border-blue-300 dark:border-blue-700 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm font-semibold hover:bg-blue-100 dark:hover:bg-blue-900/50 hover:border-blue-400 dark:hover:border-blue-600 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    Pilih Gambar
                                </label>
                                <input type="file" id="edit-image" name="image" accept="image/jpeg,image/png,image/webp"
                                    data-edit-image-input class="hidden">
                                <button type="button" id="edit-image-remove"
                                    class="hidden inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus Gambar
                                </button>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-500">Format: JPG, PNG, WebP • Maks 2MB • Kosongkan untuk mempertahankan gambar lama</p>
                            @error('image')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer Modal -->
            <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700 rounded-b-2xl bg-gray-50 dark:bg-gray-800/50">
                <button type="button" id="edit-modal-cancel-btn"
                    class="px-4 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Batal
                </button>
                <button type="submit" form="edit-product-form"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ============================================
    // MODAL TAMBAH PRODUK
    // ============================================
    const productModal = document.getElementById('product-modal');
    const modalPanel = document.getElementById('modal-panel');
    const modalBackdrop = document.getElementById('modal-backdrop');
    const openModalBtns = document.querySelectorAll('[data-open-modal]');
    const closeModalBtn = document.getElementById('modal-close-btn');
    const cancelModalBtn = document.getElementById('modal-cancel-btn');

    function openModal() {
        productModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        // Animasi masuk
        requestAnimationFrame(() => {
            modalPanel.classList.remove('scale-95', 'opacity-0');
            modalPanel.classList.add('scale-100', 'opacity-100');
        });
        // Focus ke nama produk
        setTimeout(() => {
            const nameInput = document.getElementById('modal-name');
            if (nameInput) nameInput.focus();
        }, 300);
    }

    function closeModal() {
        // Animasi keluar
        modalPanel.classList.add('scale-95', 'opacity-0');
        modalPanel.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            productModal.classList.add('hidden');
            document.body.style.overflow = '';
            // Reset form setelah modal tertutup
            const form = document.getElementById('product-form');
            if (form) form.reset();
            // Reset preview gambar
            resetImagePreview();
        }, 200);
    }

    openModalBtns.forEach(btn => {
        btn.addEventListener('click', openModal);
    });

    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (cancelModalBtn) cancelModalBtn.addEventListener('click', closeModal);
    if (modalBackdrop) modalBackdrop.addEventListener('click', closeModal);

    // Tutup dengan tombol ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !productModal.classList.contains('hidden')) {
            closeModal();
        }
    });

    function resetImagePreview() {
        const input = document.querySelector('[data-image-input]');
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('image-placeholder');
        const removeBtn = document.getElementById('image-remove');
        const container = document.getElementById('image-preview-container');

        if (input) input.value = '';
        if (preview) {
            preview.src = '';
            preview.classList.add('hidden');
            preview.classList.remove('block');
        }
        if (placeholder) placeholder.classList.remove('hidden');
        if (removeBtn) removeBtn.classList.add('hidden');
        if (container) {
            container.classList.add('border-dashed', 'border-gray-300', 'dark:border-gray-600');
            container.classList.remove('border-solid', 'border-indigo-400', 'dark:border-indigo-500');
        }
    }

    // ============================================
    // SIDEBAR MOBILE
    // ============================================
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const openSidebarBtn = document.getElementById('open-sidebar');
    const closeSidebarBtn = document.getElementById('close-sidebar');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        sidebarOverlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        sidebarOverlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    if (openSidebarBtn) openSidebarBtn.addEventListener('click', openSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

    // ============================================
    // AUTO-DISMISS ALERT (5 detik)
    // ============================================
    document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ============================================
    // PREVIEW GAMBAR PRODUK (1:1)
    // ============================================
    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.getElementById('image-preview');
    const imagePlaceholder = document.getElementById('image-placeholder');
    const imageRemoveBtn = document.getElementById('image-remove');
    const imagePreviewContainer = document.getElementById('image-preview-container');

    if (imageInput) {
        // Saat file dipilih -> tampilkan preview
        imageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            // Validasi tipe file
            const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
                imageInput.value = '';
                return;
            }

            // Validasi ukuran (maks 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2MB.');
                imageInput.value = '';
                return;
            }

            // Tampilkan preview
            const reader = new FileReader();
            reader.onload = (event) => {
                imagePreview.src = event.target.result;
                imagePreview.classList.remove('hidden');
                imagePreview.classList.add('block');
                imagePlaceholder.classList.add('hidden');
                imagePreviewContainer.classList.remove('border-dashed', 'border-gray-300', 'dark:border-gray-600');
                imagePreviewContainer.classList.add('border-solid', 'border-indigo-400', 'dark:border-indigo-500');
                imageRemoveBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        // Tombol hapus gambar
        if (imageRemoveBtn) {
            imageRemoveBtn.addEventListener('click', () => {
                imageInput.value = '';
                imagePreview.src = '';
                imagePreview.classList.add('hidden');
                imagePreview.classList.remove('block');
                imagePlaceholder.classList.remove('hidden');
                imagePreviewContainer.classList.add('border-dashed', 'border-gray-300', 'dark:border-gray-600');
                imagePreviewContainer.classList.remove('border-solid', 'border-indigo-400', 'dark:border-indigo-500');
                imageRemoveBtn.classList.add('hidden');
            });
        }
    }

    // ============================================
    // FORMAT HARGA OTOMATIS (Rp)
    // ============================================
    const priceInput = document.querySelector('[data-price-input]');

    if (priceInput) {
        // Format angka dengan titik ribuan saat mengetik
        priceInput.addEventListener('input', () => {
            // Ambil hanya digit, hilangkan semua karakter non-angka
            let digits = priceInput.value.replace(/\D/g, '');
            if (digits) {
                // Format dengan titik sebagai pemisah ribuan
                priceInput.value = Number(digits).toLocaleString('id-ID');
            }
        });

        // Saat form disubmit, kirim nilai numerik bersih
        priceInput.form.addEventListener('submit', () => {
            // Hapus titik sebelum dikirim (backend menerima angka murni)
            const cleanValue = priceInput.value.replace(/\./g, '').replace(/,/g, '.');
            // Simpan ke hidden field atau ubah value langsung
            // Catatan: Laravel akan menerima "25000" sebagai numeric
            priceInput.value = cleanValue;
        });
    }

    // ============================================
    // MODAL EDIT PRODUK
    // ============================================
    const editModal = document.getElementById('edit-product-modal');
    const editModalPanel = document.getElementById('edit-modal-panel');
    const editModalBackdrop = document.getElementById('edit-modal-backdrop');
    const editModalCloseBtn = document.getElementById('edit-modal-close-btn');
    const editModalCancelBtn = document.getElementById('edit-modal-cancel-btn');
    const editForm = document.getElementById('edit-product-form');
    const editNameInput = document.getElementById('edit-name');
    const editPriceInput = document.getElementById('edit-price');
    const editStockInput = document.getElementById('edit-stock');
    const editImageInput = document.getElementById('edit-image');
    const editImagePreview = document.getElementById('edit-image-preview');
    const editImagePlaceholder = document.getElementById('edit-image-placeholder');
    const editImageRemoveBtn = document.getElementById('edit-image-remove');
    const editImagePreviewContainer = document.getElementById('edit-image-preview-container');
    const editProductBtns = document.querySelectorAll('[data-edit-product]');

    // Format harga dengan titik ribuan untuk field edit
    function formatEditPrice(value) {
        // Hapus semua karakter non-digit, lalu format ribuan
        const digits = String(value).replace(/\./g, '').replace(/\D/g, '');
        if (digits) {
            return Number(digits).toLocaleString('id-ID');
        }
        return '';
    }

    // Buka modal edit dengan data produk
    function openEditModal(btn) {
        // Isi data produk ke form
        editForm.action = btn.getAttribute('data-route');
        editNameInput.value = btn.getAttribute('data-name');
        editPriceInput.value = formatEditPrice(btn.getAttribute('data-price'));
        editStockInput.value = btn.getAttribute('data-stock');

        // Tampilkan gambar lama jika ada
        const imageUrl = btn.getAttribute('data-image');
        if (imageUrl && imageUrl !== '' && imageUrl !== 'null') {
            editImagePreview.src = imageUrl;
            editImagePreview.classList.remove('hidden');
            editImagePreview.classList.add('block');
            editImagePlaceholder.classList.add('hidden');
            editImagePreviewContainer.classList.remove('border-dashed', 'border-gray-300', 'dark:border-gray-600');
            editImagePreviewContainer.classList.add('border-solid', 'border-blue-400', 'dark:border-blue-500');
            editImageRemoveBtn.classList.remove('hidden');
        } else {
            resetEditImagePreview();
        }

        // Tampilkan modal
        editModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            editModalPanel.classList.remove('scale-95', 'opacity-0');
            editModalPanel.classList.add('scale-100', 'opacity-100');
        });
    }

    function resetEditImagePreview() {
        editImageInput.value = '';
        editImagePreview.src = '';
        editImagePreview.classList.add('hidden');
        editImagePreview.classList.remove('block');
        editImagePlaceholder.classList.remove('hidden');
        editImagePreviewContainer.classList.add('border-dashed', 'border-gray-300', 'dark:border-gray-600');
        editImagePreviewContainer.classList.remove('border-solid', 'border-blue-400', 'dark:border-blue-500');
        editImageRemoveBtn.classList.add('hidden');
    }

    function closeEditModal() {
        editModalPanel.classList.add('scale-95', 'opacity-0');
        editModalPanel.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            editModal.classList.add('hidden');
            document.body.style.overflow = '';
            resetEditImagePreview();
        }, 200);
    }

    // Event listener untuk semua tombol edit
    editProductBtns.forEach(btn => {
        btn.addEventListener('click', () => openEditModal(btn));
    });

    if (editModalCloseBtn) editModalCloseBtn.addEventListener('click', closeEditModal);
    if (editModalCancelBtn) editModalCancelBtn.addEventListener('click', closeEditModal);
    if (editModalBackdrop) editModalBackdrop.addEventListener('click', closeEditModal);

    // Tutup dengan ESC (tambahan, jangan bentrok dengan modal tambah)
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !editModal.classList.contains('hidden')) {
            closeEditModal();
        }
    });

    // FORMAT HARGA SAAT DIKETIK (modal edit)
    if (editPriceInput) {
        editPriceInput.addEventListener('input', () => {
            let digits = editPriceInput.value.replace(/\D/g, '');
            if (digits) {
                editPriceInput.value = Number(digits).toLocaleString('id-ID');
            }
        });

        // Kirim angka bersih saat submit
        editForm.addEventListener('submit', () => {
            const cleanValue = editPriceInput.value.replace(/\./g, '').replace(/,/g, '.');
            editPriceInput.value = cleanValue;
        });
    }

    // PREVIEW GAMBAR BARU (modal edit)
    if (editImageInput) {
        editImageInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
                editImageInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2MB.');
                editImageInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (event) => {
                editImagePreview.src = event.target.result;
                editImagePreview.classList.remove('hidden');
                editImagePreview.classList.add('block');
                editImagePlaceholder.classList.add('hidden');
                editImagePreviewContainer.classList.remove('border-dashed', 'border-gray-300', 'dark:border-gray-600');
                editImagePreviewContainer.classList.add('border-solid', 'border-blue-400', 'dark:border-blue-500');
                editImageRemoveBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });

        if (editImageRemoveBtn) {
            editImageRemoveBtn.addEventListener('click', () => {
                resetEditImagePreview();
                // Tandai field image kosong supaya gambar lama dihapus (nilai null tidak perlu karena backend mempertahankan jika tidak ada file)
            });
        }
    }
</script>
@endpush
@endsection
