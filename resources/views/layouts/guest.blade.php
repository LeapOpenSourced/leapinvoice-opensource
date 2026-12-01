<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('branding.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @include('partials.brand-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 relative">

    <div class="min-h-screen flex items-center justify-center
               bg-gradient-to-br from-teal-50 via-white to-teal-100
               px-6 py-12">

        <div class="w-full max-w-3xl">
            <div class="right-0 p-5 fixed top-0">
                <x-locale-switcher />
            </div>

            <!-- Brand -->
            <div class="text-center mb-8">
                <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}" 
                   class="inline-block hover:opacity-80 transition">
                    <div class="text-3xl font-bold tracking-tight text-gray-900">
                        <x-brand-wordmark accent="text-teal-600" />
                    </div>
                </a>
                <p class="mt-2 text-gray-500">
                    Create Professional Invoices Instantly
                </p>
            </div>

            <!-- Free Generator CTA -->
            <div x-data="{ open: true }" x-show="open" x-transition.opacity.duration.200 class="fixed bottom-4 right-4 z-50 max-w-[260px] rounded-[20px] border border-teal-200/70 bg-gradient-to-r from-teal-50 via-white to-emerald-50 px-4 py-3 shadow-[0_12px_35px_-18px_rgba(13,148,136,0.35)] sm:bottom-6 sm:right-6">
                <button type="button" @click="open = false" class="absolute right-2 top-2 rounded-full p-1 text-slate-400 transition hover:bg-white hover:text-slate-600" aria-label="Hide quick invoice prompt">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <div class="flex flex-col gap-2 pr-5">
                    <p class="text-sm font-semibold text-gray-900">Quick invoice?</p>
                    <p class="text-xs leading-relaxed text-gray-600">Try our free generator — no sign-up required.</p>
                    <a href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}"
                        class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-teal-600 px-3 py-2 text-sm font-semibold text-white shadow-md shadow-teal-600/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-teal-700 hover:shadow-lg">
                        Try Free
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Card -->
            <div class="  px-5 py-5 sm:px-6 sm:py-6">
                {{ $slot }}
            </div>

        </div>
    </div>


</body>

</html>
