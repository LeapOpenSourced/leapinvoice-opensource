@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/best-invoice-software");
    $title = 'Best invoice software in 2026 — an honest comparison | LeapInvoice';
    $description = 'A practical, opinionated look at the best invoice software for freelancers and small businesses in 2026 — LeapInvoice, QuickBooks, FreshBooks, Xero, Wave and Zoho compared on price, VAT, ease of use and international support.';

    $competitors = [
        ['name' => 'LeapInvoice',      'price' => 'Free · €9/mo Pro', 'invoices' => 'Unlimited (free)', 'vat_eu' => '✓ Native',       'nav_it' => '✓ Hungary NAV (Pro)', 'multicurrency' => '✓ 50+',      'no_signup' => '✓ Public tool',   'best_for' => 'EU freelancers, small teams'],
        ['name' => 'QuickBooks',       'price' => 'From €12/mo',       'invoices' => 'Plan limits apply', 'vat_eu' => 'Partial',         'nav_it' => '✗',                     'multicurrency' => '✓ (paid tier)', 'no_signup' => '✗',                'best_for' => 'US small businesses'],
        ['name' => 'FreshBooks',       'price' => 'From €15/mo',       'invoices' => 'Client limits',    'vat_eu' => 'Partial',         'nav_it' => '✗',                     'multicurrency' => '✓',           'no_signup' => '✗',                'best_for' => 'Service freelancers'],
        ['name' => 'Xero',             'price' => 'From €15/mo',       'invoices' => 'Plan limits',      'vat_eu' => '✓',               'nav_it' => 'Partial',              'multicurrency' => '✓ (paid tier)', 'no_signup' => '✗',                'best_for' => 'Growing SMBs'],
        ['name' => 'Wave',             'price' => 'Free (US/CA only)', 'invoices' => 'Unlimited',        'vat_eu' => '✗',               'nav_it' => '✗',                     'multicurrency' => 'Limited',     'no_signup' => '✗',                'best_for' => 'US/CA solopreneurs'],
        ['name' => 'Zoho Invoice',     'price' => 'Free',              'invoices' => 'Unlimited',        'vat_eu' => 'Partial',         'nav_it' => '✗',                     'multicurrency' => '✓',           'no_signup' => '✗',                'best_for' => 'Zoho-ecosystem users'],
    ];

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Best invoice software', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'Article',
                'headline' => 'Best invoice software in 2026 — an honest comparison',
                'description' => $description,
                'author' => ['@type' => 'Organization', 'name' => 'LeapInvoice'],
                'publisher' => ['@type' => 'Organization', 'name' => 'LeapInvoice', 'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')]],
                'datePublished' => '2026-07-21',
                'dateModified' => now()->toDateString(),
                'mainEntityOfPage' => $canonical,
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    ['@type' => 'Question', 'name' => 'What is the best invoice software for freelancers?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'For freelancers in Europe, LeapInvoice is one option to compare: it is free to start, handles EU VAT, and offers Hungary NAV Online Számla integration on Pro. For US-only freelancers, Wave is a solid free option.']],
                    ['@type' => 'Question', 'name' => 'Is there a truly free invoice software?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. LeapInvoice, Zoho Invoice and Wave (US/CA) all offer free tiers with unlimited invoices. LeapInvoice additionally offers a public invoice generator that requires no sign-up at all.']],
                    ['@type' => 'Question', 'name' => 'Which invoice software supports multiple currencies?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'LeapInvoice supports 50+ currencies out of the box on the free plan. Xero and QuickBooks include multi-currency but usually only on paid tiers.']],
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

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-16">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-xs font-medium mb-6">
                Updated {{ now()->format('F Y') }}
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                The best invoice software <span class="text-teal-600">in 2026</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                A practical comparison of the invoicing tools freelancers and small businesses actually use — with the honest tradeoffs no vendor will tell you about.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('register', ['locale' => $locale]) }}"
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                    Try LeapInvoice free
                </a>
                <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                    class="px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 shadow-sm transition">
                    Or generate one without signing up →
                </a>
            </div>
        </div>
    </section>

    <section class="py-12 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <div class="overflow-x-auto rounded-2xl border border-gray-200 shadow-sm">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-700 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-4 text-left font-semibold">Software</th>
                            <th class="px-4 py-4 text-left font-semibold">Price</th>
                            <th class="px-4 py-4 text-left font-semibold">Invoices</th>
                            <th class="px-4 py-4 text-left font-semibold">EU VAT</th>
                            <th class="px-4 py-4 text-left font-semibold">Country compliance</th>
                            <th class="px-4 py-4 text-left font-semibold">Multi-currency</th>
                            <th class="px-4 py-4 text-left font-semibold">No sign-up</th>
                            <th class="px-4 py-4 text-left font-semibold">Best for</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($competitors as $i => $c)
                            <tr class="{{ $i === 0 ? 'bg-teal-50/40' : 'bg-white' }}">
                                <td class="px-4 py-4 font-semibold {{ $i === 0 ? 'text-teal-700' : 'text-gray-900' }}">{{ $c['name'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['price'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['invoices'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['vat_eu'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['nav_it'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['multicurrency'] }}</td>
                                <td class="px-4 py-4 text-gray-700">{{ $c['no_signup'] }}</td>
                                <td class="px-4 py-4 text-gray-600">{{ $c['best_for'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-gray-500">Prices are entry-tier as of {{ now()->format('F Y') }} and change frequently. Feature availability varies by plan.</p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-4xl mx-auto px-6 prose prose-lg prose-teal">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4">How we picked</h2>
            <p class="text-gray-700 leading-relaxed">
                "Best" depends on where you are and how you invoice. A US Etsy seller and a Hungarian consultant with NAV real-time reporting obligations don't need the same product. We ranked on four things freelancers actually feel every month:
            </p>
            <ul class="mt-4 space-y-3 text-gray-700">
                <li><strong>Real cost.</strong> Not the sticker price — the price once you need multi-currency, an extra user, or the "premium" tier that unlocks the feature you assumed came standard.</li>
                <li><strong>Tax compliance out of the box.</strong> Check EU VAT, reverse charge, and any country-specific e-invoicing integration you need. LeapInvoice offers Hungary NAV Online Számla integration on Pro; verify support for other national systems before choosing.</li>
                <li><strong>Time to first invoice.</strong> Some tools take 20 minutes to onboard before you can send anything. A quick invoice generator wins for one-off jobs; a full app wins if you're invoicing weekly.</li>
                <li><strong>What happens if you stop paying.</strong> Some vendors lock your data. Read the export policy before you commit — every serious tool should give you your invoices as PDF and CSV.</li>
            </ul>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-6 space-y-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">LeapInvoice — best for EU freelancers who want the compliance handled</h2>
                <p class="text-gray-700 leading-relaxed">
                    Built for freelancers and small businesses invoicing across Europe. LeapInvoice provides EU VAT features and Hungary NAV Online Számla integration on Pro; the free plan does not include NAV submission. The free tier includes unlimited invoices, and Pro is €9/mo. See our <a href="{{ url('/best-invoice-software-in/hungary') }}" class="text-teal-600 underline">Hungary invoicing guide</a> or try the <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}" class="text-teal-600 underline">public invoice generator</a> for one-off invoices — no account needed.
                </p>
                <p class="mt-2 text-sm text-gray-500">Best if you: freelance in Europe, need VAT compliance without wrestling settings, want to try before creating an account.</p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">QuickBooks — best if you already use a US accountant</h2>
                <p class="text-gray-700 leading-relaxed">
                    Deep integration with US bookkeeping practices. Every US CPA knows QuickBooks; that's its real moat. Downside: it's expensive by European standards and its VAT handling is bolt-on rather than native.
                </p>
                <p class="mt-2 text-sm text-gray-500">Best if you: are US-based and your accountant asked for it.</p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">FreshBooks — best if you're service-billing by the hour</h2>
                <p class="text-gray-700 leading-relaxed">
                    Time tracking → invoice pipeline is the strongest of any tool here. If your work is "log hours, bill weekly, chase payment" — this is built for you. Weaker on inventory and international tax.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Xero — best if you're outgrowing spreadsheets</h2>
                <p class="text-gray-700 leading-relaxed">
                    Full double-entry accounting under the hood. Overkill for a solo freelancer, right-sized for a 3-15 person business. Multi-currency is on the priciest tier, which stings.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Wave — best free option (if you're in the US or Canada)</h2>
                <p class="text-gray-700 leading-relaxed">
                    Genuinely free forever for invoicing and accounting. The catch: it's only available in the US, Canada and a handful of other countries. If you're in the EU, look elsewhere.
                </p>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-3">Zoho Invoice — best if you already live in Zoho</h2>
                <p class="text-gray-700 leading-relaxed">
                    Free tier with unlimited invoices. Real strength is integration with Zoho CRM, Books, Projects and the rest of the suite. Standalone, it's fine but not compelling.
                </p>
            </div>
        </div>
    </section>

    <section class="py-12 bg-teal-50/60">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Need an invoicing option for Hungary?</h2>
            <p class="mt-3 text-gray-600">See plan details and NAV Online Számla coverage in our country-specific guide.</p>
            <a href="{{ url('/best-invoice-software-in/hungary') }}" class="inline-block mt-4 text-teal-700 font-semibold underline">Invoice software in Hungary</a>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-br from-teal-600 to-teal-700">
        <div class="max-w-3xl mx-auto px-6 text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">The fastest way to know if it fits</h2>
            <p class="text-teal-100 text-lg mb-8">
                Try LeapInvoice free — or generate an invoice right now without creating an account.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('register', ['locale' => $locale]) }}"
                    class="px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold shadow-lg transition">
                    Create free account
                </a>
                <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                    class="px-8 py-4 bg-teal-800/40 hover:bg-teal-800/60 text-white rounded-xl font-semibold border border-white/20 transition">
                    Use the free generator
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">What is the best invoice software for freelancers?</h3>
                    <p class="mt-2 text-gray-700 leading-relaxed">For European freelancers, LeapInvoice — it's free to start and handles VAT properly. For US-only freelancers, Wave is a strong free option.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Is there a truly free invoice software?</h3>
                    <p class="mt-2 text-gray-700 leading-relaxed">Yes. LeapInvoice, Zoho Invoice and Wave (US/CA) all offer real free tiers. LeapInvoice additionally has a public invoice generator that requires no sign-up.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Which invoice software supports multi-currency?</h3>
                    <p class="mt-2 text-gray-700 leading-relaxed">LeapInvoice includes 50+ currencies on the free plan. QuickBooks and Xero support it but usually only on higher-priced tiers.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Do I need invoice software at all?</h3>
                    <p class="mt-2 text-gray-700 leading-relaxed">If you send more than 2-3 invoices a month, yes. Below that, our <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}" class="text-teal-600 underline">free invoice generator</a> is faster than fumbling with Word templates.</p>
                </div>
            </div>
        </div>
    </section>

</x-layouts.seo-layout>
