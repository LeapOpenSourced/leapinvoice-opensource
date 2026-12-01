<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('customer_edit.breadcrumb.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('customer_edit.breadcrumb.customers'),
                    'url' => route('customers.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => $customer->company],
            ]" />
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Page intro --}}
            <div class="mb-6 px-1">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ __('customer_edit.title') }}</h1>
                        <p class="text-sm text-gray-500">Fields marked <span class="font-medium text-rose-600">Required</span> must be completed before saving.</p>
                    </div>
                </div>
            </div>

            {{-- Flash / global errors --}}
            @if (session('status'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 flex-shrink-0 text-emerald-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->has('crm'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 flex-shrink-0 text-rose-500" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $errors->first('crm') }}</span>
                </div>
            @endif

            <form method="POST"
                action="{{ route('customers.update', ['locale' => app()->getLocale(), 'customer' => $customer->userid]) }}"
                class="space-y-6">
                @csrf
                @method('PATCH')

                {{-- Section: Company details --}}
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="flex items-center gap-2 border-b border-gray-100 bg-gray-50/60 px-6 py-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-600">Company Information</h2>
                    </div>

                    <div class="space-y-6 p-6">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <x-input-label for="company_name" :value="__('customer_edit.form.company_name')" />
                                <span class="inline-flex items-center rounded-full bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-600">Required</span>
                            </div>
                            <x-text-input id="company_name" name="company_name" type="text"
                                class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                :value="old('company_name', $customer->company)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('company_name')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <x-input-label for="company_email" :value="__('customer_edit.form.company_email')" />
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                                </div>
                                <x-text-input id="company_email" name="company_email" type="email"
                                    class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                    :value="old('company_email', $companyDetail->email ?? '')" />
                                <x-input-error class="mt-2" :messages="$errors->get('company_email')" />
                            </div>

                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <x-input-label for="vat_number" :value="__('customer_edit.form.vat_number')" />
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                                </div>
                                <x-text-input id="vat_number" name="vat_number" type="text"
                                    class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                    :value="old('vat_number', $customer->vat)" />
                                <x-input-error class="mt-2" :messages="$errors->get('vat_number')" />
                            </div>
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <x-input-label for="default_currency" :value="__('customer_edit.form.default_currency')" />
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                            </div>
                            <div class="relative">
                                <select id="default_currency" name="default_currency"
                                    class="block w-full appearance-none rounded-lg border-gray-300 pr-10 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100">
                                    <option value="" {{ old('default_currency', $customer->default_currency) ? '' : 'selected' }}>
                                        {{ __('customer_edit.form.select_currency') }}
                                    </option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}"
                                            {{ old('default_currency', $customer->default_currency) !== null && old('default_currency', $customer->default_currency) === $currency->id ? 'selected' : '' }}>
                                            {{ $currency->symbol }} {{ $currency->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <p class="mt-1.5 text-xs text-gray-500">If left blank, this customer will use your account's default currency.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('default_currency')" />
                        </div>
                    </div>
                </div>

                {{-- Section: Address details --}}
                <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <div class="flex items-center gap-2 border-b border-gray-100 bg-gray-50/60 px-6 py-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-600">Address Information</h2>
                    </div>

                    <div class="space-y-6 p-6">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <x-input-label for="country" :value="__('customer_edit.form.country')" />
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                            </div>
                            <div class="relative">
                                <select id="country" name="country"
                                    class="block w-full appearance-none rounded-lg border-gray-300 pr-10 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100">
                                    <option value="" {{ old('country', $customer->country) ? '' : 'selected' }}>
                                        {{ __('customer_edit.form.select_country') }}
                                    </option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->country_id }}"
                                            {{ old('country', $customer->country) !== null && old('country', $customer->country) === $country->country_id ? 'selected' : '' }}>
                                            {{ $country->iso2 }} — {{ $country->short_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('country')" />
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <x-input-label for="address" :value="__('customer_edit.form.address')" />
                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                            </div>
                            <x-text-input id="address" name="address" type="text"
                                class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                :value="old('address', $customer->address)" />
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <x-input-label for="city" :value="__('customer_edit.form.city')" />
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                                </div>
                                <x-text-input id="city" name="city" type="text"
                                    class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                    :value="old('city', $customer->city)" />
                                <x-input-error class="mt-2" :messages="$errors->get('city')" />
                            </div>

                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <x-input-label for="zip" :value="__('customer_edit.form.zip')" />
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-500">Optional</span>
                                </div>
                                <x-text-input id="zip" name="zip" type="text"
                                    class="block w-full rounded-lg border-gray-300 shadow-sm transition focus:border-teal-500 focus:ring focus:ring-teal-100"
                                    :value="old('zip', $customer->zip)" />
                                <x-input-error class="mt-2" :messages="$errors->get('zip')" />
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action bar --}}
                <div class="flex items-center justify-end gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm">
           
                    <x-primary-button class="!rounded-lg !bg-teal-600 !px-6 !py-2.5 hover:!bg-teal-700">
                        {{ __('customer_edit.form.update') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>