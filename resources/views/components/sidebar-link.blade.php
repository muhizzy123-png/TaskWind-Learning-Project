@props(['active' => false])

<a
    @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'flex min-h-11 items-center gap-2.5 rounded-xl px-3 transition-colors',
        'focus:outline-none focus-visible:ring-2 focus-visible:ring-white',
        'bg-mist font-bold text-ink' => $active,
        'text-white hover:bg-pine-light' => ! $active,
    ]) }}
>
    {{ $slot }}
</a>
