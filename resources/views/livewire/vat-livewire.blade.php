<div class="flex min-h-screen">
    <main class="flex-1 p-4 sm:p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-6">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
                        {{ __('vat.title') }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-500">
                        {{ __('vat.subtitle') }}
                    </p>
                </div>
                <!-- Buttons Wrapper -->
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">

                  <div x-data="{ openExportAll: false }" x-cloak class="relative">

    <!-- Export Button -->
    <button @click="openExportAll = true"
        class="group inline-flex items-center justify-center gap-2
               px-4 sm:px-5 py-2.5
               rounded-xl
               bg-emerald-500/10 text-emerald-600
               hover:bg-emerald-500 hover:text-white
               font-medium text-sm sm:text-base
               transition-all duration-300
               shadow-sm hover:shadow-md
               hover:scale-[1.03]">

        <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300
                   group-hover:-translate-y-0.5 group-hover:rotate-180"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16" />
        </svg>

        {{ __('vat.export_vat_all') }}
    </button>

    <!-- Modal -->
    <div x-show="openExportAll"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">

        <div @click.away="openExportAll = false"
            class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 space-y-4">

            <h2 class="text-lg font-semibold text-gray-800">
               {{__('vat.export_vat')}}
            </h2>

            <form method="GET"
                action="{{ route('vats.export', ['locale' => app()->getLocale(), 'currency' => $currency_model?->id, 'name' => $currency_model?->name]) }}"
                class="space-y-4"
                @submit="openExportAll = false">

                <!-- Full Breakdown -->
                <div class="flex items-start gap-2">
                    <input type="checkbox"
                        name="full_breakdown"
                        value="1"
                        class="mt-1 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">

                    <div>
                        <label class="text-sm font-medium text-gray-700">
                            {{ __('vat.breakdown') }}
                        </label>
                        <p class="text-xs text-gray-500">
                            {{ __('vat.breakdown_note') }}
                        </p>
                    </div>
                </div>

                <!-- Hidden currency -->
                <input type="hidden" name="currency" value="{{ $currency_model?->id }}">
                <input type="hidden" name="name" value="{{ $currency_model?->name }}">

                <!-- Buttons -->
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button"
                        @click="openExportAll = false"
                        class="px-4 py-2 text-gray-600 hover:text-black">
                        {{ __('vat.cancel') }}
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600">
                                                {{ __('vat.export') }}

                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<div x-data="{ open: false }" x-cloak class="relative">

    <!-- Trigger Button -->
    <button @click="open = true" class="group inline-flex items-center justify-center gap-2
               px-4 sm:px-5 py-2.5
               rounded-xl
               bg-emerald-200 text-emerald-600
               hover:bg-emerald-500 hover:text-white
               font-medium text-sm sm:text-base
               transition-all duration-300
               shadow-sm hover:shadow-md
               hover:scale-[1.03]">

        {{ __('vat.export_date') }}
    </button>

<!-- Modal Overlay -->
<div x-show="open" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" x-transition>

    <!-- Modal Box -->
    <div @click.outside="open = false" class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">

        <h2 class="text-lg font-semibold mb-4">{{ __('vat.select_date_range') }}</h2>

        <!-- Global Errors -->
        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

     <form method="GET"
    action="{{ route('vats.export', ['locale' => app()->getLocale(), 'currency' => $currency_model?->id, 'name' => $currency_model?->name]) }}"
    class="space-y-4" @submit="open = false">

    <!-- Start Date -->
    <div>
        <label class="text-sm text-gray-600">Start Date</label>
        <input type="date" name="start_date" value="{{ old('start_date') }}"
            class="w-full mt-1 px-3 py-2 rounded-lg border
            {{ $errors->has('start_date') ? 'border-red-500' : 'border-gray-300' }}">

        @error('start_date')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- End Date -->
    <div>
        <label class="text-sm text-gray-600">End Date</label>
        <input type="date" name="end_date" value="{{ old('end_date') }}"
            class="w-full mt-1 px-3 py-2 rounded-lg border
            {{ $errors->has('end_date') ? 'border-red-500' : 'border-gray-300' }}">

        @error('end_date')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Export Type -->
    <div class="flex items-start gap-2">
        <input type="checkbox" name="full_breakdown" value="1"
            class="mt-1 rounded border-gray-300 text-emerald-500 focus:ring-emerald-500">

        <div>
            <label class="text-sm font-medium text-gray-700">
               {{__('vat.breakdown')}}
            </label>
            <p class="text-xs text-gray-500">
                               {{__('vat.breakdown_note')}}

            </p>
        </div>
    </div>

    <!-- Hidden currency -->
    <input type="hidden" name="currency" value="{{ $currency_model?->id }}">
    <input type="hidden" name="name" value="{{ $currency_model?->name }}">

    <!-- Buttons -->
    <div class="flex justify-end gap-2 pt-2">
        <button type="button" @click="open = false"
            class="px-4 py-2 text-gray-600 hover:text-black">
                                           {{__('vat.cancel')}}

        </button>

        <button type="submit"
            class="px-4 py-2 bg-emerald-500 text-white rounded-lg hover:bg-emerald-600">
                                           {{__('vat.export')}}

        </button>
    </div>

</form>
    </div>
</div>
</div>

                </div>
            </div>

            {{-- Currency Selector --}}
            <div class="flex flex-wrap gap-2 sm:gap-3 mb-4">
                @foreach ($currencies as $c)
                            @php
    $isSelected = (int) $currency === (int) $c->id;
    $isDefault = $c->id === $currency_model?->id;
                            @endphp

                            <button wire:key="currency-{{ $c->id }}" wire:click="$set('currency', {{ $c->id }})" class="flex items-center gap-2 rounded-xl border font-bold transition-all
                                                                {{ $isDefault
        ? 'px-4 py-2 text-sm sm:px-6 sm:py-3 sm:text-base'
        : 'px-3 py-2 text-xs sm:px-4 sm:py-2 sm:text-sm' }}
                                                                {{ $isSelected
        ? 'bg-teal-600 text-white border-teal-600 shadow-lg scale-[1.02]'
        : ($isDefault
            ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100'
            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100') }}">
                                <span class="whitespace-nowrap">
                                    {{ $c->symbol }} {{ $c->name }}
                                </span>

                                @if ($isDefault)
                                    <span
                                        class="text-[10px] sm:text-xs font-semibold px-2 py-0.5 rounded-full
                                                                                {{ $isSelected ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">
                                        {{ __('vat.default') }}
                                    </span>
                                @endif
                            </button>
                @endforeach
            </div>

            {{-- VAT Filter --}}
            <div class="mb-6">
                <div
                    class="inline-flex flex-wrap items-end gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

                    {{-- Range Type --}}
                    <div class="relative">
                        <label class="absolute -top-2 left-3 bg-white px-1 text-xs font-medium text-gray-500">
                            {{ __('vat.range_type') }}
                        </label>

                        <select wire:model="rangeType" wire:change="resetVat"
                            class="min-w-[180px] appearance-none rounded-lg border-gray-300 bg-white px-4 py-2.5 pr-8 text-sm text-gray-800 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30">

                            <option value="quarter">{{ __('vat.range_type_quarter') }}</option>
                            <option value="custom">{{ __('vat.range_type_date') }}</option>

                        </select>
                    </div>

                    {{-- Year --}}
                    @if ($rangeType === 'quarter')
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-white px-1 text-xs font-medium text-gray-500">
                                {{ __('vat.year') }}
                            </label>

                            <select wire:model="year" wire:change="loadVat"
                                class="min-w-[120px] appearance-none rounded-lg border-gray-300 bg-white px-4 py-2.5 pr-8 text-sm text-gray-800 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30">

                                @for ($y = now()->year; $y >= now()->year - 5; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor

                            </select>
                        </div>

                        {{-- Quarter --}}
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-white px-1 text-xs font-medium text-gray-500">
                                {{ __('vat.quarter') }}
                            </label>

                            <select wire:model="quarter" wire:change="loadVat"
                                class="min-w-[170px] appearance-none rounded-lg border-gray-300 bg-white px-4 py-2.5 pr-8 text-sm text-gray-800 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30">

                                <option value="1">{{ __('vat.q1') }}</option>
                                <option value="2">{{ __('vat.q2') }}</option>
                                <option value="3">{{ __('vat.q3') }}</option>
                                <option value="4">{{ __('vat.q4') }}</option>

                            </select>
                        </div>
                    @endif

                    {{-- Custom Date Range --}}
                    @if ($rangeType === 'custom')

                        {{-- Start Date --}}
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-white px-1 text-xs font-medium text-gray-500">
                                {{ __('vat.start_date') }}
                            </label>

                            <input type="date" wire:model="startDate" wire:change="loadVat" max="{{ $endDate }}"
                                class="min-w-[170px] rounded-lg border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30">
                        </div>

                        {{-- End Date --}}
                        <div class="relative">
                            <label class="absolute -top-2 left-3 bg-white px-1 text-xs font-medium text-gray-500">
                                {{ __('vat.end_date') }}
                            </label>

                            <input type="date" wire:model="endDate" wire:change="loadVat" min="{{ $startDate }}"
                                class="min-w-[170px] rounded-lg border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30">
                        </div>

                    @endif

                </div>
            </div>
            {{-- Session Messages --}}
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-3 text-sm text-green-700 mb-4">
                    {{ session('status') }}
                </div>
            @endif

        {{-- VAT Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

            {{-- VAT COLLECTED --}}
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                <p class="text-xs sm:text-sm text-slate-500 mb-2">
                    {{ __('vat.collected') }}
                </p>

                <p class="text-2xl sm:text-3xl font-bold text-slate-900">
                    {{ $currency_model->symbol ?? '' }}
                    {{ number_format($vatCollected + $vatRecurring, 2) }}
                </p>

                {{-- Breakdown --}}
                <div class="mt-3 space-y-1 text-xs">

                    <div class="flex items-center justify-between text-slate-500">
                        <span>{{ __('vat.manual_invoices') }}</span>
                        <span>
                            {{ $currency_model->symbol ?? '' }}
                            {{ number_format($vatCollected, 2) }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-amber-600 font-medium">
                        <span>{{ __('vat.recurring_invoices') }}</span>
                        <span>
                            + {{ $currency_model->symbol ?? '' }}
                            {{ number_format($vatRecurring, 2) }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- VAT PAID --}}
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                <p class="text-xs sm:text-sm text-slate-500 mb-2">
                    {{ __('vat.paid') }}
                </p>

                <p class="text-2xl sm:text-3xl font-bold text-emerald-600">
                    {{ $currency_model->symbol ?? '' }}
                    {{ number_format($vatPaid, 2) }}
                </p>
            </div>

            {{-- VAT PAYABLE --}}
            <div class="bg-white rounded-xl shadow-sm p-4 sm:p-6">
                <p class="text-xs sm:text-sm text-slate-500 mb-2">
                    {{ __('vat.payable') }}
                </p>

                <p class="text-2xl sm:text-3xl font-bold text-red-600">
                    {{ $currency_model->symbol ?? '' }}
                    {{ number_format($vatPayable, 2) }}
                </p>
            </div>

        </div>

            @if ($vatPayable > 0)
                <div class="mb-8">

                    {{-- Trigger --}}
                    <button wire:click="$set('showModal', true)"
                        class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg">
                        {{ __('vat.mark_paid') }}
                    </button>

                    {{-- Modal --}}
                    @if ($showModal)
                        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60">
                            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">

                                <h2 class="text-lg font-bold text-slate-900 mb-2">{{ __('vat.confirm_payment') }}</h2>

                                <p class="text-sm text-slate-600 mb-4">
                                    {{ __('vat.about_to_pay') }}
                                    <span class="font-semibold">
                                        {{ $currency_model->symbol }}{{ number_format($vatPayable, 2) }}
                                    </span>
                                    {{ __('vat.for_quarter') }} <strong>Q{{ $quarter }}
                                        {{ $year }}</strong>.
                                </p>

                                <p class="text-xs text-red-600 mb-4">
                                    {{ __('vat.cannot_undo') }}
                                </p>

                                <div class="flex justify-end gap-3">
                                    <button wire:click="$set('showModal', false)"
                                        class="px-4 py-2 rounded-lg border text-slate-700 hover:bg-gray-100">
                                        {{ __('vat.cancel') }}
                                    </button>

                                    <button wire:click="payVat({{ $vatPayable }})" wire:loading.attr="disabled"
                                        wire:target="payVat"
                                        class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg disabled:opacity-60 disabled:cursor-not-allowed">

                                        <span wire:loading.remove wire:target="payVat">
                                            {{ __('vat.confirm_pay') }}
                                        </span>

                                        <span wire:loading wire:target="payVat">
                                            {{ __('vat.processing') }}
                                        </span>

                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Info Box --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
                {{ __('vat.info') }}
            </div>

        </div>
    </main>
</div>
