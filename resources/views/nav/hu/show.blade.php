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
        ['label' => data_get($nav_invoice, 'invoice_number') ?? $nav_invoice->invoice_number],
    ]" />

            <div class="flex gap-2">

            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Invoice Header -->
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            NAV :
                            <span class="text-blue-600 font-semibold">
                                # {{ $nav_invoice->invoice_number ?? "" }}

                            </span>

                        </h1>

                        <h1 class="text-1xl font-bold text-gray-900">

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

                    @php
                        $status = strtoupper($nav_invoice->status ?? 'PROCESSING');
                    @endphp

                    <div class="mt-2">
                        @if ($status === 'DONE')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                ✔ DONE
                            </span>

                        @elseif ($status === 'ABORTED')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                ✖ ABORTED
                            </span>

                        @else
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                ⏳ PROCESSING
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-3 text-xs text-gray-600">

                    {{-- Revision Index --}}
                    <div class="inline-flex items-center gap-1 px-2 py-1 rounded bg-gray-100">
                        <span class="font-semibold text-gray-700">Revisions</span>
                        <span>#{{ $nav_invoice->revision_index ?? 0 }}</span>
                    </div>

                    {{-- Sync Status --}}
                    @php
                        $isSynced = !empty($nav_invoice->updated_at);
                    @endphp

                    @if ($isSynced)
                        <div class="inline-flex items-center gap-1 px-2 py-1 rounded bg-green-100 text-green-700">
                            ✔ SYNCED
                        </div>
                    @else
                        <div class="inline-flex items-center gap-1 px-2 py-1 rounded bg-red-100 text-red-700">
                            ✖ NOT SYNCED
                        </div>
                    @endif

                    {{-- Last Sync Time --}}
                    @if ($nav_invoice->updated_at)
                        <div class="inline-flex items-center gap-1 px-2 py-1 rounded bg-blue-50 text-blue-700">
                            ⏱ Last sync:
                            {{ \Carbon\Carbon::parse($nav_invoice->updated_at)->format('M d, Y H:i') }}
                        </div>
                    @endif

                </div>
            </div>


            @if (!empty($nav_invoice->errors))
                <div class="bg-white rounded-xl shadow p-6 border border-red-100">

                    <h2 class="text-sm font-semibold text-red-600 mb-3 flex items-center gap-2">
                        ⚠ NAV Warnings
                    </h2>

                    <div class="space-y-2">
                        @foreach (is_array($nav_invoice->errors) ? $nav_invoice->errors : json_decode($nav_invoice->errors, true) ?? [] as $error)
                            <div class="rounded-lg bg-red-50 border border-red-100 p-3">

                                <div class="text-sm font-semibold text-red-700">
                                    {{ $error['code'] ?? 'ERROR' }}
                                </div>

                                <div class="text-sm text-gray-700 mt-1">
                                    {{ $error['message'] ?? '' }}
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>