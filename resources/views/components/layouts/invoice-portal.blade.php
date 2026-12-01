<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('branding.name') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    {{-- Scripts --}}
    @include('partials.brand-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-teal-950 text-slate-100 antialiased">

    {{-- Background --}}
    <div class="fixed inset-0 -z-10 overflow-hidden">

        {{-- Grid --}}
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,#1e293b20_1px,transparent_1px),linear-gradient(to_bottom,#1e293b20_1px,transparent_1px)] bg-[size:40px_40px]">
        </div>

        {{-- Glow Top --}}
        <div class="absolute right-0 top-0 h-[500px] w-[500px] rounded-full bg-emerald-500/10 blur-3xl">
        </div>

        {{-- Glow Bottom --}}
        <div class="absolute bottom-0 left-0 h-[450px] w-[450px] rounded-full bg-cyan-500/10 blur-3xl">
        </div>

        {{-- Noise --}}
        <div class="absolute inset-0 opacity-[0.015]"
            style="background-image:url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2220%22 height=%2220%22 viewBox=%220 0 20 20%22%3E%3Cg fill=%22white%22 fill-opacity=%221%22%3E%3Ccircle cx=%223%22 cy=%223%22 r=%221%22/%3E%3C/g%3E%3C/svg%3E');">
        </div>
    </div>

    {{-- HEADER --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/80 backdrop-blur-xl">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex h-16 items-center justify-between">

                {{-- LEFT --}}
                <div class="flex min-w-0 items-center gap-3">

                    {{-- Logo/Icon --}}
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-700 bg-slate-900 shadow-lg shadow-black/20">

                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                        </svg>
                    </div>

                    {{-- Text --}}
                    <div class="min-w-0">

                        <div class="flex items-center gap-2">

                            <h1 class="truncate text-sm font-bold tracking-tight text-slate-900 sm:text-base">
                                Invoice Portal
                            </h1>

                            <span
                                class="hidden items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-emerald-400 sm:inline-flex">
                                Public
                            </span>
                        </div>

                        <p class="truncate text-xs text-slate-400">
                            Secure invoice viewing and payment overview
                        </p>
                    </div>
                </div>

                {{-- RIGHT --}}
                <div class="flex items-center gap-2">

                    {{ $actions ?? '' }}

                    {{-- Status --}}
                    <div
                        class="hidden items-center gap-2 rounded-2xl border border-slate-700 bg-slate-900 px-3 py-2 lg:flex">

                        <div class="relative flex h-2 w-2">
                            <span
                                class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-500 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                        </div>

                        <span class="text-xs font-semibold text-slate-300">
                            Secure Access
                        </span>
                    </div>

                    {{-- Language Switcher (standalone control) --}}
                    <div class="hidden lg:flex">
                        <div class="rounded-2xl    px-2 py-1 ">
                            <x-locale-switcher />
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </header>

    {{-- MAIN --}}
    <main class="relative">
        {{ $slot }}
    </main>

</body>

</html>