@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-950">
    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/50 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 w-72 bg-gradient-to-b from-indigo-700 to-indigo-900 text-white transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out z-40 lg:z-auto">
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
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-indigo-100 hover:bg-white/10 hover:text-white transition">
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
                    <a href="{{ route('activities') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg bg-white/15 text-white font-medium transition">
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
                        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">Riwayat Aktivitas</h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ now()->format('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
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

            <!-- Header Riwayat -->
            <div class="fade-in-up fade-in-visible mb-8">
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 dark:from-indigo-700 dark:via-indigo-800 dark:to-indigo-900 text-white p-6 sm:p-8">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 dark:bg-white/5 rounded-full blur-3xl translate-x-1/3 -translate-y-1/3"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-medium">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                Riwayat Lengkap
                            </span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold mb-2">Riwayat Aktivitas Produk</h2>
                        <p class="text-indigo-100 text-sm sm:text-base max-w-2xl">
                            Semua perubahan produk di toko Anda tercatat di sini — produk ditambahkan, terjual, stok habis, dan dihapus.
                        </p>
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 mt-4 px-4 py-2.5 bg-white/15 backdrop-blur text-white rounded-lg font-semibold text-sm hover:bg-white/25 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>

            <!-- Daftar Riwayat -->
            <div class="fade-in-up fade-in-visible">
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
                        <h3 class="font-bold text-gray-900 dark:text-gray-100">Daftar Aktivitas</h3>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300 text-xs font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            {{ $activities->count() }} Aktivitas
                        </span>
                    </div>

                    <!-- Filter & Sort Bar -->
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                        <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                            <!-- Filter Jenis Aktivitas -->
                            <div class="flex-1">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 4h18l-7 8v6l-4 2v-8L3 4z" />
                                    </svg>
                                    Filter Aktivitas
                                </label>
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('activities', ['type' => 'semua', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'semua'
                                            ? 'bg-gray-800 dark:bg-gray-100 text-white dark:text-gray-900 shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                                        Semua
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'semua' ? 'bg-white/20' : 'bg-gray-100 dark:bg-gray-700' }}">{{ $counts['semua'] }}</span>
                                    </a>
                                    <a href="{{ route('activities', ['type' => 'product_added', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'product_added'
                                            ? 'bg-emerald-600 text-white shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-900/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Ditambahkan
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'product_added' ? 'bg-white/20' : 'bg-emerald-50 dark:bg-emerald-900/50' }}">{{ $counts['product_added'] }}</span>
                                    </a>
                                    <a href="{{ route('activities', ['type' => 'product_sold', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'product_sold'
                                            ? 'bg-indigo-600 text-white shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-indigo-200 dark:border-indigo-800 text-indigo-700 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Terjual
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'product_sold' ? 'bg-white/20' : 'bg-indigo-50 dark:bg-indigo-900/50' }}">{{ $counts['product_sold'] }}</span>
                                    </a>
                                    <a href="{{ route('activities', ['type' => 'product_out_of_stock', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'product_out_of_stock'
                                            ? 'bg-amber-600 text-white shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-900/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Stok Habis
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'product_out_of_stock' ? 'bg-white/20' : 'bg-amber-50 dark:bg-amber-900/50' }}">{{ $counts['product_out_of_stock'] }}</span>
                                    </a>
                                    <a href="{{ route('activities', ['type' => 'product_updated', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'product_updated'
                                            ? 'bg-blue-600 text-white shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Diedit
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'product_updated' ? 'bg-white/20' : 'bg-blue-50 dark:bg-blue-900/50' }}">{{ $counts['product_updated'] }}</span>
                                    </a>
                                    <a href="{{ route('activities', ['type' => 'product_deleted', 'sort' => $sort]) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $type === 'product_deleted'
                                            ? 'bg-red-600 text-white shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Dihapus
                                        <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $type === 'product_deleted' ? 'bg-white/20' : 'bg-red-50 dark:bg-red-900/50' }}">{{ $counts['product_deleted'] }}</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Sort -->
                            <div class="shrink-0">
                                <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                    </svg>
                                    Urutkan
                                </label>
                                <div class="flex gap-2">
                                    <a href="{{ route('activities', ['type' => $type, 'sort' => 'terbaru']) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $sort === 'terbaru'
                                            ? 'bg-gray-800 dark:bg-gray-100 text-white dark:text-gray-900 shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                        </svg>
                                        Terbaru
                                    </a>
                                    <a href="{{ route('activities', ['type' => $type, 'sort' => 'terlama']) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition
                                        {{ $sort === 'terlama'
                                            ? 'bg-gray-800 dark:bg-gray-100 text-white dark:text-gray-900 shadow-sm'
                                            : 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                        Terlama
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($activities->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-1">Belum Ada Aktivitas</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Riwayat akan muncul setelah Anda menambahkan, membeli, atau menghapus produk.</p>
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold text-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
                            </svg>
                            Kembali ke Beranda
                        </a>
                    </div>
                    @else
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($activities as $activity)
                        @php
                        $type = $activity->type;
                        $colors = [
                        'product_added' => ['bg-emerald-100 dark:bg-emerald-900/40', 'text-emerald-600 dark:text-emerald-400', 'border-emerald-200 dark:border-emerald-800', 'bg-emerald-50 dark:bg-emerald-900/30', 'text-emerald-700 dark:text-emerald-300'],
                        'product_sold' => ['bg-indigo-100 dark:bg-indigo-900/40', 'text-indigo-600 dark:text-indigo-400', 'border-indigo-200 dark:border-indigo-800', 'bg-indigo-50 dark:bg-indigo-900/30', 'text-indigo-700 dark:text-indigo-300'],
                        'product_out_of_stock' => ['bg-amber-100 dark:bg-amber-900/40', 'text-amber-600 dark:text-amber-400', 'border-amber-200 dark:border-amber-800', 'bg-amber-50 dark:bg-amber-900/30', 'text-amber-700 dark:text-amber-300'],
                        'product_deleted' => ['bg-red-100 dark:bg-red-900/40', 'text-red-600 dark:text-red-400', 'border-red-200 dark:border-red-800', 'bg-red-50 dark:bg-red-900/30', 'text-red-700 dark:text-red-300'],
                        'product_updated' => ['bg-blue-100 dark:bg-blue-900/40', 'text-blue-600 dark:text-blue-400', 'border-blue-200 dark:border-blue-800', 'bg-blue-50 dark:bg-blue-900/30', 'text-blue-700 dark:text-blue-300'],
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
                        'product_added' => 'Produk Ditambahkan',
                        'product_sold' => 'Produk Terjual',
                        'product_out_of_stock' => 'Stok Habis',
                        'product_deleted' => 'Produk Dihapus',
                        'product_updated' => 'Produk Diedit',
                        ];
                        @endphp
                        <div class="px-6 py-4 flex items-start gap-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                            <!-- Ikon -->
                            <div class="w-10 h-10 rounded-full {{ $c[0] }} flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 {{ $c[1] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $icons[$type] ?? $icons['product_added'] !!}
                                </svg>
                            </div>

                            <!-- Konten -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full border {{ $c[2] }} {{ $c[4] }}">
                                        {{ $labels[$type] ?? 'Aktivitas' }}
                                    </span>
                                    <span class="text-xs text-gray-400 dark:text-gray-500">
                                        {{ $activity->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">{{ $activity->description }}</p>

                                @if (!empty($activity->metadata) && isset($activity->metadata['product_name']))
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    Produk: <span class="font-medium text-gray-500 dark:text-gray-400">{{ $activity->metadata['product_name'] }}</span>
                                    @if (isset($activity->metadata['stock']))
                                    • Stok: <span class="font-medium">{{ $activity->metadata['stock'] }}</span>
                                    @endif
                                    @if (isset($activity->metadata['price']))
                                    • Harga: <span class="font-medium">Rp {{ number_format($activity->metadata['price'], 0, ',', '.') }}</span>
                                    @endif
                                </p>
                                @endif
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

@push('scripts')
<script>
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
</script>
@endpush
@endsection