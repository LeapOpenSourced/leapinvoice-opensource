<div class="flex min-h-screen">
    <main class="flex-1 p-4 sm:p-8">

        @if (auth()->user()->country === 100 && !$this->navSet)
            <div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4 flex gap-3 items-start">
                <svg class="w-6 h-6 text-amber-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                </svg>

                <div>
                    <p class="font-semibold text-amber-800">
                        {{ __('invoice.nav_banner_title') }}
                    </p>
                    <p class="text-sm text-amber-700">
                        {{ __('invoice.nav_banner_desc_1') }} <strong>Hungary</strong>.
                        {{ __('invoice.nav_banner_desc_2') }}
                    </p>

                    <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                        class="inline-block mt-2 text-sm font-medium text-amber-800 underline hover:text-amber-900">
                        {{ __('invoice.nav_banner_settings') }}

                    </a>
                </div>
            </div>
        @endif
        <div class="max-w-7xl mx-auto">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between
                    mb-6 sm:mb-8 gap-4">

                <!-- Title Section -->
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
                        {{ __('invoice.title') }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ __('invoice.subtitle') }}
                    </p>
                </div>


                <!-- Buttons Wrapper -->
                <div class="flex items-center gap-2">

                    {{-- Send Payment Reminders --}}
                    @if ($withDues)
                        <form method="POST" action="{{ route('invoices.reminders') }}">
                            @csrf

                            <button type="submit" class="group flex items-center overflow-hidden
                                                   h-10 w-10 hover:w-48
                                                   rounded-xl
                                                   bg-red-500/10 text-red-600 hover:bg-red-500 hover:text-white
                                                   transition-all duration-300 ease-out">

                                <!-- Icon -->
                                <div class="flex items-center justify-center w-10 h-10 shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        class="size-6">
                                        <path d="M4.5 3.75a3 3 0 0 0-3 3v.75h21v-.75a3 3 0 0 0-3-3h-15Z" />
                                        <path fill-rule="evenodd"
                                            d="M22.5 9.75h-21v7.5a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3v-7.5Zm-18 3.75a.75.75 0 0 1 .75-.75h6a.75.75 0 0 1 0 1.5h-6a.75.75 0 0 1-.75-.75Zm.75 2.25a.75.75 0 0 0 0 1.5h3a.75.75 0 0 0 0-1.5h-3Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>

                                <!-- Text -->
                                <span class="whitespace-nowrap opacity-0 group-hover:opacity-100
                                                         translate-x-[-10px] group-hover:translate-x-0
                                                         transition-all duration-200 text-sm font-medium pr-4">
                                    {{ __('invoice.payment_reminders') }}
                                </span>
                            </button>
                        </form>
                    @endif


                    {{-- Export --}}
                    <a href="{{ route('invoices.export', ['locale' => app()->getLocale()]) }}" class="group flex items-center overflow-hidden
                      h-10 w-10 hover:w-40
                      rounded-xl
                      bg-emerald-500/10 text-emerald-600 hover:bg-emerald-500 hover:text-white
                      transition-all duration-300 ease-out">

                        <!-- Icon -->
                        <div class="flex items-center justify-center w-10 h-10 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="size-6">
                                <path fill-rule="evenodd"
                                    d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                                    clip-rule="evenodd" />
                            </svg>

                        </div>

                        <!-- Text -->
                        <span class="whitespace-nowrap opacity-0 group-hover:opacity-100
                             translate-x-[-10px] group-hover:translate-x-0
                             transition-all duration-200 text-sm font-medium pr-4">
                            {{ __('expense.export_all') }}
                        </span>
                    </a>


                    {{-- Create Invoice (Primary) --}}
                    <a href="{{ route('invoices.create', ['locale' => app()->getLocale()]) }}" class="group flex items-center overflow-hidden
                      h-10 w-10 hover:w-44
                      rounded-xl
                      bg-teal-600 text-white hover:bg-teal-700
                      transition-all duration-300 ease-out shadow-sm hover:shadow-md">

                        <!-- Icon -->
                        <div class="flex items-center justify-center w-10 h-10 shrink-0">
                            <svg class="w-5 h-5 transition-transform duration-300
                                group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>

                        <!-- Text -->
                        <span class="whitespace-nowrap opacity-0 group-hover:opacity-100
                             translate-x-[-10px] group-hover:translate-x-0
                             transition-all duration-200 text-sm font-semibold pr-4">
                            {{ __('invoice.new_invoice') }}
                        </span>
                    </a>

                    @include("livewire.partials.provider-access")

                </div>
            </div>

            {{-- No source switcher — e-conomic users always see e-conomic --}}

            {{-- E-conomic sub-tabs (drafts / booked) --}}
            @if ($source === 'economic')
                <div class="flex items-center gap-2 mb-5">
                    <button wire:click="$set('economicTab', 'drafts')"
                        class="px-4 py-2 rounded-xl border text-sm font-medium transition-all
                                                {{ $economicTab === 'drafts' ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
                        {{ __('invoice.drafts') }}
                    </button>
                    <button wire:click="$set('economicTab', 'booked')"
                        class="px-4 py-2 rounded-xl border text-sm font-medium transition-all
                                                {{ $economicTab === 'booked' ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' }}">
                        {{ __('invoice.booked') }}
                    </button>
                </div>
            @endif

            <!-- Currency Selector -->
            @if ($source === 'local')
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach ($currencies as $c)
                            @php
                                $isSelected = (int) $currency === (int) $c->id;
                                $isDefault = $c->id === $defaultCurrency?->id;
                            @endphp

                            <button type="button" wire:click="$set('currency', {{ (int) $c->id }})" class="flex items-center gap-2 rounded-xl border font-bold transition-all
                                                                                                                                                                                                                                                                        {{ $isDefault ? 'px-5 py-2 sm:px-6 sm:py-3 text-sm sm:text-base' : 'px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm' }}
                                                                                                                                                                                                                                                                        {{ $isSelected
                        ? 'bg-teal-600 text-white border-teal-600 shadow-lg scale-[1.03]'
                        : ($isDefault
                            ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100'
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100') }}">
                                <span>{{ $c->symbol }} {{ $c->name }}</span>

                                @if ($isDefault)
                                    <span
                                        class="text-xs sm:text-sm font-semibold px-2 py-0.5 rounded-full
                                                                                                                                                                                                                                                                                                                                                {{ $isSelected ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">
                                        {{ __('invoice.default') }}
                                    </span>
                                @endif
                            </button>
                    @endforeach
                </div>

            @endif {{-- end @if source === local --}}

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

            <!-- Profile link -->
            @if ($source === 'local')
                <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                    class="inline-flex items-center gap-1 text-sm text-teal-600 hover:text-teal-700 font-medium hover:underline mb-6">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    {{ __('invoice.set_default_currency') }}

                </a>

            @endif {{-- end profile link local-only --}}

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-slate-500 text-xs sm:text-sm mb-1"> {{ __('invoice.total_invoiced') }}
                    </p>
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $currency_model->symbol }}
                        {{ $totalInvoice }}
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-slate-500 text-xs sm:text-sm mb-1"> {{ __('invoice.paid') }}
                    </p>
                    <p class="text-2xl sm:text-3xl font-bold text-emerald-500">{{ $currency_model->symbol }}
                        {{ $totalPaidInvoice }}
                    </p>
                </div>

                @if ($vatEnabled)
                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-slate-500 text-xs sm:text-sm mb-1"> {{ __('invoice.vat_collected') }}
                    </p>
                    <p class="text-2xl sm:text-3xl font-bold text-amber-500">{{ $currency_model->symbol }}
                        {{ $totalVatCollected }}
                    </p>
                </div>
                @endif

                <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                    <p class="text-slate-500 text-xs sm:text-sm mb-1"> {{ __('invoice.total_invoices') }}
                    </p>
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $totalInvoiceCount }}</p>
                </div>
            </div>
            @if ($source === 'local')
                <div class="mb-6 w-full">
                    <div class="relative w-full">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400 pointer-events-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                            </svg>
                        </span>
                        <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search Invoices..." class="w-full pl-10 pr-10 py-2 sm:py-3
                                           border border-gray-300 rounded-xl
                                           focus:ring-2 focus:ring-teal-500 focus:border-teal-500
                                           text-sm sm:text-base transition" />
                        @if($search)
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
            @endif

            <!-- Invoices Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-x-auto"
                @if ($source === 'local')
                    x-data="{ selected: [], get isAllOnPageSelected() { const ids = Array.from(document.querySelectorAll('[data-bulk-invoice-id]')).map(el => el.dataset.bulkInvoiceId); return ids.length > 0 && ids.every(id => this.selected.includes(id)); }, toggleAll(ev) { const ids = Array.from(document.querySelectorAll('[data-bulk-invoice-id]')).map(el => el.dataset.bulkInvoiceId); if (ev.target.checked) { this.selected = Array.from(new Set([...this.selected, ...ids])); } else { this.selected = this.selected.filter(id => !ids.includes(id)); } } }"
                @endif
            >

                {{-- Alerts --}}
                @if (session('status'))
                    <div class="rounded-md bg-green-50 p-3 text-sm text-green-700 m-4">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error-email'))
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700 m-4">
                        {{ session('error-email') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700 m-4">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- E-conomic invoice table --}}
                @if ($source === 'economic')
                    @if ($economicError)
                        <div class="rounded-md bg-red-50 p-3 text-sm text-red-700 m-4">{{ $economicError }}</div>
                    @elseif (empty($economicInvoices))
                        <div class="p-8 text-center text-slate-400 text-sm"> {{ $economicTab }} {{ __('invoice.e-conomic') }}
                        </div>
                    @else
                        <table class="w-full hidden sm:table">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">#</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">{{ __('invoice.recipient') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 whitespace-nowrap">{{ __('invoice.date') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 whitespace-nowrap">{{ __('invoice.due_date') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">{{ __('invoice.payment_terms') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500">{{ __('invoice.status') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 whitespace-nowrap">{{ __('invoice.gross') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium text-slate-500">PDF</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($economicInvoices as $ei)
                                    @php
                                        $invNum          = $ei['draftInvoiceNumber'] ?? $ei['bookedInvoiceNumber'] ?? '-';
                                        $recipientName   = $ei['recipient']['name'] ?? '-';
                                        $date            = $ei['date'] ?? '-';
                                        $dueDate         = $ei['dueDate'] ?? '-';
                                        $currency        = $ei['currency'] ?? '-';
                                        $paymentTermsName = $ei['paymentTerms']['name'] ?? $ei['paymentTerms']['paymentTermsType'] ?? '-';
                                        $gross           = isset($ei['grossAmount']) ? number_format(abs($ei['grossAmount']), 2) : '-';
                                        $status          = $ei['_status'] ?? 'open';
                                        $isOverdue       = $status === 'open' && isset($ei['dueDate']) && $ei['dueDate'] < now()->toDateString();
                                        [$statusLabel, $statusClass] = match(true) {
                                            $status === 'credited'  => ['Credited', 'bg-purple-100 text-purple-700'],
                                            $status === 'paid'      => ['Paid',     'bg-green-100 text-green-700'],
                                            $isOverdue              => ['Overdue',  'bg-red-100 text-red-700'],
                                            default                 => ['Open',     'bg-blue-100 text-blue-700'],
                                        };
                                        $pdfUrl = $ei['pdf']['download'] ?? null;
                                        $bookedNum = $ei['bookedInvoiceNumber'] ?? null;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 font-medium text-sm text-slate-800">{{ $invNum }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $recipientName }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $date }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-600 whitespace-nowrap">{{ $dueDate }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-600">{{ $paymentTermsName }}</td>
                                        <td class="px-4 py-3 text-sm">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-bold whitespace-nowrap">{{ $currency }} {{ $gross }}</td>
                                        <td class="px-4 py-3 text-right">
                                            @if ($bookedNum)
                                                <a href="{{ route('invoices.economic.pdf', ['locale' => app()->getLocale(), 'number' => $bookedNum]) }}"
                                                   target="_blank" class="text-slate-400 hover:text-slate-700 transition">
                                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Mobile cards for e-conomic --}}
                        <div class="sm:hidden flex flex-col gap-3 p-2">
                            @foreach ($economicInvoices as $ei)
                                @php
                                    $invNum        = $ei['draftInvoiceNumber'] ?? $ei['bookedInvoiceNumber'] ?? '-';
                                    $recipientName = $ei['recipient']['name'] ?? '-';
                                    $date          = $ei['date'] ?? '-';
                                    $gross         = isset($ei['grossAmount']) ? number_format(abs($ei['grossAmount']), 2) : '-';
                                    $currency      = $ei['currency'] ?? '';
                                    $status        = $ei['_status'] ?? 'open';
                                    $isOverdue     = $status === 'open' && isset($ei['dueDate']) && $ei['dueDate'] < now()->toDateString();
                                    [$statusLabel, $statusClass] = match(true) {
                                        $status === 'credited' => ['Credited', 'bg-purple-100 text-purple-700'],
                                        $status === 'paid'     => ['Paid',     'bg-green-100 text-green-700'],
                                        $isOverdue             => ['Overdue',  'bg-red-100 text-red-700'],
                                        default                => ['Open',     'bg-blue-100 text-blue-700'],
                                    };
                                @endphp
                                <div class="bg-gray-50 rounded-lg p-3 shadow-sm text-sm">
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-slate-700">#{{ $invNum }}</span>
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-slate-700">{{ __('invoice.recipient') }}</span>
                                        <span>{{ $recipientName }}</span>
                                    </div>
                                    <div class="flex justify-between mb-1">
                                        <span class="font-medium text-slate-700">{{ __('invoice.date') }}</span>
                                        <span>{{ $date }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium text-slate-700">{{ __('invoice.gross') }}</span>
                                        <span class="font-bold">{{ $currency }} {{ $gross }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif

                {{-- Table for sm+ screens --}}
                @if ($source === 'local')
                    <table class="w-full hidden sm:table">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3 w-10">
                                    <input type="checkbox"
                                        :checked="isAllOnPageSelected"
                                        @change="toggleAll($event)"
                                        class="rounded border-gray-300 text-teal-600 focus:ring-teal-500" />
                                </th>
                                <th wire:click="sortBy('c.id')"
                                    class="px-4 py-3 text-left text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    <div class="flex items-center gap-1">
                                        {{ __('invoice.invoice_number') }}
                                    </div>
                                </th>

                                <th wire:click="sortBy('co.company')"
                                    class="px-4 py-3 text-left text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.client') }}
                                </th>

                                <th wire:click="sortBy('c.date')"
                                    class="px-4 py-3 text-left text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.issue_date') }}
                                </th>

                                <th wire:click="sortBy('c.duedate')"
                                    class="px-4 py-3 text-left text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.due_date') }}
                                </th>

                                <th wire:click="sortBy('status_label')"
                                    class="px-4 py-3 text-left text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.status') }}
                                </th>

                                <th wire:click="sortBy('c.total')"
                                    class="px-4 py-3 text-right text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.amount') }}
                                </th>

                                <th wire:click="sortBy('overall_amount')"
                                    class="px-4 py-3 text-right text-xs sm:text-sm font-medium text-slate-500 cursor-pointer">
                                    {{ __('invoice.credited') }}
                                </th>

                                <th class="px-4 py-3 text-right text-xs sm:text-sm font-medium text-slate-500">
                                    {{ __('invoice.actions') }}
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach ($invoices as $invoice)
                                <tr wire:key="invoice-{{ $invoice->id }}" class="group hover:bg-gray-50 transition relative">

                                    {{-- Bulk select --}}
                                    <td class="px-4 py-2 w-10">
                                        <input type="checkbox"
                                            data-bulk-invoice-id="{{ $invoice->id }}"
                                            value="{{ $invoice->id }}"
                                            x-model="selected"
                                            class="rounded border-gray-300 text-teal-600 focus:ring-teal-500" />
                                    </td>

                                    {{-- Invoice --}}
                                    <td class="px-4 py-2 font-medium">
                                        <a href="{{ route('invoices.view', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                                            class="text-blue-600 hover:text-blue-900 text-sm">
                                            {{ data_get($invoice, 'formatted_number') ?? data_get($invoice, 'prefix', '') . data_get($invoice, 'number', '') }}
                                        </a>



                                        {{-- NAV Status --}}
                                        @if ($this->requiredNav && $this->navSet)
                                            @if (in_array($invoice->id, $nav_invoices, true))
                                                <span class="ml-2 text-xs px-2 py-0.5 rounded bg-green-100 text-green-700">NAV</span>
                                            @else
                                                <span class="ml-2 text-xs px-2 py-0.5 rounded bg-red-100 text-red-700">NAV</span>
                                            @endif
                                        @endif
                                    </td>

                                    {{-- Client --}}
                                    <td class="px-4 py-2 text-sm">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $invoice->clientid]) }}"
                                                class="font-medium text-slate-700 hover:text-indigo-600">
                                                {{ $invoice->client_name ?? '-' }}
                                            </a>

                                            @if ($this->isEmailed($invoice->id))
                                                <span class="text-xs text-emerald-600 flex items-center gap-1">
                                                    ✔ {{ __('invoice.sent') }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Dates --}}
                                    <td class="px-4 py-2 text-slate-600 text-sm">{{ data_get($invoice, 'date', '-') }}

                                        {{-- Recurring Tag --}}
                                        @if ($invoice->recurring > 0)
                                            <span
                                                class="ml-2 inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full justify-center bg-violet-100 text-violet-700 font-medium ring-1 ring-violet-200">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                                {{ __("invoice.recurring") }}

                                                {{-- Clear button --}}
                                                <form method="POST"
                                                    action="{{ route('invoices.recur.clear', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                                                    onsubmit="return confirm({{__('invoice.remove_recurring')}})">
                                                    @csrf
                                                    <button type="submit"
                                                        class="ml-1 rounded-full hover:bg-violet-200 transition-colors p-0.5"
                                                        title="Clear recurring">
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                            stroke-width="2.5">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </span>
                                        @endif

                                    </td>
                                    <td class="px-4 py-2 text-slate-600 text-sm">{{ data_get($invoice, 'duedate', '-') }}</td>

                                    {{-- Status --}}
                                    <td class="px-4 py-2">
                                        @if($invoice->reference_no == null)
                                            @php
                                                $color = $invoice->is_due ? 'red' : ($invoice->status_color ?? 'gray');
                                            @endphp
                                            <span class="px-2 py-1 text-xs rounded-full bg-{{ $color }}-100 text-{{ $color }}-700">
                                                {{ $invoice->is_due ? 'overdue' : $invoice->status_label }}
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                                {{ __('invoice.credited') }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Amount --}}
                                    <td class="px-4 py-2 text-right text-sm font-medium">
                                        {{ data_get($invoice, 'total', '-') }} {{ $invoice->currency_code ?? '' }}
                                    </td>

                                    <td class="px-4 py-2 text-right text-sm font-medium">

                                        @if ((float) data_get($invoice, 'overall_amount', 0) > 0  && $invoice->reference_no != null)

                                            <span
                                                class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">

                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>

                                                {{ __('invoice.credited')}}

                                                <span class="font-bold">
                                                    {{ $invoice->overall_amount }}
                                                    {{ $invoice->currency_code ?? '' }}
                                                </span>
                                            </span>

                                        @else

                                            <span
                                                class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                                {{ __('invoice.normal') }}
                                            </span>

                                        @endif

                                    </td>
                                    @include('livewire.partials.invoice-table')
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif {{-- end @if ($source === 'local') for sm table --}}

                {{-- Mobile cards (local) --}}
                @if ($source === 'local' && $invoices)
                    <div class="sm:hidden flex flex-col gap-3 p-2">
                        @foreach ($invoices as $invoice)
                            <div wire:key="invoice-mobile-{{ $invoice->id }}" class="bg-gray-50 rounded-lg p-3 shadow-sm">
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.invoice') }} #:</span>
                                    <span
                                        class="text-slate-900">{{ data_get($invoice, 'formatted_number') ?? data_get($invoice, 'prefix', '') . data_get($invoice, 'number', '') }}</span>
                                </div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.client') }}:</span>
                                    <span class="text-blue-600 font-medium">{{ $invoice->client_name ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.issue_date') }}:</span>
                                    <span class="text-slate-800">{{ data_get($invoice, 'date', '-') }}</span>
                                </div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.due_date') }}:</span>
                                    <span class="text-slate-800">{{ data_get($invoice, 'duedate', '-') }}</span>
                                </div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.status') }}:</span>
                                    <span
                                        class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold bg-{{ $invoice->status_color ?? 'gray' }}-100 text-{{ $invoice->status_color ?? 'gray' }}-700">
                                        {{ $invoice->status_label }}
                                    </span>
                                </div>
                                <div class="flex justify-between mb-1">
                                    <span class="font-medium text-slate-700">{{ __('invoice.amount') }}:</span>
                                    <span class="font-medium">{{ data_get($invoice, 'total', '-') }}
                                        {{ $invoice->currency_code ?? 'kr' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif {{-- end mobile cards local --}}

                {{-- Pagination --}}
                <div class="p-4">
                    @if ($source === 'local' && $invoices)
                        {{ $invoices->links() }}
                    @elseif ($source === 'economic' && ($economicLastPage ?? 1) > 1)
                        <nav class="flex items-center justify-between gap-4">
                            <p class="text-sm text-slate-500">
                                {{ (($economicCurrentPage - 1) * 20) + 1 }}–{{ min($economicCurrentPage * 20, $economicTotal) }} of {{ $economicTotal }}
                            </p>
                            <div class="flex items-center gap-1">
                                <button wire:click="economicPrevPage"
                                    @if($economicCurrentPage <= 1) disabled @endif
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border text-slate-500 bg-white transition
                                           {{ $economicCurrentPage <= 1 ? 'border-slate-100 text-slate-300 cursor-not-allowed' : 'border-slate-200 hover:bg-slate-50' }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>

                                @for ($p = max(1, $economicCurrentPage - 2); $p <= min($economicLastPage, $economicCurrentPage + 2); $p++)
                                    <button wire:click="$set('economicPage', {{ $p }})"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-sm font-medium border transition
                                               {{ $p === $economicCurrentPage ? 'bg-slate-800 border-slate-800 text-white' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                        {{ $p }}
                                    </button>
                                @endfor

                                <button wire:click="economicNextPage"
                                    @if($economicCurrentPage >= $economicLastPage) disabled @endif
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border text-slate-500 bg-white transition
                                           {{ $economicCurrentPage >= $economicLastPage ? 'border-slate-100 text-slate-300 cursor-not-allowed' : 'border-slate-200 hover:bg-slate-50' }}">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </div>
                        </nav>
                    @endif
                </div>

                {{-- Bulk action bar (local source only) --}}
                @if ($source === 'local')
                    <div x-show="selected.length > 0" x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-4"
                        class="fixed bottom-6 left-1/2 -translate-x-1/2 z-40
                               flex items-center gap-3 bg-white border border-slate-200
                               rounded-2xl shadow-2xl px-4 py-3">
                        <span class="text-sm font-semibold text-slate-700">
                            <span x-text="selected.length"></span> {{ __('invoice.bulk_selected_suffix') }}
                        </span>

                        <button type="button" @click="selected = []"
                            class="text-xs text-slate-500 hover:text-slate-700 underline">
                            {{ __('invoice.bulk_clear') }}
                        </button>

                        <span class="h-6 w-px bg-slate-200"></span>

                        {{-- Send selected --}}
                        <form method="POST"
                            action="{{ route('invoices.bulk-email', ['locale' => app()->getLocale()]) }}"
                            @submit="if (!confirm('{{ __('invoice.bulk_email_confirm') }}')) $event.preventDefault()">
                            @csrf
                            <template x-for="id in selected" :key="id">
                                <input type="hidden" name="invoice_ids[]" :value="id" />
                            </template>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-teal-600 text-white
                                       px-4 py-2 text-sm font-semibold hover:bg-teal-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ __('invoice.bulk_email') }}
                            </button>
                        </form>

                        {{-- Credit selected --}}
                        <form method="POST"
                            action="{{ route('invoices.bulk-credit', ['locale' => app()->getLocale()]) }}"
                            @submit="if (!confirm('{{ __('invoice.bulk_credit_confirm') }}')) $event.preventDefault()">
                            @csrf
                            <template x-for="id in selected" :key="id">
                                <input type="hidden" name="invoice_ids[]" :value="id" />
                            </template>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-red-600 text-white
                                       px-4 py-2 text-sm font-semibold hover:bg-red-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 14l-4-4m0 0l4-4m-4 4h11a4 4 0 010 8h-1" />
                                </svg>
                                {{ __('invoice.bulk_credit') }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </main>

</div>
