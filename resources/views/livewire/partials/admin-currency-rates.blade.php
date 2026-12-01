<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">

    {{-- Currency Rates --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 relative">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-900">
                Currency Rates
            </h2>
            <div wire:loading.flex wire:target="selectedCurrency, nextPage, previousPage"
                class="absolute inset-0 bg-white/60 backdrop-blur-sm items-center justify-center rounded-2xl z-10">

                <div class="flex flex-col items-center gap-2">
                    <svg class="animate-spin h-6 w-6 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>

                    <p class="text-sm text-slate-500">
                        Updating rates...
                    </p>
                </div>
            </div>

            <div class="relative">


                <div class="relative">

                    <select wire:model.live="selectedCurrency"
                        class="appearance-none w-full sm:w-44 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm hover:border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-100 transition">
                        @foreach ($currencies as $currency)
                            <option value="{{ $currency }}">
                                {{ $currency }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Dropdown icon --}}
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                </div>

            </div>
        </div>
        <div class="space-y-4">
            @foreach ($rates as $rate)
                <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition">

                    {{-- Left side --}}
                    <div class="flex items-center gap-3">

                        <div
                            class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center font-bold text-slate-700">
                            {{ $rate['currency_code'] }}
                        </div>

                        <div>
                            <p class="font-medium text-slate-900">
                                {{ $rate['currency_code'] }}
                            </p>

                            <p class="text-xs text-slate-400">
                                Updated {{ \Carbon\Carbon::parse($rate['updated_at'])->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    {{-- Right side --}}
                    <div class="text-right">
                        <p class="font-bold text-slate-900 tabular-nums">
                            {{ number_format((float) $rate['rate'], 4) }}
                        </p>

                        <p class="text-xs text-slate-400">
                            per 1 base unit
                        </p>
                    </div>
                </div>
            @endforeach

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">

                {{-- Info --}}
                <p class="text-xs text-slate-500">
                    Showing {{ $rates->firstItem() }} - {{ $rates->lastItem() }} of {{ $rates->total() }} rates
                </p>

                {{-- Controls --}}
                <div class="flex items-center gap-1">

                    {{-- Previous --}}
                    @if ($rates->onFirstPage())
                        <span
                            class="px-3 py-1.5 text-xs rounded-lg text-gray-300 bg-gray-50 border border-gray-100 cursor-not-allowed">
                            Prev
                        </span>
                    @else
                        <button wire:click="previousPage"
                            class="px-3 py-1.5 text-xs rounded-lg bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                            Prev
                        </button>
                    @endif

                    {{-- Page indicator --}}
                    <span
                        class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-gray-50 border border-gray-100 rounded-lg">
                        Page {{ $rates->currentPage() }} / {{ $rates->lastPage() }}
                    </span>

                    {{-- Next --}}
                    @if ($rates->hasMorePages())
                        <button wire:click="nextPage"
                            class="px-3 py-1.5 text-xs rounded-lg bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                            Next
                        </button>
                    @else
                        <span
                            class="px-3 py-1.5 text-xs rounded-lg text-gray-300 bg-gray-50 border border-gray-100 cursor-not-allowed">
                            Next
                        </span>
                    @endif

                </div>
            </div>
        </div>
    </div>
