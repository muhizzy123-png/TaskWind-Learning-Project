<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="bg-cloud font-sans text-ink antialiased"
        x-data="{
            menuOpen: false,
            openMenu() {
                this.menuOpen = true;
                this.$nextTick(() => this.$refs.closeMenu.focus());
            },
            closeMenu() {
                if (! this.menuOpen) return;
                this.menuOpen = false;
                this.$nextTick(() => this.$refs.openMenu.focus());
            },
        }"
        :class="{ 'overflow-hidden': menuOpen }"
        @keydown.escape.window="closeMenu()"
        @resize.window="if (window.innerWidth >= 1024) menuOpen = false"
    >
        <a href="#content" class="sr-only z-50 rounded-xl bg-white px-4 py-3 font-semibold focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            {{ __('Skip to content') }}
        </a>

        @include('layouts.navigation')

        <!-- Clips the page while it is pushed aside; clipping on <body> does not work on phones -->
        <div class="overflow-x-clip">
            <!-- Slides aside with the phone menu, so the page title is not covered -->
            <div
                class="flex min-h-screen flex-col transition-transform duration-200 ease-out motion-reduce:transition-none lg:pl-56"
                :class="{ 'translate-x-56': menuOpen }"
                :inert="menuOpen"
            >
                <!-- Phone top bar. Its contents hide while the menu shows the same logo. -->
                <div class="flex items-center gap-1 bg-pine-dark p-2 text-white lg:hidden" :class="{ '[&>*]:opacity-0': menuOpen }">
                    <button
                        type="button"
                        x-ref="openMenu"
                        @click="openMenu()"
                        aria-controls="sidebar"
                        :aria-expanded="menuOpen"
                        aria-label="{{ __('Open menu') }}"
                        class="grid size-11 place-items-center rounded-xl hover:bg-pine-light focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>

                    <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 rounded-xl px-2 text-xl font-bold tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <x-application-logo class="size-6 text-mist" />
                        {{ config('app.name') }}
                    </a>
                </div>

                <!-- Page heading, lined up with the text inside the panels below -->
                @isset($header)
                    <header class="relative overflow-hidden bg-mist px-10 py-7 sm:px-16">
                        <x-windmill-scene class="absolute bottom-0 right-0 h-full w-full max-w-xl" />
                        <div class="relative">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page content -->
                <main id="content" tabindex="-1" class="flex-1 px-4 py-7 focus:outline-none sm:px-10">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
