<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 p-5">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">Settings</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your account, business, security, and preferences.</p>
            </div>

            @if (session('status'))
                <div
                    class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="text-sm font-semibold text-red-800 mb-2">Please fix the following errors</p>
                    <ul class="space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-red-500"></span>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </x-slot>
<div class="min-h-screen py-6"
     x-data="{
        active: @js(session()->get('current_page') ?? 'profile'),
        action: null,
        showResetSuccess: @js(session()->has('reset_success')),
     }">

        {{-- Reset success modal --}}
        <div x-show="showResetSuccess" x-transition.opacity x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div x-show="showResetSuccess" x-transition
                class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
                <div class="bg-gradient-to-r from-teal-500 to-emerald-500 p-6 text-white">
                    <h3 class="text-lg font-bold">Account Reset Successful</h3>
                    <p class="mt-1 text-sm text-white/80">Your account is now fresh and ready.</p>
                </div>
                <div class="p-6">
                    <button @click="showResetSuccess = false"
                        class="w-full rounded-xl bg-teal-600 px-4 py-3 text-sm font-semibold text-white hover:bg-teal-700 transition">
                        Continue
                    </button>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- NAV banner (Hungary) --}}
            @if (auth()->user()->country === 100 && !auth()->user()->nav)
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 flex gap-4">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-amber-900">{{ __('invoice.nav_banner_title') }}</p>
                        <p class="mt-1 text-sm text-amber-700">{{ __('invoice.nav_banner_desc_1') }}
                            <strong>Hungary</strong>. {{ __('invoice.nav_banner_desc_2') }}</p>
                        <a href="#" @click.prevent="active = 'nav'"
                            class="mt-3 inline-flex items-center rounded-lg bg-amber-500 px-3 py-1.5 text-sm font-medium text-white hover:bg-amber-600 transition">
                            {{ __('invoice.nav_banner_settings') }}
                        </a>
                    </div>
                </div>
            @endif

            <div class="flex gap-6 items-start">

                {{-- ── SIDEBAR ── --}}
                <aside class="hidden lg:block w-52 shrink-0">
                    <nav class="sticky top-6 space-y-0.5">

                        @php
                            $navItem = fn($key, $label, $icon) => "
                                <button @click=\"active = '{$key}'\"
                                    :class=\"active === '{$key}' ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800'\"
                                    class='flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition'>
                                    {$icon}
                                    {$label}
                                </button>
                            ";
                        @endphp

                        <button @click="active = 'profile'"
                            :class="active === 'profile' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profile
                        </button>

                        <button @click="active = 'security'"
                            :class="active === 'security' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Security
                        </button>

                        @if (!auth()->user()->is_partner)
                            <button @click="active = 'business'"
                                :class="active === 'business' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                    'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Business
                            </button>
                        @endif

                        <button @click="active = 'invoice'"
                            :class="active === 'invoice' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v7.5m2.25-6.466a9.016 9.016 0 0 0-3.461-.203c-.536.072-.974.478-1.021 1.017a4.559 4.559 0 0 0-.018.402c0 .464.336.844.775.994l2.95 1.012c.44.15.775.53.775.994 0 .136-.006.27-.018.402-.047.539-.485.945-1.021 1.017a9.077 9.077 0 0 1-3.461-.203M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            Invoicing
                        </button>

                        <button @click="active = 'currency'"
                            :class="active === 'currency' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            Currency
                        </button>

                        @if (!auth()->user()->is_partner)
                            <button @click="active = 'tax'"
                                :class="active === 'tax' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                    'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V13.5zm0 2.25h.008v.008H8.25v-.008zm0 2.25h.008v.008H8.25V18zm2.498-6.75h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V13.5zm0 2.25h.007v.008h-.007v-.008zm0 2.25h.007v.008h-.007V18zm2.504-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zm0 2.25h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V18zm2.498-6.75h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V13.5zM8.25 6h7.5v2.25h-7.5V6zM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" />
                                </svg>
                                Tax &amp; Categories
                            </button>
                        @endif

                        <button @click="active = 'team'"
                            :class="active === 'team' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Team
                        </button>


                        <button @click="active = 'mcp'"
                            :class="active === 'mcp' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
