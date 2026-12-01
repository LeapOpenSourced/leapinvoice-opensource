<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('invoice_edit.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('invoice_edit.invoices'),
            'url' => route('invoices.index', ['locale' => app()->getLocale()]),
        ],
        [
            'label' =>
                data_get($invoice, 'formatted_number') ??
                data_get($invoice, 'prefix', '') . data_get($invoice, 'number', ''),
        ],
    ]" />
        </div>
    </x-slot>

    <div class="py-12" x-data="{ open: false }">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif


                    @php
$selectedCustomer = $customers->firstWhere('userid', (int) old('customer_id'));
                    @endphp

                    <form method="POST"
                        action="{{ route('invoices.update', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                        class="space-y-6">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="customer_id" :value="__('Customer')" />
                            <select id="customer_id" name="customer_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="" disabled {{ old('customer_id') ? '' : 'selected' }}>
                                    {{ __('invoice_edit.select_customer') }}
                                </option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->userid }}" data-address="{{ $customer->address }}"
                                        data-city="{{ $customer->city }}" data-zip="{{ $customer->zip }}"
                                        data-country="{{ $customer->country_name }}"
                                        data-currency="{{ $customer->default_currency }}"
                                        {{ $invoice->clientid === $customer->userid ? 'selected' : '' }}>
                                        {{ $customer->company }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('customer_id')" />
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('invoice_edit.currency') }} <span
                                    id="currency-value">{{ $selectedCustomer?->default_currency ?? '-' }}</span>
                            </p>
                        </div>

                        <div>
                            <x-input-label :value="__('invoice_edit.payment_method')" />
                            <select name="payment_mode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                required>
                                @php
