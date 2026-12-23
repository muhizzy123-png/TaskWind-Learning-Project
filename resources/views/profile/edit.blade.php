<x-app-layout :title="__('Profile')">
    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
