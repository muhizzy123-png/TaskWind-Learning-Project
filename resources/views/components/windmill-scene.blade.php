{{-- Hills and two windmills. Decoration only, so it is hidden from screen readers. --}}
<svg viewBox="0 0 520 120" preserveAspectRatio="xMaxYMax meet" aria-hidden="true" {{ $attributes->merge(['class' => 'pointer-events-none']) }}>
    <path class="fill-mist-dark/60" d="M0 120C90 84 170 78 260 92S430 74 520 60V120Z" />

    <g class="hidden sm:block">
        <g class="fill-lavender/60">
            <path d="M219 56L216.5 98H227.500L225 56Q222 52 219 56Z" />
            <g transform="translate(222 56) rotate(18) scale(.65)"><x-windmill-blades /></g>
        </g>
        <g class="fill-lavender">
            <path d="M286 46L282.500 104H297.500L294 46Q290 40 286 46Z" />
            <g transform="translate(290 46) rotate(38) scale(.9)"><x-windmill-blades /></g>
        </g>
    </g>

    <path class="fill-mist-dark" d="M60 120C170 100 250 108 340 104S470 96 520 88V120Z" />
</svg>
