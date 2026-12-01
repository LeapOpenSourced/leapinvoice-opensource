<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                [
                    'label' => __('expense_categories.title'),
                    'url' => route('expense.categories.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => __('expense_categories.create')],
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

                    <form method="POST" action="{{ route('expenses.category.store', ['locale' => app()->getLocale()]) }}"
                        class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="category_name">
                                    {{ __('expense_categories.category_name') }}
                                    <span class="text-red-500">*</span>
                                </x-input-label>

                                <x-text-input id="category_name" name="category_name" type="text"
                                    class="mt-1 block w-full" :value="old('category_name')" required />

                                <x-input-error class="mt-2" :messages="$errors->get('category_name')" />
                            </div>

                            <div>
                                <x-input-label for="vat_deductible_rate">
                                    {{ __('expense_categories.vat_deductible_rate') }}
                                </x-input-label>

                                <x-text-input id="vat_deductible_rate" name="vat_deductible_rate" type="number"
                                    min="0" max="100" step="0.01" class="mt-1 block w-full"
                                    :value="old('vat_deductible_rate', 0)" />

                                <x-input-error class="mt-2" :messages="$errors->get('vat_deductible_rate')" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="description">
                                {{ __('expense_categories.description') }}
                            </x-input-label>

                            <textarea id="description" name="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>

                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('expense_categories.save') }}
                            </x-primary-button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
