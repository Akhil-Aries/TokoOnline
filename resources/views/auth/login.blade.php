@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="relative min-h-screen flex">
    <!-- Panel Kiri: Brand & Informasi -->
    <div
        class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800">
        <div
            class="absolute top-0 left-0 w-72 h-72 bg-white/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 right-0 w-96 h-96 bg-purple-400/20 rounded-full blur-3xl translate-x-1/3 translate-y-1/3">
        </div>
        <div class="absolute top-1/3 right-10 w-40 h-40 bg-cyan-300/20 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
            <div class="flex items-center gap-3 fade-in-up fade-in-visible">
                <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold tracking-tight">{{ config('app.name', 'FormLogin') }}</span>
            </div>

            <div class="fade-in-up fade-in-visible" style="animation-delay: 150ms">
                <h2 class="text-4xl font-bold leading-tight mb-4">
                    Kelola Akses Anda<br>dengan Aman & Mudah
                </h2>
                <p class="text-indigo-100 text-lg mb-8 leading-relaxed">
                    Platform modern untuk mengelola autentikasi pengguna Anda dengan keamanan tingkat tinggi dan
                    pengalaman yang profesional.
                </p>
                <div class="flex flex-col gap-4 stagger-fade">
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-emerald-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm">Autentikasi multi-level dengan enkripsi password</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-cyan-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span class="text-sm">Sesi pengguna yang aman dan terlindungi</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-amber-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="text-sm">Dashboard interaktif yang responsif</span>
                    </div>
                </div>
            </div>

            <div class="text-sm text-indigo-200">
                &copy; {{ date('Y') }} {{ config('app.name', 'FormLogin') }}. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Form Login -->
    <div class="flex-1 flex flex-col justify-center items-center px-6 py-12 lg:px-12 bg-gray-50 dark:bg-gray-950">
        <div class="w-full max-w-md">
            <!-- Logo Mobile -->
            <div class="mb-8 flex items-center gap-3 lg:hidden fade-in-up fade-in-visible">
                <div class="w-11 h-11 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ config('app.name', 'FormLogin') }}</span>
            </div>

            <div class="fade-in-up fade-in-visible" style="animation-delay: 200ms">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Selamat Datang Kembali</h1>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Masuk untuk mengakses akun Anda dan lanjutkan aktivitas.</p>
            </div>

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

            @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 bg-red-50 dark:bg-red-900/40 dark:border-red-800 dark:text-red-300 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="text-sm font-semibold mb-1">Terjadi kesalahan:</p>
                    <ul class="text-sm space-y-0.5">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf

                <div class="fade-in-up fade-in-visible" style="animation-delay: 300ms">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            autocomplete="email" placeholder="nama@perusahaan.com"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fade-in-up fade-in-visible" style="animation-delay: 400ms">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        <button type="button" data-toggle-password
                            class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 dark:hover:text-indigo-300 transition">
                            Lihat Password
                        </button>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            placeholder="Masukkan password Anda"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    @error('password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between fade-in-up fade-in-visible" style="animation-delay: 500ms">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" name="remember" id="remember"
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-3 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 hover-lift fade-in-up fade-in-visible"
                    style="animation-delay: 600ms">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-8 8a9 9 0 110-18 9 9 0 010 18z" />
                    </svg>
                    Masuk ke Akun
                </button>
            </form>

            <div class="mt-8 relative fade-in-up fade-in-visible" style="animation-delay: 700ms">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-gray-50 dark:bg-gray-950 px-4 text-sm text-gray-400 dark:text-gray-500">Belum punya akun?</span>
                </div>
            </div>

            <div class="mt-6 text-center fade-in-up fade-in-visible" style="animation-delay: 800ms">
                <a href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2 5a4 4 0 11-8 0 4 4 0 018 0zm3-8a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection