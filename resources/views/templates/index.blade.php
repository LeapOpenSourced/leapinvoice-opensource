<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('breadcrumbs.templates')],
    ]" />
        </div>
    </x-slot>

    @livewire('template-index-livewire')
</x-app-layout>