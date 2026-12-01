<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('invoice_edit.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('invoice_edit.invoices'),
            'url' => route('invoices.index', ['locale' => app()->getLocale()]),
        ],
        ['label' => data_get($invoice, 'formatted_number') ?? $invoice->number],
    ]" />

            <div class="flex gap-2">

            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Invoice Header -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                    <div>
                        <div class="flex flex-wrap items-center gap-3">

                            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                                #{{ $invoice->formatted_number ?? $invoice->number }}
                            </h1>

                            {{-- CREDITED BADGE --}}
                            @if ($creditNotes->count())
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">

                                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>

                                    {{ __('invoice.credited') }}

                                    <span class="text-blue-600/80">
                                        ({{ $creditNotes->count() }})
                                    </span>
                                </span>
                            @endif

                        </div>

                        <div class="mt-2 space-y-1">
                            <p class="text-sm text-slate-500">
                                {{ __('invoice_edit.invoice_date') }}:
                                {{ \Carbon\Carbon::parse($invoice->date)->format('M d, Y') }}
                            </p>

                            @if ($invoice->duedate)
                                <p class="text-sm text-slate-500">
                                    {{ __('invoice_edit.due_date') }}:
                                    {{ \Carbon\Carbon::parse($invoice->duedate)->format('M d, Y') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- PAYMENT MODE --}}
                    <div class="text-sm sm:text-right">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-4 py-2 text-sm text-teal-700 shadow-sm">

                            <strong>{{ $paymentMode->name ?? '' }}</strong>

                            @if ($paymentMode?->description)
                                <>
                                    <span class="text-teal-300">•</span>

                                    <span class="text-teal-600/80">
                                        {{ $paymentMode->description }}
                                    </span>
                                </>
                            @endif

                        </span>
                    </div>
                </div>
            </div>
            <!-- Customer & Billing -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3">
                        {{ __('invoice_edit.customer') }}
                    </h2>
                    <p class="font-medium text-gray-900">{{ $invoice->client_name }}</p>
                    <p class="text-sm text-gray-600">{{ $invoice->billing_street }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $invoice->billing_city }}
                        {{ $invoice->billing_zip }}
                    </p>
                    <p class="text-sm text-gray-600">{{ $invoice->billing_country }}</p>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-sm font-semibold text-gray-700 mb-3">
                        {{ __('invoice_edit.shipping') }}

                    </h2>
                    <p class="text-sm text-gray-600">{{ $invoice->shipping_street }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $invoice->shipping_city }}
                        {{ $invoice->shipping_zip }}
                    </p>
                    <p class="text-sm text-gray-600">{{ $invoice->shipping_country }}</p>
                </div>
            </div>

            <!-- Items -->
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-sm font-semibold text-gray-700 mb-4">
                    {{ __('invoice_edit.invoice_items') }}
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b text-gray-500">
                            <tr>
                                <th class="text-left py-2">{{ __('invoice_edit.description') }}</th>
                                <th class="text-right py-2">{{ __('invoice_edit.quantity') }}</th>
                                <th class="text-right py-2">{{ __('invoice_edit.rate') }}</th>
                                <th class="text-right py-2">{{ __('invoice_edit.tax') }}</th>
                                <th class="text-right py-2">{{ __('invoice.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($items as $item)
                                <tr>
                                    <td class="py-3">
                                        {{ $item->description }}
                                    </td>
                                    <td class="py-3 text-right">{{ $item->qty }}</td>
                                    <td class="py-3 text-right">
                                        {{ number_format($item->rate, 2) }} {{ $currency->name }}
                                    </td>
                                    <td class="py-3 text-right">
                                        @if ($item->taxrate)
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">
                                                {{ rtrim(rtrim(number_format($item->taxrate, 2), '0'), '.') }}%
                                            </span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="py-3 text-right font-medium">
                                        {{ ($item->taxrate / 100) * $item->rate + $item->rate }} {{ $currency->name }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Totals -->
            <div class="bg-white rounded-xl shadow p-6 flex justify-end">
                <div class="w-full sm:w-1/2 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">{{ __('invoice_edit.sub_total') }}</span>
                        <span>{{ number_format($invoice->subtotal, 2) }} {{ $currency->name }}</span>
                    </div>
                    @if ($invoice->total > 0)
                        <div class="flex justify-between">
                            <span>{{ number_format($invoice->total, 2) }} {{ $currency->name }} </span>
                        </div>
                    @endif

                    <div class="flex justify-between text-lg font-semibold border-t pt-3">
                        <span>{{ __('invoice_edit.total') }}</span>
                        <span>{{ number_format($invoice->total, 2) }} {{ $currency->name }}</span>
                    </div>
                </div>
            </div>

            <div x-data="{ open: true }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <!-- Heading -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-sm font-semibold text-gray-800">
                        {{ __('invoice_edit.credit_notes') }}
                    </h2>

                    <button @click="open = !open"
                        class="text-xs font-medium text-blue-600 hover:text-blue-800 transition">
                        <span x-text="open ? 'Hide' : 'Show'"></span>
                    </button>
                </div>

                <!-- Content -->
                <div x-show="open" x-transition>
                    @forelse ($creditNotes as $credit)
                        <div
                            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4 border-b border-gray-100 last:border-0">

                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-800">
                                    <a href="{{ route('credits.show', ['locale' => app()->getLocale(), 'credit' => $credit->id]) }}"
                                        class="text-blue-600 hover:text-blue-900 font-medium text-sm">
                                        {{ $credit->formatted_number ?? '-' }}
                                    </a>
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($credit->daterecorded)->format('M d, Y') }}
                                </span>
                            </div>

                            <div class="text-right">
                                <span class="text-base font-semibold text-green-600">
                                    {{ number_format($credit->credited, 2) }} {{ $currency->name }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500 text-center py-6">
                            {{ __('invoice_edit.no_credits') }}
                        </div>
                    @endforelse
                </div>

            </div>

            <div x-data="{ open: true }" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                <!-- Heading -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-sm font-semibold text-gray-800">
                        {{ __('invoice_edit.payment_records') }}
                    </h2>

                    <button @click="open = !open"
                        class="text-xs font-medium text-blue-600 hover:text-blue-800 transition">
                        <span x-text="open ? 'Hide' : 'Show'"></span>
                    </button>
                </div>

                <!-- Content -->
                <div x-show="open" x-transition>
                    @forelse ($paymentRecords as $record)
                        <div
                            class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 py-4 border-b border-gray-100 last:border-0">

                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-gray-800">
                                    {{ $record->note ?? '-' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($record->daterecorded)->format('M d, Y') }}
                                </span>
                            </div>

                            <div class="text-right">
                                <span class="text-base font-semibold text-green-600">
                                    {{ number_format($record->amount, 2) }} {{ $currency->name }}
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



        </div>
    </div>
</x-app-layout>