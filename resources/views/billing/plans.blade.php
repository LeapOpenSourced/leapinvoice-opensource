<x-app-layout>
    @paddleJS

    <x-slot name="header">

    </x-slot>

    {{-- Pricing --}}
    <section class="py-12">
        <div class="max-w-5xl mx-auto px-6">

            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900">
                    {{ __('welcome.pricing_title') }}
                </h2>
                <p class="mt-4 text-lg text-gray-600">
                    {{ __('welcome.pricing_subtitle') }}
                </p>

                @php
                    $promoCode = auth()->check() ? strtoupper(trim((string) auth()->user()->promo)) : null;
                    $hasPromo = filled($promoCode);
                @endphp

                @auth
                    @if($hasPromo)
                        <div
                            class="mt-4 inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                            {{ __('plan.promo_account_badge', ['promo' => $promoCode]) }}
                        </div>
                    @endif
                @endauth
            </div>
            @if(session('error'))
                <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700">
                    {{ session('error') }}
                </div>
            @endif
            <div class="bg-white rounded-3xl border shadow-sm overflow-hidden">
                {{-- PRO PLANS --}}
                <div class="p-8 bg-teal-600 text-white md:col-span-2">
                    <div class="text-center mb-8">
                        <div class="text-sm font-semibold text-teal-200 mb-2">
                            {{ __('welcome.plan_pro_label') }}
                        </div>

                        <h3 class="text-2xl font-bold">
                            {{ __('plan.choose_plan') }}
                        </h3>
                        <p class="text-teal-100 mt-2">
                            {{ __('plan.subtitle') }}
                        </p>
                    </div>

                    @php
                        $showLifetimePlan = $promoCode === 'LIFETIME99';
                        $showOneDollarPromoPlan = $promoCode === 'PRO1USD3MO';
                    @endphp

                    <div class="{{ ($showLifetimePlan || $showOneDollarPromoPlan) ? 'grid md:grid-cols-3 gap-6' : 'grid md:grid-cols-2 gap-6' }}">

                        {{-- MONTHLY --}}
                        <div class="bg-white text-gray-900 rounded-2xl p-6">
                            <div class="text-sm font-semibold text-teal-600 mb-2">
                                {{ __('plan.monthly') }}
                            </div>

                            <div class="text-4xl font-extrabold mb-2">
                                €9
                            </div>

                            <p class="text-gray-600 mb-4">
                                {{ __('plan.billed_monthly') }}
                            </p>

                            <ul class="space-y-3 mb-8 text-gray-700">
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.transaction_limit') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.vat_reports') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.multi_currency') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.custom_templates') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm  ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.priority_support') }}
                                </li>
                            </ul>

                            @if($monthlyCheckout)
                                <x-paddle-button :checkout="$monthlyCheckout" class="inline-flex w-full items-center justify-center rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-teal-700">
                                    Checkout with Paddle
                                </x-paddle-button>
                            @else
                                <button type="button" class="inline-flex w-full items-center justify-center rounded-xl bg-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 cursor-not-allowed" disabled>
                                    Checkout unavailable
                                </button>
                            @endif
                        </div>

                        {{-- YEARLY --}}
                        <div class="bg-white text-gray-900 rounded-2xl p-6 border-2 border-yellow-400 relative">

                            <div
                                class="absolute top-3 right-3 bg-yellow-400 text-xs px-2 py-1 rounded-full font-semibold">
                                {{ __('plan.save_2_months') }}
                            </div>

                            <div class="text-sm font-semibold text-teal-600 mb-2">
                                {{ __('plan.yearly') }}
                            </div>

                            <div class="text-4xl font-extrabold mb-2">
                                €90
                            </div>

                            <p class="text-gray-600 mb-4">
                                {{ __('plan.billed_yearly') }}
                            </p>

                            <ul class="space-y-3 mb-8 text-gray-700">
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.transaction_limit') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.vat_reports') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.multi_currency') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.custom_templates') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm ">
                                    <span class="text-teal-600 font-bold">&#10003;</span>
                                    {{ __('plan.priority_support') }}
                                </li>
                            </ul>

                            @if($yearlyCheckout)
                                <x-paddle-button :checkout="$yearlyCheckout" class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                    Checkout with Paddle
                                </x-paddle-button>
                            @else
                                <button type="button" class="inline-flex w-full items-center justify-center rounded-xl bg-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 cursor-not-allowed" disabled>
                                    Checkout unavailable
                                </button>
                            @endif
                        </div>

                        @if($showOneDollarPromoPlan)
                            {{-- PRO1USD3MO --}}
                            <div class="bg-white text-gray-900 rounded-2xl p-6 border-2 border-sky-400 relative">

                                <div
                                    class="absolute top-3 right-3 bg-sky-400 text-xs px-2 py-1 rounded-full font-semibold text-sky-950">
                                    {{ __('plan.pro1_badge') }}
                                </div>

                                <div class="text-sm font-semibold text-sky-600 mb-2">
                                    {{ __('plan.pro1_plan_name') }}
                                </div>

                                <div class="text-2xl font-bold mb-2">
                                    {{ __('plan.pro1_title') }}
                                </div>

                                <div class="text-4xl font-extrabold mb-2">
                                    {{ __('plan.pro1_price') }}
                                </div>

                                <p class="text-gray-600 mb-2">
                                    {{ __('plan.pro1_billing') }}
                                </p>

                                <p class="text-gray-600 mb-4 text-sm">
                                    {{ __('plan.pro1_regular_note') }}
                                </p>

                                <ul class="space-y-3 mb-8 text-gray-700">
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-sky-600 font-bold">&#10003;</span>
                                        {{ __('plan.transaction_limit') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-sky-600 font-bold">&#10003;</span>
                                        {{ __('plan.vat_reports') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-sky-600 font-bold">&#10003;</span>
                                        {{ __('plan.multi_currency') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-sky-600 font-bold">&#10003;</span>
                                        {{ __('plan.pro1_feature_no_commitment') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-sky-600 font-bold">&#10003;</span>
                                        {{ __('plan.priority_support') }}
                                    </li>
                                </ul>

                                <div class="w-full bg-gray-200 text-gray-600 py-2 rounded-xl text-center font-medium">
                                    {{ __('plan.coming_soon') }}
                                </div>
                            </div>
                        @endif

                        @if($showLifetimePlan)
                            {{-- LIFETIME --}}
                            <div class="bg-white text-gray-900 rounded-2xl p-6 border-2 border-emerald-400 relative">

                                <div
                                    class="absolute top-3 right-3 bg-emerald-400 text-xs px-2 py-1 rounded-full font-semibold">
                                    {{ __('plan.lifetime_best_value') }}
                                </div>

                                <div class="text-sm font-semibold text-emerald-600 mb-2">
                                    {{ __('plan.lifetime_plan_name') }}
                                </div>

                                <div class="text-2xl font-bold mb-2">
                                    {{ __('plan.lifetime_title') }}
                                </div>

                                <div class="text-4xl font-extrabold mb-2">
                                    {{ __('plan.lifetime_price') }}
                                </div>

                                <p class="text-gray-600 mb-2">
                                    {{ __('plan.lifetime_billing') }}
                                </p>

                                <p class="text-gray-600 mb-4 text-sm">
                                    {{ __('plan.lifetime_regular_note') }}
                                </p>

                                <ul class="space-y-3 mb-2 text-gray-700">
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-emerald-600 font-bold">&#10003;</span>
                                        {{ __('plan.lifetime_feature_updates') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-emerald-600 font-bold">&#10003;</span>
                                        {{ __('plan.transaction_limit') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-emerald-600 font-bold">&#10003;</span>
                                        {{ __('plan.lifetime_feature_vat') }}
                                    </li>
                                    <li class="flex items-center gap-2 text-sm">
                                        <span class="text-emerald-600 font-bold">&#10003;</span>
                                        {{ __('plan.lifetime_feature_currencies') }}
                                    </li>
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>