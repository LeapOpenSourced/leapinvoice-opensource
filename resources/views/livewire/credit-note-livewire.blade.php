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
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6 sm:mb-8">

                <!-- Title Section -->
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
                        {{ __('credits.title') }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ __('credits.subtitle') }}
                    </p>
                </div>



            </div>

            <!-- Currency Selector -->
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
                                    <span class="text-xs sm:text-sm font-semibold px-2 py-0.5 rounded-full
                                            {{ $isSelected ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">
                                        {{ __('invoice.default') }}
                                    </span>
                                @endif
                            </button>
                @endforeach
            </div>

            <!-- Profile link -->
            <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-1 text-sm text-teal-600 hover:text-teal-700 font-medium hover:underline mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                {{ __('invoice.set_default_currency') }}

            </a>



            <!-- Invoices Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                {{-- Alerts --}}
                @if (session('status'))
                    <div class="rounded-md bg-green-50 p-3 text-sm text-green-700 m-4">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="rounded-md bg-red-50 p-3 text-sm text-red-700 m-4">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Table for sm+ screens --}}
                <table class="hidden w-full min-w-[800px] table-fixed text-sm sm:table">
                    <colgroup>
                        <col class="w-[22%]">
                        <col class="w-[26%]">
                        <col class="w-[13%]">
                        <col class="w-[15%]">
                        <col class="w-[12%]">
                        <col class="w-[12%]">
                    </colgroup>
                    <thead class="border-b border-slate-200 bg-slate-50/80">
        <tr>
            <th wire:click="sortBy('c.id')"
                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                <div class="flex items-center gap-1">
                    {{ __('invoice.invoice_number') }}

                    @if ($sortField === 'c.id')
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

            <th wire:click="sortBy('co.company')"
                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                <div class="flex items-center gap-1">
                    {{ __('invoice.client') }}

                    @if ($sortField === 'co.company')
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
                    {{ __('invoice.issue_date') }}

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

            <th wire:click="sortBy('status_label')"
                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer">
                <div class="flex items-center gap-1">
                    {{ __('invoice.status') }}

                    @if ($sortField === 'status_label')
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

            <th wire:click="sortBy('c.total')"
                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer whitespace-nowrap">
                <div class="flex items-center justify-end gap-1">
                    {{ __('invoice.amount') }}

                    @if ($sortField === 'c.total')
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

            <th wire:click="sortBy('remaining_balance')"
                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500 cursor-pointer whitespace-nowrap">
                <div class="flex items-center justify-end gap-1">
                    {{ __('credits.used_credits') }}

                    @if ($sortField === 'remaining_balance')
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
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($credits as $credit)
                            <tr wire:key="credit-{{ $credit->id }}" class="hover:bg-teal-50/40 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-800">
                                    <a href="{{ route('credits.show', ['locale' => app()->getLocale(), 'credit' => $credit->id]) }}"
                                        class="block truncate text-sm font-medium text-blue-600 hover:text-blue-900"
                                        title="{{ data_get($credit, 'formatted_number') ?? data_get($credit, 'prefix', '') . data_get($credit, 'number', '') }}">
                                        {{ data_get($credit, 'formatted_number') ?? data_get($credit, 'prefix', '') . data_get($credit, 'number', '') }}
                                    </a>
                                    @if ($this->requiredNav && $this->navSet)

                                        <div class="inline">

                                            {{-- Synced --}}
                                         @if (in_array($credit->id, $nav_credit_notes, true))

                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-800">
                                                NAV
                                            </span>
                                                        <a href="{{ route('credits.nav.show', ['locale' => app()->getLocale(), 'credit' => $credit->id]) }}"
                                                            class="ml-1 text-blue-600 hover:text-blue-800 text-xs font-semibold underline">
                                                            {{ __('credits.nav_details') }}
                                                        </a>
                                        @else

                                            {{-- Not synced --}}
                                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-800">
                                                NAV
                                            </span>

                                                        <a href="{{ route('credits.nav.show', ['locale' => app()->getLocale(), 'credit' => $credit->id]) }}"
                                                            class="ml-1 text-red-600 hover:text-red-800 text-xs font-semibold underline">
                                                            {{ __('credits.nav_details') }}
                                                        </a>

                                            <button wire:click="syncToNav({{ $credit->id }})" wire:loading.attr="disabled"
                                                class="ml-2 text-xs text-blue-600 hover:text-blue-800 underline">

                                                <span wire:loading.remove wire:target="syncToNav({{ $credit->id }})">
                                                    {{ __('credits.sync') }}
                                                </span>

                                                <span wire:loading wire:target="syncToNav({{ $credit->id }})">
                                                    {{ __('credits.syncing') }}
                                                </span>

                                            </button>

                                        @endif
                                    @endif

                                </td>

                                {{-- Client --}}
                                <td class="px-4 py-3 min-w-0">
                                    <div class="flex min-w-0 items-center gap-2 text-sm">
                                        <a href="{{ route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $credit->clientid]) }}"
                                            class="block min-w-0 truncate font-medium text-slate-700 hover:text-teal-700 transition"
                                            title="{{ $credit->client_name ?? '-' }}">
                                            {{ $credit->client_name ?? '-' }}
                                        </a>
                                    </div>
                                </td>

                                {{-- Dates --}}
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ data_get($credit, 'date', '-') }}</td>

                                {{-- Status --}}
                                <td class="px-4 py-3">
                                    @php $color = $credit->status_color ?? 'gray'; @endphp
                                    <span
                                        class="inline-flex max-w-full truncate rounded-full px-2 py-1 text-xs font-semibold bg-{{ $color }}-100 text-{{ $color }}-700"
                                        title="{{ $credit->status_label }}">
                                        {{ $credit->status_label }}
                                    </span>
                                </td>

                                {{-- Amount --}}
                                <td class="px-4 py-3 text-right font-semibold tabular-nums whitespace-nowrap text-slate-800">{{ number_format((float) data_get($credit, 'total', 0), 2) }}
                                    {{ $credit->currency_code ?? 'kr' }}
                                </td>
                                <td class="px-4 py-3 text-right font-medium tabular-nums whitespace-nowrap text-slate-700">
                                    {{ number_format((float) ($credit->remaining_balance ?? 0), 2) }}
                                    {{ $credit->currency_code ?? 'kr' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Mobile cards --}}
                <div class="sm:hidden flex flex-col gap-3 p-2">
                    @foreach ($credits as $credit)
                        <div wire:key="credit-mobile-{{ $credit->id }}" class="bg-slate-50 rounded-lg p-4 shadow-sm ring-1 ring-slate-200">
                            <div class="flex min-w-0 justify-between gap-4 mb-2">
                                <span class="font-medium text-slate-700">Credit Note #:</span>
                                <a href="{{ route('credits.show', ['locale' => app()->getLocale(), 'credit' => $credit->id]) }}"
                                    class="min-w-0 truncate text-right font-medium text-blue-600" title="{{ data_get($credit, 'formatted_number') ?? data_get($credit, 'prefix', '') . data_get($credit, 'number', '') }}">{{ data_get($credit, 'formatted_number') ?? data_get($credit, 'prefix', '') . data_get($credit, 'number', '') }}</a>
                            </div>
                            <div class="flex min-w-0 justify-between gap-4 mb-2">
                                <span class="font-medium text-slate-700">Client:</span>
                                <a href="{{ route('customers.edit', ['locale' => app()->getLocale(), 'customer' => $credit->clientid]) }}" class="min-w-0 truncate text-right font-medium text-blue-600" title="{{ $credit->client_name ?? '-' }}">{{ $credit->client_name ?? '-' }}</a>
                            </div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700">Issue Date:</span>
                                <span class="text-slate-800">{{ data_get($credit, 'date', '-') }}</span>
                            </div>

                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700">Status:</span>
                                <span
                                    class="inline-flex max-w-[60%] truncate rounded-full px-2 py-1 text-xs font-semibold bg-{{ $credit->status_color ?? 'gray' }}-100 text-{{ $credit->status_color ?? 'gray' }}-700">
                                    {{ $credit->status_label }}
                                </span>
                            </div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium text-slate-700">Amount:</span>
                                <span class="font-semibold tabular-nums whitespace-nowrap">{{ number_format((float) data_get($credit, 'total', 0), 2) }}
                                    {{ $credit->currency_code ?? 'kr' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="p-4">
                    {{ $credits->links() }}
                </div>
            </div>
        </div>
    </main>

</div>
