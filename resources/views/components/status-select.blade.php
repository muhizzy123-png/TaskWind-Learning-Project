{{-- The pill used in task lists. Give it an aria-label that names the task. --}}
@props(['selected'])

<select
    x-data
    x-on:change="$el.dataset.status = $el.value"
    data-status="{{ $selected->value }}"
    {{ $attributes->merge(['name' => 'status', 'class' => 'min-h-11 cursor-pointer rounded-full border-transparent py-2 pl-4 pr-10 text-sm font-semibold text-ink focus:border-pine focus:ring-1 focus:ring-pine']) }}
>
    @foreach (App\Enums\TaskStatus::cases() as $status)
        <option value="{{ $status->value }}" @selected($status === $selected)>{{ $status->label() }}</option>
    @endforeach
</select>
