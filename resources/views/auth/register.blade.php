@extends('layouts.app')

@section('title', 'Registrasi')

@section('content')
<div class="relative min-h-screen flex">
    <!-- Panel Kiri: Brand & Informasi -->
    <div
        class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-purple-700 via-purple-800 to-indigo-900">
        <div
            class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-400/20 rounded-full blur-3xl -translate-x-1/3 translate-y-1/3">
        </div>
        <div class="absolute top-1/2 left-10 w-48 h-48 bg-fuchsia-300/20 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col justify-between p-12 text-white w-full">
            <div class="flex items-center gap-3 fade-in-up fade-in-visible">
                <div class="w-11 h-11 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span class="text-2xl font-bold tracking-tight">{{ config('app.name', 'FormLogin') }}</span>
            </div>

            <div class="fade-in-up fade-in-visible" style="animation-delay: 150ms">
                <h2 class="text-4xl font-bold leading-tight mb-4">
                    Mulai Perjalanan Anda<br>Bersama Kami
                </h2>
                <p class="text-purple-100 text-lg mb-8 leading-relaxed">
                    Bergabunglah dengan ribuan pengguna lain yang telah mempercayai platform kami untuk kebutuhan
                    autentikasi digital mereka.
                </p>
                <div class="flex flex-col gap-4 stagger-fade">
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-emerald-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span class="text-sm">Registrasi cepat dan mudah dalam hitungan menit</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-cyan-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span class="text-sm">Keamanan data terjamin dengan enkripsi tingkat tinggi</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-lg px-4 py-3 hover-lift">
                        <svg class="w-6 h-6 text-amber-300 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm">Akses dashboard eksklusif setelah registrasi</span>
                    </div>
                </div>
            </div>

            <div class="text-sm text-purple-200">
                &copy; {{ date('Y') }} {{ config('app.name', 'FormLogin') }}. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </div>

    <!-- Panel Kanan: Form Registrasi -->
    <div class="flex-1 flex flex-col justify-center items-center px-6 py-12 lg:px-12 bg-gray-50 dark:bg-gray-950">
        <div class="w-full max-w-md">
            <!-- Logo Mobile -->
            <div class="mb-8 flex items-center gap-3 lg:hidden fade-in-up fade-in-visible">
                <div class="w-11 h-11 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ config('app.name', 'FormLogin') }}</span>
            </div>

            <div class="fade-in-up fade-in-visible" style="animation-delay: 200ms">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Buat Akun Baru</h1>
                <p class="text-gray-500 dark:text-gray-400 mb-8">Isi formulir di bawah ini untuk memulai.</p>
            </div>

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

            <form method="POST" action="{{ route('register.attempt') }}" class="space-y-5">
                @csrf

                <div class="fade-in-up fade-in-visible" style="animation-delay: 300ms">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                            autocomplete="name" placeholder="Nama lengkap Anda"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fade-in-up fade-in-visible" style="animation-delay: 400ms">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            autocomplete="email" placeholder="nama@perusahaan.com"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fade-in-up fade-in-visible" style="animation-delay: 500ms" data-password-field>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="w-full pl-11 pr-11 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <button type="button" data-toggle-password
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 transition"
                            aria-label="Tampilkan password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm-3-8a10 10 0 00-9.4 6 10 10 0 0018.8 0A10 10 0 0012 4z" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2">
                        <div class="flex items-center gap-2 mb-1.5">
                            <div id="strength-bar-1" class="h-1.5 flex-1 rounded-full bg-gray-200 dark:bg-gray-700 transition-all duration-300"></div>
                            <div id="strength-bar-2" class="h-1.5 flex-1 rounded-full bg-gray-200 dark:bg-gray-700 transition-all duration-300"></div>
                            <div id="strength-bar-3" class="h-1.5 flex-1 rounded-full bg-gray-200 dark:bg-gray-700 transition-all duration-300"></div>
                            <div id="strength-bar-4" class="h-1.5 flex-1 rounded-full bg-gray-200 dark:bg-gray-700 transition-all duration-300"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span id="strength-text" class="text-xs text-gray-400 dark:text-gray-500">Kekuatan password</span>
                        </div>
                    </div>
                    @error('password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="fade-in-up fade-in-visible" style="animation-delay: 600ms" data-password-field>
                        <label for="password_confirmation"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            autocomplete="new-password" placeholder="Ulangi password Anda"
                            class="w-full pl-11 pr-11 py-3 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <button type="button" data-toggle-password
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition"
                            aria-label="Tampilkan password">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm-3-8a10 10 0 00-9.4 6 10 10 0 0018.8 0A10 10 0 0012 4z" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-3 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 hover-lift fade-in-up fade-in-visible"
                    style="animation-delay: 700ms">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2 5a4 4 0 11-8 0 4 4 0 018 0zm3-8a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Buat Akun
                </button>
            </form>

            <div class="mt-8 relative fade-in-up fade-in-visible" style="animation-delay: 800ms">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-gray-50 dark:bg-gray-950 px-4 text-sm text-gray-400 dark:text-gray-500">Sudah punya akun?</span>
                </div>
            </div>

            <div class="mt-6 text-center fade-in-up fade-in-visible" style="animation-delay: 900ms">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 15l-3-3m0 0l3-3m-3 3h8m-8 8a9 9 0 110-18 9 9 0 010 18z" />
                    </svg>
                    Masuk ke Akun
                </a>
            </div>
        </div>
    </div>
</div>
@endsection