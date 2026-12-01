<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('customer_create.header.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('customer_create.header.customers'),
            'url' => route('customers.index', ['locale' => app()->getLocale()]),
        ],
        ['label' => __('customer_create.header.new_customer')],
    ]" />
        </div>
    </x-slot>

    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-md p-3">

        <div class="w-full max-w-xl max-h-[88vh] overflow-y-auto rounded-2xl bg-white shadow-2xl ring-1 ring-black/5">

            {{-- TOP BAR --}}
            <div class="h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

            <div class="p-5 sm:p-6">

                {{-- TITLE --}}
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ __('customer_create.form.title') }}
                </h2>

                {{-- ONBOARDING (COMPACT) --}}
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                    <p class="text-sm font-semibold text-amber-800">
                        {{ __('onboard.onboard_required') }}
                    </p>
                    <p class="text-xs text-amber-700 mt-1 leading-snug">
                        {{ __('onboard.create_your_first_customer') }}
                    </p>
                </div>

                {{-- STATUS --}}
                @if (session('status'))
                    <div class="mt-3 rounded-lg bg-green-50 border border-green-200 px-3 py-2 text-xs text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- ERROR --}}
                @if ($errors->has('crm'))
                    <div class="mt-3 rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700">
                        {{ $errors->first('crm') }}
                    </div>
                @endif

                {{-- FORM --}}
                <form method="POST" action="{{ route('customers.store', ['locale' => app()->getLocale()]) }}"
                    class="mt-4 space-y-3">
                    @csrf
                    @if ($from)
                        <input type="hidden" name="from" value="{{ $from }}" />

                    @endif
                    <div>
                        <x-input-label for="company_name" :value="__('customer_create.form.company_name')" />
                        <x-text-input id="company_name" name="company_name" type="text" class="mt-1 block w-full"
                            :value="old('company_name')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
                    </div>

                    <div>
                        <x-input-label for="company_email" :value="__('customer_create.form.company_email')" />
                        <x-text-input id="company_email" name="company_email" type="email" class="mt-1 block w-full"
                            :value="old('company_email')" autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('company_email')" />
                    </div>

                    <div>
                        <x-input-label for="vat_number" :value="__('customer_create.form.vat_number')" />
                        <x-text-input id="vat_number" name="vat_number" type="text" class="mt-1 block w-full"
                            :value="old('vat_number')" />
                        <x-input-error class="mt-2" :messages="$errors->get('vat_number')" />
                    </div>

                    <div>
                        <x-input-label for="default_currency" :value="__('customer_create.form.default_currency')" />
                        <select id="default_currency" name="default_currency"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @php
                                $defaultCurrencyId = old('default_currency') ?: ($currencies->first()?->id ?? null);
                            @endphp
                            @if ($defaultCurrencyId)
                                <option value="" disabled>{{ __('customer_create.form.select_currency') }}</option>
                            @else
                                <option value="" disabled selected>{{ __('customer_create.form.select_currency') }}</option>
                            @endif
                            @foreach ($currencies as $currency)
                                <option value="{{ $currency->id }}" {{ $defaultCurrencyId === $currency->id ? 'selected' : '' }}>
                                    {{ $currency->symbol }} {{ $currency->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('default_currency')" />
                    </div>

                    <div>
                        <x-input-label for="country" :value="__('customer_create.form.country')" />
                        <select id="country" name="country"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @php
                                $defaultCountryId = old('country') ?: ($countries->first()?->country_id ?? null);
                            @endphp
                            @if ($defaultCountryId)
                                <option value="" disabled>{{ __('customer_create.form.select_country') }}</option>
                            @else
                                <option value="" disabled selected>{{ __('customer_create.form.select_country') }}</option>
                            @endif
                            @foreach ($countries as $country)
                                <option value="{{ $country->country_id }}" {{ $defaultCountryId === $country->country_id ? 'selected' : '' }}>
                                    <b>{{ $country->iso2 }}</b> {{ $country->short_name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('country')" />
                    </div>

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
                            <x-text-input id="zip" name="zip" type="text" class="mt-1 block w-full" :value="old('zip')" />
                            <x-input-error class="mt-2" :messages="$errors->get('zip')" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>
                            {{ __('customer_create.form.save') }}
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>