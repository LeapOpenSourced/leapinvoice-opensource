<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — {{ config('branding.name') }}</title>

    @include('partials.brand-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .hero-gradient {
            background: linear-gradient(135deg, rgb(var(--brand-50)) 0%, rgb(var(--brand-100)) 25%, rgb(var(--brand-200)) 50%, rgb(var(--brand-100)) 75%, rgb(var(--brand-50)) 100%);
            background-size: 400% 400%;
            animation: heroShift 20s ease infinite;
        }

        @keyframes heroShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }
    </style>
</head>

<body class="antialiased text-gray-900">

    {{-- Minimal Navbar --}}
    <nav class="absolute top-0 inset-x-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}" class="text-2xl font-bold text-gray-900">
                <x-brand-wordmark accent="text-teal-600" />
            </a>
        </div>
    </nav>

    {{-- Error Hero --}}
    <section class="hero-gradient min-h-screen flex items-center justify-center text-center px-6">

        <div class="max-w-xl">
            <div class="text-7xl font-extrabold text-teal-600 mb-4">
                @yield('code')
            </div>

            <h1 class="text-3xl sm:text-4xl font-bold mb-4">
                @yield('title')
            </h1>

            <p class="text-gray-600 text-lg mb-8">
                @yield('message')
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow transition">
                    {{ __('Go Home') }}
                </a>

                <button onclick="history.back()"
                    class="px-6 py-3 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl font-semibold">
                    {{ __('Go Back') }}
                </button>
            </div>
        </div>

    </section>

</body>

</html>