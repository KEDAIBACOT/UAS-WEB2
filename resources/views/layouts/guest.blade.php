<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Dark mode: applied before first paint to avoid a light-mode flash -->
        <script>
            (function () {
                const stored = localStorage.getItem('theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 dark:text-gray-100 antialiased">
        <div class="min-h-screen relative overflow-hidden flex flex-col justify-center items-center px-4 py-10
                    bg-[linear-gradient(135deg,#eef2ff_0%,#f5f3ff_25%,#fefce8_60%,#fef9e7_100%)]
                    dark:bg-[linear-gradient(135deg,#0f172a_0%,#1e1b4b_25%,#18181b_60%,#0c0a09_100%)]">

            <!-- Blob decorations -->
            <div class="absolute -top-20 -left-20 w-[600px] h-[600px] bg-indigo-400 dark:bg-indigo-600 rounded-full filter blur-[120px] opacity-40 dark:opacity-20"></div>
            <div class="absolute top-1/3 -right-20 w-[600px] h-[600px] bg-amber-300 dark:bg-amber-600 rounded-full filter blur-[120px] opacity-35 dark:opacity-15"></div>
            <div class="absolute bottom-0 left-1/4 w-[500px] h-[500px] bg-violet-300 dark:bg-violet-700 rounded-full filter blur-[120px] opacity-30 dark:opacity-15"></div>

            <!-- Logo -->
            <div class="relative z-10 mb-6">
                <a href="/">
                    <x-application-logo class="w-16 h-16 fill-current text-gray-500 dark:text-gray-300" />
                </a>
            </div>

            <!-- Card -->
            <div class="relative z-10 w-full sm:max-w-md px-8 py-8
                        bg-white/70 dark:bg-gray-900/70 backdrop-blur-md
                        border border-white/60 dark:border-gray-700/60
                        shadow-xl rounded-3xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>