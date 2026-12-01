<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('nav.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => __('nav.credits')],
            ]" />
        </div>
    </x-slot>

    @livewire('credit-note-livewire')
</x-app-layout>
