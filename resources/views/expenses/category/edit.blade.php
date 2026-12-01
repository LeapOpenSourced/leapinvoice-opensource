<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('expense_categories_edit.header.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('expense_categories_edit.header.categories'),
                    'url' => route('expense.categories.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => $category->name ?? __('expense_categories_edit.header.category_edit')],
            ]" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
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

                    <form method="POST"
                        action="{{ route('expenses.category.update', ['locale' => app()->getLocale(), 'expense' => $category->id]) }}"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="category_name">
                                    {{ __('expense_categories_edit.form.category_name') }}
                                    <span class="text-red-500">*</span>
                                </x-input-label>

                                <x-text-input id="category_name" name="category_name" type="text"
                                    class="mt-1 block w-full" :value="old('category_name', $category->name)" required />

                                <x-input-error class="mt-2" :messages="$errors->get('category_name')" />
                            </div>

                            <div>
                                <x-input-label for="vat_deductible_rate">
                                    {{ __('expense_categories_edit.form.vat_deductible_rate') }}
                                </x-input-label>

                                <x-text-input id="vat_deductible_rate" name="vat_deductible_rate" type="number"
                                    min="0" max="100" step="0.01" class="mt-1 block w-full"
                                    :value="old('vat_deductible_rate', $category->vat_deductible_rate ?? 0)" />

                                <x-input-error class="mt-2" :messages="$errors->get('vat_deductible_rate')" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-input-label for="description">
                                {{ __('expense_categories_edit.form.description') }}
                            </x-input-label>

                            <textarea id="description" name="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category->description) }}</textarea>

                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        @if (!empty($economicAccounts))
                            <div class="mt-6">
                                <x-input-label for="economic_account_number" value="E-conomic expense account" />
                                <select id="economic_account_number" name="economic_account_number"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    <option value="">— None (not synced to e-conomic) —</option>
                                    @foreach ($economicAccounts as $account)
                                        <option value="{{ $account['accountNumber'] }}"
                                            {{ (int) old('economic_account_number', $category->economic_account_number ?? 0) === (int) $account['accountNumber'] ? 'selected' : '' }}>
                                            {{ $account['accountNumber'] }} — {{ $account['name'] ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-400">Expenses in this category will be posted to this account in e-conomic.</p>
                                <x-input-error class="mt-1" :messages="$errors->get('economic_account_number')" />
                            </div>
                        @endif

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('expense_categories_edit.form.save') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
