<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('invoice_create.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => __('invoice_create.invoices'), 'url' => route('invoices.index', ['locale' => app()->getLocale()])],
                ['label' => __('invoice_create.new_invoice')],
            ]" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex items-center gap-2 mb-6">
                        <span class="inline-flex items-center rounded-full bg-teal-100 px-3 py-1 text-xs font-semibold text-teal-700">
                            E-conomic
                        </span>
                        <h2 class="text-xl font-semibold text-gray-900">{{ __('invoice_create.new_invoice') }}</h2>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700 border border-red-200">
                            <p class="font-semibold mb-1">Could not create the invoice:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="invoice-form" method="POST"
                        action="{{ route('invoices.store', ['locale' => app()->getLocale()]) }}"
                        class="space-y-6">
                        @csrf

                        {{-- Hidden e-conomic specific fields --}}
                        <input type="hidden" name="layout_number" value="{{ $layoutNumber }}">

                        {{-- Customer --}}
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <x-input-label for="customer_id" :value="__('invoice_create.customer')" />
                                <a href="{{ route('customers.create', ['locale' => app()->getLocale(), 'from' => 'invoice']) }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-700 transition hover:bg-teal-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                    {{ __('customers.new_customer') }}
                                </a>
                            </div>
                            <select id="customer_id" name="customer_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="" disabled {{ old('customer_id') ? '' : 'selected' }}>
                                    {{ __('invoice_create.select_customer') }}
                                </option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->userid }}"
                                        data-address="{{ $customer->address }}"
                                        data-city="{{ $customer->city }}"
                                        data-zip="{{ $customer->zip }}"
                                        data-country="{{ $customer->country_name }}"
                                        data-currency="{{ $customer->default_currency }}"
                                        {{ (string) old('customer_id') === (string) $customer->userid ? 'selected' : '' }}>
                                        {{ $customer->company }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('customer_id')" />
                        </div>

                        {{-- Payment Terms + VAT Zone --}}
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label value="Payment Terms" />
                                <select name="payment_mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                    @foreach ($paymentModes as $term)
                                        <option value="{{ $term->id }}" {{ (string) old('payment_mode') === (string) $term->id ? 'selected' : '' }}>
                                            {{ $term->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('payment_mode')" />
                            </div>

                            <div>
                                <x-input-label value="VAT Zone" />
                                <select name="vat_zone_number" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                    @foreach ($vatZones as $zone)
                                        <option value="{{ $zone['vatZoneNumber'] }}"
                                            {{ (int) old('vat_zone_number', $vatZoneNumber) === (int) $zone['vatZoneNumber'] ? 'selected' : '' }}>
                                            {{ $zone['name'] ?? ('Zone '.$zone['vatZoneNumber']) }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-slate-500">Domestic = with VAT, EU/Abroad usually = without VAT.</p>
                                <x-input-error class="mt-2" :messages="$errors->get('vat_zone_number')" />
                            </div>
                        </div>

                        {{-- Dates --}}
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="invoice_date" :value="__('invoice_create.invoice_date')" />
                                <x-text-input id="invoice_date" name="invoice_date" type="date"
                                    class="mt-1 block w-full" :value="old('invoice_date', date('Y-m-d'))" required />
                                <x-input-error class="mt-2" :messages="$errors->get('invoice_date')" />
                            </div>
                            <div>
                                <x-input-label for="due_date" :value="__('invoice_create.due_date_optional')" />
                                <x-text-input id="due_date" name="due_date" type="date"
                                    class="mt-1 block w-full" :value="old('due_date')" />
                                <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
                            </div>
                        </div>

                        {{-- Billing address --}}
                        <div>
                            <x-input-label for="billing_street" :value="__('invoice_create.billing_street')" />
                            <x-text-input id="billing_street" name="billing_street" type="text"
                                class="mt-1 block w-full" :value="old('billing_street')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('billing_street')" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div>
                                <x-input-label for="billing_city" :value="__('invoice_create.billing_city_optional')" />
                                <x-text-input id="billing_city" name="billing_city" type="text"
                                    class="mt-1 block w-full" :value="old('billing_city')" />
                            </div>
                            <div>
                                <x-input-label for="billing_zip" :value="__('invoice_create.billing_zip_optional')" />
                                <x-text-input id="billing_zip" name="billing_zip" type="text"
                                    class="mt-1 block w-full" :value="old('billing_zip')" />
                            </div>
                            <div>
                                <x-input-label for="billing_country" :value="__('invoice_create.billing_country_optional')" />
                                <x-text-input id="billing_country" name="billing_country" type="text"
                                    class="mt-1 block w-full" :value="old('billing_country')" />
                            </div>
                        </div>

                        {{-- Notes --}}
                        <div>
                            <x-input-label for="note" value="Note (optional)" />
                            <textarea id="note" name="note" rows="2"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('note') }}</textarea>
                        </div>

                        {{-- Invoice items --}}
                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-gray-700">{{ __('invoice_create.invoice_items') }}</p>
                                <div class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2">
                                    <div class="leading-tight">
                                        <p class="text-[10px] font-bold uppercase tracking-wide text-blue-600">Currency</p>
                                        <span id="currency-value" class="text-sm font-black tracking-tight text-blue-900">—</span>
                                    </div>
                                </div>
                            </div>

                            <div x-data="{
                                lines: [{ description: '', qty: 1, rate: '', product_number: '' }],
                                add() { this.lines.push({ description: '', qty: 1, rate: '', product_number: '' }) },
                                remove(i) { if (this.lines.length > 1) this.lines.splice(i, 1) }
                            }">
                                <div class="space-y-4">
                                    <template x-for="(line, i) in lines" :key="i">
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-[2fr_2fr_1fr_1fr_auto] items-end border-b border-gray-100 pb-3 last:border-b-0">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600">Description</label>
                                                <input type="text" :name="`items[${i}][description]`" x-model="line.description" required
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm" />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600">Product (VAT source)</label>
                                                <select :name="`items[${i}][product_number]`" x-model="line.product_number"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm">
                                                    <option value="">— Default product —</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product['productNumber'] }}">
                                                            {{ $product['productNumber'] }} — {{ $product['name'] ?? '' }}
                                                            @if (isset($product['productGroup']['name']))
                                                                ({{ $product['productGroup']['name'] }})
                                                            @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600">Qty</label>
                                                <input type="number" step="0.01" min="0.01" required
                                                    :name="`items[${i}][qty]`" x-model="line.qty"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm" />
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-600">Rate</label>
                                                <input type="number" step="0.01" min="0" required
                                                    :name="`items[${i}][rate]`" x-model="line.rate"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm" />
                                            </div>
                                            <button type="button" @click="remove(i)"
                                                :class="lines.length === 1 ? 'text-gray-300 cursor-not-allowed' : 'text-red-500 hover:text-red-700'"
                                                :disabled="lines.length === 1"
                                                title="Remove line">✕</button>
                                        </div>
                                    </template>
                                </div>

                                <button type="button" @click="add"
                                    class="mt-3 inline-flex items-center gap-1 rounded-lg border border-teal-300 bg-teal-50 px-3 py-2 text-sm font-medium text-teal-700 hover:bg-teal-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                    {{ __('invoice_create.add_line_item') }}
                                </button>
                            </div>

                            {{-- Hidden placeholder for invoice-create.js (we don't use it anymore) --}}
                            <div id="invoice-items" class="hidden"></div>
                            <button type="button" id="add-item" class="hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                {{ __('invoice_create.add_line_item') }}
                            </button>
                        </div>

                        {{-- Book invoice checkbox --}}
                        <div class="flex items-center gap-3">
                            <input id="book_invoice" name="book_invoice" type="checkbox" value="1"
                                class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500"
                                {{ old('book_invoice') ? 'checked' : '' }}>
                            <label for="book_invoice" class="text-sm text-gray-700">
                                Book invoice immediately in e-conomic
                            </label>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('invoice_create.create_invoice') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.invoiceI18n = {
            description: @json(__('invoice_create.description')),
            quantity: @json(__('invoice_create.quantity')),
            rate: @json(__('invoice_create.rate')),
            tax: @json(__('invoice_create.tax')),
            no_tax: @json(__('invoice_create.no_tax')),
            remove_item: @json(__('invoice_create.remove_item')),
            first_item_locked: @json(__('invoice_create.first_item_locked')),
        };

        window.invoiceTaxes = [];
        window.invoiceCurrencies = @json($currencies);
        window.taxEnabled = false;
    </script>

    @include('partials.brand-head')
    @vite(['resources/js/invoice-create.js'])
</x-app-layout>
