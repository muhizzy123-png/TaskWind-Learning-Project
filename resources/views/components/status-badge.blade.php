@props(['status'])

<span data-status="{{ $status->value }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3 py-1 text-sm font-semibold text-ink']) }}>
    <span class="h-2.5 w-2.5 rounded-full bg-[var(--swatch)]" aria-hidden="true"></span>
    {{ $status->label() }}
</span>
