<div>
    <h3 class="text-2xl font-bold text-gray-900">{{ __('credits.credit_note') }}</h3>
    <p class="text-gray-600 mt-1">{{ __('credits.reference') }}: <span
            class="font-semibold">{{ $credit_note->formatted_number ?? '-' }}</span></p>
</div>
<div x-data="{ refundModal: false, applyModal: false }" class="text-right flex items-center gap-3">
    <!-- Status Badge -->
    <span
        class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold bg-{{ $credit_note->status_color }}-100/80 text-{{ $credit_note->status_color }}-700 border border-{{ $credit_note->status_color }}-200/50">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                clip-rule="evenodd" />
        </svg>
        {{ ucfirst($credit_note->status_label) }}
    </span>

    @if ($credit_note->status == 1)
        <!-- Refund Button -->
        <button @click="refundModal = true"
            class="px-4 py-2 text-sm font-semibold bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
            {{__('credits.refund')}}
        </button>

        <!-- Apply Button -->
        <button @click="applyModal = true"
            class="px-4 py-2 text-sm font-semibold bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            {{ __('credits.apply_to_invoice') }}
        </button>
    @endif
    <!-- REFUND MODAL -->
    <div x-show="refundModal" x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">

        <div @click.away="refundModal = false" class="bg-white w-full max-w-md rounded-xl shadow-xl p-6">

            <h3 class="text-lg font-bold mb-4">{{ __('credits.refund_credit') }}</h3>

            <form method="POST" action="{{ route('credits.refund', [
    'locale' => app()->getLocale(),
    'credit' => $credit_note->id,
]) }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('credits.refund_amount') }}
                    </label>
                    <input type="number" step="0.01" min="0" name="amount"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-red-200" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('credits.credit_note') }}
                    </label>
                    <textarea class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-red-200"
                        name="note"></textarea>
                </div>

                <div class="mb-6">
                    <x-input-label for="mode" value="Payment Mode" />
                    <select id="mode" name="mode"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required>

                        @foreach ($paymentModes as $mode)
                            <option value="{{ $mode->id }}" {{ old('mode') === $mode->id ? 'selected' : '' }}>
                                <b>{{ $mode->name }}</b>
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('country')" />
                </div>


                <div class="flex justify-end gap-3">
                    <button type="button" @click="refundModal = false" class="px-4 py-2 bg-gray-200 rounded-lg">
                        {{ __('credits.cancel') }}
                    </button>

                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        {{ __('credits.confirm_refund') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- APPLY MODAL -->
    <div x-data="{
                                selectedInvoice: '{{ $invoices->first()->id ?? '' }}'
                            }" x-show="applyModal" x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">

        <div @click.away="applyModal = false" class="bg-white w-full max-w-2xl rounded-xl shadow-xl p-6">

            <h3 class="text-lg font-bold mb-4">{{ __('credits.apply_credit_to_invoice') }}</h3>
            <div class="flex-row flex justify-between p-2 bg-teal-100 shadow-sm font-bold rounded-lg mb-1">
                <p class=""> {{ __('credits.remaining_credits') }} </p>
                <p class="text-teal-700">{{ $remaining_credits }}</p>
            </div>

            <div class="flex-col text-center">
                <h1 class="text-2xl font-bold text-gray-900">

                    #{{ $invoice->formatted_number ?? $invoice->number }}
                </h1>
                <p class="text-sm text-gray-500">
                    {{ __('invoice_edit.invoice_date') }}:
                    {{ \Carbon\Carbon::parse($invoice->date)->format('M d, Y') }}
                </p>
                @if ($invoice->duedate)
                    <p class="text-sm text-gray-500">
                        {{ __('invoice_edit.due_date') }}:
                        {{ \Carbon\Carbon::parse($invoice->duedate)->format('M d, Y') }}
                    </p>
                @endif
            </div>



            <form method="POST" action="{{ route('credits.update', [
    'locale' => app()->getLocale(),
    'credit' => $credit_note->id,
]) }}">

                @csrf
                @method('PATCH')

                <input type="hidden" name="selected_invoice" value="{{ $invoice->id }}">

                <!-- Amount -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('credits.apply_amount') }}
                    </label>
                    <input type="number" name="amount" step="0.01" min="0"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-green-200" required>
                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="applyModal = false" class="px-4 py-2 bg-gray-200 rounded-lg">
                        {{__('credits.cancel')}}
                    </button>

                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        {{ __('credits.apply_credit') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

</div>
</div>


<div x-data="{ open: true }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-2">

    <!-- Heading -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-sm font-semibold text-gray-800">
            {{__('credits.invoices_credited')}}
        </h2>

        <button @click="open = !open" class="text-xs font-medium text-blue-600 hover:text-blue-800 transition">
            <span x-text="open ? 'Hide' : 'Show'"></span>
        </button>
    </div>

    <!-- Content -->
    <div x-show="open" x-transition>
        @forelse ($credits as $credit)
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4 border-b border-gray-100 last:border-0">

                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-800">
                        <a href="{{ route('invoices.view', ['locale' => app()->getLocale(), 'invoice' => $credit->invoice_id]) }}"
                            class="text-blue-600 hover:text-blue-900 font-medium text-sm">
                            {{ data_get($credit, 'formatted_number') ?? data_get($credit, 'prefix', '') . data_get($credit, 'number', '') }}
                        </a>
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ \Carbon\Carbon::parse($credit->date)->format('M d, Y') }}
                    </span>
                </div>

                <div class="text-right">
                    <span class="text-base font-semibold text-green-600">
                        {{ number_format($credit->credited_amount, 2) }} {{ $currency->name }}
                    </span>
                </div>
            </div>
        @empty
            <div class="text-sm text-gray-500 text-center py-6">
                {{ __('invoice_edit.no_records') }}
            </div>
        @endforelse
    </div>

</div>


<div x-data="{ open: true }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-2">

    <!-- Heading -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-sm font-semibold text-gray-800">
            {{ __('credits.refunds') }}
        </h2>

        <button @click="open = !open" class="text-xs font-medium text-blue-600 hover:text-blue-800 transition">
            <span x-text="open ? 'Hide' : 'Show'"></span>
        </button>
    </div>

    <!-- Content -->
    <div x-show="open" x-transition>
        @forelse ($refunds as $refund)
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4 border-b border-gray-100 last:border-0">

                <div class="flex flex-col">
                    <span class="text-sm font-medium text-gray-800">
                        {{ $refund->note ?? '-' }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ \Carbon\Carbon::parse($refund->refunded_on)->format('M d, Y') }}
                    </span>
                    <span class="text-xs text-gray-500">
                        {{ __('credits.mode') }}: <b>{{ $refund->payment_mode }}</b>
                    </span>
                </div>

                <div class="text-right">
                    <span class="text-base font-semibold text-red-600">
                        {{ number_format($refund->amount, 2) }} {{ $currency->name }}
                    </span>
                </div>
            </div>
        @empty
            <div class="text-sm text-gray-500 text-center py-6">
                {{ __('invoice_edit.no_records') }}
            </div>
        @endforelse
    </div>