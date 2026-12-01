<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

</head>



<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.partials.impersonate')
        <main>
            <div class="flex min-h-screen">

                <!-- Sidebar for desktop -->
                <aside class="hidden lg:flex lg:flex-col w-64 bg-slate-900 text-white p-6 flex-shrink-0 ">
                    @include('layouts.custom-nav')
                </aside>

                <section x-data="{ sidebarOpen: false }">
                    <!-- Mobile top bar for toggling sidebar -->
                    <div
                        class="lg:hidden flex items-center justify-between bg-slate-900 text-white p-4 w-full top-0 z-10 fixed">
                        <h1 class="font-semibold text-lg">LeapInvoice</h1>
                        <button @click="sidebarOpen = true" class="p-2 bg-teal-500 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                    <!-- Mobile sidebar slide-over -->
                    <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" x-cloak
                        @click="sidebarOpen = false">
                    </div>
                    <aside x-show="sidebarOpen" x-cloak x-transition:enter="transition transform duration-200"
                        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                        x-transition:leave="transition transform duration-200" x-transition:leave-start="translate-x-0"
                        x-transition:leave-end="-translate-x-full"
                        class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white p-6 lg:hidden overflow-y-auto">

                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h1 class="text-lg font-semibold">LeapInvoice</h1>
                            </div>
                            <button @click="sidebarOpen = false" class="p-2 bg-gray-700 rounded-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Mobile nav links -->
                        @include('layouts.custom-nav')
                        <!-- Divider -->
                        <div class="border-t border-gray-700 my-4"></div>

                        <!-- Mobile profile/settings links -->
                        <div class="space-y-2">
                            <a href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                                class="block px-3 py-2 rounded-lg hover:bg-gray-800 transition">
                                {{ __('nav.profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-3 py-2 rounded-lg hover:bg-red-600/20 text-red-400 hover:text-red-300 transition">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </aside>
                </section>
                <!-- Main content + right sidebar -->
                <div class="flex flex-col w-full mt-[70px] lg:mt-0">
                    {{-- Identification Alert for Authenticated Users --}}
                    @auth
                        @if ((auth()->user()->identification === null || auth()->user()->identification === '') && !auth()->user()->is_partner)
                            <div class="mb-4 px-4 py-3 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700"
                                role="alert">
                                <p class="font-semibold">{{ __('banner.action_required') }}</p>
                                <p>{{ __('banner.action_desc1') }} <a
                                        href="{{ route('profile.edit', ['locale' => app()->getLocale()]) }}"
                                        class="underline text-yellow-800 hover:text-yellow-900">{{ __('banner.action_target1') }}</a>.{{ __('banner.action_desc2') }}
                                </p>
                            </div>
                        @endif

                        @include('layouts.partials.loggers')

                    @endauth

                    <div class="w-full p-2 mb-2">
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    {{ $slot }}
                </div>
                @if (!auth()->user()->onboarding_completed)
                    <div data-page="dashboard-onboarding" id="dashboard-onboarding"></div>
                @endif
                @livewire('global-notifications')
                <!-- Right user settings -->
                @include('layouts.user-settings')

            </div>
        </main>

    </div>
    @livewireScripts
</body>

</html>
