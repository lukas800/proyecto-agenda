<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Barbería')</title>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-100 text-stone-900 antialiased">
        <header class="sticky top-0 z-30 border-b border-stone-200 bg-white/95 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">
                <a href="{{ route('turnero') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-500 text-white">✂</span>
                    <span>Barbería</span>
                </a>

                <div class="flex items-center gap-3">
                    @yield('header-actions')
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
            @yield('content')
        </main>

        @stack('scripts')
    </body>
</html>
