@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/free-invoice-software");
    $title = 'Free invoice software (no card required) | LeapInvoice';
    $description = 'Genuinely free invoice software for freelancers and small businesses — unlimited invoices, EU VAT support, multi-currency and PDF export. No credit card, no time-limited trial.';

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Free invoice software', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'SoftwareApplication',
                'name' => 'LeapInvoice Free',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock'],
                'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => '4.8', 'ratingCount' => '120'],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    ['@type' => 'Question', 'name' => 'Is LeapInvoice really free?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes. The free plan includes unlimited invoices, unlimited clients, multi-currency and PDF export. There is no time limit and no credit card required.']],
                    ['@type' => 'Question', 'name' => 'What is the catch with free invoice software?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'For LeapInvoice, there are no invoice or client caps on the free plan. Advanced features like recurring invoices, Hungary NAV Online Számla submission and multi-user access are on the €9/mo Pro plan.']],
                    ['@type' => 'Question', 'name' => 'Is there truly free freeware invoice software with no sign-up?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes — our public invoice generator lets you create and download a professional PDF invoice without creating an account at all.']],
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
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-emerald-50 border border-emerald-200 rounded-full text-emerald-700 text-xs font-semibold mb-6">
                €0 / month · No credit card · Unlimited invoices
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Free invoice software <span class="text-teal-600">that stays free</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                No 14-day trial. No card up front. No "free until you have 5 clients." Send professional invoices, get paid, done.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('register', ['locale' => $locale]) }}"
                    class="px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                    Create free account
                </a>
                <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}"
                    class="px-6 py-3 bg-white hover:bg-gray-50 text-gray-700 rounded-xl font-semibold border border-gray-200 shadow-sm transition">
                    Or skip the account →
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-10 text-center">What's actually included</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['Unlimited invoices', 'No monthly quota. Send 5 or 500 a month at the same price: nothing.'],
                        ['Unlimited clients', 'Add as many customers as you want. No per-client charge, ever.'],
                        ['50+ currencies', 'Bill in EUR, USD, GBP, DKK, HUF, PLN and 40+ more. Rates handled.'],
                        ['EU VAT handling', 'Standard rates, reverse charge, zero-rated exports — the compliance is built in.'],
                        ['PDF export', 'Every invoice downloads as a clean, print-ready PDF ready to email.'],
                        ['Logo + branding', 'Upload your logo, pick colors, look like the business you are.'],
                        ['Multi-language', 'English, Danish, Polish, Norwegian, Swedish, Hungarian — invoice in the language your client reads.'],
                        ['Client portal', 'Share a link. Clients see the invoice online and pay directly.'],
                        ['Public generator', 'Need an invoice right now, no sign-up? Use our free tool.'],
                    ];
                @endphp
                @foreach ($features as [$name, $desc])
                    <div class="p-6 bg-gray-50/60 rounded-2xl border border-gray-100">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-teal-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            <h3 class="font-bold text-gray-900">{{ $name }}</h3>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-6">Why "free" usually isn't</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                Most invoice software marketed as "free" hides one of three catches:
            </p>
            <ul class="space-y-4 text-gray-700">
                <li><strong>Time-limited trials.</strong> "Free" for 14 or 30 days, then you're either paying or losing access to your own invoice history.</li>
                <li><strong>Invoice or client caps.</strong> Free until you send your 6th invoice or add your 4th client, then a paywall appears at the worst possible moment.</li>
                <li><strong>Watermarks or forced branding.</strong> Your invoice arrives at the client stamped with someone else's logo. Not professional.</li>
            </ul>
            <p class="mt-6 text-gray-700 leading-relaxed">
                LeapInvoice's free plan has none of these. Unlimited invoices, unlimited clients, no vendor branding on your documents, no expiration date. We fund the free tier with the Pro upgrade (€9/mo for recurring invoices, real-time tax authority submission and multi-user access) — you never have to buy it.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">When to upgrade (and when not to)</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="p-6 border-2 border-teal-500 rounded-2xl bg-teal-50/40">
                    <div class="text-xs font-bold uppercase tracking-wider text-teal-700 mb-2">Stay on free</div>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>✓ You send occasional invoices</li>
                        <li>✓ You're a solo freelancer</li>
                        <li>✓ You don't need automation</li>
                        <li>✓ You don't need NAV Online Számla submission from your invoicing app</li>
                    </ul>
                </div>
                <div class="p-6 border border-gray-200 rounded-2xl bg-white">
                    <div class="text-xs font-bold uppercase tracking-wider text-gray-600 mb-2">Upgrade to Pro (€9/mo)</div>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li>✓ You send the same invoice monthly (recurring)</li>
                        <li>✓ You have team members who need access</li>
                        <li>✓ You need Hungary NAV Online Számla submission</li>
                        <li>✓ You want automated payment reminders</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 bg-teal-50/60">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900">Invoicing in Hungary?</h2>
            <p class="mt-3 text-gray-600">Compare LeapInvoice’s free features with the Pro plan’s NAV integration.</p>
            <a href="{{ url('/free-invoice-software-in/hungary') }}" class="inline-block mt-4 text-teal-700 font-semibold underline">Free invoice software in Hungary</a>
        </div>
    </section>

    <section class="py-16 bg-gradient-to-br from-teal-600 to-teal-700">
        <div class="max-w-3xl mx-auto px-6 text-center text-white">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Start free — actually free</h2>
            <p class="text-teal-100 text-lg mb-8">
                60 seconds to your first invoice. No credit card. No trial countdown.
            </p>
            <a href="{{ route('register', ['locale' => $locale]) }}"
                class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg shadow-lg transition">
                Create your free account
            </a>
        </div>
    </section>

</x-layouts.seo-layout>
