<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('customer_create.header.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => __('customer_create.header.customers'), 'url' => route('customers.index', ['locale' => app()->getLocale()])],
                ['label' => __('customer_create.header.new_customer')],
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
                        <h2 class="text-2xl font-semibold text-gray-900">{{ __('customer_create.form.title') }}</h2>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
                    @endif

                    @if ($errors->has('crm'))
                        <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $errors->first('crm') }}</div>
                    @endif

                    <form method="POST" action="{{ route('customers.store', ['locale' => app()->getLocale()]) }}" class="space-y-6">
                        @csrf

                        {{-- Company name --}}
                        <div>
                            <x-input-label for="company_name" :value="__('customer_create.form.company_name')" />
                            <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full"
                                :value="old('company_name')" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
                        </div>

                        {{-- CVR / VAT --}}
                        <div>
                            <x-input-label for="vat_number" value="CVR / VAT number" />
                            <x-text-input id="vat_number" name="vat_number" type="text" class="mt-1 block w-full"
                                :value="old('vat_number')" />
                            <x-input-error class="mt-2" :messages="$errors->get('vat_number')" />
                        </div>

                        {{-- E-mail --}}
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                :value="old('email')" />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        {{-- Currency (ISO code) --}}
                        <div>
                            <x-input-label for="currency_code" :value="__('customer_create.form.default_currency')" />
                            <select id="currency_code" name="currency_code"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                @foreach (['DKK', 'EUR', 'USD', 'GBP', 'SEK', 'NOK', 'CHF', 'PLN'] as $code)
                                    <option value="{{ $code }}" {{ old('currency_code', 'DKK') === $code ? 'selected' : '' }}>
                                        {{ $code }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('currency_code')" />
                        </div>

                        {{-- Country --}}
                        <div>
                            <x-input-label for="country" :value="__('customer_create.form.country')" />
                            <x-text-input id="country" name="country" type="text" class="mt-1 block w-full"
                                :value="old('country')" placeholder="Denmark" />
                            <x-input-error class="mt-2" :messages="$errors->get('country')" />
                        </div>

                        {{-- Address --}}
                        <div>
                            <x-input-label for="address" :value="__('customer_create.form.address')" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
                                :value="old('address')" />
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <x-input-label for="city" :value="__('customer_create.form.city')" />
                                <x-text-input id="city" name="city" type="text" class="mt-1 block w-full"
                                    :value="old('city')" />
                                <x-input-error class="mt-2" :messages="$errors->get('city')" />
                            </div>
                            <div>
                                <x-input-label for="zip" :value="__('customer_create.form.zip')" />
                                <x-text-input id="zip" name="zip" type="text" class="mt-1 block w-full"
                                    :value="old('zip')" />
                                <x-input-error class="mt-2" :messages="$errors->get('zip')" />
                            </div>
                        </div>

                        {{-- E-conomic defaults (hidden) --}}
                        <input type="hidden" name="customer_group_number" value="{{ $defaults['customer_group_number'] }}">
                        <input type="hidden" name="payment_terms_number" value="{{ $defaults['payment_terms_number'] }}">
                        <input type="hidden" name="vat_zone_number" value="{{ $defaults['vat_zone_number'] }}">

                        @if (!empty($defaults['customer_groups']) || !empty($defaults['payment_terms']))
                            <div class="rounded-lg bg-gray-50 p-4 text-xs text-gray-500 space-y-1">
                                @if (!empty($defaults['customer_groups']))
                                    <p>Customer group: <strong>{{ $defaults['customer_groups'][0]['name'] ?? $defaults['customer_group_number'] }}</strong></p>
                                @endif
                                @if (!empty($defaults['payment_terms']))
                                    <p>Payment terms: <strong>{{ $defaults['payment_terms'][0]['name'] ?? $defaults['payment_terms_number'] }}</strong></p>
                                @endif
                                @if (!empty($defaults['vat_zones']))
                                    <p>VAT zone: <strong>{{ $defaults['vat_zones'][0]['name'] ?? $defaults['vat_zone_number'] }}</strong></p>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('customer_create.form.save') }}</x-primary-button>
                            <a href="{{ route('customers.index', ['locale' => app()->getLocale()]) }}"
                                class="text-sm text-gray-600 hover:text-gray-800">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
