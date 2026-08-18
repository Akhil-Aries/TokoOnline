<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel')) - {{ config('app.name', 'FormLogin') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        [x-cloak] { display: none !important; }

        /* ============================================
           Dark Mode Toggle Button — Optimasi
           ============================================
           Tombol SELALU terlihat saat scroll karena:
           1. position: fixed  -> menempel pada viewport
           2. z-index: 9999    -> selalu di atas elemen lain
           3. isolation: isolate -> mencegah stacking context bermasalah
           4. will-change      -> optimasi performa animasi
        */
        .dark-toggle-btn {
            position: fixed !important;
            bottom: 1.25rem !important;
            right: 1.25rem !important;
            z-index: 9999 !important;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            isolation: isolate;
            will-change: transform;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            transition: background-color 0.25s ease, color 0.25s ease, transform 0.15s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }
        .dark-toggle-btn:hover { transform: scale(1.05); }
        .dark-toggle-btn:active { transform: scale(0.92); }
        .dark-toggle-btn svg { transition: transform 0.4s ease, opacity 0.4s ease; }
        .dark-toggle-btn .icon-moon { display: none; }
        .dark-toggle-btn .icon-sun { display: block; }
        html.dark .dark-toggle-btn .icon-moon { display: block; }
        html.dark .dark-toggle-btn .icon-sun { display: none; }
        html.dark .dark-toggle-btn .icon-sun,
        html:not(.dark) .dark-toggle-btn .icon-moon {
            transform: rotate(90deg) scale(0.5);
            opacity: 0;
        }

        /* Efek scroll: tombol mendapat shadow lebih tegas saat halaman di-scroll
           agar tetap terlihat jelas di atas konten apa pun */
        .dark-toggle-btn.is-scrolled {
            box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        /* ============================================
           Sembunyikan Scrollbar pada Sidebar
           ============================================
           Sidebar tetap bisa di-scroll (overflow-y: auto),
           tetapi scrollbar tidak terlihat agar tampilan
           sidebar lebih bersih & rapi.
        */
        #sidebar nav {
            overflow-y: auto;
            scrollbar-width: none;  /* Firefox */
            -ms-overflow-style: none;  /* IE/Edge lama */
        }
        #sidebar nav::-webkit-scrollbar {
            display: none;  /* Chrome, Safari, Edge baru */
        }
    </style>

    <script>
        // Dark mode - cegah flash sebelum CSS dimuat
        (function() {
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (stored === 'dark' || (!stored && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="h-full antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
    @if (session('success'))
        <template data-flash-success="{{ session('success') }}"></template>
    @endif
    @if (session('error'))
        <template data-flash-error="{{ session('error') }}"></template>
    @endif

    <!-- Toast Container -->
    <div id="toast-container"
        class="fixed top-4 right-4 z-[100] flex flex-col gap-3 w-80 max-w-[calc(100vw-2rem)] pointer-events-none"></div>

    <!-- Dark Mode Toggle — selalu terlihat saat scroll -->
    <button type="button" id="dark-mode-toggle" aria-label="Ganti mode gelap"
        class="dark-toggle-btn fixed bottom-5 right-5 z-[9999] bg-white text-gray-600 shadow-lg ring-1 ring-gray-200 hover:bg-gray-100 hover:text-gray-900 dark:bg-gray-800 dark:text-gray-300 dark:ring-gray-700 dark:hover:bg-gray-700 dark:hover:text-white">
        <svg class="icon-sun w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M12 8a4 4 0 100 8 4 4 0 000-8z" />
        </svg>
        <svg class="icon-moon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
    </button>

    @yield('content')

    @stack('scripts')
</body>
</html>