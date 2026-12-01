<section class="space-y-8">
    <form method="post" action="{{ route('profile.currency.update', ['locale' => app()->getLocale()]) }}"
        class="space-y-6">
        @csrf
        @method('patch')

        {{-- Default Currency --}}
        <div>
            <x-input-label for="default_currency" :value="__('profile.default_currency')" />
            <p class="mt-1 text-sm text-gray-500">{{ __('profile.default_currency_hint') }} This currency is used for all invoice totals and financial summaries.</p>
            <select id="default_currency" name="default_currency"
                class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-3 py-3 text-sm text-gray-700 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                @foreach ($currencies as $currency)
                    <option value="{{ $currency->id }}"
                        {{ old('default_currency', $user->default_currency) == $currency->id ? 'selected' : '' }}>
                        {{ $currency->name }} ({{ $currency->symbol }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Display Currencies --}}
        <div>
            <x-input-label :value="__('profile.display_currency')" />
            <p class="mt-1 text-sm text-gray-500">{{ __('profile.display_currency_hint') }} Only selected currencies will appear in currency-switching dropdowns.</p>
            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach ($currencies as $currency)
                    <label class="flex items-center gap-2.5 rounded-lg border border-gray-200 px-3 py-2.5 text-sm transition hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" name="currencies[]" value="{{ $currency->name }}"
                            {{ in_array($currency->name, old('currencies', $user->currencies ?? [])) ? 'checked' : '' }}
                            class="h-4 w-4 rounded text-teal-500 border-gray-300 focus:ring-teal-500">
                        <span class="text-gray-700">{{ $currency->name }} <span class="text-gray-400">({{ $currency->symbol }})</span></span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>{{ __('profile.save') }}</x-primary-button>
            @if (session('status') === 'Currency settings updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('profile.saved') }}</p>
            @endif
        </div>
    </form>
</section>
