<!-- Dims the page behind the phone menu -->
<div x-show="menuOpen" x-transition.opacity @click="closeMenu()" class="fixed inset-0 z-30 bg-ink/25 lg:hidden" style="display: none"></div>

<!-- Fixed on large screens, slides in from the left on phones -->
<aside
    id="sidebar"
    class="invisible fixed inset-y-0 left-0 z-40 flex w-56 -translate-x-full flex-col gap-5 overflow-y-auto bg-pine-dark p-2 pb-5 text-white transition-[transform,visibility] duration-200 ease-out motion-reduce:transition-none lg:visible lg:translate-x-0 lg:px-3.5 lg:pt-5"
    :class="{ 'invisible -translate-x-full transition-[transform,visibility]': ! menuOpen, 'transition-transform': menuOpen }"
>
    <div class="flex items-center gap-1">
        <button
            type="button"
            x-ref="closeMenu"
            @click="closeMenu()"
            aria-label="{{ __('Close menu') }}"
            class="grid size-11 place-items-center rounded-xl hover:bg-pine-light focus:outline-none focus-visible:ring-2 focus-visible:ring-white lg:hidden"
        >
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>

        <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-2.5 rounded-xl px-2 text-xl lg:px-3 font-bold tracking-tight focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <x-application-logo class="size-6 text-mist" />
            {{ config('app.name') }}
        </a>
    </div>

    <nav aria-label="{{ __('Main') }}" class="flex flex-col gap-1">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="size-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4l1 1 2-2M2.5 10.5l1 1 2-2M8 4.5h5.5M8 11h5.5" /></svg>
            {{ __('My tasks') }}
        </x-sidebar-link>
    </nav>

    <div class="mt-auto flex flex-col gap-1">
        <x-sidebar-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-white text-xs font-semibold text-ink" aria-hidden="true">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
            <span class="min-w-0 truncate">{{ Auth::user()->name }}<span class="sr-only">, {{ __('Profile') }}</span></span>
        </x-sidebar-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center gap-2.5 rounded-xl px-3 text-white transition-colors hover:bg-pine-light focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <span class="grid w-7 shrink-0 place-items-center"><svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2.5H3v11h3M10 5l3 3-3 3M13 8H6.5" /></svg></span>
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</aside>
