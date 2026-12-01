<div class="flex min-h-screen">
    <main class="flex-1 p-4 sm:p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-6 sm:mb-8">

                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
                        {{ __('expense.title') }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ __('expense.subtitle') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">

                    <!-- Export Button -->
                    <a href="{{ route('expenses.export', ['locale' => app()->getLocale()]) }}"
                        class="group inline-flex items-center gap-2
                          px-4 sm:px-5 py-2.5
                          rounded-xl
                          bg-emerald-500/10 text-emerald-600
                          hover:bg-emerald-500 hover:text-white
                          font-medium text-sm sm:text-base
                          transition-all duration-300
                          shadow-sm hover:shadow-md
                          hover:scale-[1.03]">

                        <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:rotate-180 duration-500"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16" />
                        </svg>

                        {{ __('expense.export_all') }}
                    </a>

                    <!-- Pending Expenses -->
                    @if ($pendingInvoiceRequestsCount > 0)
                        <a href="{{ route('expenses.pending', ['locale' => app()->getLocale()]) }}"
                            class="group inline-flex items-center gap-2
                                  px-4 sm:px-5 py-2.5
                                  rounded-xl
                                  border border-orange-400
                                  bg-orange-50 text-orange-600
                                  hover:bg-orange-500 hover:text-white
                                  font-medium text-sm sm:text-base
                                  transition-all duration-300
                                  shadow-sm hover:shadow-md
                                  hover:scale-[1.03]">

                            <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:-translate-y-0.5 duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>

                            <span>{{ __('expense.pending') }}</span>

                            <span
                                class="px-2 py-0.5 text-xs font-semibold
                                         rounded-full
                                         bg-orange-200/70 text-orange-700
                                         group-hover:bg-white/20 group-hover:text-white">
                                {{ $this->pendingInvoiceRequestsCount }}
                            </span>

                        </a>
                    @endif

                    <!-- Create Expense -->
                    <a href="{{ route('expenses.create', ['locale' => app()->getLocale()]) }}"
                        class="group inline-flex items-center gap-2
                          px-4 sm:px-6 py-2.5 sm:py-3
                          rounded-xl
                          bg-teal-500 text-white
                          hover:bg-teal-600
                          font-medium text-sm sm:text-base
                          transition-all duration-300
                          shadow-md hover:shadow-lg
                          hover:scale-[1.03]">

                        <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform group-hover:translate-x-0.5 duration-300"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>

                        {{ __('expense.new_expense') }}
                    </a>

                </div>
            </div>

            <div class="mb-6 w-full">
                <div class="relative w-full">

                    <!-- Search Icon -->
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                        </svg>
                    </span>

                    <!-- Input -->
                    <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search expenses..."
                        class="w-full pl-10 pr-10 py-2 sm:py-3
                   border border-gray-300 rounded-xl
                   focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                   text-sm sm:text-base transition" />

                    <!-- Clear Button -->
                    @if ($search)
                        <button wire:click="$set('search', '')" type="button"
                            class="absolute inset-y-0 right-0 flex items-center pr-3
                           text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif

                </div>
            </div>
            @if (!$hasEconomic)
            <!-- Currency Selector -->
            <div class="flex flex-wrap gap-2 sm:gap-3 mb-3">
                @foreach ($currencies as $c)
                    @php
                        $isSelected = (int) $currency === (int) $c->id;
                        $isDefault = $c->id === $defaultCurrency?->id;
                    @endphp

                    <button wire:key="currency-{{ $c->id }}" wire:click="$set('currency', {{ $c->id }})"
                        class="flex items-center gap-2 rounded-xl border font-bold transition-all
                               {{ $isDefault ? 'px-4 py-2 text-sm sm:px-6 sm:py-3 sm:text-base' : 'px-3 py-2 text-xs sm:px-4 sm:py-2 sm:text-sm' }}
                               {{ $isSelected ? 'bg-teal-600 text-white border-teal-600 shadow-lg scale-[1.02]' : ($isDefault ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100') }}">
                        <span class="whitespace-nowrap">{{ $c->symbol }} {{ $c->name }}</span>
                        @if ($isDefault)
                            <span class="text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full {{ $isSelected ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">
                                {{ __('expense.default_label') }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <!-- Profile Link -->
            <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1 text-xs sm:text-sm text-teal-600 hover:text-teal-700 font-medium hover:underline mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                {{ __('expense.set_default_currency') }}
            </a>
            @endif

            <!-- Year + Month filter -->
            <div class="flex flex-wrap items-center gap-2 mb-4">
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

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-xs sm:text-sm text-slate-500 mb-2">{{ __('expense.total_expense') }}</p>
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900">
                        {{ $hasEconomic ? 'kr. ' : (($currency_model?->symbol ?? 'kr.') ?? 'kr. ') }} {{ $totalExpense }}
                    </p>
                </div>

                @if ($vatEnabled)
                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-xs sm:text-sm text-slate-500 mb-2">{{ __('expense.vat_reclaimable') }}</p>
                    <p class="text-2xl sm:text-3xl font-bold text-emerald-500">
                        {{ ($currency_model?->symbol ?? 'kr.') }} {{ $vatReclamable }}
                    </p>
                </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-xs sm:text-sm text-slate-500 mb-2">{{ __('expense.number_of_expenses') }}</p>
                    <p class="text-2xl sm:text-3xl font-bold text-amber-500">
                        {{ $totalExpenseCount }}
                    </p>
                </div>
            </div>

            <!-- Expenses Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
                @if (session('status'))
                    <div class="rounded-md bg-green-50 p-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($hasEconomic)
                {{-- E-conomic journal voucher table --}}
                <table class="hidden w-full min-w-[600px] table-fixed text-sm sm:table">
                    <colgroup>
                        <col class="w-[16%]">
                        <col class="w-[49%]">
                        <col class="w-[17%]">
                        <col class="w-[18%]">
                    </colgroup>
                    <thead class="border-b border-slate-200 bg-slate-50/80">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Journal</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 whitespace-nowrap">Amount (DKK)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($economicExpenses as $entry)
                            <tr class="border-b border-slate-100 last:border-0 hover:bg-teal-50/40 transition-colors">
                                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $entry['date'] ?? '-' }}</td>
                                <td class="px-4 py-3 font-medium text-slate-800"><span class="block truncate" title="{{ $entry['text'] ?? '-' }}">{{ $entry['text'] ?? '-' }}</span></td>
                                <td class="px-4 py-3 text-xs text-slate-500"><span class="block truncate" title="{{ $entry['_journal'] ?? '-' }}">{{ $entry['_journal'] ?? '-' }}</span></td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums whitespace-nowrap text-slate-800">
                                    kr. {{ number_format((float) ($entry['amount'] ?? 0), 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-400">No expenses found in e-conomic journals.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- E-conomic pagination --}}
                @if (($economicLastPage ?? 1) > 1)
                    <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3 sm:px-5">
                        <nav class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="order-2 text-center text-xs font-medium text-slate-500 sm:order-1 sm:text-left sm:text-sm">
                                {{ (($economicCurrentPage - 1) * 20) + 1 }}–{{ min($economicCurrentPage * 20, $economicTotal) }} of {{ $economicTotal }}
                            </p>
                            <div class="order-1 flex items-center justify-center gap-1.5 sm:order-2">
                                <button wire:click="economicPrevPage" @if($economicCurrentPage <= 1) disabled @endif
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border bg-white transition {{ $economicCurrentPage <= 1 ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700' }}"
                                    aria-label="{{ __('pagination.previous') }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </button>
                                @for ($p = max(1, $economicCurrentPage - 2); $p <= min($economicLastPage, $economicCurrentPage + 2); $p++)
                                    <button wire:click="$set('economicPage', {{ $p }})"
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-2 text-sm font-medium transition {{ $p === $economicCurrentPage ? 'bg-teal-600 border-teal-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700' }}"
                                        @if($p === $economicCurrentPage) aria-current="page" @endif>
                                        {{ $p }}
                                    </button>
                                @endfor
                                <button wire:click="economicNextPage" @if($economicCurrentPage >= $economicLastPage) disabled @endif
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border bg-white transition {{ $economicCurrentPage >= $economicLastPage ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700' }}"
                                    aria-label="{{ __('pagination.next') }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                </button>
                            </div>
                        </nav>
                    </div>
                @endif
                @else
                <table class="hidden w-full min-w-[760px] table-fixed text-sm sm:table">
                    <colgroup>
                        <col class="w-[25%]">
                        <col class="w-[21%]">
                        <col class="w-[15%]">
                        <col class="w-[12%]">
                        <col class="w-[12%]">
                        <col class="w-[12%]">
                        <col class="w-[8%]">
                    </colgroup>
                    <thead class="border-b border-slate-200 bg-slate-50/80">
                        <tr>
                            <th wire:click="sortBy('c.note')"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                                <div class="flex items-center gap-1">
                                    {{ __('expense.description') }}

                                    @if ($sortField === 'c.note')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>

                            <th wire:click="sortBy('c.expense_name')"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                                <div class="flex items-center gap-1">
                                    {{ __('expense.vendor') }}

                                    @if ($sortField === 'c.expense_name')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>

                            <th wire:click="sortBy('co.name')"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                                <div class="flex items-center gap-1">
                                    {{ __('expense.category') }}

                                    @if ($sortField === 'co.name')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>

                            <th wire:click="sortBy('c.date')"
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer whitespace-nowrap">
                                <div class="flex items-center gap-1">
                                    {{ __('expense.date') }}

                                    @if ($sortField === 'c.date')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>

                            <th wire:click="sortBy('c.amount')"
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    {{ __('expense.amount') }}

                                    @if ($sortField === 'c.amount')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>

                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1">
                                    {{ __('expense.vat') }}

                                    @if ($sortField === 'vat')
                                        @if ($sortDirection === 'asc')
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 5l5 6H5l5-6z" />
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 15l-5-6h10l-5 6z" />
                                            </svg>
                                        @endif
                                    @endif
                                </div>
                            </th>
                            
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($expenses as $expense)
                            <tr wire:key="expense-{{ $expense->id }}" class="border-b border-slate-100 last:border-0 hover:bg-teal-50/40 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-800">
                                    <span class="block truncate" title="{{ $expense->note ?? '-' }}">{{ $expense->note ?? '-' }}</span>

                                    @if ($expense->addedfrom === 4)
                                        <a href="{{ route('bank_statements.show', $expense->project_id) }}"
                                            target="_blank"
                                            class="mt-1 inline-flex max-w-full items-center gap-1 px-2 py-0.5
                                                      text-xs font-medium
                                                      text-green-700 bg-green-50
                                                      hover:bg-green-100 hover:text-green-800
                                                      rounded-md transition"
                                            title="{{ __('bank.linked_bank_statement') }}">

                                            <span class="truncate">{{ __('bank.linked_bank_statement') }}</span>

                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>

                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 py-3 min-w-0">

                                    <div class="flex min-w-0 items-center gap-2">

                                        <a href="{{ route('expenses.edit', ['locale' => app()->getLocale(), 'expense' => $expense->id]) }}"
                                            class="min-w-0 truncate font-medium hover:text-blue-900
                   {{ $expense->clientid != 0 ? 'text-green-700' : 'text-blue-600' }}">
                                            {{ $expense->expense_name ?? '-' }}
                                        </a>

                                        @if ($expense->clientid != 0)
                                            <span
                                                class="shrink-0 text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">
                                                matched
                                            </span>
                                        @else
                                           
                                        @endif

                                    </div>

                                </td>
                                <td class="px-4 py-3 text-slate-600"><span class="block truncate" title="{{ $expense->category_name ?? '-' }}">{{ $expense->category_name ?? '-' }}</span></td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $expense->date ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold tabular-nums whitespace-nowrap text-slate-800">{{ ($currency_model?->symbol ?? 'kr.') }}
                                    {{ $expense->amount}}
                                </td>
                                <td class="px-4 py-3 text-right font-medium tabular-nums whitespace-nowrap text-slate-700">
                                    {{ ($currency_model?->symbol ?? 'kr.') }} {{ number_format((float) ($expense->vat_deductible_amount ?? 0), 2) }}
                                </td>
                                <td class="px-3 py-3 text-right font-medium whitespace-nowrap">
                                    @if ($expense->addedfrom === 2)
                                        <button onclick="openAttachments({{ $expense->id }})"
                                            class="flex items-center justify-center p-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                                            title="Attachments">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 10.828a4 4 0 00-5.656-5.656L4.343 13.172a6 6 0 108.486 8.486l6.586-6.586" />
                                            </svg>
                                        </button>
                                    @endif

                                    @if ($expense->addedfrom === 3)
                                        <div class="flex items-center gap-2">

                                            {{-- Attachment --}}
                                            <button onclick="openAttachments({{ $expense->id }})"
                                                class="inline-flex items-center justify-center h-8 w-8
                                                   bg-blue-600 hover:bg-blue-700
                                                   text-white rounded-md transition"
                                                title="Attachments">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 10.828a4 4 0 00-5.656-5.656L4.343 13.172a6 6 0 108.486 8.486l6.586-6.586" />
                                                </svg>
                                            </button>

                                            {{-- PDF Icon --}}
                                            <a href="{{ route('invoices.customer.pdfview', ['locale' => app()->getLocale(), 'expense' => $expense->id]) }}"
                                                target="_blank"
                                                class="inline-flex items-center justify-center h-8 w-8
                                                   bg-red-600 hover:bg-red-700
                                                   text-white rounded-md transition"
                                                title="View Invoice PDF">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 13h2.5a1.5 1.5 0 010 3H9v2H8v-5zm1 1v1h1.5a.5.5 0 000-1H9zm5 4h-1v-5h1.5a1.5 1.5 0 010 3H14v2zm0-4v1h.5a.5.5 0 000-1H14z" />
                                                </svg>
                                            </a>

                                        </div>
                                    @endif

                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Mobile cards for xs screens --}}
                <div class="sm:hidden flex flex-col gap-3 p-2">
                    @foreach ($expenses as $expense)
                        <div wire:key="expense-mobile-{{ $expense->id }}"
                            class="bg-slate-50 rounded-lg p-4 shadow-sm ring-1 ring-slate-200">
                            <div class="flex min-w-0 justify-between gap-4 mb-2">
                                <span class="shrink-0 font-medium text-slate-700">{{ __('expense.description') }}:</span>
                                <span class="min-w-0 truncate text-right text-slate-900" title="{{ $expense->note ?? '-' }}">{{ $expense->note ?? '-' }}</span>
                            </div>
                            <div class="flex min-w-0 justify-between gap-4 mb-2">
                                <span class="shrink-0 font-medium text-slate-700">{{ __('expense.vendor') }}:</span>
                                <a href="{{ route('expenses.edit', ['locale' => app()->getLocale(), 'expense' => $expense->id]) }}"
                                    class="min-w-0 truncate text-right text-blue-600 font-medium hover:underline" title="{{ $expense->expense_name ?? '-' }}">{{ $expense->expense_name ?? '-' }}</a>
                            </div>
                            <div class="flex min-w-0 justify-between gap-4 mb-2">
                                <span class="shrink-0 font-medium text-slate-700">{{ __('expense.category') }}:</span>
                                <span class="min-w-0 truncate text-right text-slate-800" title="{{ $expense->category_name ?? '-' }}">{{ $expense->category_name ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700">{{ __('expense.date') }}:</span>
                                <span class="text-slate-800">{{ $expense->date ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700">{{ __('expense.amount') }}:</span>
                                <span class="font-semibold tabular-nums whitespace-nowrap">{{ ($currency_model?->symbol ?? 'kr.') }} {{ number_format((float) $expense->amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-slate-700">{{ __('expense.vat') }}:</span>
                                <span class="tabular-nums whitespace-nowrap">{{ ($currency_model?->symbol ?? 'kr.') }}
                                    {{ number_format((float) ($expense->vat_deductible_amount ?? 0), 2) }}</span>
                            </div>
                            <div class="flex justify-between">

                                <button onclick="openAttachments({{ $expense->id }})"
                                    class="flex items-center justify-center p-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
                                    title="Attachments">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 10.828a4 4 0 00-5.656-5.656L4.343 13.172a6 6 0 108.486 8.486l6.586-6.586" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="p-4">
                    {{ $expenses->links() }}
                </div>
                @endif {{-- end @if $hasEconomic --}}
            </div>

        </div>
        <div id="attachments-slider"
            class="fixed top-0 right-0 h-full w-96 bg-white shadow-lg z-50 transform translate-x-full transition-transform duration-300 overflow-y-auto">

            <div class="flex justify-between items-center p-4 border-b relative">
                <h3 class="font-bold text-lg">{{ __('expense.attachments') }}</h3>

                <!-- Clear close button -->
                <button onclick="closeSlider()"
                    class="absolute top-2 right-2 w-8 h-8 flex items-center justify-center rounded-full bg-gray-200 text-gray-700 hover:bg-gray-300 hover:text-gray-900 transition focus:outline-none focus:ring-2 focus:ring-teal-500"
                    aria-label="Close">
                    &times;
                </button>
            </div>

            <div id="attachments-slider-body" class="p-4 grid grid-cols-2 gap-4"></div>
        </div>

    </main>

</div>
