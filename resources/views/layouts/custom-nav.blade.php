@php
    $user = auth()->user();

    $isPro = $user->is_pro;
    $is_cancelling = $user->subscription_ends_at != null;

@endphp

<div class="flex flex-col mb-8 hidden lg:flex gap-2">

    {{-- 🔔 Cancellation notice --}}
    @if ($is_cancelling)
        <div class="text-xs text-orange-500 font-medium">
            {{ __('nav.auto_cancels_on') }} {{ \Carbon\Carbon::parse($user->subscription_ends_at)->format('F d, Y') }}
        </div>
    @endif

    <div class="flex items-center gap-3">

        <div class="w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                </path>
            </svg>
        </div>

        <div class="flex flex-col leading-tight">
            <h1 class="text-lg font-semibold">LeapInvoice</h1>

            @if ($isPro)
                <span class="text-xs font-semibold text-teal-400">
                    {{ __('nav.pro_plan') }}
                </span>
            @else
                <span class="text-xs text-slate-400">
                    {{ __('nav.free_plan') }}
                </span>
            @endif


        </div>


    </div>
    @if ($user->is_partner)
        <div
            class="mt-2 px-3 py-2 rounded-lg bg-gradient-to-r from-blue-500/20 to-indigo-500/20 border border-blue-500/30">

            <div class="text-xs font-semibold text-blue-300 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                    <path fill-rule="evenodd"
                        d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z"
                        clip-rule="evenodd" />
                </svg>

                {{ __('nav.partner_mode') }}
            </div>

            <div class="text-[11px] text-blue-200/80 mt-1">
                {{ __('nav.partner_mode_desc') }}
            </div>

        </div>
    @endif
</div>
@if (!($isPro ?? false) && !auth()->user()->is_partner)
    <div
        class="mb-4 p-3 rounded-xl bg-gradient-to-r from-yellow-500/20 to-orange-500/20 border border-yellow-500/30 text-yellow-200">

        <div class="text-sm font-semibold mb-1">
            {{ __('nav.upgrade_pro') }}
        </div>

        <div class="text-xs text-yellow-100/80 mb-3">
            {{ __('nav.pro_desc') }}
        </div>

        <a href="{{ route('billing.plans') }}"
            class="inline-flex items-center justify-center w-full px-3 py-2 text-sm font-semibold bg-yellow-500 text-black rounded-lg hover:bg-yellow-400 transition">
            {{ __('nav.upgrade_now') }}
        </a>

    </div>
@endif
<nav class="space-y-1">
    <div class=" w-100 text-gray-700 mb-2">
        <x-locale-switcher style="sidebar" />
    </div>
    @if ($user->super_admin)
        <a href="{{ route('admin.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('admin.index') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }} ">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
            </svg>

            {{ __('nav.admin') }}

        </a>
        <a href="{{ route('admin.analytics', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition
                   {{ request()->routeIs('admin.analytics') ? 'bg-slate-800 text-teal-400' : 'text-slate-300' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
            </svg>
            Analytics
        </a>
    @endif

    @if ($user->super_admin)
        <a href="{{ route('clients.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                                                                          {{ request()->routeIs('clients.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd"
                    d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z"
                    clip-rule="evenodd" />
                <path
                    d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
            </svg>


            {{ __('nav.clients') }}
        </a>
    @endif

    @if (!$user->is_partner)

        <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }} ">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                </path>
            </svg>
            {{ __('nav.dashboard') }}

        </a>

        <a href="{{ route('customers.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('customers.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
            </svg>

            {{ __('nav.customers') }}
        </a>

        <a href="{{ route('expenses.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition
                                                                                                                                                                                   {{ request()->routeIs('expenses.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300' }}">

            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                    </path>
                </svg>

                <span>{{ __('nav.expenses') }}</span>
            </div>



            <!-- Badge -->
            @if ($pendingInvoiceRequestsCount > 0)
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-yellow-500/20 text-yellow-400">
                    {{ __('nav.pending') }} {{ $pendingInvoiceRequestsCount }}
                </span>
            @endif

        </a>

 

        <a href="{{ route('invoices.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('invoices.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">

            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>

                <span>{{ __('nav.invoices') }}</span>
            </div>

        </a>

        <a href="{{ route('credits.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('credits.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>


            {{ __('nav.credits') }}

        </a>

        @if (auth()->user()->tax_on)
            <a href="{{ route('vats.index', ['locale' => app()->getLocale()]) }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                                                                                                                                                                          {{ request()->routeIs('vats.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                </svg>

                {{ __('nav.vats') }}
            </a>
        @endif

        <a href="{{ route('template.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                              {{ request()->routeIs('template.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
            </svg>

            {{ __('nav.templates') }}
        </a>

        @if ($isPro || $user->super_admin)
            <a href="{{ route('bank_statements.index', ['locale' => app()->getLocale()]) }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition
                                                                                                                                                                                                                                                                                                                                                                                                                       {{ request()->routeIs('bank_statements.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300' }}">
            @else
                <div
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-500 cursor-not-allowed opacity-50">
        @endif

        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
        </svg>

        {{ __('nav.bank_statements') }}

        @if ($isPro || $user->super_admin)
            </a>
        @else
            </div>
        @endif
    @else
        <a href="{{ route('clients.index', ['locale' => app()->getLocale()]) }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg  hover:bg-slate-800 transition
                                                                                                                                                                                                          {{ request()->routeIs('clients.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300 ' }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path fill-rule="evenodd"
                    d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z"
                    clip-rule="evenodd" />
                <path
                    d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
            </svg>


            {{ __('nav.clients') }}
        </a>

        <a href="{{ route('client-requests.index', ['locale' => app()->getLocale()]) }}"
            class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition
                                                                                                            {{ request()->routeIs('client-requests.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300' }}">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
                <path
                    d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
            </svg>

            @if (auth()->user()->client_invitations()->exists())
                <span class="absolute right-2 top-2 flex h-3 w-3">

                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75">
                    </span>

                    <span class="relative inline-flex h-3 w-3 rounded-full bg-red-500">
                    </span>

                </span>
            @endif

            {{ __('nav.clients_requests') }}
        </a>
    @endif

    @if (Route::has('profile.support.tickets'))
    <a href="{{ route('profile.support.tickets', ['locale' => app()->getLocale()]) }}"
        class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 transition
                                                                                                            {{ request()->routeIs('profile.support.*') ? 'bg-slate-800 text-teal-400' : 'text-slate-300' }}">

        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
        </svg>


        {{ __('nav.support') }}
    </a>
    @endif


</nav>
