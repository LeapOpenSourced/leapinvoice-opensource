<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('invoice_create.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('invoice_create.invoices'),
                    'url' => route('invoices.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => __('invoice_create.new_invoice')],
            ]" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (!auth()->user()->is_pro)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <!-- Usage Left -->
                            <div class="flex items-center gap-3">
                                <div class="bg-indigo-100 text-indigo-600 p-2 rounded-lg">
                                    <!-- icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg>

                                </div>

                                <div class="text-sm text-gray-700">
                                    @php
                                        $count = auth()->user()->usage_limit;

                                        $numberWords = [
                                            0 => 'No',
                                            1 => 'One',
                                            2 => 'Two',
                                            3 => 'Three',
                                            4 => 'Four',
                                            5 => 'Five',
                                        ];

                                        $countText = $numberWords[$count] ?? $count;
                                    @endphp

                                    <span class="font-bold text-indigo-600">
                                        {{ $countText }}
                                    </span>

                                    <span class="font-semibold text-gray-900">
                                        {{ Str::plural('invoice', $count) }}
                                        {{ __('invoice_create.invoice_left') }}
                                    </span>
                                </div>
                            </div>



                        </div>
                    @endif

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->has('crm'))
                        <div class="mb-4 text-sm text-red-700">
                            {{ $errors->first('crm') }}
                        </div>
                    @endif

                    @php
                        $selectedCustomer = $customers->firstWhere('id', (int) old('customer_id'));
                    @endphp

                    <form id="invoice-form" method="POST"
                        action="{{ route('invoices.store', ['locale' => app()->getLocale()]) }}" class="space-y-6">
                        @csrf

                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <x-input-label for="customer_id" :value="__('invoice_create.customer')" />

                                <a href="{{ route('customers.create', ['locale' => app()->getLocale(), 'from' => 'invoice']) }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-teal-200 bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-700 transition hover:bg-teal-100 hover:border-teal-300">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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

                        </div>


                        <div>
                            <x-input-label :value="__('invoice_create.payment_method')" />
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
                                <x-input-label for="invoice_number" :value="__('invoice_create.invoice_number')" />
                                <x-text-input id="invoice_number" name="invoice_number" type="text"
                                    class="mt-1 block w-full bg-gray-100" :value="old('invoice_number', $invoiceNumber)" readonly required />
                                <x-input-error class="mt-2" :messages="$errors->get('invoice_number')" />
                            </div>

                            <div>
                                <x-input-label for="invoice_date" :value="__('invoice_create.invoice_date')" />
                                <x-text-input id="invoice_date" name="invoice_date" type="date"
                                    class="mt-1 block w-full" :value="old('invoice_date')" required />
                                <x-input-error class="mt-2" :messages="$errors->get('invoice_date')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="due_date" :value="__('invoice_create.due_date_optional')" />
                            <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full"
                                :value="old('due_date')" />
                            <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
                        </div>

                        <div>
                            <x-input-label for="billing_street" :value="__('invoice_create.billing_street')" />
                            <x-text-input id="billing_street" name="billing_street" type="text"
                                class="mt-1 block w-full" :value="old('billing_street')"  />
                            <x-input-error class="mt-2" :messages="$errors->get('billing_street')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="billing_city" :value="__('invoice_create.billing_city_optional')" />
                                <x-text-input id="billing_city" name="billing_city" type="text"
                                    class="mt-1 block w-full" :value="old('billing_city')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_city')" />
                            </div>
                            <div>
                                <x-input-label for="billing_state" :value="__('invoice_create.billing_state_optional')" />
                                <x-text-input id="billing_state" name="billing_state" type="text"
                                    class="mt-1 block w-full" :value="old('billing_state')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_state')" />
                            </div>
                            <div>
                                <x-input-label for="billing_zip" :value="__('invoice_create.billing_zip_optional')" />
                                <x-text-input id="billing_zip" name="billing_zip" type="text"
                                    class="mt-1 block w-full" :value="old('billing_zip')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_zip')" />
                            </div>
                            <div>
                                <x-input-label for="billing_country" :value="__('invoice_create.billing_country_optional')" />
                                <x-text-input id="billing_country" name="billing_country" type="text"
                                    class="mt-1 block w-full" :value="old('billing_country')" />
                                <x-input-error class="mt-2" :messages="$errors->get('billing_country')" />
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">

                            {{-- Header --}}
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                <p class="text-sm font-semibold text-gray-700">
                                    {{ __('invoice_create.invoice_items') }}
                                </p>

                                {{-- Small Currency Highlight --}}
                                <div
                                    class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 shadow-sm">

                                    <span
                                        class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-500 text-white shadow-sm">

                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                        </svg>

                                    </span>

                                    <div class="leading-tight">
                                        <p class="text-[10px] font-bold uppercase tracking-wide text-blue-600">
                                            Currency
                                        </p>

                                        <span id="currency-value"
                                            class="text-sm font-black tracking-tight text-blue-900">
                                            {{ $selectedCustomer?->default_currency ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div id="invoice-items" class="space-y-4">
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-5 invoice-item" data-index="0">

                                    <div>
                                        <x-input-label :value="__('invoice_create.description')" />

                                        <x-text-input name="items[0][description]" type="text"
                                            class="mt-1 block w-full" required />
                                    </div>

                                    <div>
                                        <x-input-label :value="__('invoice_create.quantity')" />

                                        <x-text-input name="items[0][qty]" type="number" step="0.01"
                                            min="0.01" class="mt-1 block w-full" value="1" required />
                                    </div>

                                    <div>
                                        <x-input-label :value="__('invoice_create.rate')" />

                                        <x-text-input name="items[0][rate]" type="number" step="0.01"
                                            min="0" class="mt-1 block w-full" required />
                                    </div>
                                    @if (auth()->user()->tax_on)
                                        <div>
                                            <x-input-label :value="__('invoice_create.tax')" />

                                            <select name="items[0][tax_id]"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">

                                                <option value="">
                                                    {{ __('invoice_create.no_tax') }}
                                                </option>

                                                @foreach ($taxes as $tax)
                                                    <option value="{{ $tax->id }}">
                                                        {{ $tax->name }}
                                                        ({{ $tax->taxrate }}%)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="flex items-end">
                                            <button type="button"
                                                class="remove-item text-gray-300 cursor-not-allowed" disabled
                                                title="{{ __('invoice_create.first_item_locked') }}">
                                                ✕
                                            </button>
                                        </div>
                                    @else
                                        <div>
                                            <x-input-label :value="__('invoice_create.tax')" />

                                            <select name="items[0][tax_id]" disabled
                                                class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm"
                                                title="{{ __('invoice_create.tax_disabled') }}">

                                                <option value="">
                                                    {{ __('Disabled') }}
                                                </option>

                                            </select>
                                        </div>
                                        <div class="flex items-end">
                                            <button type="button"
                                                class="remove-item text-gray-300 cursor-not-allowed" disabled
                                                title="{{ __('invoice_create.first_item_locked') }}">
                                                ✕
                                            </button>
                                        </div>
                                    @endif

                                </div>
                            </div>

                            <div>
                                <x-secondary-button type="button" id="add-item">
                                    {{ __('invoice_create.add_line_item') }}
                                </x-secondary-button>
                            </div>
                        </div>


                        <div class="border border-gray-200 rounded-lg p-4 space-y-4">
                            <div class="flex items-center gap-3">
                                <input id="include_shipping" name="include_shipping" type="checkbox" value="1"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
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

                        <div x-data="{ recurring: {{ old('recurring') ? 'true' : 'false' }} }" class="border border-gray-200 rounded-lg p-4 space-y-4">

                            {{-- Checkbox --}}
                            <div class="flex items-center gap-3">
                                <input id="recurring" name="recurring" type="checkbox" value="1"
                                    x-model="recurring"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    {{ old('recurring') ? 'checked' : '' }} />

                                <label for="recurring" class="text-sm text-gray-700">
                                    {{ __('Enable Recurring') }}
                                </label>
                            </div>

                            {{-- Options --}}
                            <div x-show="recurring" x-transition class="flex gap-3">

                                {{-- Interval Number --}}
                                <div class="flex-1">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">
                                        {{ __('invoice_actions.interval') }}
                                    </label>
                                    <input type="number" name="recurring_interval" min="1"
                                        value="{{ $invoice->recurring ?? 1 }}"
                                        class="w-full text-sm border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
                                </div>

                                {{-- Type --}}
                                <div class="flex-[2]">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">
                                        {{ __('invoice_actions.every') }}
                                    </label>
                                    <select name="recurring_type"
                                        class="w-full text-sm border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">

                                        <option value="daily">{{ __('invoice_actions.daily') }}</option>
                                        <option value="weekly">{{ __('invoice_actions.weekly') }}</option>
                                        <option value="monthly" selected>{{ __('invoice_actions.monthly') }}</option>
                                        <option value="yearly">{{ __('invoice_actions.yearly') }}</option>

                                    </select>
                                </div>

                            </div>
                        </div>

                        <div class="space-y-2" x-data="{ note: '{{ old('note') }}', max: 500 }">

                            <div class="flex items-center justify-between">
                                <x-input-label for="note" value="Note"
                                    class="text-sm font-medium text-slate-700" />
                                <span class="text-xs text-slate-400" x-text="note.length + ' / ' + max">
                                </span>
                            </div>

                            <div class="relative">
                                <textarea id="note" name="note" x-model="note" maxlength="500" rows="4"
                                    placeholder="Add additional details about this expense..."
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm
                   shadow-sm transition
                   focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20
                   placeholder:text-slate-400 resize-none">{{ old('note') }}</textarea>

                                <!-- Soft gradient bottom fade (modern touch) -->
                                <div
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-6 rounded-b-xl bg-gradient-to-t from-white">
                                </div>
                            </div>

                            <p class="text-xs text-slate-500">
                                Optional. Include references, context, or internal notes.
                            </p>

                            <x-input-error class="text-xs text-red-500 mt-1" :messages="$errors->get('note')" />

                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('invoice_create.create_invoice') }}
                            </x-primary-button>
                        </div>
                    </form>

                    @if ($customers->isEmpty())
                        <p class="mt-6 text-sm text-gray-600">
                            {{ __('invoice_create.no_customers') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="page-loader" class="hidden fixed inset-0 z-[9999] overflow-hidden">

        {{-- Background --}}
        <div class="absolute inset-0 bg-slate-950/40 backdrop-blur-md"></div>

        {{-- Glow Effects --}}
        <div class="absolute top-1/3 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-teal-500/20 blur-3xl"></div>

        <div class="absolute bottom-0 right-0 h-64 w-64 rounded-full bg-indigo-500/10 blur-3xl"></div>

        {{-- Center Card --}}
        <div class="relative flex h-full items-center justify-center p-6">

            <div class="w-full max-w-sm rounded-3xl border border-white/10 bg-white/80 shadow-2xl backdrop-blur-xl">

                <div class="flex flex-col items-center px-8 py-10">

                    {{-- Animated Loader --}}
                    <div class="relative mb-6 flex items-center justify-center">

                        {{-- Outer Ring --}}
                        <div
                            class="h-20 w-20 animate-spin rounded-full border-[3px] border-teal-100 border-t-teal-500">
                        </div>

                        {{-- Inner Pulse --}}
                        <div
                            class="absolute flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-500 to-indigo-500 shadow-lg shadow-teal-500/30 animate-pulse">

                            {{-- Invoice Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">

                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 14h6m-6-4h6m2 9H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.586a1 1 0 0 1 .707.293l3.414 3.414a1 1 0 0 1 .293.707V17a2 2 0 0 1-2 2Z" />
                            </svg>

                        </div>
                    </div>

                    {{-- Text --}}
                    <div class="space-y-2 text-center">

                        <h2 class="text-xl font-bold tracking-tight text-slate-800">
                            Creating Invoice
                        </h2>

                        <p class="text-sm leading-relaxed text-slate-500">
                            Preparing your invoice and syncing everything securely.
                        </p>

                    </div>

                    {{-- Progress Dots --}}
                    <div class="mt-6 flex items-center gap-2">

                        <span class="h-2 w-2 rounded-full bg-teal-500 animate-bounce"></span>

                        <span class="h-2 w-2 rounded-full bg-teal-400 animate-bounce [animation-delay:0.15s]"></span>

                        <span class="h-2 w-2 rounded-full bg-indigo-400 animate-bounce [animation-delay:0.3s]"></span>

                    </div>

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

        window.invoiceTaxes = @json($taxes);
        window.invoiceCurrencies = @json($currencies);
        window.taxEnabled = @json(auth()->user()->tax_on);
    </script>
</x-app-layout>