$defaultPayment = '-';
                                @endphp
                                @foreach ($paymentModes as $payment)
                                    <option data-desc="{{ $payment->description }}" value="{{ $payment->id }}">
                                        {{ $payment->name }}
                                        - {{ $payment->description }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('payment_mode')" />

                        </div>


                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="invoice_number" :value="__('invoice_edit.invoice_number')" />
                                <x-text-input id="invoice_number" name="invoice_number" type="text"
                                    class="mt-1 block w-full bg-gray-100" :value="old('invoice_number', $invoice->number)" readonly required />
                                <x-input-error class="mt-2" :messages="$errors->get('invoice_number')" />
                            </div>

                            <div>
                                <x-input-label for="invoice_date" :value="_('invoice_edit.invoice_date')" />
                                <x-text-input id="invoice_date" name="invoice_date" type="date"
                                    class="mt-1 block w-full" :value="old('invoice_date', $invoice->date)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('invoice_date')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="due_date" :value="__('invoice_edit.due_date_optional')" />
                            <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full"
                                :value="old('due_date', $invoice->duedate)" />
                            <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
                        </div>

                        <div>
                            <x-input-label for="billing_street" :value="__('invoice_edit.billing_street')" />
                            <x-text-input id="billing_street" name="billing_street" type="text"
                                class="mt-1 block w-full" :value="old('billing_street', $invoice->billing_street)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('billing_street')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="billing_city" :value="__('invoice_edit.billing_city_optional')" />
                                <x-text-input id="billing_city" name="billing_city" type="text"
                                    class="mt-1 block w-full" :value="old('billing_city', $invoice->billing_city)" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_city')" />
                            </div>
                            <div>
                                <x-input-label for="billing_state" :value="__('invoice_edit.billing_state_optional')" />
                                <x-text-input id="billing_state" name="billing_state" type="text"
                                    class="mt-1 block w-full" :value="old('billing_state', $invoice->billing_state)" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_state')" />
                            </div>
                            <div>
                                <x-input-label for="billing_zip" :value="__('invoice_edit.billing_zip_optional')" />
                                <x-text-input id="billing_zip" name="billing_zip" type="text"
                                    class="mt-1 block w-full" :value="old('billing_zip', $invoice->billing_zip)" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_zip')" />
                            </div>
                            <div>
                                <x-input-label for="billing_country" :value="__('invoice_edit.billing_country_optional')" />
                                <x-text-input id="billing_country" name="billing_country" type="text"
                                    class="mt-1 block w-full" :value="old('billing_country', $invoice->billing_country)" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_country')" />
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <p class="text-sm font-semibold text-gray-700">
                                {{ __('invoice_edit.invoice_items') }}
                            </p>
                            <div id="invoice-items" class="space-y-4">
                                @foreach ($items as $index => $item)
                                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-5 invoice-item" data-index="0"
                                        data-index="{{ $index }}">
                                        <div class="flex flex-col">
                                            <x-input-label :value="__('invoice_edit.description')" />
                                            <x-text-input name="items[{{ $index }}][description]" type="text"
                                                class="mt-1 block w-full" :value="old('items.' . $index . '.description', $item->description)" required />
                                            @if (!empty($item->taxrate))
                                                <p class="mt-1 text-xs text-gray-500">
                                                    <span class="font-medium">
                                                        ({{ rtrim(rtrim(number_format($item->taxrate, 2), '0'), '.') }}%)
                                                    </span>
                                                    <span class="font-bold">{{ $item->taxname }}
                                                    </span>
                                                </p>
                                            @endif
                                        </div>

                                        <div>
                                            <x-input-label :value="__('invoice_edit.quantity')" />
                                            <x-text-input name="items[{{ $index }}][qty]" type="number"
                                                step="0.01" min="0.01" class="mt-1 block w-full"
                                                :value="old('items.' . $index . '.qty', $item->qty ?? 1)" required />
                                        </div>

                                        <div>
                                            <x-input-label :value="__('invoice_edit.rate')" />
                                            <x-text-input name="items[{{ $index }}][rate]" type="number"
                                                step="0.01" min="0" class="mt-1 block w-full"
                                                :value="old('items.' . $index . '.rate', $item->rate)" required />
                                        </div>


                                        <div>
                                            <x-input-label :value="__('invoice_edit.tax')" />
                                            <select name="items[{{ $index }}][tax_id]"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                                <option value="">{{ __('invoice_edit.no_tax') }}</option>
                                                @foreach ($taxes as $tax)
                                                    <option value="{{ $tax->id }}">{{ $tax->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>



                                        <div class="flex items-end">
                                            <button type="button"
                                                class="remove-item text-sm {{ $index === 0 ? 'text-gray-300 cursor-not-allowed' : 'text-red-500 hover:text-red-700' }}"
                                                {{ $index === 0 ? 'disabled' : '' }}
                                                title="{{ $index === 0 ? __('invoice_edit.first_item_locked') : __('invoice_edit.remove_item') }}">
                                                ✕
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div>
                                <x-secondary-button type="button" id="add-item">
                                    {{ __('invoice_edit.add_line_item') }} </x-secondary-button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <div class="flex items-center gap-3">
                                <input id="include_shipping" name="include_shipping" type="checkbox" value="1"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    {{ old('include_shipping') ? 'checked' : '' }} />
                                <label for="include_shipping" class="text-sm text-gray-700">
                                    {{ __('invoice_edit.include_shipping') }}
                                </label>
                            </div>
                            <div id="shipping-fields"
                                class="grid grid-cols-1 gap-6 sm:grid-cols-2 {{ old('include_shipping', $invoice->include_shipping) ? '' : 'hidden' }}">
                                <div>
                                    <x-input-label for="shipping_street" :value="__('invoice_edit.shipping_street_optional')" />
                                    <x-text-input id="shipping_street" name="shipping_street" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_street', $invoice->shipping_street)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_street')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_city" :value="__('invoice_edit.shipping_city_optional')" />
                                    <x-text-input id="shipping_city" name="shipping_city" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_city', $invoice->shipping_city)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_city')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_state" :value="__('invoice_edit.shipping_state_optional')" />
                                    <x-text-input id="shipping_state" name="shipping_state" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_state', $invoice->shipping_state)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_state')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_zip" :value="_('invoice_edit.shipping_zip_optional')" />
                                    <x-text-input id="shipping_zip" name="shipping_zip" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_zip', $invoice->shipping_zip)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_zip')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_country" :value="__('invoice_edit.shipping_country_optional')" />
                                    <x-text-input id="shipping_country" name="shipping_country" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_country', $invoice->shipping_country)" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_country')" />
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2" x-data="{ note: '{{ old('note', $invoice->adminnote) }}', max: 500 }">

                            <div class="flex items-center justify-between">
                                <x-input-label for="note" value="Note" class="text-sm font-medium text-slate-700" />
                                <span class="text-xs text-slate-400" x-text="note.length + ' / ' + max">
                                </span>
                            </div>

                            <div class="relative">
                                <textarea id="note" name="note" x-model="note" maxlength="500" rows="4"
                                    placeholder="Add additional details about this expense..." class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm
                                           shadow-sm transition
                                           focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20
                                           placeholder:text-slate-400 resize-none">

                        {{ old('note', $invoice->adminnote) }}</textarea>

                                <!-- Soft gradient bottom fade (modern touch) -->
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-6 rounded-b-xl bg-gradient-to-t from-white"></div>
                            </div>

                            <p class="text-xs text-slate-500">
                                Optional. Include references, context, or internal notes.
                            </p>

                            <x-input-error class="text-xs text-red-500 mt-1" :messages="$errors->get('note')" />

                        </div>
                        <div class="mt-6 flex items-center justify-between">
                            <x-primary-button>
                                {{ __('invoice_edit.update_invoice') }}
                            </x-primary-button>

                            <!-- REMOVE BUTTON -->
                            <button type="button" @click="open = true"
                                class="px-4 py-2 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                {{ __('invoice_edit.remove_invoice') }}
                            </button>
                        </div>
                    </form>
                    <div>
                        <div x-show="open" x-transition.opacity x-trap.inert.noscroll="open"
                            @keydown.escape.window="open = false"
                            class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
                            <!-- Backdrop -->
                            <div class="absolute inset-0 bg-black/50" @click="open = false"></div>

                            <!-- Modal Card -->
                            <div x-transition.scale class="relative bg-white w-full max-w-md rounded-xl shadow-xl p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                    {{ __('invoice_edit.remove_invoice') }}
                                </h3>
                                <p class="text-sm text-gray-600 mb-4">
                                    {{ __('invoice_edit.remove_invoice_confirm') }}
                                </p>

                                <form method="POST"
                                    action="{{ route('invoices.delete', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}">
                                    @csrf
                                    @method('DELETE')

                                    <div class="flex justify-end gap-3">
                                        <button type="button" @click="open = false"
                                            class="px-4 py-2 text-sm rounded-md border border-gray-300 hover:bg-gray-100">
                                            {{ __('invoice_edit.cancel') }}
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-2 text-sm rounded-md bg-red-600 text-white hover:bg-red-700">
                                            {{ __('invoice_edit.confirm_remove') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @if ($customers->isEmpty())
                        <p class="mt-6 text-sm text-gray-600">
                            {{ __('invoice_edit.no_customers') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        const customerSelect = document.getElementById('customer_id');
        const billingStreet = document.getElementById('billing_street');
        const billingCity = document.getElementById('billing_city');
        const billingZip = document.getElementById('billing_zip');
        const billingCountry = document.getElementById('billing_country');
        const currencyValue = document.getElementById('currency-value');
        const addItemButton = document.getElementById('add-item');
        const itemsContainer = document.getElementById('invoice-items');
        const includeShipping = document.getElementById('include_shipping');
        const shippingFields = document.getElementById('shipping-fields');
        const i18n = {
            description: "{{ __('invoice_create.description') }}",
            quantity: "{{ __('invoice_create.quantity') }}",
            rate: "{{ __('invoice_create.rate') }}",
            tax: "{{ __('invoice_create.tax') }}",
            no_tax: "{{ __('invoice_create.no_tax') }}",
            remove_item: "{{ __('invoice_create.remove_item') }}",
            first_item_locked: "{{ __('invoice_create.first_item_locked') }}"
        };
        const taxes = @json($taxes);

        function addLineItem() {
            const index = document.querySelectorAll('.invoice-item').length;

            const taxOptions = taxes.map(t =>
                `<option value="${t.id}">${t.name}</option>`
            ).join('');

            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 gap-6 sm:grid-cols-5 invoice-item';
            row.dataset.index = index;

            row.innerHTML = `
        <div>
            <label class="block text-sm font-medium text-gray-700">${i18n.description}</label>
            <input name="items[${index}][description]" required
                class="mt-1 block w-full rounded-md border-gray-300" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">${i18n.quantity}</label>
            <input name="items[${index}][qty]" type="number" step="0.01" min="0.01" value="1" required
                class="mt-1 block w-full rounded-md border-gray-300" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">${i18n.rate}</label>
            <input name="items[${index}][rate]" type="number" step="0.01" min="0" required
                class="mt-1 block w-full rounded-md border-gray-300" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">${i18n.tax}</label>
            <select name="items[${index}][tax_id]"
                class="mt-1 block w-full rounded-md border-gray-300">
                <option value="">${i18n.no_tax}</option>
                ${taxOptions}
            </select>
        </div>

        <div class="flex items-end">
            <button type="button"
                class="remove-item text-red-500 hover:text-red-700"
                title="${i18n.remove_item}">
                ✕
            </button>
        </div>
    `;

            document.getElementById('invoice-items').appendChild(row);
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.invoice-item');

            rows.forEach((row, index) => {
                const btn = row.querySelector('.remove-item');

                // First index: NEVER removable
                if (index === 0) {
                    btn.disabled = true;
                    btn.classList.add('text-gray-300', 'cursor-not-allowed');
                    btn.classList.remove('text-red-500');
                    btn.onclick = null;
                } else {
                    btn.disabled = false;
                    btn.classList.remove('text-gray-300', 'cursor-not-allowed');
                    btn.classList.add('text-red-500');
                    btn.onclick = () => removeItem(row);
                }

                row.dataset.index = index;
            });
        }

        function removeItem(row) {
            if (row.dataset.index === '0') return; // hard guard
            row.remove();
            reindexItems();
            updateRemoveButtons();
        }

        function reindexItems() {
            document.querySelectorAll('.invoice-item').forEach((row, index) => {
                row.dataset.index = index;
                row.querySelectorAll('input, select').forEach(el => {
                    el.name = el.name.replace(/items\[\d+]/, `items[${index}]`);
                });
            });
        }

        document.getElementById('add-item').addEventListener('click', addLineItem);
        updateRemoveButtons();

        function toggleShipping() {
            if (includeShipping.checked) {
                shippingFields.classList.remove('hidden');
            } else {
                shippingFields.classList.add('hidden');
            }
        }

        addItemButton?.addEventListener('click', addLineItem);
        includeShipping?.addEventListener('change', toggleShipping);


        const currencies = @json($currencies);

        function updateCurrencyDisplay() {

            const option = customerSelect.options[customerSelect.selectedIndex];

            if (!option) return;

            const currencyCode = option.dataset.currency;
            if (!currencyCode) {
                currencyValue.textContent = '-';
                return;
            }

            const currency = currencies.find(c => c.id == currencyCode);
            if (!currency) {
                currencyValue.textContent = currencyCode;
                return;
            }

            // Display: ₱ PHP (or customize)
            currencyValue.textContent = `${currency.symbol ?? "-"} ${currency.name ?? "-"}`;
        }

        customerSelect.addEventListener('change', updateCurrencyDisplay);

        // Run once on page load (edit / old input)
        updateCurrencyDisplay();
        toggleShipping();
    </script>
</x-app-layout>
