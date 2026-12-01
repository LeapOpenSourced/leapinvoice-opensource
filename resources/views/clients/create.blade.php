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
        ['label' => __('clients.new_client')],
    ]" />
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-teal-50 py-10">

        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-8">

                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

                    <div class="w-full">
                        <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                            {{ __('clients.create_client') }}
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ __('clients.create_client_desc') }}
                        </p>

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 shadow-sm w-full">

                                <div class="flex items-start gap-3">

                                    {{-- Icon --}}
                                    <div class="mt-0.5 text-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 9v2m0 4h.01M12 5a7 7 0 110 14 7 7 0 010-14z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h2 class="text-sm font-semibold text-red-700">
                                            {{ __('clients.has_errors') }}
                                        </h2>

                                        <ul class="mt-2 space-y-1 text-sm text-red-600">
                                            @foreach ($errors->all() as $error)
                                                <li>• {{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Progress Pills -->
                    <div class="flex items-center gap-2">

                        <template x-for="i in 4">
                            <div class="flex items-center gap-2">

                                <div :class="step >= i
                                ? 'bg-teal-500 text-white shadow-lg shadow-teal-500/30'
                                : 'bg-white text-slate-400 border border-slate-200'"
                                    class="flex h-10 w-10 items-center justify-center rounded-2xl text-sm font-bold transition-all duration-300">

                                    <span x-text="i"></span>
                                </div>

                                <div x-show="i < 4" :class="step > i ? 'bg-teal-500' : 'bg-slate-200'"
                                    class="h-1 w-10 rounded-full transition-all duration-300">
                                </div>

                            </div>
                        </template>

                    </div>
                </div>

            </div>
            @php

$stepErrors = [
    1 => collect([
        'name',
    ])->filter(fn($field) => $errors->has($field))->count(),

    2 => collect([
        'business_name',
        'business_phone',
        'identification',
        'company_logo',
    ])->filter(fn($field) => $errors->has($field))->count(),

    3 => collect([
        'business_address',
        'business_city',
        'business_state',
        'business_postal_code',
        'country',
    ])->filter(fn($field) => $errors->has($field))->count(),

    4 => collect([
        'email',
        'password',
    ])->filter(fn($field) => $errors->has($field))->count(),
];

$firstErrorStep = collect($stepErrors)
    ->filter(fn($count) => $count > 0)
    ->keys()
    ->first() ?? 1;

            @endphp
            <!-- Main Card -->
            <form method="POST" action="{{ route('clients.register', ['locale' => app()->getLocale()]) }}"
                enctype="multipart/form-data" x-data="{ step: {{ $firstErrorStep }} }"
                class="overflow-hidden rounded-3xl border border-white/50 bg-white/80 shadow-2xl shadow-slate-200/50 backdrop-blur">

                @csrf
                @method("POST")

                <!-- Top Gradient -->
                <div class="h-2 bg-gradient-to-r from-teal-500 via-emerald-500 to-cyan-500"></div>

                <div class="p-6 sm:p-8 lg:p-10">

                    <!-- STEP INDICATOR -->
                    <div class="mb-10 flex items-center justify-between">

                        @php
$labels = [
    1 => 'Personal',
    2 => 'Business',
    3 => 'Address',
    4 => 'Security',
];
                        @endphp

                        @foreach ($labels as $i => $label)

                                            @php
    $hasError = $stepErrors[$i] > 0;
                                            @endphp

                                            <div class="flex w-full items-center">

                                                <div class="flex flex-col items-center">

                                                    <div :class="step >= {{ $i }}
                                            ? '{{ $hasError
        ? 'bg-red-500 text-white shadow-lg shadow-red-500/30'
        : 'bg-gradient-to-r from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/30' }}'
                                            : '{{ $hasError
        ? 'border border-red-200 bg-red-50 text-red-500'
        : 'border border-slate-200 bg-slate-100 text-slate-400' }}'"
                                                        class="relative flex h-12 w-12 items-center justify-center rounded-2xl text-sm font-bold transition-all duration-300">

                                                        <span>{{ $i }}</span>

                                                        {{-- Error Count --}}
                                                        @if ($hasError)
                                                            <div
                                                                class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white shadow">
                                                                {{ $stepErrors[$i] }}
                                                            </div>
                                                        @endif

                                                    </div>

                                                    <span
                                                        class="mt-2 text-xs font-medium {{ $hasError ? 'text-red-500' : 'text-slate-500' }}">
                                                        {{ $label }}
                                                    </span>

                                                    @if ($hasError)
                                                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-wide text-red-500">
                                                            {{ __('clients.has_errors') }}
                                                        </span>
                                                    @endif

                                                </div>

                                                @if ($i < 4)
                                                        <div :class="step > {{ $i }}
                                                    ? '{{ $hasError ? 'bg-red-500' : 'bg-teal-500' }}'
                                                    : 'bg-slate-200'" class="mx-4 h-1 flex-1 rounded-full transition-all duration-300">
                                                        </div>
                                                @endif

                                            </div>

                        @endforeach

                    </div>
                    <!-- STEP 1 -->
                    <div x-show="step === 1" x-transition class="space-y-8">

                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ __('clients.personal_information') }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ __('clients.personal_information_desc') }}
                            </p>
                        </div>

                        <div>
                            <x-input-label for="name" :value="__('registration.full_name')" />

                            <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus
                                class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />

                            <x-input-error :messages="$errors->get('name')" />
                        </div>

                    </div>

                    <!-- STEP 2 -->
                    <div x-show="step === 2" x-transition class="space-y-8">

                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ __('clients.business_information') }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ __('clients.business_information_desc') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <div class="md:col-span-2">
                                <x-input-label for="business_name" :value="__('registration.business_name')" />

                                <x-text-input id="business_name" name="business_name" type="text"
                                    :value="old('business_name')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />

                                <x-input-error :messages="$errors->get('business_name')" />
                            </div>

                            <div>
                                <x-input-label for="business_phone" :value="__('registration.business_phone')" />

                                <x-text-input id="business_phone" name="business_phone" type="text"
                                    :value="old('business_phone')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />

                                <x-input-error :messages="$errors->get('business_phone')" />
                            </div>

                            <div>
                                <x-input-label for="identification"
                                    :value="__('registration.business_identification')" />

                                <x-text-input id="identification" name="identification" type="text"
                                    :value="old('identification')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />

                                <x-input-error :messages="$errors->get('identification')" />
                            </div>

                        </div>

                        <!-- Upload -->
                        <div x-data="{ preview: null }">

                            <x-input-label for="company_logo" :value="__('registration.company_logo')" />

                            <label
                                class="mt-2 flex cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 px-6 py-10 transition hover:border-teal-400 hover:bg-teal-50">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="mb-3 size-10 text-teal-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 16.5V3m0 13.5 4.5-4.5M12 16.5l-4.5-4.5M3 19.5h18" />
                                </svg>

                                <p class="font-semibold text-slate-700">
                                    {{ __('clients.upload_company_logo') }}
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    PNG, JPG up to 5MB
                                </p>

                                <input type="file" id="company_logo" name="company_logo" accept="image/*" class="hidden"
                                    @change="preview = URL.createObjectURL($event.target.files[0])">

                            </label>

                            <div x-show="preview" class="mt-4">
                                <img :src="preview" class="h-24 rounded-2xl border border-slate-200 shadow-sm">
                            </div>

                        </div>

                    </div>

                    <!-- STEP 3 -->
                    <div x-show="step === 3" x-transition class="space-y-8">

                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ __('clients.business_address') }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ __('clients.business_address_desc') }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                            <div class="md:col-span-2">
                                <x-input-label for="business_address" :value="__('registration.address')" />

                                <x-text-input id="business_address" name="business_address" type="text"
                                    :value="old('business_address')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="business_city" :value="__('registration.city')" />

                                <x-text-input id="business_city" name="business_city" type="text"
                                    :value="old('business_city')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="business_state" :value="__('registration.state')" />

                                <x-text-input id="business_state" name="business_state" type="text"
                                    :value="old('business_state')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="business_postal_code" :value="__('registration.postal_code')" />

                                <x-text-input id="business_postal_code" name="business_postal_code" type="text"
                                    :value="old('business_postal_code')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="country" :value="__('customer_create.form.country')" />

                            <select id="country" name="country"
                                class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">

                                <option value="" disabled {{ old('country') ? '' : 'selected' }}>
                                    {{ __('customer_create.form.select_country') }}
                                </option>

                                @foreach ($countries as $country)
                                    <option value="{{ $country->country_id }}" {{ old('country') == $country->country_id ? 'selected' : '' }}>
                                        {{ $country->short_name }}
                                    </option>
                                @endforeach

                            </select>
                            </div>

                        </div>

                    </div>

                    <!-- STEP 4 -->
                    <div x-show="step === 4" x-transition class="space-y-8">

                        <div>
                            <h2 class="text-2xl font-bold text-slate-900">
                                {{ __('clients.account_security') }}
                            </h2>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ __('clients.account_security_desc') }}
                            </p>
                        </div>

                        <div class="space-y-6">

                            <div>
                                <x-input-label for="email" :value="__('registration.email')" />

                                <x-text-input id="email" name="email" type="email" :value="old('email')"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="password" :value="__('registration.password')" />

                                <x-text-input id="password" name="password" type="password"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation"
                                    :value="__('registration.confirm_password')" />

                                <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                    class="mt-2 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 focus:border-teal-500 focus:ring-teal-500" />
                            </div>

                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="mt-10 flex items-center justify-between border-t border-slate-100 pt-6">

                        <button type="button" x-show="step > 1" @click="step--"
                            class="rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            {{ __('clients.back') }}
                        </button>

                        <div class="ml-auto">

                            <button x-show="step < 4" type="button" @click="step++"
                                class="rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/30 transition hover:scale-[1.02] hover:shadow-xl">
                                {{ __('clients.continue') }}
                            </button>

                            <button x-show="step === 4" type="submit"
                                class="rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-7 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/30 transition hover:scale-[1.02] hover:shadow-xl">
                                {{ __('clients.create_client') }}
                            </button>

                        </div>

                    </div>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
