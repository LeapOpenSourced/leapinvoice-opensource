@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/late-payment-interest-calculator");
    $title = 'Late payment interest calculator (EU statutory) | LeapInvoice';
    $description = 'Calculate statutory late-payment interest on an overdue invoice under EU Directive 2011/7/EU. Includes ECB base rate + 8% statutory margin and per-country presets.';

    // ECB main refinancing rate is periodically updated. This value is editable in the calculator.
    // We seed with a widely-cited recent value; users override per country.
    $ecbBase = 3.15;

    $rates = [
        ['EU baseline (Directive 2011/7)', $ecbBase, 8.00],
        ['Germany (§288 BGB, B2B)',        $ecbBase, 9.00],
        ['Denmark (Renteloven)',           $ecbBase, 8.00],
        ['United Kingdom (Bank of England + 8%)', 5.25, 8.00],
        ['Poland (odsetki ustawowe)',      5.75, 4.25],
        ['Sweden (Räntelagen, referensränta + 8%)', 3.75, 8.00],
        ['Netherlands (wettelijke rente, B2B)', $ecbBase, 8.00],
    ];

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Late payment interest calculator', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name' => 'Late Payment Interest Calculator',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            ],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
@endphp

<x-layouts.seo-layout
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :structuredData="$structured">

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-8">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Late payment interest calculator
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-xl mx-auto">
                Work out the statutory interest you can charge on an overdue invoice under EU Directive 2011/7/EU — plus country-specific rules.
            </p>
        </div>
    </section>

    <section class="pb-12">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white rounded-3xl border border-gray-200 shadow-xl p-8"
                x-data="{
                    amount: 5000,
                    dueDate: new Date().toISOString().split('T')[0],
                    paidDate: new Date().toISOString().split('T')[0],
                    baseRate: {{ $ecbBase }},
                    margin: 8,
                    fmt(v) { return new Intl.NumberFormat(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v); },
                    get days() {
                        const due = new Date(this.dueDate);
                        const paid = new Date(this.paidDate);
                        const ms = paid - due;
                        return Math.max(0, Math.floor(ms / (1000*60*60*24)));
                    },
                    get totalRate() { return (parseFloat(this.baseRate) || 0) + (parseFloat(this.margin) || 0); },
                    get interest() {
                        const a = parseFloat(this.amount) || 0;
                        return a * (this.totalRate/100) * (this.days / 365);
                    },
                    get total() { return (parseFloat(this.amount) || 0) + this.interest; },
                    setPreset(base, margin) { this.baseRate = base; this.margin = margin; },
                }">

                <div class="grid sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Invoice amount</label>
                        <input type="number" step="0.01" x-model="amount" min="0"
                            class="w-full px-4 py-3 text-lg font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Total rate (base + margin)</label>
                        <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-lg font-bold text-gray-900">
                            <span x-text="totalRate.toFixed(2)"></span>%
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Due date</label>
                        <input type="date" x-model="dueDate"
                            class="w-full px-4 py-3 text-base font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Paid date (or today)</label>
                        <input type="date" x-model="paidDate"
                            class="w-full px-4 py-3 text-base font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Base rate (%)</label>
                        <input type="number" step="0.01" x-model="baseRate"
                            class="w-full px-4 py-3 text-base font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Statutory margin (%)</label>
                        <input type="number" step="0.01" x-model="margin"
                            class="w-full px-4 py-3 text-base font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                </div>

                <div class="mb-6">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Country presets</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($rates as [$label, $base, $margin])
                            <button type="button" @click="setPreset({{ $base }}, {{ $margin }})"
                                class="px-3 py-1.5 text-xs font-medium bg-gray-100 hover:bg-teal-100 hover:text-teal-800 text-gray-700 rounded-lg transition">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Base rates change quarterly — verify with your national bank before using in legal correspondence.</p>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-6 border-t border-gray-100">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Days late</div>
                        <div class="text-2xl font-bold text-gray-900" x-text="days"></div>
                    </div>
                    <div class="text-center p-4 bg-teal-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-teal-700 mb-1">Interest</div>
                        <div class="text-2xl font-bold text-teal-700" x-text="fmt(interest)"></div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Total due</div>
                        <div class="text-2xl font-bold text-gray-900" x-text="fmt(total)"></div>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-teal-50/50 border border-teal-100 rounded-2xl p-6 text-center">
                <p class="text-sm text-gray-700">
                    Need to re-send the invoice with interest added?
                    <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}" class="text-teal-700 font-semibold hover:underline">Create a free updated invoice →</a>
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-6 prose prose-lg">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4">How late-payment interest works in the EU</h2>
            <p class="text-gray-700 leading-relaxed">
                Under <strong>EU Directive 2011/7/EU on combating late payment in commercial transactions</strong>, businesses have an automatic right to interest on B2B invoices that are paid late — you don't need a clause in your contract, and you don't need to warn the client first.
            </p>
            <p class="text-gray-700 leading-relaxed">
                The statutory rate is the <strong>European Central Bank's main refinancing rate + at least 8 percentage points</strong>. Member states can set higher margins (Germany uses 9pp for B2B). You are also entitled to a €40 flat compensation for recovery costs.
            </p>
            <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">The formula</h3>
            <p class="text-gray-700"><code class="bg-gray-100 px-2 py-0.5 rounded">Interest = Amount × (Base + Margin)/100 × Days late / 365</code></p>
            <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">When it starts running</h3>
            <p class="text-gray-700 leading-relaxed">
                The day <em>after</em> the payment due date. If the invoice doesn't specify a due date, the default is 30 days after the client received the invoice or the goods, whichever is later.
            </p>
            <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">Should you actually charge it?</h3>
            <p class="text-gray-700 leading-relaxed">
                That's a business judgment. Most freelancers cite the entitlement on their invoice as a deterrent ("Interest at ECB base + 8pp applies to overdue amounts under Directive 2011/7/EU") without actually invoicing the interest — because the goal is to get paid, not to escalate. Reserve the actual bill for repeat offenders and formal collections.
            </p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                @foreach ([
                    ['Can I always charge interest on late invoices?', 'For B2B invoices in the EU, yes — Directive 2011/7 gives you the automatic right, no contract needed. For B2C invoices, you generally need it in your terms first.'],
                    ['What is the €40 recovery fee?', 'Directive 2011/7 gives creditors an automatic right to a €40 flat fee per late invoice as compensation for administrative recovery costs — on top of the interest itself.'],
                    ['Does interest compound?', 'No, statutory interest is simple interest per year, calculated pro-rata by days late.'],
                    ['What if my invoice has no due date?', 'The default under the Directive is 30 days from receipt of the invoice (or of the goods/services, whichever is later). Interest starts running on day 31.'],
                    ['Can I waive the right to interest?', 'Only through explicit contract terms, and even then not to an extent that would be "grossly unfair." Most standard terms cannot override the Directive.'],
                ] as [$q, $a])
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $q }}</h3>
                        <p class="mt-2 text-gray-700 leading-relaxed">{{ $a }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-8 text-xs text-gray-500">This calculator provides an estimate for informational purposes. Statutory rates change quarterly — always confirm the current base rate with the ECB or your national central bank, and consult a lawyer for formal collections.</p>
        </div>
    </section>

</x-layouts.seo-layout>
