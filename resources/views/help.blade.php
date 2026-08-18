@extends('layouts.app')

@section('title', 'Bantuan')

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
                    <a href="{{ route('help') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg bg-white/15 text-white font-medium transition">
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
                        <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">Bantuan</h1>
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
        <main class="p-4 sm:p-6 lg:p-8 max-w-5xl mx-auto w-full">
            <!-- Header Bantuan -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center">
                        <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.364 5.636l-3.536 3.536m0 0a3 3 0 11-4.243 4.243 3 3 0 014.243-4.243zM3 21a9 9 0 0118 0" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Pusat Bantuan</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Panduan lengkap penggunaan toko online</p>
                    </div>
                </div>
            </div>

            <!-- Grid: Navigasi Kiri + Konten Kanan -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Navigasi Cepat -->
                <div class="lg:col-span-3">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden lg:sticky lg:top-24">
                        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-800">
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">Daftar Isi</p>
                        </div>
                        <nav class="p-2 space-y-0.5">
                            <a href="#tambah-produk" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Menambahkan Produk
                            </a>
                            <a href="#membeli-produk" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Membeli Produk
                            </a>
                            <a href="#mengedit-produk" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Mengedit Produk
                            </a>
                            <a href="#menghapus-produk" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Menghapus Produk
                            </a>
                            <a href="#riwayat-aktivitas" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Riwayat Aktivitas
                            </a>
                            <a href="#mode-gelap" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Mode Gelap / Terang
                            </a>
                            <a href="#profil" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/40 hover:text-indigo-700 dark:hover:text-indigo-300 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span>
                                Mengelola Profil
                            </a>
                        </nav>
                        <div class="p-4 border-t border-gray-100 dark:border-gray-800">
                            <a href="{{ route('dashboard') }}"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold text-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
                                </svg>
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Konten Panduan -->
                <div class="lg:col-span-9 space-y-6">
                    <!-- 1. Menambahkan Produk -->
                    <div id="tambah-produk" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Menambahkan Produk</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Cara menambahkan produk baru ke toko</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Buka halaman <strong>Beranda Toko</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik tombol <strong>"Tambah Produk Baru"</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Isi <strong>Nama Produk</strong>, <strong>Harga</strong>, dan <strong>Stok</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300"><strong>(Opsional)</strong> Pilih gambar produk.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">5</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik <strong>"Tambahkan Produk"</strong> — produk langsung tampil di daftar!</p>
                                </li>
                            </ol>
                            <div class="px-4 py-3 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-sm text-emerald-700 dark:text-emerald-300 flex items-start gap-2">
                                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Produk baru otomatis tercatat di <strong>Riwayat Aktivitas</strong>.</span>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Membeli Produk -->
                    <div id="membeli-produk" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Membeli Produk</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Cara membeli produk dari beranda</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Pada kartu produk, klik tombol <strong>"Beli"</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Stok produk otomatis <strong>berkurang 1</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Aktivitas penjualan tercatat di <strong>Riwayat</strong>.</p>
                                </li>
                            </ol>
                            <div class="px-4 py-3 rounded-lg bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 text-sm text-amber-700 dark:text-amber-300 flex items-start gap-2">
                                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Jika stok habis, tombol "Beli" menjadi <strong>"Stok Habis"</strong> dan tidak bisa diklik.</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Mengedit Produk -->
                    <div id="mengedit-produk" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Mengedit Produk</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Mengubah nama, harga, stok, atau gambar produk</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Pada kartu produk, klik <strong>ikon pensil</strong> (biru).</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Perbarui <strong>nama</strong>, <strong>harga</strong>, atau <strong>stok</strong> produk.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik <strong>"Simpan Perubahan"</strong> — produk langsung diperbarui!</p>
                                </li>
                            </ol>
                            <div class="px-4 py-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-sm text-blue-700 dark:text-blue-300 flex items-start gap-2">
                                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Perubahan produk tercatat di <strong>Riwayat Aktivitas</strong> sebagai "Produk Diedit".</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Menghapus Produk -->
                    <div id="menghapus-produk" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-red-100 dark:bg-red-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Menghapus Produk</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Cara menghapus produk yang tidak dijual</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik <strong>ikon tempat sampah</strong> (merah) di kartu produk.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Konfirmasi penghapusan muncul — klik <strong>"OK"</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-red-100 dark:bg-red-900/50 text-red-700 dark:text-red-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Produk dihapus permanen. Aktivitas tercatat di Riwayat.</p>
                                </li>
                            </ol>
                            <div class="px-4 py-3 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-sm text-red-700 dark:text-red-300 flex items-start gap-2">
                                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Penghapusan bersifat <strong>permanen</strong> dan tidak bisa dibatalkan.</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Riwayat Aktivitas -->
                    <div id="riwayat-aktivitas" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Riwayat Aktivitas</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Memantau semua perubahan produk</p>
                            </div>
                        </div>
                        <div class="px-6 py-5">
                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-4">Halaman <strong>Riwayat Aktivitas</strong> mencatat semua kejadian berikut:</p>
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <div class="px-4 py-3 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-emerald-700 dark:text-emerald-300">Ditambahkan</p>
                                        <p class="text-xs text-emerald-600 dark:text-emerald-400">Produk baru masuk</p>
                                    </div>
                                </div>
                                <div class="px-4 py-3 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 border border-indigo-200 dark:border-indigo-800 flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-indigo-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-indigo-700 dark:text-indigo-300">Terjual</p>
                                        <p class="text-xs text-indigo-600 dark:text-indigo-400">Produk dibeli</p>
                                    </div>
                                </div>
                                <div class="px-4 py-3 rounded-lg bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-800 flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-amber-700 dark:text-amber-300">Stok Habis</p>
                                        <p class="text-xs text-amber-600 dark:text-amber-400">Stok menjadi 0</p>
                                    </div>
                                </div>
                                <div class="px-4 py-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-blue-700 dark:text-blue-300">Diedit</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400">Produk diperbarui</p>
                                    </div>
                                </div>
                                <div class="px-4 py-3 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 flex items-center gap-3">
                                    <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                                    <div>
                                        <p class="text-xs font-bold text-red-700 dark:text-red-300">Dihapus</p>
                                        <p class="text-xs text-red-600 dark:text-red-400">Produk dihapus</p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">Di beranda, bagian <strong>"Riwayat Aktivitas"</strong> menampilkan 15 aktivitas terbaru. Klik <strong>"Lihat Semua"</strong> untuk halaman lengkap.</p>
                        </div>
                    </div>

                    <!-- 5. Mode Gelap / Terang -->
                    <div id="mode-gelap" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Mode Gelap / Terang</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Mengubah tampilan aplikasi</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik tombol <strong>ikon bulan/matahari</strong> di pojok kanan bawah.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Tampilan langsung berganti antara <strong>terang</strong> dan <strong>gelap</strong>.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Pilihan Anda <strong>tersimpan otomatis</strong>.</p>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- 6. Mengelola Profil -->
                    <div id="profil" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden scroll-mt-24">
                        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center shrink-0">
                                <svg class="w-4.5 h-4.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-gray-100">Mengelola Profil</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Memperbarui data diri dan kata sandi</p>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-3">
                            <ol class="space-y-3">
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Klik menu <strong>"Profil Saya"</strong> di sidebar atau avatar di pojok kanan atas.</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Perbarui <strong>nama</strong> dan <strong>email</strong>, lalu klik "Simpan Perubahan".</p>
                                </li>
                                <li class="flex items-start gap-3">
                                    <span class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">Gunakan kolom <strong>"Ubah Kata Sandi"</strong> untuk ganti password.</p>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- Kontak -->
                    <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 text-white rounded-2xl p-6">
                        <div class="flex flex-col sm:flex-row items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold mb-1">Masih Butuh Bantuan?</h3>
                                <p class="text-sm text-indigo-100">Hubungi tim dukungan kami, kami siap membantu Anda.</p>
                            </div>
                            <div class="flex gap-3 shrink-0">
                                <a href="mailto:support@{{ strtolower(config('app.name', 'tokoonline')) }}.com"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 backdrop-blur text-white rounded-lg font-semibold text-sm hover:bg-white/25 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    Email
                                </a>
                                <a href="{{ route('dashboard') }}"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-indigo-700 rounded-lg font-semibold text-sm hover:bg-indigo-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
                                    </svg>
                                    Beranda
                                </a>
                            </div>
                        </div>
                    </div>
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
</script>
@endpush
@endsection