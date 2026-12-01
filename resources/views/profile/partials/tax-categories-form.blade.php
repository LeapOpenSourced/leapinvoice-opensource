<section class="space-y-8">

    {{-- VAT Enabled Toggle --}}
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-sm font-semibold text-gray-900">{{ __('profile.vat_enabled') }}</h3>
                <p class="mt-1 text-sm text-gray-500">
                    When enabled, VAT will be calculated and displayed on invoices based on the VAT rate you set for each product or service.
                    This is important for businesses that are required to charge VAT on their sales.
                </p>
            </div>
            <form method="POST" action="{{ route('profile.vat.update', ['locale' => app()->getLocale()]) }}"
                x-data="{ loading: false }" class="shrink-0">
                @csrf
                @method('PATCH')
                <input type="hidden" name="tax_on" value="0">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="tax_on" value="1" class="sr-only peer"
                        :disabled="loading"
                        {{ $user->tax_on ? 'checked' : '' }}
                        @change="loading = true; $el.closest('form').submit()">
                    <div class="w-11 h-6 bg-gray-300 peer-focus:ring-2 peer-focus:ring-teal-500 rounded-full peer peer-checked:bg-teal-600 transition"></div>
                    <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-5"></div>
                </label>
            </form>
        </div>
    </div>

    {{-- Tax Rates --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Tax Rates</h3>
                <p class="text-sm text-gray-500">Define the VAT/tax rates that can be applied to invoice line items.</p>
            </div>
            <a href="{{ route('tax.create', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Rate
            </a>
        </div>

        @if (session('status') && str_contains(session('status'), 'tax'))
            <div class="mb-3 rounded-md bg-green-50 p-3 text-sm text-green-700">{{ session('status') }}</div>
        @endif

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            @if ($taxes->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-gray-400">No tax rates yet. Add your first rate above.</p>
            @else
                <table class="w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Rate</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($taxes as $tax)
                            <tr class="hover:bg-gray-50 transition" x-data="{ open: false }">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    <a href="{{ route('tax.edit', ['locale' => app()->getLocale(), 'tax' => $tax->id]) }}"
                                        class="text-teal-600 hover:text-teal-800">{{ $tax->name ?? '-' }}</a>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $tax->taxrate ?? '0' }}%</td>
                                <td class="px-4 py-3 text-right" >
                                    <button @click="open = true" class="text-red-500 hover:text-red-700 text-xs font-medium">Remove</button>
                                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                        <div @click.away="open = false" class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                            <h2 class="text-base font-semibold text-gray-900">Remove tax rate?</h2>
                                            <p class="mt-2 text-sm text-gray-600">This will remove <strong>{{ $tax->name }}</strong>. Invoices using it will be unaffected.</p>
                                            <div class="mt-5 flex justify-end gap-3">
                                                <button @click="open = false" class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</button>
                                                <form method="POST" action="{{ route('tax.destroy', ['locale' => app()->getLocale(), 'tax' => $tax->id]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700">Remove</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Expense Categories --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Expense Categories</h3>
                <p class="text-sm text-gray-500">Organise your expenses with categories and define their VAT deductible rate.</p>
            </div>
            <a href="{{ route('expenses.category.create', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Category
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
            @if ($categories->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-gray-400">No expense categories yet. Add your first category above.</p>
            @else
                <table class="w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">VAT Deductible</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($categories as $category)
                            <tr class="hover:bg-gray-50 transition" x-data="{ open: false }">
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    <a href="{{ route('expenses.category.edit', ['locale' => app()->getLocale(), 'expense' => $category->id]) }}"
                                        class="text-teal-600 hover:text-teal-800">{{ $category->name ?? '-' }}</a>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $category->description ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ number_format($category->vat_deductible_rate ?? 0, 2) }}%</td>
                                <td class="px-4 py-3 text-right">
                                    <button @click="open = true" class="text-red-500 hover:text-red-700 text-xs font-medium">Remove</button>
                                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                        <div @click.away="open = false" class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                            <h2 class="text-base font-semibold text-gray-900">Remove category?</h2>
                                            <p class="mt-2 text-sm text-gray-600">This will remove <strong>{{ $category->name }}</strong>.</p>
                                            <div class="mt-5 flex justify-end gap-3">
                                                <button @click="open = false" class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">Cancel</button>
                                                <form method="POST" action="{{ route('expense.categories.destroy', ['locale' => app()->getLocale(), 'category' => $category->id]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-700">Remove</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</section>
