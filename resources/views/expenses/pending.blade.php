<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        ['label' => __('pending.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
        ['label' => __('pending.expenses'), 'url' => route('expenses.index', ['locale' => app()->getLocale()])],
        ['label' => __('pending.pending')],
    ]" />
        </div>
    </x-slot>

    <!-- Page Header -->
    <div class="px-6 pt-6 pb-2">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-1">
            {{__('pending.page_title')}}
        </h1>
        <p class="text-sm sm:text-base text-slate-500">
            {{__('pending.page_description')}}
        </p>
    </div>

    @if (session('status') || session('error'))
        <div class="px-6 mt-4">
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition class="rounded-xl p-4 flex items-start justify-between border
                                                                                                                                            {{ session('status')
            ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
            : 'bg-red-50 border-red-200 text-red-800' }}">

                <div>
                    <p class="text-sm font-semibold">
                        {{ session('status') ? __('pending.success') : __('pending.error') }}
                    </p>

                    <p class="text-xs mt-1">
                        {{ session('status') ?? session('error') }}
                    </p>
                </div>

                <button @click="show = false" class="text-sm font-medium opacity-70 hover:opacity-100">
                    ✕
                </button>

            </div>
        </div>
    @endif

    <div class="px-6 pb-10  min-h-screen">
        <div class="max-w-6xl mx-auto space-y-3">

            @forelse($pendingInvoiceRequests as $request)

                    <div class="bg-white border border-slate-200 rounded-xl px-5 py-4 shadow-sm hover:shadow transition">
                        <!-- Top Row -->
                        <div class="flex items-start justify-between gap-4">

                            <div class="min-w-0">
                                <h2 class="text-sm font-semibold text-slate-800 truncate">
                                    {{ $request->company_name ?? 'No Company Name' }}
                                </h2>

                                <p class="text-xs text-slate-500 truncate">
                                    {{ $request->user_email }}
                                </p>

                                <p class="text-[11px] text-slate-400 mt-1">
                                    {{ $request->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 text-[11px] font-medium rounded-full
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                {{ $request->is_approved
                ? 'bg-emerald-100 text-emerald-700'
                : 'bg-amber-100 text-amber-700' }}">
                                {{ $request->is_approved ? __('pending.approved') : __('pending.pending')}}
                            </span>
                        </div>
                        <div class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">

                            <!-- Total -->
                            @if(isset($request->total))
                                <div class="bg-slate-50 rounded-lg p-2 border border-slate-100">
                                    <p class="text-slate-400">{{ __('pending.total') }}</p>
                                    <p class="font-semibold text-slate-900 text-sm">
                                        {{ number_format($request->total, 2) }}
                                        {{ $request->currency_name ?? '' }}
                                    </p>
                                </div>
                            @endif

                            <!-- Tax -->
                            @if(isset($request->total_tax))
                                <div class="bg-slate-50 rounded-lg p-2 border border-slate-100">
                                    <p class="text-slate-400">{{ __('pending.tax') }}</p>
                                    <p class="font-semibold text-amber-600 text-sm">
                                        + {{ number_format($request->total_tax, 2) }}
                                    </p>
                                </div>
                            @endif

                            <!-- Currency -->
                            @if(isset($request->currency_name))
                                <div class="bg-slate-50 rounded-lg p-2 border border-slate-100">
                                    <p class="text-slate-400">{{ __('pending.currency') }}</p>
                                    <p class="font-semibold text-slate-900 text-sm">
                                        {{ $request->currency_name }}
                                    </p>
                                </div>
                            @endif

                            <!-- Due Status -->
                            @if(isset($request->is_due))
                                        <div class="bg-slate-50 rounded-lg p-2 border border-slate-100">
                                            <p class="text-slate-400">{{ __('pending.due_status') }}</p>

                                            <span class="inline-flex mt-1 px-2 py-0.5 text-[11px] font-medium rounded-full
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            {{ $request->is_due
                                ? 'bg-red-100 text-red-700'
                                : 'bg-emerald-100 text-emerald-700' }}">

                                                {{ $request->is_due ? __('pending.due') : __('pending.not_due') }}

                                            </span>
                                        </div>
                            @endif

                            <!-- Link -->
                            @if(isset($request->invoice_link))
                                <div class="bg-slate-50 rounded-lg p-2 border border-slate-100 flex flex-col justify-between">

                                    <p class="text-slate-400">{{ __('pending.document') }}</p>

                                    <a href="{{ $request->invoice_link }}" target="_blank"
                                        class="mt-1 inline-flex items-center gap-1 text-blue-600 font-medium text-sm hover:underline">

                                        {{ __('pending.view_document') }}

                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.828 10.172a4 4 0 015.656 5.656l-3 3a4 4 0 01-5.656-5.656m-3-3l3-3a4 4 0 015.656 5.656" />
                                        </svg>

                                    </a>

                                </div>
                            @endif

                            <!-- Note -->
                            @if(!empty($request->note))
                                <div class="col-span-2 bg-slate-50 rounded-lg p-2 border border-slate-100">
                                    <p class="text-slate-400">{{ __('pending.note') }}</p>
                                    <p class="text-slate-700 text-sm">
                                        {{ $request->note }}
                                    </p>
                                </div>
                            @endif

                        </div>


                        <div class="mt-4 flex items-center gap-1">
                            <!-- Action Row -->
                            @if(!$request->is_approved)
                                <form
                                    action="{{ route('expenses.pending.update', ['locale' => app()->getLocale(), 'pendingInvoiceRequest' => $request->id]) }}"
                                    x-data="{ action: '',paymentMode: '' }" class="w-100" method="POST" >
                                    @method('PATCH')
                                    @csrf
                                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                                    <select name="category" x-model="action"
                                        class="text-xs rounded-lg border-slate-300 shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">

                                        <option value="">{{ __('pending.select_category') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id ?? '' }}">{{ $category->name ?? '' }}</option>
                                        @endforeach

                                    </select>

                                    <select name="payment_mode" x-model="paymentMode"
                                        class="text-xs rounded-lg border-slate-300 shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500">

                                        <option value="">{{ __('pending.select_payment_mode') }}</option>
                                        @foreach ($payment_modes as $mode)
                                            <option value="{{ $mode->id ?? '' }}">{{ $mode->name ?? '' }}</option>
                                        @endforeach

                                    </select>
                                    <button type="submit" x-show="action !== '' && paymentMode !== ''" x-transition x-cloak
                                        class="px-4 py-1.5 bg-teal-600 text-white text-xs font-semibold rounded-lg hover:bg-teal-700 active:scale-[.97] transition">
                                        {{ __('pending.confirm') }}
                                    </button>
                                </form>
                            @endif

                            <form
                                action="{{ route('expenses.pending.destroy', ['locale' => app()->getLocale(), 'pendingInvoiceRequest' => $request->id]) }}"
                                method="POST" class="w-100" x-data="{ open: false }">
                                @method('DELETE')
                                @csrf

                                <!-- Decline Button -->
                                <button type="button" @click="open = true"
                                    class="px-4 py-1.5 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700 active:scale-[.97] transition">
                                    {{ __('pending.decline') }}
                                </button>

                                <!-- Dialog -->
                                <div x-show="open" x-cloak
                                    class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

                                    <div @click.away="open = false" class="bg-white w-80 rounded-xl shadow-lg p-5">

                                        <h2 class="text-sm font-semibold text-slate-800">
                                            {{ __('pending.confirm_decline') }}
                                        </h2>

                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ __('pending.are_you_sure_decline') }}
                                        </p>

                                        <div class="flex justify-end gap-2 mt-4">

                                            <button type="button" @click="open = false"
                                                class="px-3 py-1.5 text-xs bg-slate-200 rounded-lg hover:bg-slate-300">
                                                {{ __('pending.cancel') }}
                                            </button>

                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700">
                                                {{ __('pending.confirm') }}
                                            </button>

                                        </div>

                                    </div>
                                </div>

                            </form>
                        </div>



                        @if(empty($categories) || (is_object($categories) && $categories->isEmpty()))

                            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">

                                <div class="flex items-start justify-between gap-4">

                                    <div>
                                        <h3 class="text-sm font-semibold text-amber-800">
                                            {{ __('pending.no_categories_found') }}
                                        </h3>

                                        <p class="mt-1 text-xs text-amber-700">
                                            {{ __('pending.no_categories_description') }}
                                        </p>
                                    </div>

                                    <a href="{{ route('expenses.category.create', ['locale' => app()->getLocale()]) }}"
                                        class="shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                bg-amber-600 text-white hover:bg-amber-700 transition">

                                        {{ __('pending.create_category') }}

                                    </a>

                                </div>

                            </div>

                        @endif

                        </form>
                    </div>

            @empty
                <div class="text-center py-16 text-slate-400 text-sm">
                    {{ __('pending.no_pending_requests') }}
                </div>
            @endforelse

            <!-- Pagination -->
            <div class="pt-4">
                {{ $pendingInvoiceRequests->links() }}
            </div>

        </div>
    </div>
</x-app-layout>