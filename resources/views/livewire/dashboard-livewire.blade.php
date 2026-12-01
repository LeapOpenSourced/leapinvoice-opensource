<div class="flex min-h-screen">
    <!-- Main Content -->
    <main class="flex-1 p-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <x-slot name="header">


            </x-slot>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-6 sm:mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
                        {{ __('dashboard.dashboard') }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ __('dashboard.overview_finances') }}

                    </p>
                </div>
            </div>



            @if ($showModal)
                <div x-data="{
                    dontShow: true,
                    close() {
                        // Store preference if the checkbox is checked
                        if (this.dontShow) {
                            localStorage.setItem('hide_teal_modal', '1');
                        }
                        @this.set('showModal', false);
                    },
                    init() {
                        // Hide modal immediately if localStorage says so
                        if (localStorage.getItem('hide_teal_modal') === '1') {
                
                        }
                    }
                }" x-show="localStorage.getItem('hide_teal_modal') !== '1'" x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center" aria-modal="true" role="dialog">
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-black/50" @click="close()"></div>

                    <!-- Modal -->
                    <div @click.stop
                        class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 border-t-4 border-teal-500">

                        <!-- Header -->
                        <div class="flex items-center justify-between px-6 py-4 border-b">
                            <h2 class="text-lg font-semibold text-teal-700">{{ __('dashboard.modal_title') }}</h2>
                            <button @click="close()" class="text-gray-400 hover:text-teal-600 transition">✕</button>
                        </div>

                        <!-- Body -->
                        <div class="px-6 py-5 space-y-4 text-gray-700">
                            <p>
                                {{ __('dashboard.modal_body_intro') }}
                            </p>

                            <ul class="space-y-2 text-sm">
                                @foreach ($showModal as $content)
                                    <li class="flex items-center gap-2 text-gray-600">
                                        <span class="text-teal-500">•</span>

                                        @if ($content['redirect'])
                                            <a href="{{ $content['redirect'] }}"
                                                class="group inline-flex items-center gap-1 text-teal-600 font-medium hover:text-teal-700 hover:underline transition">
                                                {{ __('dashboard.add') }} {{ $content['name'] ?? '' }}
                                                <span
                                                    class="text-teal-500 group-hover:translate-x-0.5 transition-transform">→</span>
                                            </a>
                                        @else
                                            <span class="text-gray-500">{{ $content['name'] ?? '' }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            <p class="text-sm text-gray-500">
                                {{ __('dashboard.modal_body_note') }}
                            </p>

                            <!-- Do not show again -->
                            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                                <input type="checkbox" x-model="dontShow"
                                    class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                                {{ __('dashboard.dont_show_again') }}
                            </label>
                        </div>

                        <!-- Footer -->
                        <div class="flex justify-end gap-3 px-6 py-4 bg-gray-50 rounded-b-2xl">
                            <button @click="close()"
                                class="px-4 py-2 rounded-lg border text-gray-600 hover:bg-gray-100 transition">
                                {{ __('dashboard.close') }}

                            </button>

                            <a href="{{ route('template.index', ['locale' => app()->getLocale()]) }}"
                                class="px-4 py-2 rounded-lg bg-teal-600 text-white hover:bg-teal-700 transition">
                                {{ __('dashboard.to_templates') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap gap-3 mb-3" id="currency-tab">
                @if (empty(auth()->user()->currencies))
                    <div class="w-full rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800 text-sm">
                        ⚠️ No currency selected yet. Please set up your currency first to continue.
                    </div>
                @else
                    @foreach ($currencies as $c)
                        @php
                            $isSelected = (int) $currency === (int) $c->id;
                            $isDefault = $c->id === $defaultCurrency?->id;
                        @endphp

                        <button type="button" wire:click="$set('currency', {{ (int) $c->id }})"
                            class="
                                                                                                    flex items-center gap-2 rounded-xl border font-bold transition-all
                                                                                                    {{ $isDefault ? 'px-6 py-3 text-base' : 'px-4 py-2 text-sm' }}

                                                                                                    {{ $isSelected
                                                                                                        ? 'bg-teal-600 text-white border-teal-600 shadow-lg scale-[1.03]'
                                                                                                        : ($isDefault
                                                                                                            ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100'
                                                                                                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100') }}
                                                                                                ">
                            <span>
                                {{ $c->symbol }} {{ $c->name }}
                            </span>

                            @if ($isDefault)
                                <span
                                    class="
                                                                                                                                    text-xs font-semibold px-2 py-0.5 rounded-full
                                                                                                                                    {{ $isSelected ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}
                                                                                                                                ">
                                    {{ __('dashboard.default') }}
                                </span>
                            @endif
                        </button>
                    @endforeach
                @endif

            </div>


            {{-- Navigate to profile --}}
            <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}" id="default-currency-link"
                class="inline-flex items-center gap-1 text-sm text-teal-600 hover:text-teal-700 font-medium hover:underline mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                {{ __('dashboard.set_default_currency_profile') }}
            </a>

            @if (!$hasEconomic)
                <!-- Year + Month filter -->
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <label class="text-xs font-semibold text-slate-500 uppercase tracking-wide">
                        {{ __('common.year') }}
                    </label>
                    <select wire:model.live="year"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        @foreach ($yearOptions as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endforeach
                    </select>

                    <label class="ml-3 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                        {{ __('common.month') }}
                    </label>
                    <select wire:model.live="month"
                        class="rounded-lg border-slate-300 text-sm shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        @foreach ($this->monthOptions() as $mNum => $mLabel)
                            <option value="{{ $mNum }}">{{ $mLabel }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" id="currency-cards">
                <!-- Total Expenses Card -->
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-teal-500">
                    <div class="flex items-start justify-between mb-4">
                        <p class="text-slate-500 text-sm">{{ __('dashboard.total_expenses') }}</p>
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <p class="text-3xl font-bold text-slate-900">
                            {{ $currency_model->symbol }}{{ $totalExpenses }}
                        </p>
                    </div>
                </div>


                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-teal-500">
                    <div class="flex items-start justify-between mb-4">
                        <p class="text-slate-500 text-sm">{{ __('dashboard.total_invoiced') }}</p>
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <p class="text-3xl font-bold text-slate-900">
                            {{ $currency_model->symbol }}{{ $totalInvoice }}
                        </p>
                    </div>
                </div>

                <!-- Paid Invoices Card -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between mb-4">
                        <p class="text-slate-500 text-sm">{{ __('dashboard.paid_invoices') }}</p>
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <p class="text-3xl font-bold text-slate-900">
                            {{ $currency_model->symbol }}{{ $totalPaidInvoice }}
                        </p>
                    </div>
                </div>

                @if ($vatEnabled)
                <!-- VAT Owed Card -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-start justify-between mb-2">
                        <p class="text-slate-500 text-sm">{{ __('dashboard.vat_owed') }}</p>
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-amber-500 mb-3">{{ $currency_model->symbol }}
                        {{ $totalVatCollected }}
                    </p>
                    <p class="text-xs text-slate-400 mb-3">{{ __('dashboard.expenses_and_invoices') }}</p>

                    <div class="space-y-2 pt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">{{ __('dashboard.vat_collected') }}</span>
                            <span
                                class="text-emerald-600 font-medium">{{ $currency_model->symbol }}{{ $totalVatCollected }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-slate-500">{{ __('dashboard.vat_paid') }}</span>
                            <span class="text-red-600 font-medium">-{{ $currency_model->symbol }}
                                {{ $totalVatPaid }}</span>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Bottom Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Transactions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">{{ __('dashboard.recent_transactions') }}
                    </h2>

                    <div class="space-y-3">
                        @foreach ($transactions as $transaction)
                            <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition">
                                <div
                                    class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0
                                            @if ($transaction['type'] === 'expense') bg-red-50 @elseif($transaction['type'] === 'credit') bg-gray-50
                                             @else bg-emerald-50 @endif">
                                    <svg class="w-5 h-5
                                                @if ($transaction['type'] === 'expense') text-red-500 @elseif($transaction['type'] === 'credit') text-gray-500 @else text-emerald-500 @endif"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if ($transaction['type'] === 'expense')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                                        @endif
                                    </svg>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-slate-900">{{ $transaction['name'] }}
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        {{ \Carbon\Carbon::parse($transaction['dateadded'])->format('d M') }}
                                    </p>
                                </div>

                                <p
                                    class="text-sm font-semibold
                                            @if ($transaction['type'] === 'expense') text-red-600 @elseif($transaction['type'] === 'credit') text-gray-600 @else text-emerald-600 @endif">
                                    @if ($transaction['type'] === 'expense')
                                        -
                                    @endif
                                    {{ $currency_model->symbol }}{{ number_format($transaction['amount'], 2) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>


                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">{{ __('dashboard.quick_stats') }}</h2>

                    <div class="space-y-5">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-slate-600">{{ __('dashboard.pending_invoices') }}</span>
                            <span class="text-xl font-bold text-slate-900">{{ $pendingInvoice }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-slate-600">{{ __('dashboard.overdue_invoices') }}</span>
                            <span class="text-xl font-bold text-red-600">{{ $overdueInvoice }}</span>
                        </div>

                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <span class="text-slate-600">{{ __('dashboard.this_month_expenses') }}</span>
                            <span class="text-xl font-bold text-slate-900">{{ $monthExpenses }}</span>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
