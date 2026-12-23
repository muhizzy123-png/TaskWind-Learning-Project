<x-app-layout :title="__('My tasks')">
    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ __('My tasks') }}</h1>
    </x-slot>

    <div class="rounded-2xl bg-white p-6">
        {{ __('Tasks assigned to you will show up here.') }}
    </div>
</x-app-layout>
