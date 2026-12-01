<div @if ($this->hasProcessing) wire:poll.5s @endif
     x-data="{ showUpload: false }"
     class="min-h-screen bg-slate-50 p-6">

    <style>
        /* Signature detail: a perforated "torn receipt" edge along the top of each statement card */
        .receipt-edge {
            position: relative;
        }
        .receipt-edge::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 0;
            right: 0;
            height: 8px;
            background-image: radial-gradient(circle at 8px 0, transparent 5px, #fff 5.5px);
            background-size: 16px 8px;
            background-repeat: repeat-x;
        }
    </style>

    <!-- Header -->
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between mb-8">

        <div>
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M9 12h6m-6 4h6M7 3h8l4 4v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">
                    {{ __('bank.title') }}
                </h1>
            </div>
            <p class="text-sm text-slate-500 mt-1.5 ml-11.5">
                {{ __('bank.subtitle') }}
            </p>

            <!-- Usage card -->
            @php
                $limit = auth()->user()->parsing_limit;
                $daysLeft = (int) now()->diffInDays(auth()->user()->parsing_limit_refresh);
            @endphp
            <div class="flex items-center gap-4 mt-3 text-sm bg-white border border-slate-200 pl-4 pr-5 py-2.5 rounded-xl w-fit shadow-sm">
                <div class="flex items-center gap-2 text-slate-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        {{ __('bank_expense.you_can_upload') }}
                        <span class="font-semibold text-slate-900">{{ $limit }}</span>
                        {{ Str::plural(__('bank_expense.bank_statement'), $limit) }}
                        {{ __('bank_expense.this_month') }}
                    </span>
                </div>
                <div class="h-4 w-px bg-slate-200"></div>
                <span class="text-slate-500">
                    {{ __('bank_expense.renews_in') }} {{ $daysLeft }} {{ Str::plural(__('bank_expense.day'), $daysLeft) }}
                </span>
            </div>
        </div>

        <button @click="showUpload = true"
                class="inline-flex items-center gap-2 self-start
                       px-5 py-2.5 rounded-xl
                       bg-emerald-600 hover:bg-emerald-700
                       text-white font-medium text-sm
                       shadow-lg shadow-emerald-600/20
                       hover:shadow-xl hover:-translate-y-0.5
                       transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('bank.upload_statement') }}
        </button>
    </div>

    <!-- Overlay -->
    <div x-show="showUpload" x-transition.opacity
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40"
         @click="showUpload = false"></div>

    <!-- Slide Panel -->
    <div x-show="showUpload" x-cloak
         x-transition:enter="transform transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transform transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed right-0 top-0 h-full w-full sm:w-[460px] bg-white shadow-2xl z-50 flex flex-col">

        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">
                    {{ __('bank.upload') }}
                </h2>
                <p class="text-sm text-slate-500 mt-0.5">
                    {{ __('bank.upload_note') }}
                </p>
            </div>
            <button @click="showUpload = false"
                    class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-6">
            <x-bank-statement-form />
        </div>

    </div>

    {{-- Alerts --}}
    @if (session('success'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86l-8.18 14.14A1 1 0 003 19.5h18a1 1 0 00.87-1.5L13.71 3.86a1 1 0 00-1.72 0z" />
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Statements Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

        @forelse ($bankStatements as $statement)
            <div x-data="{ confirmDelete: false }"
                 class="receipt-edge group relative bg-white border border-slate-200 rounded-2xl p-5 pt-6
                        hover:border-emerald-200 hover:shadow-lg hover:shadow-slate-200/60
                        transition-all duration-300">

                <div class="flex items-start justify-between mb-4">

                    <div class="flex items-start gap-3 min-w-0">
                        <div class="flex-shrink-0 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                      d="M7 3h8l4 4v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-800 truncate" title="{{ $statement->original_name }}">
                                {{ $statement->original_name }}
                            </p>
                            <p class="text-xs text-slate-400 mt-0.5 tracking-wide">
                                {{ strtoupper($statement->extension) }}
                            </p>
                        </div>
                    </div>

                    <button @click="confirmDelete = true"
                            class="opacity-0 group-hover:opacity-100 transition-opacity text-slate-300 hover:text-red-500 flex-shrink-0"
                            aria-label="Delete Statement">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                </div>

                <!-- Status (text-only, no icons) -->
                <div class="mb-4">
                    @if ($statement->parsing)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-200">
                            {{ __('Processing') }}
                        </span>
                    @elseif ($statement->parsed)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200">
                            {{ __('bank.parsed') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200">
                            {{ __('bank.awaiting_parse') }}
                        </span>
                    @endif
                </div>

                <!-- Actions -->
                <div class="flex gap-2">
                    @if ($statement->parsing)
                        <button disabled
                                class="flex-1 text-xs font-medium bg-slate-100 text-slate-400 py-2 rounded-lg cursor-not-allowed">
                            {{ __('bank.parsing') ?? __('Parsing…') }}
                        </button>
                    @elseif(!$statement->parsed && !$statement->converted)
                        <form action="{{ route('bank_statements.parse', $statement) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full text-xs font-medium bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-lg transition flex items-center justify-center">
                                {{ __('bank.parse') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('bank_statements.review', $statement) }}"
                           class="flex-1 text-xs font-medium bg-teal-600 hover:bg-teal-700 text-white py-2 rounded-lg transition flex items-center justify-center">
                            {{ __('bank.review') }}
                        </a>
                    @endif

                    <a href="{{ route('bank_statements.show', $statement) }}" target="_blank"
                       class="flex-1 text-xs font-medium bg-slate-800 hover:bg-slate-900 text-white py-2 rounded-lg transition flex items-center justify-center">
                        {{ __('bank.view_pdf') }}
                    </a>
                </div>

                <!-- Delete Dialog -->
                <div x-show="confirmDelete" x-cloak x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center p-4">

                    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="confirmDelete = false"></div>

                    <div x-transition class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-1.5">
                            {{ __('bank.delete_statement') }}
                        </h3>
                        <p class="text-sm text-slate-500 mb-6">
                            {{ __('bank.delete_note') }}
                        </p>

                        <div class="flex justify-end gap-3">
                            <button @click="confirmDelete = false"
                                    class="px-4 py-2 text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg transition">
                                {{ __('bank.cancel') }}
                            </button>

                            <form method="POST" action="{{ route('bank_statements.destroy', $statement) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 text-sm font-medium bg-red-600 hover:bg-red-700 text-white rounded-lg transition">
                                    {{ __('bank.delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        @empty

            <!-- Empty State -->
            <button @click="showUpload = true"
                    class="col-span-full flex flex-col items-center justify-center gap-3
                           rounded-2xl border-2 border-dashed border-slate-200 hover:border-emerald-300
                           bg-white hover:bg-emerald-50/40 py-16 text-center transition-colors duration-200">

                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                              d="M7 3h8l4 4v13a1 1 0 01-1 1H7a1 1 0 01-1-1V4a1 1 0 011-1z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6" />
                    </svg>
                </div>

                <div>
                    <p class="text-slate-700 font-medium">
                        {{ __('bank.no_bank') }}
                    </p>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ __('bank.no_bank_upload') }}
                    </p>
                </div>
            </button>

        @endforelse

    </div>

    @if ($bankStatements->hasPages())
        <div class="mt-6">
            {{ $bankStatements->links() }}
        </div>
    @endif

</div>