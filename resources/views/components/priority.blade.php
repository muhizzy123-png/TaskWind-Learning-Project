@props(['priority'])

@php
    $circle = 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Z';

    // Warning triangle, "!" circle, "i" circle (Lucide shapes).
    // Full class names, so Tailwind can find them.
    [$path, $colour] = match ($priority) {
        App\Enums\TaskPriority::High => ['m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3ZM12 9v4M12 17h.01', 'text-priority-high'],
        App\Enums\TaskPriority::Medium => [$circle.'M12 8v4M12 16h.01', 'text-priority-medium'],
        App\Enums\TaskPriority::Low => [$circle.'M12 16v-4M12 8h.01', 'text-priority-low'],
    };
@endphp

<span {{ $attributes->class('inline-flex items-center gap-1.5 whitespace-nowrap text-sm font-bold text-ink') }}>
    <svg class="h-5 w-5 flex-none {{ $colour }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="{{ $path }}" />
    </svg>
    {{ $priority->label() }}
</span>
