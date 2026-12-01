<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('nav.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('Admin Overview')],
    ]" />
        </div>
    </x-slot>

    @livewire('admin-overview-live-wire')
</x-app-layout>