</svg>

                            MCP connections
                        </button>

                        @if (!auth()->user()->is_partner)
                            @if (auth()->user()->country === 100)
                                <button @click="active = 'nav'"
                                    :class="active === 'nav' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                        'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    NAV
                                </button>
                            @endif

                            @if (auth()->user()->isDenmark())
                            <button @click="active = 'economic'"
                                :class="active === 'economic' ? 'bg-slate-100 text-slate-900 font-semibold' :
                                    'text-slate-600 hover:bg-slate-50 hover:text-slate-800'"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                </svg>
                                E-conomic
                            </button>
                            @endif

                            <div class="my-2 border-t border-slate-100"></div>

                            <button @click="active = 'subscription'"
                                :class="active === 'subscription' ? 'bg-emerald-50 text-emerald-700 font-semibold' :
                                    'text-emerald-600 hover:bg-emerald-50'"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Subscription
                            </button>
                        @endif

                        <button @click="active = 'danger'"
                            :class="active === 'danger' ? 'bg-red-50 text-red-700 font-semibold' :
                                'text-red-500 hover:bg-red-50'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            Danger Zone
                        </button>
                    </nav>
                </aside>

                {{-- ── MOBILE TAB BAR ── --}}
                <div class="lg:hidden w-full mb-4 overflow-x-auto">
                    <div class="flex gap-2 pb-1 min-w-max">
                        @foreach (array_filter([
                            ['profile', 'Profile'],
                            ['security', 'Security'],
                            (!auth()->user()->is_partner ? ['business', 'Business'] : null),
                            ['invoice', 'Invoicing'],
                            ['currency', 'Currency'],
                            (!auth()->user()->is_partner ? ['tax', 'Tax & Categories'] : null),
                            ['team', 'Team'],
                            (auth()->user()->isDenmark() && !auth()->user()->is_partner ? ['economic', 'E-conomic'] : null),
                            (!auth()->user()->is_partner ? ['subscription', 'Subscription'] : null),
                            ['danger', 'Danger Zone'],
                        ]) as [$key, $label])
                            <button @click="active = '{{ $key }}'"
                                :class="active === '{{ $key }}' ? 'bg-slate-800 text-white' :
                                    'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                class="whitespace-nowrap rounded-lg px-4 py-2 text-sm font-medium transition">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- ── CONTENT ── --}}
                <div class="flex-1 min-w-0 space-y-6">

                    {{-- PROFILE --}}
                    <div x-show="active === 'profile'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">Profile</h2>
                            <p class="text-sm text-slate-500">Update your name, email and contact details.</p>
                        </div>

                        @include('profile.partials.partner-mode')

                        <div class="mt-6 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    {{-- SECURITY --}}
                    <div x-show="active === 'security'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">Security</h2>
                            <p class="text-sm text-slate-500">Manage your password and two-factor authentication.</p>
                        </div>
                        @include('profile.partials.2fa-form')
                        <div class="mt-6 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                      <div x-show="active === 'invoice'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">Invoicing</h2>
                            <p class="text-sm text-slate-500">Manage your Invoice format.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                            @include('profile.partials.invoicing-form')
                        </div>

                        {{-- Payment Methods --}}
                        <div class="mt-6 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm" x-data="{ showAdd: false }">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">{{ __('Payment Methods') }}</h3>
                                    <p class="text-sm text-slate-500 mt-0.5">{{ __('Manage payment methods shown on invoices.') }}</p>
                                </div>
                                <button @click="showAdd = !showAdd"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    {{ __('Add') }}
                                </button>
                            </div>

                            {{-- Add form --}}
                            <div x-show="showAdd" x-collapse x-cloak class="mb-5 rounded-xl border border-teal-100 bg-teal-50 p-4">
                                <form method="POST" action="{{ route('modes.store', ['locale' => app()->getLocale()]) }}" class="space-y-3">
                                    @csrf
                                    <input type="hidden" name="from" value="settings">
                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-700">{{ __('Name') }} <span class="text-red-500">*</span></label>
                                            <input name="name" type="text" required value="{{ old('name') }}"
                                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm" />
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-700">{{ __('Description') }}</label>
                                            <input name="description" type="text" value="{{ old('description') }}"
                                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm" />
                                        </div>
                                    </div>
                                    <label class="flex items-center gap-2 text-sm text-slate-700">
                                        <input type="checkbox" name="is_default" value="1"
                                            class="rounded border-gray-300 text-teal-600 focus:ring-teal-500"
                                            {{ old('is_default') ? 'checked' : '' }}>
                                        {{ __('Set as default') }}
                                    </label>
                                    <div class="flex gap-2">
                                        <button type="submit"
                                            class="rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 transition">
                                            {{ __('Save') }}
                                        </button>
                                        <button type="button" @click="showAdd = false"
                                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                                            {{ __('Cancel') }}
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- List --}}
                            @if ($payment_modes->isEmpty())
                                <p class="text-sm text-slate-400 text-center py-4">{{ __('No payment methods yet.') }}</p>
                            @else
                                <div class="divide-y divide-slate-100">
                                    @foreach ($payment_modes as $mode)
                                        <div class="flex items-center justify-between py-3" x-data="{ confirm: false }">
                                            <div>
                                                <p class="text-sm font-medium text-slate-800">{{ $mode->name }}</p>
                                                @if ($mode->description)
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $mode->description }}</p>
                                                @endif
                                                @if ($mode->selected_by_default)
                                                    <span class="inline-flex items-center rounded-full bg-teal-50 px-2 py-0.5 text-xs font-medium text-teal-700 mt-1">{{ __('Default') }}</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-3 shrink-0 ml-4">
                                                <a href="{{ route('modes.edit', ['locale' => app()->getLocale(), 'mode' => $mode->id]) }}"
                                                    class="text-sm text-slate-500 hover:text-slate-700 transition">{{ __('Edit') }}</a>
                                                <button @click="confirm = true"
                                                    class="text-sm text-red-500 hover:text-red-700 transition">{{ __('Remove') }}</button>
                                            </div>
                                            <div x-show="confirm" x-cloak
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
                                                <div @click.away="confirm = false"
                                                    class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                                    <h4 class="text-base font-semibold text-slate-900">{{ __('Remove payment method') }}</h4>
                                                    <p class="mt-2 text-sm text-slate-600">{{ __('Are you sure you want to remove') }} <strong>{{ $mode->name }}</strong>?</p>
                                                    <div class="mt-5 flex justify-end gap-3">
                                                        <button @click="confirm = false"
                                                            class="rounded-lg border border-slate-200 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 transition">{{ __('Cancel') }}</button>
                                                        <form method="POST"
                                                            action="{{ route('modes.destroy', ['locale' => app()->getLocale(), 'mode' => $mode->id]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="from" value="settings">
                                                            <button type="submit"
                                                                class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700 transition">{{ __('Remove') }}</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>


                    {{-- BUSINESS --}}
                    @if (!auth()->user()->is_partner)
                        <div x-show="active === 'business'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-slate-900">Business</h2>
                                <p class="text-sm text-slate-500">Manage VAT, company details, and billing settings.
                                </p>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                                @include('profile.partials.vat-user-form')
                            </div>
                        </div>
                    @endif

                    {{-- CURRENCY --}}
                    <div x-show="active === 'currency'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">Currency</h2>
                            <p class="text-sm text-slate-500">Set your default invoice currency and enable additional display currencies.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                            @include('profile.partials.currency-form')
                        </div>
                    </div>

                    {{-- TAX & CATEGORIES --}}
                    @if (!auth()->user()->is_partner)
                        <div x-show="active === 'tax'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-slate-900">Tax &amp; Categories</h2>
                                <p class="text-sm text-slate-500">Manage VAT settings, tax rates, and expense categories.</p>
                            </div>
                            <div class="space-y-6">
                                @include('profile.partials.tax-categories-form')
                            </div>
                        </div>
                    @endif

                    {{-- TEAM --}}
                    <div x-show="active === 'team'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-900">Team</h2>
                            <p class="text-sm text-slate-500">Invite and manage members of your account.</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                            @include('profile.partials.company-users-form')
                        </div>
                    </div>

                    {{-- NAV (Hungary only) --}}
                    @if (!auth()->user()->is_partner && auth()->user()->country === 100)
                        <div x-show="active === 'nav'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-slate-900">{{ __('profile.nav_banner_title') }}
                                </h2>
                                <p class="text-sm text-slate-500">{{ __('profile.nav_banner_subtitle') }}</p>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                                @include('profile.partials.nav-user-form')
                            </div>
                        </div>
                    @endif

                    {{-- E-CONOMIC (Denmark only) --}}
                    @if (!auth()->user()->is_partner && auth()->user()->isDenmark())
                        <div x-show="active === 'economic'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-slate-900">E-conomic</h2>
                                <p class="text-sm text-slate-500">Connect your e-conomic account to sync invoices and
                                    expenses.</p>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                                @include('profile.partials.economic-user-form')
                            </div>
                        </div>
                    @endif

                         <div x-show="active === 'mcp'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-slate-900">MCP connection</h2>
                                <p class="text-sm text-slate-500">Connect using Claude</p>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                                @include('profile.partials.token-generate-form')
                            </div>
                        </div>

                    {{-- SUBSCRIPTION --}}
                    @if (!auth()->user()->is_partner)
                        <div x-show="active === 'subscription'" x-cloak>
                            <div class="mb-6">
                                <h2 class="text-lg font-semibold text-emerald-800">Subscription</h2>
                                <p class="text-sm text-slate-500">Manage your plan and billing.</p>
                            </div>
                            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                                @include('profile.partials.cancel-subscription-form')
                            </div>
                        </div>
                    @endif

                    {{-- DANGER ZONE --}}
                    <div x-show="active === 'danger'" x-cloak>
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-red-700">Danger Zone</h2>
                            <p class="text-sm text-slate-500">Irreversible actions — proceed with caution.</p>
                        </div>
                        <div class="space-y-4">
                            <div
                                class="flex flex-col gap-4 rounded-2xl border border-orange-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="font-semibold text-orange-700">{{ __('profile.reset_account') }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('profile.reset_account_desc') }}</p>
                                </div>
                                <button @click="action = action === 'reset' ? null : 'reset'"
                                    class="shrink-0 rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-orange-600 transition">
                                    {{ __('profile.reset') }}
                                </button>
                            </div>

                            <div x-show="action === 'reset'" x-collapse x-cloak
                                class="rounded-2xl border border-orange-100 bg-white p-6">
                                @include('profile.partials.reset-user-form')
                            </div>

                            <div
                                class="flex flex-col gap-4 rounded-2xl border border-red-200 bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h3 class="font-semibold text-red-700">{{ __('profile.delete_account') }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('profile.delete_account_desc') }}</p>
                                </div>
                                <button @click="action = action === 'delete' ? null : 'delete'"
                                    class="shrink-0 rounded-xl bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700 transition">
                                    {{ __('profile.delete_user') }}
                                </button>
                            </div>

                            <div x-show="action === 'delete'" x-collapse x-cloak
                                class="rounded-2xl border border-red-100 bg-white p-6">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>
                    </div>

                </div>{{-- end content --}}
            </div>{{-- end flex --}}
        </div>
    </div>
</x-app-layout>
