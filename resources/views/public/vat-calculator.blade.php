@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/vat-calculator");
    $title = 'Free VAT calculator — add or remove VAT for any country | LeapInvoice';
    $description = 'Free online VAT calculator. Add VAT to a net price or extract VAT from a gross price. Includes preset rates for all EU countries and the UK.';

    $rates = [
        ['DK', 'Denmark',        25.0],
        ['DE', 'Germany',        19.0],
        ['GB', 'United Kingdom', 20.0],
        ['HU', 'Hungary',        27.0],
        ['PL', 'Poland',         23.0],
        ['SE', 'Sweden',         25.0],
        ['NO', 'Norway',         25.0],
        ['NL', 'Netherlands',    21.0],
        ['FR', 'France',         20.0],
        ['ES', 'Spain',          21.0],
        ['IT', 'Italy',          22.0],
        ['IE', 'Ireland',        23.0],
        ['BE', 'Belgium',        21.0],
        ['AT', 'Austria',        20.0],
        ['FI', 'Finland',        25.5],
        ['CZ', 'Czech Republic', 21.0],
    ];

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'VAT calculator', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name' => 'LeapInvoice VAT Calculator',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    ['@type' => 'Question', 'name' => 'How do I calculate VAT?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'To add VAT: multiply the net price by (1 + rate/100). To remove VAT from a gross price: divide by (1 + rate/100). Our calculator does both instantly.']],
                    ['@type' => 'Question', 'name' => 'What is the VAT rate in Germany?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'The standard German VAT rate is 19%. A reduced 7% rate applies to food, books and some transport.']],
                    ['@type' => 'Question', 'name' => 'What is the highest VAT rate in the EU?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Hungary has the highest standard VAT rate in the EU at 27%.']],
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

    <section class="bg-gradient-to-b from-teal-50/60 via-white to-white pt-20 pb-8">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                VAT calculator
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-xl mx-auto">
                Add VAT to a net price or extract VAT from a gross total. Presets for every EU country and the UK.
            </p>
        </div>
    </section>

    <section class="pb-12">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white rounded-3xl border border-gray-200 shadow-xl p-8"
                x-data="{
                    amount: 1000,
                    rate: 25,
                    mode: 'add',
                    fmt(v) { return new Intl.NumberFormat(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v); },
                    get net() {
                        const a = parseFloat(this.amount) || 0;
                        const r = parseFloat(this.rate) || 0;
                        return this.mode === 'add' ? a : a / (1 + r/100);
                    },
                    get vat() {
                        const a = parseFloat(this.amount) || 0;
                        const r = parseFloat(this.rate) || 0;
                        return this.mode === 'add' ? a * r/100 : a - a / (1 + r/100);
                    },
                    get gross() {
                        const a = parseFloat(this.amount) || 0;
                        const r = parseFloat(this.rate) || 0;
                        return this.mode === 'add' ? a * (1 + r/100) : a;
                    },
                    setRate(r) { this.rate = r; },
                }">

                <div class="flex gap-2 p-1 bg-gray-100 rounded-xl mb-6">
                    <button type="button" @click="mode = 'add'"
                        :class="mode === 'add' ? 'bg-white text-teal-700 shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                        class="flex-1 py-2.5 rounded-lg text-sm font-semibold transition">
                        Add VAT (net → gross)
                    </button>
                    <button type="button" @click="mode = 'remove'"
                        :class="mode === 'remove' ? 'bg-white text-teal-700 shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                        class="flex-1 py-2.5 rounded-lg text-sm font-semibold transition">
                        Remove VAT (gross → net)
                    </button>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            <span x-text="mode === 'add' ? 'Net amount' : 'Gross amount'"></span>
                        </label>
                        <input type="number" step="0.01" x-model="amount" min="0"
                            class="w-full px-4 py-3 text-lg font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">VAT rate (%)</label>
                        <input type="number" step="0.1" x-model="rate" min="0" max="100"
                            class="w-full px-4 py-3 text-lg font-medium border border-gray-300 rounded-xl focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition" />
                    </div>
                </div>

                <div class="mb-6">
                    <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-2">Country presets</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($rates as [$code, $name, $r])
                            <button type="button" @click="setRate({{ $r }})"
                                class="px-3 py-1.5 text-xs font-medium bg-gray-100 hover:bg-teal-100 hover:text-teal-800 text-gray-700 rounded-lg transition">
                                {{ $name }} · {{ rtrim(rtrim(number_format($r, 1), '0'), '.') }}%
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-6 border-t border-gray-100">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Net</div>
                        <div class="text-xl sm:text-2xl font-bold text-gray-900" x-text="fmt(net)"></div>
                    </div>
                    <div class="text-center p-4 bg-teal-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-teal-700 mb-1">VAT</div>
                        <div class="text-xl sm:text-2xl font-bold text-teal-700" x-text="fmt(vat)"></div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Gross</div>
                        <div class="text-xl sm:text-2xl font-bold text-gray-900" x-text="fmt(gross)"></div>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-teal-50/50 border border-teal-100 rounded-2xl p-6 text-center">
                <p class="text-sm text-gray-700">
                    Need to invoice a client with this VAT breakdown?
                    <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}" class="text-teal-700 font-semibold hover:underline">Create a free invoice →</a>
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-6 prose prose-lg">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4">How VAT is calculated</h2>
            <p class="text-gray-700 leading-relaxed">
                VAT (Value Added Tax) is a percentage added to the sale price of goods and services. Two directions matter:
            </p>
            <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">Adding VAT to a net price</h3>
            <p class="text-gray-700"><code class="bg-gray-100 px-2 py-0.5 rounded">Gross = Net × (1 + rate/100)</code></p>
            <p class="text-gray-700">Example: €100 net at 25% VAT → €100 × 1.25 = <strong>€125 gross</strong>.</p>

            <h3 class="text-xl font-bold text-gray-900 mt-6 mb-2">Removing VAT from a gross price</h3>
            <p class="text-gray-700"><code class="bg-gray-100 px-2 py-0.5 rounded">Net = Gross / (1 + rate/100)</code></p>
            <p class="text-gray-700">Example: €125 gross at 25% VAT → €125 / 1.25 = <strong>€100 net</strong> (and €25 of VAT).</p>

            <h2 class="text-3xl font-extrabold text-gray-900 mt-12 mb-4">EU VAT rates at a glance</h2>
            <p class="text-gray-700 leading-relaxed">
                Standard VAT rates vary widely across the EU — from Luxembourg's 17% to Hungary's 27%. Most countries also have one or more reduced rates for essentials like food, books and public transport, plus a zero rate for certain exports and intra-community supplies.
            </p>
            <p class="text-gray-700 leading-relaxed">
                For cross-border B2B transactions inside the EU, the <strong>reverse charge mechanism</strong> often applies — the seller invoices without VAT and the buyer accounts for it in their own country. You still need to state on the invoice that reverse charge applies (cite Article 196 of Directive 2006/112/EC).
            </p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                @foreach ([
                    ['How do I calculate VAT?', 'To add VAT: multiply the net price by (1 + rate/100). To remove VAT from a gross price: divide by (1 + rate/100). Our calculator above does both automatically.'],
                    ['What is the VAT rate in Germany?', 'The standard German VAT rate is 19%. A reduced 7% rate applies to food, books, newspapers and some transport.'],
                    ['What is the highest VAT in the EU?', 'Hungary has the highest standard VAT rate in the EU at 27%.'],
                    ['Do I charge VAT on exports?', 'Exports outside the EU are usually zero-rated. Intra-EU B2B sales typically use reverse charge — you invoice without VAT and the buyer accounts for it. Always check the specific rule for your country and transaction.'],
                    ['Is VAT the same as sales tax?', 'No. VAT is charged at every step of the supply chain and businesses reclaim it on their inputs. US sales tax is only charged at the final sale to the consumer. Effectively similar for end customers but very different for businesses.'],
                ] as [$q, $a])
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $q }}</h3>
                        <p class="mt-2 text-gray-700 leading-relaxed">{{ $a }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.seo-layout>
