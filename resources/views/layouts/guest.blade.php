<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-mist font-sans text-ink antialiased">
        <div class="relative flex min-h-screen flex-col items-center overflow-hidden px-4 py-10 sm:justify-center">
            <x-windmill-scene class="absolute bottom-0 right-0 w-full max-w-2xl" />

            <a href="/" class="relative flex min-h-11 items-center gap-3 rounded-xl text-3xl font-bold tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-ink">
                <x-application-logo class="size-10 text-pine" />
                {{ config('app.name') }}
            </a>

            <main class="relative mt-6 w-full rounded-2xl bg-white p-6 sm:max-w-md sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
