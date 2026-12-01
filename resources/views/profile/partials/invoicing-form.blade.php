<form method="POST"
    action="{{ route('profile.invoicing.update', ['locale' => app()->getLocale()]) }}"
    x-data="{ loading: false }"
    @submit="loading = true"
    class="space-y-6 rounded-xl  bg-white p-6">

    @csrf
    @method('PATCH')

    <div>
        <h3 class="text-lg font-semibold text-gray-900">
            {{ __('Invoicing') }}
        </h3>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('Configure how your invoices are numbered.') }}
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

        <div>
            <label for="invoice_prefix" class="block text-sm font-medium text-gray-700">
                {{ __('Invoice Prefix') }}
            </label>

            <input
                id="invoice_prefix"
                name="invoice_prefix"
                type="text"
                maxlength="12"
                value="{{ old('invoice_prefix', $options['invoice_prefix'] ?? '') }}"
                placeholder="INV"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">

            <p class="mt-2 text-xs text-gray-500">
                {{ __('Optional. Maximum of 12 characters.') }}
            </p>
        </div>

        <div>
            <label for="invoice_number" class="block text-sm font-medium text-gray-700">
                {{ __('Starting Number') }}
            </label>

            <input
                id="invoice_number"
                name="invoice_number"
                type="number"
                min="1"
                step="1"
                value="{{ old('invoice_number', $options['invoice_number'] ?? '') }}"
                placeholder="1000"
                class="mt-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">

            <p class="mt-2 text-xs text-gray-500">
                {{ __('The next invoice will use this number.') }}
            </p>
        </div>

    </div>

    {{-- Payment Reminders --}}
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-center gap-2 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
            </svg>
            <h4 class="text-sm font-semibold text-amber-800">{{ __('profile.payment_reminder_settings') }}</h4>
        </div>
        <label for="payment_reminder_count" class="block text-sm font-medium text-amber-900 mb-1">
            {{ __('profile.payment_reminder_count') }}
        </label>
        <input id="payment_reminder_count" name="payment_reminder_count" type="number" min="1"
            value="{{ old('payment_reminder_count', $user->overdue_day_count ?? '') }}"
            class="block w-full rounded-lg border-amber-300 focus:border-amber-500 focus:ring-amber-500 text-sm" />
        <p class="mt-2 text-xs text-amber-700">{{ __('profile.payment_reminder_settings_desc') }}</p>
    </div>

    <div class="flex justify-end border-t border-gray-100 pt-5">
        <button
            type="submit"
            :disabled="loading"
            class="inline-flex items-center rounded-lg bg-teal-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-teal-700 disabled:cursor-not-allowed disabled:opacity-50">

            <svg x-show="loading" class="mr-2 h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
            </svg>

            <span x-text="loading ? '{{ __('Saving...') }}' : '{{ __('Save Changes') }}'"></span>
        </button>
    </div>

</form>