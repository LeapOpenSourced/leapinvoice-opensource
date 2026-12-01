<div class="min-h-screen bg-slate-50 relative">
        {{-- Soft ambient background --}}
        <div class="pointer-events-none fixed inset-0 -z-10">
            <div class="absolute -top-32 right-0 h-[500px] w-[500px] rounded-full bg-teal-200/30 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-[450px] w-[450px] rounded-full bg-indigo-200/20 blur-3xl"></div>
        </div>
    <main class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">

{{-- TOP BAR --}}
<div
    class="mb-4 flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm lg:flex-row lg:items-center lg:justify-between">

<div class="min-w-0 flex-1">

    <div class="flex items-center gap-3">

        {{-- Icon --}}
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-500 text-white shadow-sm">

            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
            </svg>
        </div>

        {{-- Title --}}
        <div class="min-w-0">

    {{-- Top --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">

        {{-- Title --}}
        <h1 class="truncate text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">
            {{ __('invoice.title') }}
        </h1>

        {{-- Provider --}}
        @if($this->provider_name)
            <div class="inline-flex w-fit items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-3 py-1.5">

                {{-- Dot --}}
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                {{-- Label --}}
                <span class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                    {{ __('invoice.provider') }}
                </span>

                {{-- Name --}}
                <span class="max-w-[220px] truncate text-sm font-semibold text-slate-700">
                    {{ $this->provider_name }}
                </span>
            </div>
        @endif
    </div>

            {{-- Subtitle --}}
            <p class="mt-1 truncate text-sm text-slate-500">
                {{ __('invoice.subtitle') }}
            </p>
        </div>
    </div>
</div>

    {{-- RIGHT --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

        {{-- SEARCH --}}
        <div class="relative w-full sm:w-72">

            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35m1.85-5.65a7.5 7.5 0 11-15 0 7.5 7.5 0 0115 0z" />
                </svg>
            </span>

            <input type="text" wire:model.live.debounce.500ms="search" placeholder="Search invoices..."
                class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-10 text-sm font-medium text-slate-700 transition-all duration-200 placeholder:text-slate-400 focus:border-teal-500 focus:bg-white focus:ring-2 focus:ring-teal-500/10" />

            @if($search)
                <button wire:click="$set('search', '')" type="button"
                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-slate-700">

                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            @endif
        </div>

        {{-- EXPORT --}}
<a href="{{ route('invoices.shared.export', ['locale' => app()->getLocale(), 'token' => $token]) }}"
    class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-600 max-w-full">

    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 12l-4-4m4 4l4-4m5 8H3" />
    </svg>

    <span class="truncate max-w-[140px] sm:max-w-none">
        {{ __('expense.export_all') }}
    </span>
</a>
    </div>
</div>
        {{-- QUICK STATS --}}
        <div class="mb-4 grid grid-cols-2 gap-3 xl:grid-cols-4">

            {{-- TOTAL --}}
            <div
                class="rounded-3xl border border-slate-200/70 bg-white/90 p-4 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                            {{ __('invoice.total_invoiced') }}
                        </p>

                        <h3 class="mt-2 text-xl font-black tracking-tight text-slate-900 sm:text-2xl">
                            {{ $currency_model->symbol }}{{ $totalInvoice }}
                        </h3>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white">

<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
    class="size-6">
    <path stroke-linecap="round" stroke-linejoin="round"
        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
</svg>

                    </div>
                </div>
            </div>

    <div
        class="rounded-3xl border border-emerald-200 bg-white p-4 shadow-sm transition-all duration-200 hover:border-emerald-300 hover:shadow-md">

        <div class="flex items-start justify-between gap-4">

            <div>
                <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-600">
                    {{ __('invoice.paid') }}
                </p>

                <h3 class="mt-2 text-xl font-black tracking-tight text-slate-900 sm:text-2xl">
                    {{ $currency_model->symbol }}{{ $totalPaidInvoice }}
                </h3>
            </div>

            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">

                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
        </div>
    </div>


        </div>

        {{-- CURRENCY TABS --}}
        <div class="mb-4 overflow-hidden rounded-3xl border border-white/60 bg-white/90 p-3 shadow-sm">

            <div class="flex flex-wrap gap-2">

                @foreach ($currencies as $c)

                            @php
    $isSelected = (int) $currency === (int) $c->id;
    $isDefault = $c->id === $defaultCurrency?->id;
                            @endphp

                            <button type="button" wire:click="$set('currency', {{ (int) $c->id }})" class="inline-flex items-center gap-2 rounded-2xl px-4 py-2 text-sm font-bold transition-all duration-300

                                    {{ $isSelected
        ? 'bg-gradient-to-r from-teal-500 to-emerald-500 text-white shadow-lg shadow-teal-500/20'
        : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">

                                <span>{{ $c->symbol }}</span>

                                <span>{{ $c->name }}</span>

                                @if ($isDefault)
                                            <span class="rounded-full px-1.5 py-0.5 text-[10px] font-bold uppercase

                                                        {{ $isSelected
            ? 'bg-white/20 text-white'
            : 'bg-emerald-100 text-emerald-700' }}">
                                                {{ __('invoice.default') }}
                                            </span>
                                @endif
                            </button>
                @endforeach
            </div>
        </div>

        {{-- TABLE --}}
        <div
            class="overflow-hidden rounded-3xl border border-white/60 bg-white/90 shadow-xl shadow-slate-200/30 backdrop-blur-xl">

            {{-- DESKTOP --}}
            <div class="hidden overflow-x-auto lg:block">

                <table class="w-full">

                    <thead class="border-b border-slate-100 bg-slate-50/80">

                        <tr>

                            <th
                                class="px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.invoice_number') }}
                            </th>

                            <th
                                class="px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.client') }}
                            </th>

                            <th
                                class="px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.status') }}
                            </th>

                            <th
                                class="px-6 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.due_date') }}
                            </th>

                            <th
                                class="px-6 py-4 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.amount') }}
                            </th>

                            <th
                                class="px-6 py-4 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                {{ __('invoice.credited') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($invoices as $invoice)

                                                                    @php
    $color = $invoice->is_due
        ? 'red'
        : ($invoice->status_color ?? 'gray');
                                                                    @endphp

                                                                    <tr wire:key="invoice-{{ $invoice->id }}" class="group transition hover:bg-slate-50">

                                                                        {{-- INVOICE --}}
                                                                        <td class="px-6 py-4">

                                                                            <a href="{{ route('invoices.shared.view-pdf', ['locale' => app()->getLocale(), "invoiceId" => $invoice->id, 'token' => $token]) }}"
                                                                                class="flex items-center gap-3">

                                                                                <div
                                                                                    class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 text-sm font-black text-slate-700 transition group-hover:bg-teal-100 group-hover:text-teal-700">
                                                                                    #
                                                                                </div>

                                                                                <div>
                                                                                    <p class="font-bold text-slate-900 transition group-hover:text-teal-600">
                                                                                        {{ data_get($invoice, 'formatted_number') ?? data_get($invoice, 'prefix', '') . data_get($invoice, 'number', '') }}
                                                                                    </p>

                                                                                    <p class="text-xs text-slate-400">
                                                                                        {{ data_get($invoice, 'date', '-') }}
                                                                                    </p>
                                                                                </div>
                                                                            </a>
                                                                        </td>

                                                                        {{-- CLIENT --}}
                                                                        <td class="px-6 py-4">

                                                                            <p class="font-semibold text-slate-800">
                                                                                {{ $invoice->client_name ?? '-' }}
                                                                            </p>
                                                                        </td>

                                                                        {{-- STATUS --}}
                                                                        <td class="px-6 py-4">

                                                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold

                                                                                    {{ $color === 'red'
        ? 'bg-red-100 text-red-700'
        : '' }}

                                                                                    {{ $color === 'green'
        ? 'bg-emerald-100 text-emerald-700'
        : '' }}

                                                                                    {{ $color === 'yellow'
        ? 'bg-amber-100 text-amber-700'
        : '' }}

                                                                                    {{ $color === 'gray'
        ? 'bg-slate-100 text-slate-700'
        : '' }}">

                                                                                {{ $invoice->is_due ? 'Overdue' : $invoice->status_label }}
                                                                            </span>
                                                                        </td>

                                                                        {{-- DUE --}}
                                                                        <td class="px-6 py-4 text-sm font-medium text-slate-600">
                                                                            {{ data_get($invoice, 'duedate', '-') }}
                                                                        </td>

                                                                        {{-- TOTAL --}}
                                                                        <td class="px-6 py-4 text-right text-sm font-black text-slate-900">
                                                                            {{ data_get($invoice, 'total', '-') }}
                                                                            {{ $invoice->currency_code ?? '' }}
                                                                        </td>

                                                                        {{-- CREDITED --}}
                                                                        <td class="px-6 py-4 text-right text-sm font-black text-emerald-600">
                                                                            {{ data_get($invoice, 'overall_amount', '-') }}
                                                                            {{ $invoice->currency_code ?? '' }}
                                                                        </td>
                                                                    </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- MOBILE --}}
            <div class="space-y-3 p-3 lg:hidden">

                @foreach ($invoices as $invoice)

                            @php
    $color = $invoice->is_due
        ? 'red'
        : ($invoice->status_color ?? 'gray');
                            @endphp

                            <a href="{{ route('invoices.view', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                                wire:key="invoice-mobile-{{ $invoice->id }}"
                                class="block rounded-3xl border border-slate-100 bg-white p-4 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">

                                <div class="mb-3 flex items-start justify-between gap-3">

                                    <div>
                                        <h3 class="text-base font-black text-slate-900">
                                            {{ data_get($invoice, 'formatted_number') ?? data_get($invoice, 'prefix', '') . data_get($invoice, 'number', '') }}
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $invoice->client_name ?? '-' }}
                                        </p>
                                    </div>

                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold

                                            {{ $color === 'red'
        ? 'bg-red-100 text-red-700'
        : '' }}

                                            {{ $color === 'green'
        ? 'bg-emerald-100 text-emerald-700'
        : '' }}

                                            {{ $color === 'yellow'
        ? 'bg-amber-100 text-amber-700'
        : '' }}

                                            {{ $color === 'gray'
        ? 'bg-slate-100 text-slate-700'
        : '' }}">

                                        {{ $invoice->status_label }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3 rounded-2xl bg-slate-50 p-3">

                                    <div>
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">
                                            {{ __('invoice.due_date') }}
                                        </p>

                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ data_get($invoice, 'duedate', '-') }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-400">

                                        </p>

                                        <p class="mt-1 text-sm font-black text-slate-900">
                                            {{ data_get($invoice, 'total', '-') }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-slate-100 bg-slate-50/70 px-4 py-4">
                {{ $invoices->links() }}
            </div>
        </div>
    </main>
</div>
