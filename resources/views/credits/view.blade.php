<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                [
                    'label' => __('credits_create.dashboard'),
                    'url' => route('dashboard', ['locale' => app()->getLocale()]),
                ],
                [
                    'label' => __('credits_create.credits'),
                    'url' => route('invoices.index', ['locale' => app()->getLocale()]),
                ],
                ['label' => $credit_note->formatted_number ?? '-'],
            ]" />
        </div>
    </x-slot>


    <div class="py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 p-4 text-red-800">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            <!-- Main Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200/50 overflow-hidden">
                <!-- Header Section -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 px-8 py-8 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $credit_note->formatted_number ?? '-' }}
                            </h3>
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
                                    {{ __('credits.refund') }}
                                </button>

                                <!-- Apply Button -->
                                <button @click="applyModal = true"
                                    class="px-4 py-2 text-sm font-semibold bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    {{ __('credits.apply_to_invoice') }}
                                </button>
                            @endif

                            <a href="{{ route('credits.pdf', [ 'locale' => app()->getLocale(), 'credit' => $credit_note->id, ]) }}" class="px-4 py-2 text-sm font-semibold bg-gray-900 text-white rounded-lg hover:bg-black transition"> Export PDF </a>
                            <!-- REFUND MODAL -->
                            <div x-show="refundModal" x-transition
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                                style="display: none;">

                                <div @click.away="refundModal = false"
                                    class="bg-white w-full max-w-md rounded-xl shadow-xl p-6">

                                    <h3 class="text-lg font-bold mb-4">{{ __('credits.refund_credit') }}</h3>

                                    <form method="POST"
                                        action="{{ route('credits.refund', [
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
                                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-red-200"
                                                required>
                                        </div>

                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                {{ __('credits.credit_note') }}
                                            </label>
                                            <textarea class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-red-200" name="note"></textarea>
                                        </div>

                                        <div class="mb-6">
                                            <x-input-label for="mode" value="Payment Mode" />
                                            <select id="mode" name="mode"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                required>

                                                @foreach ($paymentModes as $mode)
                                                    <option value="{{ $mode->id }}"
                                                        {{ old('mode') === $mode->id ? 'selected' : '' }}>
                                                        <b>{{ $mode->name }}</b>
                                                    </option>
                                                @endforeach
                                            </select>
                                            <x-input-error class="mt-2" :messages="$errors->get('country')" />
                                        </div>


                                        <div class="flex justify-end gap-3">
                                            <button type="button" @click="refundModal = false"
                                                class="px-4 py-2 bg-gray-200 rounded-lg">
                                                {{ __('credits.cancel') }}
                                            </button>

                                            <button type="submit"
                                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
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
                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                                style="display: none;">

                                <div @click.away="applyModal = false"
                                    class="bg-white w-full max-w-2xl rounded-xl shadow-xl p-6">

                                    <h3 class="text-lg font-bold mb-4">{{ __('credits.apply_credit_to_invoice') }}</h3>
                                    <div
                                        class="flex-row flex justify-between p-2 bg-teal-100 shadow-sm font-bold rounded-lg mb-1">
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



                                    <form method="POST"
                                        action="{{ route('credits.update', [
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
                                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-green-200"
                                                required>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex justify-end gap-3">
                                            <button type="button" @click="applyModal = false"
                                                class="px-4 py-2 bg-gray-200 rounded-lg">
                                                {{ __('credits.cancel') }}
                                            </button>

                                            <button type="submit"
                                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                                                {{ __('credits.apply_credit') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="p-8">
                    <!-- Company & Customer Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                        <!-- From -->
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">
                                {{ __('credits.from') }}</p>
                            <div class="space-y-1">
                                <p class="text-lg font-semibold text-gray-900">{{ $seller->business_name }}</p>
                                <p class="text-gray-600">{{ $seller->business_address ?? '-' }}</p>
                                <p class="text-gray-600"> {{ $seller->business_city ?? '-' }} ,
                                    {{ $country_seller->short_name ?? '-' }}
                                    {{ $seller->business_postal_code ?? '-' }}
                                </p>
                                <a href="mailto:company@email.com"
                                    class="text-blue-600 hover:text-blue-700 text-sm mt-2 inline-block">{{ $seller->email ?? '-' }}</a>
                                <p class="text-gray-600 text-sm">{{ $seller->business_phone ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- To -->
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">
                                {{ __('credits.credit_to') }}</p>
                            <div class="space-y-1">
                                <p class="text-lg font-semibold text-gray-900">{{ $customer->company ?? '-' }}</p>
                                <p class="text-gray-600">{{ $customer->address ?? '-' }}</p>
                                <p class="text-gray-600">{{ $customer->city ?? '-' }},
                                    {{ $country_customer->short_name ?? '-' }} {{ $customer->zip ?? '-' }}</p>
                                <a href="mailto:customer@email.com"
                                    class="text-blue-600 hover:text-blue-700 text-sm mt-2 inline-block">{{ $company_detail_customer->email ?? '-' }}</a>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="overflow-x-auto mb-8">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-gray-900">
                                    <th class="py-4 px-4 text-left font-bold text-gray-900">
                                        {{ __('credits.description') }}</th>
                                    <th class="py-4 px-4 text-right font-bold text-gray-900">Qty</th>
                                    <th class="py-4 px-4 text-right font-bold text-gray-900">{{ __('credits.rate') }}
                                    </th>
                                    <th class="py-4 px-4 text-right font-bold text-gray-900">{{ __('credits.tax') }}
                                    </th>
                                    <th class="py-4 px-4 text-right font-bold text-gray-900">{{ __('credits.total') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($items as $item)
                                    <tr class="hover:bg-gray-50/50 transition-colors">
                                        <td class="py-4 px-4">
                                            <p class="font-semibold text-gray-900">{{ $item->description ?? '-' }}</p>
                                            <p class="text-gray-500 text-xs mt-1">{{ $item->long_description ?? '-' }}
                                            </p>
                                        </td>
                                        <td class="py-4 px-4 text-right text-gray-700">{{ $item->qty ?? '-' }}</td>
                                        <td class="py-4 px-4 text-right text-gray-700">{{ $item->rate ?? '-' }}</td>
                                        <td class="py-4 px-4 text-right text-gray-700">{{ $item->taxrate ?? '-' }} %
                                        </td>
                                        <td class="py-4 px-4 text-right">
                                            <span class="font-bold text-red-600">
                                                {{ ($item->taxrate / 100) * $item->rate + $item->rate }}
                                                {{ $currency->name }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals Section -->
                    <div class="flex justify-end mb-10">
                        <div class="w-full sm:w-80">
                            <div class="space-y-3 p-6 bg-gray-50/50 rounded-lg border border-gray-100">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">{{ __('credits.sub_total') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $credit_note->subtotal }}
                                        {{ $currency->name }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">{{ __('credits.tax') }}</span>
                                    <span class="font-semibold text-gray-900">{{ $credit_note->total_tax }}
                                        {{ $currency->name }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                                    <span class="text-gray-900 font-bold">{{ __('credits.total_credit') }}</span>
                                    <span class="text-md font-bold text-blue-600">{{ $credit_note->total }}
                                        {{ $currency->name }}</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                                    <span class="text-gray-900 font-bold">{{ __('credits.used_credit') }}</span>
                                    <span class="text-md font-bold text-green-600">{{ $credit_note->credited_amount }}
                                        {{ $currency->name }}</span>
                                </div>

                                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                                    <span class="text-gray-900 font-bold">{{ __('credits.refund') }}</span>
                                    <span class="text-md font-bold text-red-600">{{ $credit_note->refunded_amount }}
                                        {{ $currency->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes Section -->
                    <div class="border-t border-gray-200 pt-8">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Notes</h4>
                        <p class="text-gray-700 leading-relaxed">
                            {{ __('credits.modal_note') }}
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50/50 border-t border-gray-200 px-8 py-6 text-center text-xs text-gray-500">
                    <p>{{ __('credits.system_note') }}</p>
                </div>
            </div>


        </div>

    </div>
    </div>
</x-app-layout>
