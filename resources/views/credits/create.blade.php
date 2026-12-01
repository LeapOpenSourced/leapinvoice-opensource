<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('credits_create.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('credits_create.credits'),
                    'url' => route('invoices.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => __('credits_create.new_credit')],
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

                    @php
                        $selectedCustomer = $customers->firstWhere('id', (int) old('customer_id'));
                    @endphp

                    <form method="POST" action="{{ route('credits.store', ['locale' => app()->getLocale()]) }}"
                        class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="customer_id" :value="__('credits_create.customer')" />
                            <select id="customer_id" name="customer_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="" disabled {{ old('customer_id') ? '' : 'selected' }}>
                                    {{ __('credits_create.select_customer') }}
                                </option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->userid }}" data-address="{{ $customer->address }}"
                                        data-city="{{ $customer->city }}" data-zip="{{ $customer->zip }}"
                                        data-country="{{ $customer->country_name }}"
                                        data-currency="{{ $customer->default_currency }}"
                                        {{ (string) old('customer_id') === (string) $customer->userid ? 'selected' : '' }}>
                                        {{ $customer->company }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('customer_id')" />
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('credits_create.currency') }} <span
                                    id="currency-value">{{ $selectedCustomer?->default_currency ?? '-' }}</span>
                            </p>
                        </div>


                        <div>
                            <x-input-label :value="__('credits_create.payment_method')" />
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
                                <x-input-label for="credit_number" :value="__('credits_create.credit_number')" />
                                <x-text-input id="credit_number" name="credit_number" type="text"
                                    class="mt-1 block w-full bg-gray-100" :value="old('credit_number', $creditNumber)" readonly required />
                                <x-input-error class="mt-2" :messages="$errors->get('credit_number')" />
                            </div>

                            <div>
                                <x-input-label for="date" :value="__('credits_create.credit_date')" />
                                <x-text-input id="date" name="date" type="date" class="mt-1 block w-full"
                                    :value="old('date')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('date')" />
                            </div>
                        </div>


                        <div>
                            <x-input-label for="billing_street" :value="__('credits_create.billing_street')" />
                            <x-text-input id="billing_street" name="billing_street" type="text"
                                class="mt-1 block w-full" :value="old('billing_street')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('billing_street')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="billing_city" :value="__('credits_create.billing_city_optional')" />
                                <x-text-input id="billing_city" name="billing_city" type="text"
                                    class="mt-1 block w-full" :value="old('billing_city')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_city')" />
                            </div>
                            <div>
                                <x-input-label for="billing_state" :value="__('credits_create.billing_state_optional')" />
                                <x-text-input id="billing_state" name="billing_state" type="text"
                                    class="mt-1 block w-full" :value="old('billing_state')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_state')" />
                            </div>
                            <div>
                                <x-input-label for="billing_zip" :value="__('credits_create.billing_zip_optional')" />
                                <x-text-input id="billing_zip" name="billing_zip" type="text"
                                    class="mt-1 block w-full" :value="old('billing_zip')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_zip')" />
                            </div>
                            <div>
                                <x-input-label for="billing_country" :value="__('credits_create.billing_country_optional')" />
                                <x-text-input id="billing_country" name="billing_country" type="text"
                                    class="mt-1 block w-full" :value="old('billing_country')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_country')" />
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <p class="text-sm font-semibold text-gray-700">
                                {{ __('credits_create.credit_item') }}
                            </p>
                            <div id="invoice-items" class="space-y-4">
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-5 invoice-item" data-index="0">
                                    <div>
                                        <x-input-label :value="__('credits_create.description')" />
                                        <x-text-input name="items[0][description]" type="text"
                                            class="mt-1 block w-full" required />
                                    </div>

                                    <div>
                                        <x-input-label :value="__('credits_create.quantity')" />
                                        <x-text-input name="items[0][qty]" type="number" step="0.01" min="0.01"
                                            class="mt-1 block w-full" value="1" required />
                                    </div>

                                    <div>
                                        <x-input-label :value="__('credits_create.rate')" />
                                        <x-text-input name="items[0][rate]" type="number" step="0.01" min="0"
                                            class="mt-1 block w-full" required />
                                    </div>

                                    <div>
                                        <x-input-label :value="__('credits_create.tax')" />
                                        <select name="items[0][tax_id]"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                            <option value=""> {{ __('credits_create.no_tax') }}
                                            </option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}">{{ $tax->name }}
                                                    ({{ $tax->taxrate }}%)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="flex items-end">
                                        <button type="button" class="remove-item text-gray-300 cursor-not-allowed"
                                            disabled title="{{ __('credits_create.first_item_locked') }}">
                                            ✕
                                        </button>
                                    </div>
                                </div>

                            </div>
                            <div>
                                <x-secondary-button type="button" id="add-item">
                                    {{ __('credits_create.add_line_item') }}
                                </x-secondary-button>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <div class="flex items-center gap-3">
                                <input id="include_shipping" name="include_shipping" type="checkbox" value="1"
                                    class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500"
                                    {{ old('include_shipping') ? 'checked' : '' }} />
                                <label for="include_shipping" class="text-sm text-gray-700">
                                    {{ __('invoice_create.include_shipping') }}
                                </label>
                            </div>
                            <div id="shipping-fields"
                                class="grid grid-cols-1 gap-6 sm:grid-cols-2 {{ old('include_shipping') ? '' : 'hidden' }}">
                                <div>
                                    <x-input-label for="shipping_street" :value="__('invoice_create.shipping_street_optional')" />
                                    <x-text-input id="shipping_street" name="shipping_street" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_street')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_street')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_city" :value="__('invoice_create.shipping_city_optional')" />
                                    <x-text-input id="shipping_city" name="shipping_city" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_city')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_city')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_state" :value="__('invoice_create.shipping_state_optional')" />
                                    <x-text-input id="shipping_state" name="shipping_state" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_state')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_state')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_zip" :value="__('invoice_create.shipping_zip_optional')" />
                                    <x-text-input id="shipping_zip" name="shipping_zip" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_zip')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_zip')" />
                                </div>
                                <div>
                                    <x-input-label for="shipping_country" :value="__('invoice_create.shipping_country_optional')" />
                                    <x-text-input id="shipping_country" name="shipping_country" type="text"
                                        class="mt-1 block w-full" :value="old('shipping_country')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shipping_country')" />
                                </div>
                            </div>
                        </div>


                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('credits_create.create_credit') }}
                            </x-primary-button>
                        </div>
                    </form>

                    @if ($customers->isEmpty())
                        <p class="mt-6 text-sm text-gray-600">
                            {{ __('credits_create.no_customers') }}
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

        toggleShipping();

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

        function fillCustomerDetails() {
            const option = customerSelect.options[customerSelect.selectedIndex];
            if (!option) return;

            billingStreet.value = option.dataset.address || '';
            billingCity.value = option.dataset.city || '';
            billingZip.value = option.dataset.zip || '';
            billingCountry.value = option.dataset.country || '';

            updateCurrencyDisplay();
        }
        customerSelect.addEventListener('change', fillCustomerDetails);

        //customerSelect.addEventListener('change', updateCurrencyDisplay);

        // Run once on page load (edit / old input)
        updateCurrencyDisplay();
    </script>
</x-app-layout>
