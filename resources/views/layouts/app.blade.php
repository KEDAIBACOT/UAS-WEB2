<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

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
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans antialiased dark:bg-gray-900">
        <div class="min-h-screen relative overflow-hidden bg-[linear-gradient(135deg,#eef2ff_0%,#f5f3ff_25%,#fefce8_60%,#fef9e7_100%)] dark:bg-[linear-gradient(135deg,#0f172a_0%,#1e1b4b_25%,#18181b_60%,#0c0a09_100%)]">
            <!-- Blob decorations -->
            <div class="absolute -top-20 -left-20 w-[600px] h-[600px] bg-indigo-400 dark:bg-indigo-600 rounded-full filter blur-[120px] opacity-40 dark:opacity-20"></div>
            <div class="absolute top-1/3 -right-20 w-[600px] h-[600px] bg-amber-300 dark:bg-amber-600 rounded-full filter blur-[120px] opacity-35 dark:opacity-15"></div>
            <div class="absolute bottom-0 left-1/4 w-[500px] h-[500px] bg-violet-300 dark:bg-violet-700 rounded-full filter blur-[120px] opacity-30 dark:opacity-15"></div>
            <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-slate-300 dark:bg-slate-700 rounded-full filter blur-[120px] opacity-25 dark:opacity-15"></div>

            <div class="relative z-10">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm border-b border-white/40 dark:border-gray-700/60">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-gray-900 dark:text-gray-100">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="text-gray-900 dark:text-gray-100">
                {{ $slot }}
            </main>
        </div>
    </div>

    @if (session('success'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: @json(session('error')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>