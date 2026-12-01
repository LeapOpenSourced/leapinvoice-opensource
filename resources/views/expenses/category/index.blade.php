<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('breadcrumbs.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('breadcrumbs.expenses'), 'url' => route('expenses.index', ['locale' => app()->getLocale()])],
        ['label' => __('expense_categories_index.title')],
    ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <a href="{{ route('expenses.category.create', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-gray-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm
                      hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2 transition mb-5">
                {{ __('expense_categories_index.new_category') }}
            </a>

            <div class="overflow-hidden rounded-xl bg-white shadow-lg">
                <div class="p-6 space-y-6">

                    {{-- Session Messages --}}
                    @if (session('status'))
                        <div class="rounded-md bg-green-50 p-3 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @foreach (['name', 'description', 'vat_deductible_rate'] as $header)
                                        <th
                                            class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            {{ __('expense_categories_index.table.' . $header) }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach ($categories as $category)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            <a href="{{ route('expenses.category.edit', ['locale' => app()->getLocale(), 'expense' => $category->id]) }}"
                                                class="text-blue-600 hover:text-blue-900 font-semibold text-xs">
                                                {{ $category->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ $category->description ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            {{ number_format($category->vat_deductible_rate ?? 0, 2) }}%
                                        </td>

                                        <td class="px-4 py-3 text-sm text-right" x-data="{ open: false }">
                                            <button @click="open = true"
                                                class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                                {{ __('expense_categories_index.table.remove') }}
                                            </button>

                                            {{-- Confirmation Modal --}}
                                            <div x-show="open" x-cloak
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                                <div @click.away="open = false"
                                                    class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                                    <h2 class="text-lg font-semibold text-gray-900">
                                                        {{ __('expense_categories_index.table.remove_confirmation_title') }}
                                                    </h2>

                                                    <p class="mt-2 text-sm text-gray-600">
                                                        {{ __('expense_categories_index.table.remove_confirmation_text', ['name' => $category->name]) }}
                                                    </p>

                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <button type="button" @click="open = false"
                                                            class="px-4 py-2 text-sm rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100">
                                                            {{ __('expense_categories_index.table.cancel') }}
                                                        </button>

                                                        <form method="POST"
                                                            action="{{ route('expense.categories.destroy', ['locale' => app()->getLocale(), 'category' => $category->id]) }}">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="px-4 py-2 text-sm rounded-md bg-red-600 text-white hover:bg-red-700">
                                                                {{ __('expense_categories_index.table.remove') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-6">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>