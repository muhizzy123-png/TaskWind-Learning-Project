{{-- Local-only page that shows every UI component in one place. --}}
<x-app-layout title="UI components">
    <x-slot name="header">
        <h1 class="text-2xl font-bold sm:text-3xl">UI components</h1>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-semibold">Buttons</h2>
            <div class="mt-4 flex flex-wrap gap-3">
                <x-primary-button type="button">New task</x-primary-button>
                <x-secondary-button>Cancel</x-secondary-button>
                <x-danger-button type="button">Delete task</x-danger-button>
                <x-primary-button type="button" disabled>Disabled</x-primary-button>
                <a href="#fields" class="btn btn-secondary">Link as button</a>
            </div>
        </section>

        <section id="fields" class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-semibold">Fields</h2>
            <div class="mt-4 grid max-w-3xl gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="ui-title" value="Title" />
                    <x-text-input id="ui-title" class="mt-1 block w-full" placeholder="Review the report export" />
                </div>
                <div>
                    <x-input-label for="ui-priority" value="Priority" />
                    <x-select-input id="ui-priority" class="mt-1 block w-full">
                        @foreach (App\Enums\TaskPriority::cases() as $priority)
                            <option value="{{ $priority->value }}">{{ $priority->label() }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <div>
                    <x-input-label for="ui-error" value="With an error" />
                    <x-text-input id="ui-error" class="mt-1 block w-full" invalid />
                    <x-input-error class="mt-2" :messages="['The title field is required.']" />
                </div>
                <div>
                    <x-input-label for="ui-disabled" value="Disabled" />
                    <x-text-input id="ui-disabled" class="mt-1 block w-full" value="Cannot be changed" disabled />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="ui-description" value="Description" />
                    <x-textarea-input id="ui-description" class="mt-1 block w-full" />
                </div>
            </div>
        </section>

        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-semibold">Status</h2>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                @foreach (App\Enums\TaskStatus::cases() as $status)
                    <x-status-badge :status="$status" />
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                @foreach (App\Enums\TaskStatus::cases() as $status)
                    <x-status-select :selected="$status" aria-label="Example status, starts as {{ $status->label() }}" />
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl bg-white p-6">
            <h2 class="text-lg font-semibold">Priority</h2>
            <div class="mt-4 flex flex-wrap gap-6">
                @foreach (App\Enums\TaskPriority::cases() as $priority)
                    <x-priority :priority="$priority" />
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
