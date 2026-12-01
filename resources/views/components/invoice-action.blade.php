<div
    class="rounded-3xl border border-slate-200/70 bg-white/90 backdrop-blur shadow-xl shadow-slate-200/40 overflow-hidden">

    {{-- HEADER --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">

        {{-- LEFT --}}
        <div>
            <h3 class="text-sm font-semibold text-slate-800">
                {{ __('invoice_actions.title') }}
            </h3>
            <p class="text-xs text-slate-500">
                {{ __('invoice_actions.sub_title') }}
            </p>
        </div>

        {{-- RIGHT --}}
        <div class="flex items-center gap-4">

            {{-- Status --}}
            <div class="flex items-center gap-2">
                <div class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-[11px] font-medium text-slate-500">
                    {{ __('invoice_actions.ready') }}
                </span>
            </div>

            {{-- Recurring link --}}
            @if ($invoice->is_recurring_from != 0)
                <a href="{{ route('invoices.view', ['locale' => app()->getLocale(), 'invoice' => $invoice->is_recurring_from ?? 0]) }}"
                    class="text-xs font-medium text-blue-600 hover:text-blue-900
                                                                                                                                                                                              px-2 py-1 rounded-md bg-blue-50 hover:bg-blue-100 transition">
                    {{ __('invoice_actions.recur_invoice') }}
                </a>
            @endif

        </div>

    </div>

    {{-- ACTION GRID --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 p-4">

        {{-- ACTION CARD STYLE --}}
        {{-- PDF --}}
        <a href="{{ route('invoices.pdf', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
            class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/50">

            <div
                class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-indigo-100/40 blur-2xl transition group-hover:bg-indigo-200/50">
            </div>

            <div class="relative flex flex-col gap-4 items-center">

                <div
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 transition group-hover:scale-110 group-hover:rotate-3">

                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 2a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6H6z" />
                    </svg>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-slate-800">
                        PDF
                    </h4>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        {{ __('invoice_actions.preview_pdf') }}
                    </p>
                </div>

            </div>
        </a>

        {{-- MARK PAID --}}
        @if ($invoice->status_label !== 'paid')
            <button @click="open_paid = true"
                class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-emerald-50/40 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-100/50">

                <div
                    class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-emerald-100/40 blur-2xl">
                </div>

                <div class="relative flex flex-col gap-4 items-center">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 transition group-hover:scale-110">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6">
                            <path fill-rule="evenodd"
                                d="M12 1.5c-1.921 0-3.816.111-5.68.327-1.497.174-2.57 1.46-2.57 2.93V21.75a.75.75 0 0 0 1.029.696l3.471-1.388 3.472 1.388a.75.75 0 0 0 .556 0l3.472-1.388 3.471 1.388a.75.75 0 0 0 1.029-.696V4.757c0-1.47-1.073-2.756-2.57-2.93A49.255 49.255 0 0 0 12 1.5Z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">
                            {{ __('invoice_actions.mark_paid') }}
                        </h4>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            {{ __('invoice_actions.mark_paid_sub') }}
                        </p>
                    </div>

                </div>
            </button>
        @endif

        {{-- EMAIL --}}
        @php
            $email_color = $invoice->is_due ? 'red' : 'teal';
        @endphp

        <form method="POST"
            action="{{ route('invoices.email', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}">
            @csrf
            <input type="hidden" name="is_due" value="{{ $invoice->is_due }}">

            <button type="submit"
                class="group relative w-full h-full items-center overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-{{ $email_color }}-50/40 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-{{ $email_color }}-200 hover:shadow-xl hover:shadow-{{ $email_color }}-100/50">

                <div
                    class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-{{ $email_color }}-100/40 blur-2xl">
                </div>

                <div class="relative flex flex-col gap-4 text-left items-center">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-{{ $email_color }}-100 text-{{ $email_color }}-600 transition group-hover:scale-110">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6">
                            <path fill-rule="evenodd"
                                d="M17.834 6.166a8.25 8.25 0 1 0 0 11.668.75.75 0 0 1 1.06 1.06c-3.807 3.808-9.98 3.808-13.788 0-3.808-3.807-3.808-9.98 0-13.788 3.807-3.808 9.98-3.808 13.788 0A9.722 9.722 0 0 1 21.75 12c0 .975-.296 1.887-.809 2.571-.514.685-1.28 1.179-2.191 1.179-.904 0-1.666-.487-2.18-1.164a5.25 5.25 0 1 1-.82-6.26V8.25a.75.75 0 0 1 1.5 0V12c0 .682.208 1.27.509 1.671.3.401.659.579.991.579.332 0 .69-.178.991-.579.3-.4.509-.99.509-1.671a8.222 8.222 0 0 0-2.416-5.834Z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div>
                        <div class="flex  gap-2">
                            <h4 class="text-sm font-semibold text-slate-800 text-center w-full">
                                {{ __('invoice_actions.email') }}
                            </h4>

                            @if ($invoice->is_due)
                                <span
                                    class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-semibold text-red-600">
                                    {{ __('invoice_actions.due') }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500 text-center w-full">
                            {{ __('invoice_actions.due_sub') }}
                        </p>
                    </div>

                </div>
            </button>
        </form>

        {{-- DUPLICATE --}}
        <button @click="openDuplicate = true"
            class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-violet-200 hover:shadow-xl hover:shadow-violet-100/50">

            <div
                class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-violet-100/40 blur-2xl">
            </div>

            <div class="relative flex flex-col gap-4 items-center">

                <div
                    class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 transition group-hover:scale-110">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6">
                        <path
                            d="M7.5 3.375c0-1.036.84-1.875 1.875-1.875h.375a3.75 3.75 0 0 1 3.75 3.75v1.875C13.5 8.161 14.34 9 15.375 9h1.875A3.75 3.75 0 0 1 21 12.75v3.375C21 17.16 20.16 18 19.125 18h-9.75A1.875 1.875 0 0 1 7.5 16.125V3.375Z" />
                    </svg>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-slate-800">
                        {{ __('invoice_actions.duplicate') }}
                    </h4>

                    <p class="mt-1 text-xs leading-relaxed text-slate-500">
                        {{ __('invoice_actions.duplicate_sub') }}
                    </p>
                </div>

            </div>
        </button>

        {{-- RECURRING --}}
        @if ($invoice->is_recurring_from == 0)
            <button @click="openRecurring = true"
                class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-amber-50/40 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-100/50">

                <div
                    class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-amber-100/40 blur-2xl">
                </div>

                <div class="relative flex flex-col gap-4 items-center">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 transition group-hover:scale-110">

                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-6 h-6">
                            <path
                                d="M12 6V3L8 7l4 4V8c2.76 0 5 2.24 5 5a5 5 0 0 1-5 5v2c3.87 0 7-3.13 7-7s-3.13-7-7-7Z" />
                        </svg>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">
                            {{ __('invoice_actions.recurring') }}
                        </h4>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            {{ __('invoice_actions.recurring_sub') }}
                        </p>
                    </div>

                </div>
            </button>
        @endif

        {{-- REVERSE / LINKED --}}
        @if (in_array($invoice->id, $creditedinvoices, true))
            <a href="{{ route('credits.redirect.show', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-blue-50/40 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-100/50">

                <div
                    class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-blue-100/40 blur-2xl">
                </div>

                <div class="relative flex flex-col gap-4 items-center">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 transition group-hover:scale-110">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="M12 1.5c-1.921 0-3.816.111-5.68.327-1.497.174-2.57 1.46-2.57 2.93V21.75a.75.75 0 0 0 1.029.696l3.471-1.388 3.472 1.388a.75.75 0 0 0 .556 0l3.472-1.388 3.471 1.388a.75.75 0 0 0 1.029-.696V4.757c0-1.47-1.073-2.756-2.57-2.93A49.255 49.255 0 0 0 12 1.5Zm-.97 6.53a.75.75 0 1 0-1.06-1.06L7.72 9.22a.75.75 0 0 0 0 1.06l2.25 2.25a.75.75 0 1 0 1.06-1.06l-.97-.97h3.065a1.875 1.875 0 0 1 0 3.75H12a.75.75 0 0 0 0 1.5h1.125a3.375 3.375 0 1 0 0-6.75h-3.064l.97-.97Z"
                                clip-rule="evenodd" />
                        </svg>

                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">
                            {{ __('invoice_actions.credit_note') }}
                        </h4>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            {{ __('invoice_actions.linked_credit_note') }}
                        </p>
                    </div>

                </div>
            </a>
        @else
            <button @click="openReverse = true"
                class="group relative overflow-hidden items-center rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-red-50/40 p-4 transition-all duration-300 hover:-translate-y-1.5 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">

                <div
                    class="absolute top-0 right-0 h-20 w-20 translate-x-8 -translate-y-8 rounded-full bg-red-100/40 blur-2xl">
                </div>

                <div class="relative flex flex-col gap-4 items-center">

                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-red-100 text-red-600 transition group-hover:scale-110">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="M12 1.5c-1.921 0-3.816.111-5.68.327-1.497.174-2.57 1.46-2.57 2.93V21.75a.75.75 0 0 0 1.029.696l3.471-1.388 3.472 1.388a.75.75 0 0 0 .556 0l3.472-1.388 3.471 1.388a.75.75 0 0 0 1.029-.696V4.757c0-1.47-1.073-2.756-2.57-2.93A49.255 49.255 0 0 0 12 1.5Zm-.97 6.53a.75.75 0 1 0-1.06-1.06L7.72 9.22a.75.75 0 0 0 0 1.06l2.25 2.25a.75.75 0 1 0 1.06-1.06l-.97-.97h3.065a1.875 1.875 0 0 1 0 3.75H12a.75.75 0 0 0 0 1.5h1.125a3.375 3.375 0 1 0 0-6.75h-3.064l.97-.97Z"
                                clip-rule="evenodd" />
                        </svg>

                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-800">
                            {{ __('invoice_actions.reverse') }}
                        </h4>

                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            {{ __('invoice_actions.reverse_sub') }}
                        </p>
                    </div>

                </div>
            </button>
        @endif

    </div>
</div>


<div x-show="open_paid" x-transition.opacity @keydown.escape.window="open_paid=false"
    class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="open_paid=false"></div>

    <!-- Fullscreen Panel -->
    <div x-transition.scale class="relative w-full h-full flex items-center justify-center p-4 sm:p-6">

        <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl p-6 sm:p-8">

            <h3 class="text-base font-semibold text-gray-800 mb-6">
                {{ __('invoice.mark_invoice_paid') }}
            </h3>

            <form method="POST"
                action="{{ route('invoices.mark-paid', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
                class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        {{ __('invoice.payment_method') }}
                    </label>

                    <select name="payment_method" required
                        class="w-full rounded-lg border-gray-300 text-sm focus:ring-teal-500 focus:border-teal-500">
                        <option value="">{{ __('invoice.any') }}</option>
                        @foreach ($paymentmodes as $mode)
                            <option value="{{ $mode->id }}">{{ $mode->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        {{ __('invoice.amount') }}
                    </label>

                    <input type="number" name="amount_pay" value="0.00" min="0" step="0.01" required
                        class="w-full rounded-lg border-gray-300 text-sm focus:ring-teal-500 focus:border-teal-500" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        {{ __('invoice.note') }}
                    </label>

                    <input type="text" name="note"
                        class="w-full rounded-lg border-gray-300 text-sm focus:ring-teal-500 focus:border-teal-500" />
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        {{ __('invoice.paid_date') }}
                    </label>

                    <input type="date" name="paid_date" value="{{ now()->toDateString() }}" required
                        class="w-full rounded-lg border-gray-300 text-sm focus:ring-teal-500 focus:border-teal-500" />
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t">
                    <button type="button" @click="open_paid=false"
                        class="px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                        {{ __('invoice.cancel') }}
                    </button>

                    <button type="submit"
                        class="px-4 py-2 text-sm rounded-lg bg-teal-600 text-white hover:bg-teal-700 shadow-sm hover:shadow-md transition">
                        {{ __('invoice.confirm_payment') }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<div x-show="openReverse" x-transition.opacity @keydown.escape.window="openReverse=false"
    class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">

    <div class="absolute inset-0 bg-black/60" @click="openReverse=false"></div>

    <div x-transition.scale class="relative bg-white w-full max-w-md rounded-lg shadow-xl p-5">
        <h3 class="text-sm font-semibold text-start text-gray-800 mb-4">
            {{ __('invoice.reverse_title') }}
        </h3>
        <h3 class="text-xs  text-left text-gray-800 mb-4">
            {{ __('invoice.reverse_description') }}
        </h3>

        <form method="POST"
            action="{{ route('invoices.reverse', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
            class="space-y-4">
            @csrf

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" @click="openReverse=false"
                    class="px-3 py-1.5 text-xs rounded-md border border-gray-300 hover:bg-gray-100">
                    {{ __('invoice.cancel') }}
                </button>

                <button type="submit" class="px-3 py-1.5 text-xs rounded-md bg-red-600 text-white hover:bg-red-700">
                    {{ __('invoice.reverse') }}
                </button>
            </div>
        </form>
    </div>
</div>

<div x-show="openDuplicate" x-transition.opacity @keydown.escape.window="openDuplicate=false"
    class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">

    <div class="absolute inset-0 bg-black/60" @click="openDuplicate=false"></div>

    <div x-transition.scale class="relative bg-white w-full max-w-md rounded-lg shadow-xl p-5">
        <h3 class="text-sm font-semibold text-start text-gray-800 mb-4">
            {{ __('invoice_actions.duplicate_invoice') }}
        </h3>
        <h3 class="text-xs  text-left text-gray-800 mb-4">
            {{ __('invoice_actions.duplicate_invoice_sub') }}
        </h3>

        <form method="POST"
            action="{{ route('invoices.duplicate', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
            class="space-y-4">
            @csrf

            <div>
                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">
                    {{ __('invoice.due_date') }}
                </label>

                <input type="date" id="due_date" name="due_date"
                    value="{{ old('due_date', $invoice->duedate) }}" min="{{ now()->toDateString() }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500">
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" @click="openDuplicate=false"
                    class="px-3 py-1.5 text-xs rounded-md border border-gray-300 hover:bg-gray-100">
                    {{ __('invoice.cancel') }}
                </button>

                <button type="submit"
                    class="px-3 py-1.5 text-xs rounded-md bg-teal-600 text-white hover:bg-teal-700">
                    {{ __('invoice_actions.duplicate') }}
                </button>
            </div>
        </form>
    </div>
</div>


<div x-show="openRecurring" x-transition.opacity @keydown.escape.window="openRecurring=false"
    class="fixed inset-0 z-50 flex items-center justify-center" style="display:none">

    <div class="absolute inset-0 bg-black/60" @click="openRecurring=false"></div>

    <div x-transition.scale class="relative bg-white w-full max-w-md rounded-lg shadow-xl p-5">
        <h3 class="text-sm font-semibold text-start text-gray-800 mb-1">
            {{ __('invoice_actions.recurring_invoice') }}
        </h3>
        <p class="text-xs text-left text-gray-500 mb-4">
            {{ __('invoice_actions.recurring_invoice_sub') }}
        </p>

        <form method="POST"
            action="{{ route('invoices.recur', ['locale' => app()->getLocale(), 'invoice' => $invoice->id]) }}"
            class="space-y-4">
            @csrf

            {{-- Interval + Type Row --}}
            <div class="flex gap-3">

                {{-- Interval Number --}}
                <div class="flex-1">
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        {{ __('invoice_actions.interval') }}
                    </label>
                    <input type="number" name="recurring_interval" min="1"
                        value="{{ $invoice->recurring ?? 1 }}"
                        class="w-full text-sm border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500" />
                </div>

                {{-- Type --}}
                <div class="flex-[2]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        {{ __('invoice_actions.every') }}
                    </label>
                    <select name="recurring_type"
                        class="w-full text-sm border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-white">
                        <option value="daily" {{ $invoice->recurring_type == 'day' ? 'selected' : '' }}>
                            {{ __('invoice_actions.daily') }}
                        </option>
                        <option value="weekly" {{ $invoice->recurring_type == 'week' ? 'selected' : '' }}>
                            {{ __('invoice_actions.weekly') }}
                        </option>
                        <option value="monthly" {{ $invoice->recurring_type == 'month' ? 'selected' : '' }}>
                            {{ __('invoice_actions.monthly') }}
                        </option>
                        <option value="yearly" {{ $invoice->recurring_type == 'year' ? 'selected' : '' }}>
                            {{ __('invoice_actions.yearly') }}
                        </option>
                    </select>
                </div>

            </div>



            <div class="flex justify-end gap-2 pt-3">
                <button type="button" @click="openRecurring=false"
                    class="px-3 py-1.5 text-xs rounded-md border border-gray-300 hover:bg-gray-100">
                    {{ __('invoice.cancel') }}
                </button>

                <button type="submit"
                    class="px-3 py-1.5 text-xs rounded-md bg-teal-600 text-white hover:bg-teal-700">
                    {{ __('invoice_actions.confirm') }}
                </button>
            </div>
        </form>
    </div>
</div>
