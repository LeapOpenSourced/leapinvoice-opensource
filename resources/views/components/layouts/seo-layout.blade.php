<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="{{ $robots }}">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="{{ config('branding.name') }}">

    <link rel="canonical" href="{{ $canonical }}" />

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('branding.name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">
    <meta property="og:image" content="{{ $ogImage ?? \App\Support\Branding::socialImage() }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage ?? \App\Support\Branding::socialImage() }}">


    @if (config('app.analytics.google_site_verification'))
    <meta name="google-site-verification" content="{{ config('app.analytics.google_site_verification') }}" />
    @endif

    @include('partials.brand-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($structuredData)
        <script type="application/ld+json">{!! $structuredData !!}</script>
    @endif

    @stack('head')
</head>

<body class="antialiased text-gray-900 bg-white min-h-screen">

    <nav class="border-b border-gray-100 bg-white/80 backdrop-blur-lg sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing', ['locale' => app()->getLocale()]) }}"
                class="text-2xl font-bold text-gray-900 hover:opacity-80 transition">
                <x-brand-wordmark accent="text-teal-600" />
            </a>
            @if (config('branding.marketing_site'))
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">Invoice generator</a>
                <a href="{{ url('/' . app()->getLocale() . '/vat-calculator') }}"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">VAT calculator</a>
                <a href="{{ url('/blog') }}"
                    class="text-sm font-medium text-gray-600 hover:text-teal-600 transition">Blog</a>
            </div>
            @endif
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard', ['locale' => app()->getLocale()]) }}"
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-medium shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                        class="hidden sm:inline text-sm text-gray-600 hover:text-teal-600 font-medium">Sign in</a>
                    <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                        class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-medium shadow-sm transition">
                        Get started free
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-gray-400 mt-20">
        <div class="max-w-6xl mx-auto px-6 py-12">
            @if (config('branding.marketing_site'))
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="text-xl font-bold text-white mb-3"><x-brand-wordmark accent="text-teal-400" /></div>
                    <p class="text-sm text-gray-400 max-w-sm leading-relaxed">
                        Modern invoicing, expense tracking, and VAT reporting for freelancers and small businesses across Europe.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm">Free tools</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('public.invoices.create', ['locale' => app()->getLocale()]) }}" class="hover:text-teal-400 transition">Invoice generator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/vat-calculator') }}" class="hover:text-teal-400 transition">VAT calculator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/late-payment-interest-calculator') }}" class="hover:text-teal-400 transition">Late payment calculator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/freelance-hourly-rate-calculator') }}" class="hover:text-teal-400 transition">Freelance rate calculator</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-3 text-sm">Compare</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/' . app()->getLocale() . '/best-invoice-software') }}" class="hover:text-teal-400 transition">Best invoice software</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/free-invoice-software') }}" class="hover:text-teal-400 transition">Free invoice software</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/invoice-generator') }}" class="hover:text-teal-400 transition">Invoice generator</a></li>
                        <li><a href="{{ url('/' . app()->getLocale() . '/multi-currency-invoicing') }}" class="hover:text-teal-400 transition">Multi-currency invoicing</a></li>
                        <li><a href="{{ url('/blog') }}" class="hover:text-teal-400 transition">Blog</a></li>
                    </ul>
                </div>
            </div>
            @endif
            <div class="border-t border-gray-800 pt-6 text-xs text-center text-gray-500">
                © {{ date('Y') }} {{ config('branding.name') }}. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
