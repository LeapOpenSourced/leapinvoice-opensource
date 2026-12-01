<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('tax_edit.title'), 'url' => route('tax.index', ['locale' => app()->getLocale()])],
                ['label' => $tax->name],
            ]" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Session Messages --}}
                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700 border border-red-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    <p class="text-lg font-bold text-gray-900 mb-5">{{ __('tax_edit.update') }}</p>

                    <form method="POST"
                        action="{{ route('tax.update', ['locale' => app()->getLocale(), 'tax' => $tax->id]) }}"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="tax_name">
                                    {{ __('tax_edit.name') }}
                                    <span class="text-red-500">*</span>
                                </x-input-label>

                                <x-text-input id="tax_name" name="tax_name" type="text" class="mt-1 block w-full"
                                    :value="old('tax_name', $tax->name)" required />

                                <x-input-error class="mt-2" :messages="$errors->get('tax_name')" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="tax_rate">
                                {{ __('tax_edit.rate') }}
                            </x-input-label>

                            <x-text-input id="tax_rate" name="tax_rate" type="number" min="0"
                                class="mt-1 block w-full" :value="old('tax_rate', $tax->taxrate)" required />

                            <x-input-error class="mt-2" :messages="$errors->get('tax_rate')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('tax_edit.save') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
