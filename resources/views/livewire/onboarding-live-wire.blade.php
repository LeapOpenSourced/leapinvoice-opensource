<div class="fixed inset-0 z-50 flex items-center justify-center backdrop-blur-xl bg-black/30 p-2">

    {{-- Ambient background --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -left-40 w-[32rem] h-[32rem] bg-teal-400/10 rounded-full blur-3xl animate-pulse">
        </div>
        <div
            class="absolute -bottom-40 -right-40 w-[36rem] h-[36rem] bg-emerald-400/10 rounded-full blur-3xl animate-pulse">
        </div>
    </div>

    {{-- Card --}}
    <div
        class="relative w-full max-w-2xl mx-4 rounded-3xl bg-white/90 backdrop-blur-2xl shadow-2xl border border-white/30 overflow-hidden">

        {{-- HEADER --}}
        <div class="relative bg-gradient-to-r from-teal-600 via-teal-500 to-emerald-500 px-10 py-10 text-white">

            <div class="absolute inset-0 opacity-10">
                <div
                    class="w-full h-full bg-[radial-gradient(circle_at_20%_20%,white,transparent_40%),radial-gradient(circle_at_80%_60%,white,transparent_40%)]">
                </div>
            </div>

            <div class="relative text-center space-y-2">

                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 text-xs font-medium">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                    {{ __('onboard.quick_setup') }}
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    {{ __('onboard.see_preferences') }}
                </h1>

                <p class="text-white/90 text-sm sm:text-base max-w-md mx-auto">
                    {{ __('onboard.choose_language_and_currency') }}
                </p>

            </div>
        </div>

        {{-- BODY --}}
        <div class="p-8 sm:p-10 space-y-4">

            {{-- LANGUAGE --}}
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    {{ __('onboard.language') }}
                </label>

                <select wire:model="language" wire:change="setLanguage($event.target.value)" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white
                           focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                           shadow-sm transition">
                    <option value="">
                        {{ __('onboard.choose_language') }}
                    </option>
                    @foreach ($this->languages as $lang)
                        <option value="{{ $lang['code'] }}">
                            {{ $lang['name'] }}
                        </option>
                    @endforeach
                </select>

                <p class="text-xs text-gray-400 mt-2">
                    {{ __('onboard.language_description') }}
                </p>
            </div>

            {{-- CURRENCY --}}
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-2">
                    {{ __('onboard.currency') }}
                </label>

                <select wire:model="currency" wire:change="setCurrency($event.target.value)" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white
                           focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                           shadow-sm transition">
                    <option value="0">
                        {{ __('onboard.choose_currency') }}
                    </option>
                    @foreach ($currencies as $c)
                        <option value="{{ $c->id }}">
                            {{ $c->symbol }} {{ $c->name }}
                        </option>
                    @endforeach
                </select>

                <p class="text-xs text-gray-400 mt-2">
                    {{ __('onboard.currency_desc') }}
                </p>
            </div>

            {{-- VAT TOGGLE --}}
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 flex items-center justify-between">

                <div>
                    <h3 class="text-sm font-semibold text-gray-800 flex items-center gap-2">
                        {{ __("onboard.tax_mode") }}
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ __("onboard.tax_mode_desc") }}
                    </p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="vatEnabled" wire:change="setVatEnabled($event.target.checked)"
                        class="sr-only peer">

                    <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-checked:bg-teal-600 transition"></div>

                    <div
                        class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-5">
                    </div>
                </label>

            </div>

            {{-- CTA --}}
            <div class="pt-4">


                <button wire:click="completeOnboarding" class="w-full   rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold shadow-lg py-3
                                                               transition hover:-translate-y-0.5 active:scale-[0.99]">

                    {{ __('onboard.continue') }} →
                </button>

                <p class="text-center text-xs text-gray-400 mt-3">
                    {{ __('onboard.update_next_time') }}
                </p>
            </div>

        </div>
    </div>
</div>
