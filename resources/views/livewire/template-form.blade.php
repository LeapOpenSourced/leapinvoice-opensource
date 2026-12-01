<div class="max-h-screen overflow-auto px-6 py-6 space-y-8">

    {{-- Scrollable body --}}
    <div class="flex-1 overflow-y-auto px-6 py-6 pb-32 space-y-8">

        {{-- Success --}}
        @if (session()->has('success'))
            <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-green-700 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Template Details --}}
       {{-- Template Details --}}
<section
    class="bg-white border border-gray-200 rounded-2xl shadow-sm p-6 space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">
                Template Details
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                Configure the basic information for this template.
            </p>
        </div>

        <div
            class="hidden sm:flex items-center justify-center w-10 h-10 rounded-xl bg-gray-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-5 h-5 text-gray-600"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.8"
                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
            </svg>
        </div>
    </div>

    {{-- Form --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- Template Name --}}
        <div class="md:col-span-2">
            <label
                for="template_name"
                class="block text-sm font-medium text-gray-700 mb-2">
                Template Name
            </label>

            <input
                id="template_name"
                type="text"
                wire:model.defer="name"
                placeholder="Enter template name"
                class="w-full rounded-xl border-gray-300 shadow-sm
                       focus:border-black focus:ring-black
                       text-sm px-4 py-3 transition">

            @error('name')
                <p class="text-xs text-red-600 mt-2">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Description --}}
        <div class="md:col-span-2">
            <label
                for="description"
                class="block text-sm font-medium text-gray-700 mb-2">
                Description
            </label>

            <textarea
                id="description"
                wire:model.defer="description"
                rows="4"
                placeholder="Write a short description..."
                class="w-full rounded-xl border-gray-300 shadow-sm
                       focus:border-black focus:ring-black
                       text-sm px-4 py-3 transition resize-none"></textarea>
        </div>

        {{-- Country --}}
        <div>
            <label
                for="country"
                class="block text-sm font-medium text-gray-700 mb-2">
                Country
            </label>

            <select
                id="country"
                wire:model.defer="countrySelected"
                class="w-full rounded-xl border-gray-300 shadow-sm
                       focus:border-black focus:ring-black
                       text-sm px-4 py-3 bg-white transition">

                <option value="">
                    Select a country
                </option>

                @foreach ($countries as $country)
                    <option value="{{ $country->country_id }}" {{ $this->countrySelected == $country->country_id ? "selected" : "" }}>
                        {{ $country->iso2 }} — {{ $country->short_name }}
                    </option>
                @endforeach
            </select>

            @error('country')
                <p class="text-xs text-red-600 mt-2">
                    {{ $message }}
                </p>
            @enderror
        </div>

    </div>
</section>

        {{-- Payment Modes --}}
        <section class="space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="text-sm font-semibold uppercase tracking-wide">
                    Payment Modes
                </h3>
                <button wire:click="addPaymentMode" type="button"
                    class="text-sm font-medium text-black hover:underline">
                    + Add
                </button>
            </div>

            @foreach ($payment_modes as $index => $mode)
                <div class="rounded-lg border bg-gray-50 p-4">
                    <div class="grid md:grid-cols-3 gap-3">
                        <input wire:model.defer="payment_modes.{{ $index }}.name" placeholder="Name"
                            class="rounded-md border-gray-300 text-sm">

                        <input wire:model.defer="payment_modes.{{ $index }}.description"
                            placeholder="Description" class="rounded-md border-gray-300 text-sm">

                        <button wire:click="removePaymentMode({{ $index }})" type="button"
                            class="text-sm text-red-600 hover:underline text-left md:text-right">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Expense Categories --}}
        <section class="space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="text-sm font-semibold uppercase tracking-wide">
                    Expense Categories
                </h3>
                <button wire:click="addExpenseCategory" type="button"
                    class="text-sm font-medium text-black hover:underline">
                    + Add
                </button>
            </div>

            @foreach ($expense_categories as $index => $cat)
                <div class="rounded-lg border bg-gray-50 p-4">
                    <div class="grid md:grid-cols-4 gap-3">
                        <input wire:model.defer="expense_categories.{{ $index }}.name" placeholder="Name"
                            class="rounded-md border-gray-300 text-sm">

                        <input wire:model.defer="expense_categories.{{ $index }}.description"
                            placeholder="Description" class="rounded-md border-gray-300 text-sm">

                        <input wire:model.defer="expense_categories.{{ $index }}.vat_deductible_rate"
                            placeholder="VAT rate %" type="number" min="0" max="100" step="0.01"
                            class="rounded-md border-gray-300 text-sm">

                        <button wire:click="removeExpenseCategory({{ $index }})" type="button"
                            class="text-sm text-red-600 hover:underline text-left md:text-right">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </section>

        {{-- Taxes --}}
        <section class="space-y-4">
            <div class="flex justify-between items-center">
                <h3 class="text-sm font-semibold uppercase tracking-wide">
                    Taxes
                </h3>
                <button wire:click="addTax" type="button" class="text-sm font-medium text-black hover:underline">
                    + Add
                </button>
            </div>

            @foreach ($taxes as $index => $tax)
                <div class="rounded-lg border bg-gray-50 p-4">
                    <div class="grid md:grid-cols-3 gap-3">
                        <input wire:model.defer="taxes.{{ $index }}.name" placeholder="Tax name"
                            class="rounded-md border-gray-300 text-sm">

                        <input wire:model.defer="taxes.{{ $index }}.rate" placeholder="Rate %" type="number"
                            class="rounded-md border-gray-300 text-sm">

                        <button wire:click="removeTax({{ $index }})" type="button"
                            class="text-sm text-red-600 hover:underline text-left md:text-right">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </section>

    </div>

    <div class="sticky bottom-0 z-10 bg-white border-t px-6 py-4 flex justify-end">
        <button wire:click="save"
            class="inline-flex items-center px-6 py-2.5
                   bg-teal-500 text-white text-sm font-medium
                   rounded-lg shadow hover:bg-teal-600
                   focus:ring-2 focus:ring-teal/20">
            Save Template
        </button>
    </div>

</div>
