<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('invoice_edit.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('invoice_edit.credit_notes'),
            'url' => route('invoices.index', ['locale' => app()->getLocale()]),
        ],
        ['label' => data_get($nav_credit, 'credit_number') ?? $nav_credit->credit_number],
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
                                # {{ $nav_credit->credit_number ?? "" }}

                            </span>

                        </h1>

                        <h1 class="text-1xl font-bold text-gray-900">

                            #{{ $credit->formatted_number ?? $credit->number }}
                        </h1>
                        <p class="text-sm text-gray-500">
                            {{ __('invoice_edit.invoice_date') }}:
                            {{ \Carbon\Carbon::parse($credit->date)->format('M d, Y') }}
                        </p>

                    </div>

                    @php
                        $status = strtoupper($nav_credit->status ?? 'PROCESSING');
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
                        <span>#{{ $nav_credit->revision_index ?? 0 }}</span>
                    </div>

                    {{-- Sync Status --}}
                    @php
                        $isSynced = !empty($nav_credit->updated_at);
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
                    @if ($nav_credit->updated_at)
                        <div class="inline-flex items-center gap-1 px-2 py-1 rounded bg-blue-50 text-blue-700">
                            ⏱ Last sync:
                            {{ \Carbon\Carbon::parse($nav_credit->updated_at)->format('M d, Y H:i') }}
                        </div>
                    @endif

                </div>
            </div>


            @if (!empty($nav_credit->errors))
                <div class="bg-white rounded-xl shadow p-6 border border-red-100">

                    <h2 class="text-sm font-semibold text-red-600 mb-3 flex items-center gap-2">
                        ⚠ NAV Warnings
                    </h2>

                    <div class="space-y-2">
                        @foreach (is_array($nav_credit->errors) ? $nav_credit->errors : json_decode($nav_credit->errors, true) ?? [] as $error)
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