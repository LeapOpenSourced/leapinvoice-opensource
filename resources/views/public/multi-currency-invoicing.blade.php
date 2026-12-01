@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/multi-currency-invoicing");
    $title = 'Multi-Currency Invoice — Bill Clients in 30+ Currencies | LeapInvoice';
    $description = 'Send a multi-currency invoice in EUR, USD, GBP, DKK and 30+ more. Live FX rates, VAT handling, and instant PDF — free to start, no card required.';

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Multi-currency invoicing', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name' => 'LeapInvoice Multi-Currency Invoicing',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock'],
                'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => '4.9', 'ratingCount' => '250'],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    ['@type' => 'Question', 'name' => 'Which currencies can I invoice in?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'EUR, USD, GBP, DKK, SEK, NOK, HUF, PLN, CHF, JPY, AUD, CAD and 20+ more — all major currencies your international clients use.']],
                    ['@type' => 'Question', 'name' => 'Do you handle exchange rates automatically?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. Every multi-currency invoice records the exchange rate on the invoice date, so your bookkeeping stays clean and your tax authority is happy.']],
                    ['@type' => 'Question', 'name' => 'Can I invoice in a different currency to each client?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes — set a preferred currency per client, or override per invoice. Your account currency stays fixed for reporting.']],
                    ['@type' => 'Question', 'name' => 'Does it work for freelancers and small businesses?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. LeapInvoice is built for freelancers, consultants and small businesses billing international clients. Free tier available, no card required.']],
                ],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.seo-layout
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :structuredData="$structured">

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-12">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-xs font-semibold mb-6">
                30+ currencies · Live FX rates · Free to start
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Multi-currency invoicing<br class="hidden sm:inline">for international clients
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Send a professional invoice in your client's currency — EUR, USD, GBP, DKK, SEK, PLN, HUF and 25+ more. Live exchange rates and clean bookkeeping, without the FX headache.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('register', ['locale' => $locale]) }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                    Start invoicing free
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white hover:bg-gray-50 text-gray-800 border border-gray-200 rounded-xl font-semibold transition">
                    Try the free generator
                </a>
            </div>
            <p class="mt-4 text-sm text-gray-500">No card required · Cancel anytime</p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-10 text-center">Everything you need for cross-border invoicing</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    ['30+ currencies', 'Bill in EUR, USD, GBP, DKK, SEK, NOK, HUF, PLN, CHF, JPY, AUD, CAD, and more.'],
                    ['Live exchange rates', 'Every invoice records the FX rate on the invoice date — your bookkeeping stays clean.'],
                    ['VAT & reverse charge', 'Handles EU reverse-charge invoices, non-EU zero-rating, and country-specific tax fields.'],
                    ['Per-client currency', 'Set a preferred currency per client. Reporting stays consistent in your account currency.'],
                    ['Instant PDF', 'Professional PDF invoice with your logo, ready to email — in the currency your client expects.'],
                    ['Multi-language', 'Send invoices in English, Danish, German, French, Spanish, Dutch and more — matched to your client.'],
                ] as [$head, $body])
                    <div class="p-6 bg-white rounded-2xl border border-gray-100 shadow-sm">
                        <h3 class="font-bold text-gray-900 mb-2">{{ $head }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4 text-center">How multi-currency invoicing works</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-10">Bill in the currency your client actually uses — get paid faster, without leaking margin to FX.</p>
            <ol class="grid md:grid-cols-4 gap-6">
                @foreach ([
                    ['1', 'Set your default currency', 'Pick the currency you keep books in — EUR, USD, GBP or any other.'],
                    ['2', 'Add international clients', 'Each client can have their own preferred billing currency.'],
                    ['3', 'Issue the invoice', 'Line items in the client\'s currency; totals convert automatically using live FX.'],
                    ['4', 'Get paid & reconcile', 'Payment lands in your bank — the invoice keeps the original FX record for tax.'],
                ] as [$num, $head, $body])
                    <li class="text-center">
                        <div class="w-14 h-14 mx-auto mb-4 bg-teal-100 text-teal-700 rounded-2xl flex items-center justify-center text-2xl font-extrabold">{{ $num }}</div>
                        <h3 class="font-bold text-gray-900 mb-2">{{ $head }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4 text-center">Currencies supported</h2>
            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-10">Send a multi-currency invoice in any of these — and 20+ more.</p>
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 max-w-3xl mx-auto">
                @foreach ([
                    ['EUR', 'Euro'], ['USD', 'US Dollar'], ['GBP', 'British Pound'],
                    ['DKK', 'Danish Krone'], ['SEK', 'Swedish Krona'], ['NOK', 'Norwegian Krone'],
                    ['PLN', 'Polish Złoty'], ['HUF', 'Hungarian Forint'], ['CHF', 'Swiss Franc'],
                    ['JPY', 'Japanese Yen'], ['AUD', 'Australian Dollar'], ['CAD', 'Canadian Dollar'],
                ] as [$code, $name])
                    <div class="p-3 bg-gray-50 rounded-xl text-center">
                        <div class="text-sm font-bold text-teal-700">{{ $code }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ $name }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                @foreach ([
                    ['Which currencies can I invoice in?', 'EUR, USD, GBP, DKK, SEK, NOK, HUF, PLN, CHF, JPY, AUD, CAD and 20+ more.'],
                    ['Do you handle exchange rates automatically?', 'Yes. Every invoice records the exchange rate on the invoice date, so your bookkeeping stays clean and your tax authority is happy.'],
                    ['Can I invoice in a different currency for each client?', 'Yes — set a preferred currency per client, or override per invoice.'],
                    ['Does it work for EU reverse-charge VAT?', 'Yes. Reverse-charge invoices, non-EU zero-rated invoices, and country-specific tax fields are all supported.'],
                    ['Is there a free plan?', 'Yes. Free to start, no card required. Upgrade only if you need higher volume or advanced features.'],
                    ['I just need one quick multi-currency invoice — can I skip signup?', 'Yes — use the <a href="' . route('public.invoices.create', ['locale' => $locale]) . '" class="text-teal-600 underline">free invoice generator</a>. No account needed.'],
                ] as [$q, $a])
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $q }}</h3>
                        <p class="mt-2 text-gray-700 leading-relaxed">{!! $a !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-br from-teal-600 to-teal-700">
        <div class="max-w-3xl mx-auto px-6 text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Ready to bill your international clients?</h2>
            <p class="text-teal-100 text-lg mb-8">Free to start. No card required.</p>
            <a href="{{ route('register', ['locale' => $locale]) }}"
                class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg shadow-lg transition">
                Start invoicing free
            </a>
            <p class="mt-6 text-sm text-teal-100">
                Want the full breakdown? Read the <a href="{{ url('/blog/multi-currency-invoicing-for-international-clients') }}" class="underline hover:text-white">multi-currency invoicing playbook</a>.
            </p>
        </div>
    </section>

</x-layouts.seo-layout>
