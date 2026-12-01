<div class="flex flex-col h-full bg-white">

    <div class="border-b border-gray-100 px-6 py-5">
        <div class="flex items-start justify-between gap-4">

            <div>
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">
                    <div class="h-2 w-2 rounded-full bg-teal-500"></div>
                    {{ __('email_link.title') }}
                </div>

                <h2 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">
                    {{ __('email_link.subtitle') }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ __('email_link.subtitle_2') }}
                </p>
            </div>

            <button wire:click="$parent.closeShareInvoices()" class=" flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-400
                transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        @if (session()->has('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                class="mt-4 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3">

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 h-2 w-2 rounded-full bg-teal-500"></div>

                    <p class="text-sm font-medium text-teal-800">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">

                <div class="flex items-start gap-3">
                    <div class="mt-0.5 h-2 w-2 rounded-full bg-red-500"></div>

                    <p class="text-sm font-medium text-red-800">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        @endif

    </div>


    {{-- SEARCH --}}
    <div class="border-b border-gray-100 px-6 py-4">
        <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
            </div>

            <input type="text" placeholder="Search email or customer..." class="w-full rounded-2xl border border-gray-200 bg-gray-50 py-3 pl-11 pr-4 text-sm
                       focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"
                wire:model.live="search" />
        </div>
    </div>

    {{-- USER LIST --}}
    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-3">

        @foreach ($customers as $customer)

            <label wire:key="customer-{{ $customer->userid }}" class="group relative flex cursor-pointer items-center gap-4 rounded-2xl p-4 transition
                                                                    {{ $selectedCustomer === $customer->userid
            ? 'border-2 border-teal-500 bg-teal-50/70 shadow-sm'
            : 'border border-gray-200 bg-white hover:border-teal-200 hover:bg-teal-50/40 hover:shadow-sm' }}">

                <input type="radio" name="selected_user" value="{{ $customer->userid }}" wire:model.live="selectedCustomer"
                    wire:click="selectCustomer({{ $customer->userid }},{{ $customer->invoices_count }})"
                    class="peer sr-only" />

                {{-- AVATAR --}}
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl
                                                                                                                                                                                                                                            bg-gradient-to-br from-teal-500 to-emerald-500 text-white font-bold shadow-md">

                    {{ strtoupper(substr($customer->company, 0, 2)) }}
                </div>

                {{-- CONTENT --}}
                <div class="min-w-0 flex-1">

                    <div class="flex items-center gap-2">
                        <h3 class="truncate text-sm font-semibold text-gray-900">
                            {{ $customer->company }}
                        </h3>

                        @if ($selectedCustomer === $customer->userid)
                            <span class="rounded-full bg-teal-100 px-2 py-0.5 text-[11px] font-semibold text-teal-700">
                                {{ __('email_link.selected') }}
                            </span>
                        @endif
                    </div>

                    <p class="truncate text-sm text-gray-500">
                        {{ $customer->email ?? ""}}
                    </p>

                    <div class="mt-3 flex flex-wrap items-center gap-2">

                        <div
                            class="inline-flex items-center gap-1 rounded-xl bg-white px-2.5 py-1 text-xs font-medium text-gray-700 border border-gray-200">
                            <svg class="h-3.5 w-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2"
                                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                            </svg>

                            {{ $customer->invoices_count }} {{ __('invoice.title') }}
                        </div>

                        <div
                            class="inline-flex items-center gap-1 rounded-xl bg-white px-2.5 py-1 text-xs font-medium text-gray-700 border border-gray-200">
                            {{ __('email_link.last_sent') }} {{ $customer->last_sent_at ?? 'never' }}
                        </div>

                    </div>
                </div>

                {{-- RADIO UI --}}
                <div class="flex h-6 w-6 items-center justify-center rounded-full border-2 transition
                                                                                                                                                                                                                                            {{ $selectedCustomer === $customer->userid
            ? 'border-teal-500 bg-teal-500'
            : 'border-gray-300 group-hover:border-teal-400' }}">

                    @if ($selectedCustomer === $customer->userid)
                        <div class="h-2.5 w-2.5 rounded-full bg-white"></div>
                    @endif
                </div>

            </label>

        @endforeach

    </div>



    {{-- FOOTER --}}
    <div class="border-t border-gray-100 bg-white/80 backdrop-blur px-6 py-5">
        <div class=" p-2">
            {{ $customers->links() }}
        </div>
        <div class="flex items-center justify-between gap-4">

            @if ($invoiceCount != 0)
                <div class="text-sm text-gray-500">
                    {{ __('email_link.ready_to_send') }}
                    <span class="font-semibold text-gray-900">
                        {{ $invoiceCount }} {{ __('email_link.invoices') }}
                    </span>
                </div>


                <div class="flex items-center gap-3">

                    <button
                        class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        wire:click="clearSelection()">
                        {{ __('email_link.cancel') }}
                    </button>

                    <button wire:click="sendInvoiceEmail()"
                        class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-teal-600/20 transition hover:bg-teal-700">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10l9-6 9 6-9 6-9-6zm0 0v8l9 6 9-6v-8" />
                        </svg>

                        {{ __('email_link.send_invoice_data') }}
                    </button>
                </div>

            @endif
        </div>
    </div>
</div>
