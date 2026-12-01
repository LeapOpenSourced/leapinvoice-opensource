@php
    $locale = app()->getLocale();
    $canonical = url("/{$locale}/freelance-hourly-rate-calculator");
    $title = 'Freelance Hourly Rate Calculator — What Should I Charge? | LeapInvoice';
    $description = 'Calculate your ideal freelance hourly rate in seconds. Enter your target income, tax rate, holidays and expenses — get an hourly, day and project rate that actually leaves you profitable.';

    $structured = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('landing', ['locale' => $locale])],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Freelance hourly rate calculator', 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'WebApplication',
                'name' => 'Freelance Hourly Rate Calculator',
                'applicationCategory' => 'FinanceApplication',
                'operatingSystem' => 'Web',
                'description' => $description,
                'url' => $canonical,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR', 'availability' => 'https://schema.org/InStock'],
            ],
            [
                '@type' => 'HowTo',
                'name' => 'How to calculate your freelance hourly rate',
                'step' => [
                    ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Set your target take-home', 'text' => 'Enter what you want to earn after tax — realistically, what you need to cover your life plus save.'],
                    ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Add your tax rate', 'text' => 'Estimate your effective income tax + self-employment/social contributions. Most freelancers pay 25–45% depending on country.'],
                    ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Subtract non-billable time', 'text' => 'You will not bill 40 hours a week for 52 weeks. Subtract holidays, sick days, admin, marketing and prospecting.'],
                    ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Add expenses & profit margin', 'text' => 'Add annual business costs (software, coworking, insurance) and a profit buffer for slow months and reinvestment.'],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    ['@type' => 'Question', 'name' => 'What is a good hourly rate for a freelancer?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'It depends on your country, specialisation and target income. Most freelancers should charge 2–3× what an equivalent employee earns per hour, to cover tax, benefits, non-billable time and business risk.']],
                    ['@type' => 'Question', 'name' => 'Should I charge hourly or per project?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Use the hourly rate to price your projects, but quote the project total. Clients hate open-ended hourly meters. Hourly billing works best for maintenance, retainer and ad-hoc work.']],
                    ['@type' => 'Question', 'name' => 'How many billable hours per week is realistic?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Most successful solo freelancers bill 20–30 hours per week. The rest goes to admin, marketing, learning and downtime. 40 billable hours/week is a burnout trap.']],
                    ['@type' => 'Question', 'name' => 'How do I factor tax into my rate?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Divide your desired take-home by (1 − your effective tax rate). If you want €50,000 take-home and pay 35% tax, you need to invoice €50,000 / 0.65 = €76,923 pre-tax.']],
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
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-50 border border-teal-200 rounded-full text-teal-700 text-xs font-semibold mb-6">
                Free · No sign-up · Live calculation
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-900 leading-tight">
                Freelance hourly rate calculator
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Work out what you actually need to charge to hit your target income — after tax, expenses, holidays and the hours you can't bill.
            </p>
        </div>
    </section>

    <section class="pb-16">
        <div class="max-w-5xl mx-auto px-6">
            <div class="bg-white rounded-3xl border border-gray-200 shadow-xl overflow-hidden"
                x-data="{
                    currency: 'EUR',
                    targetIncome: 50000,
                    taxRate: 35,
                    expenses: 4000,
                    profitBuffer: 15,
                    weeksOff: 8,
                    hoursPerWeek: 40,
                    nonBillablePct: 30,
                    fmt(v) {
                        try {
                            return new Intl.NumberFormat(undefined, { style: 'currency', currency: this.currency, maximumFractionDigits: 0 }).format(v);
                        } catch(e) { return v.toFixed(0); }
                    },
                    get preTaxNeeded() {
                        const t = Math.min(90, Math.max(0, parseFloat(this.taxRate) || 0));
                        return (parseFloat(this.targetIncome) || 0) / (1 - t/100);
                    },
                    get revenueNeeded() {
                        return (this.preTaxNeeded + (parseFloat(this.expenses) || 0)) * (1 + (parseFloat(this.profitBuffer) || 0)/100);
                    },
                    get billableWeeks() {
                        return Math.max(1, 52 - (parseFloat(this.weeksOff) || 0));
                    },
                    get billableHoursPerWeek() {
                        const h = parseFloat(this.hoursPerWeek) || 0;
                        const nb = Math.min(95, Math.max(0, parseFloat(this.nonBillablePct) || 0));
                        return Math.max(1, h * (1 - nb/100));
                    },
                    get totalBillableHours() {
                        return this.billableWeeks * this.billableHoursPerWeek;
                    },
                    get hourlyRate() {
                        return this.revenueNeeded / this.totalBillableHours;
                    },
                    get dayRate() { return this.hourlyRate * 8; },
                    get weekTarget() { return this.hourlyRate * this.billableHoursPerWeek; },
                    get monthTarget() { return this.revenueNeeded / 12; },
                    get taxPortion() { return this.preTaxNeeded - (parseFloat(this.targetIncome) || 0); },
                    get profitPortion() { return this.revenueNeeded - this.preTaxNeeded - (parseFloat(this.expenses) || 0); },
                }">

                <div class="grid md:grid-cols-2">
                    <div class="p-8 bg-gray-50/50 border-r border-gray-100">
                        <div class="mb-6">
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Currency</label>
                            <select x-model="currency"
                                class="mt-1 w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm">
                                <template x-for="c in ['EUR','USD','GBP','DKK','SEK','NOK','PLN','HUF','CHF','JPY','AUD','CAD']" :key="c">
                                    <option :value="c" x-text="c"></option>
                                </template>
                            </select>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Target take-home per year</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="fmt(targetIncome)"></span>
                                </div>
                                <input type="range" min="10000" max="250000" step="1000" x-model="targetIncome"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">What you want to earn after tax.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Effective tax rate</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="taxRate + '%'"></span>
                                </div>
                                <input type="range" min="0" max="60" step="1" x-model="taxRate"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">Income tax + self-employment / social contributions.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Business expenses / year</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="fmt(expenses)"></span>
                                </div>
                                <input type="range" min="0" max="40000" step="500" x-model="expenses"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">Software, coworking, insurance, phone, gear.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Profit buffer</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="profitBuffer + '%'"></span>
                                </div>
                                <input type="range" min="0" max="40" step="1" x-model="profitBuffer"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">Slack for slow months, reinvestment, savings.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Weeks off per year</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="weeksOff"></span>
                                </div>
                                <input type="range" min="0" max="20" step="1" x-model="weeksOff"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">Holidays + sick + admin days you don't work at all.</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Working hours per week</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="hoursPerWeek"></span>
                                </div>
                                <input type="range" min="10" max="60" step="1" x-model="hoursPerWeek"
                                    class="w-full accent-teal-600">
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <label class="text-sm font-semibold text-gray-700">Non-billable time</label>
                                    <span class="text-sm font-bold text-teal-700" x-text="nonBillablePct + '%'"></span>
                                </div>
                                <input type="range" min="0" max="70" step="1" x-model="nonBillablePct"
                                    class="w-full accent-teal-600">
                                <p class="text-xs text-gray-500 mt-1">Admin, marketing, prospecting — hours you work but can't invoice.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 bg-white">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Your hourly rate</div>
                        <div class="text-6xl font-extrabold text-teal-600 leading-none" x-text="fmt(hourlyRate)"></div>
                        <div class="mt-2 text-sm text-gray-500">per billable hour</div>

                        <div class="grid grid-cols-3 gap-3 mt-8">
                            <div class="p-4 bg-gray-50 rounded-xl text-center">
                                <div class="text-xs font-semibold text-gray-500 uppercase">Day rate</div>
                                <div class="text-xl font-extrabold text-gray-900 mt-1" x-text="fmt(dayRate)"></div>
                                <div class="text-xs text-gray-400 mt-0.5">(8h)</div>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl text-center">
                                <div class="text-xs font-semibold text-gray-500 uppercase">Week target</div>
                                <div class="text-xl font-extrabold text-gray-900 mt-1" x-text="fmt(weekTarget)"></div>
                                <div class="text-xs text-gray-400 mt-0.5" x-text="Math.round(billableHoursPerWeek) + 'h billable'"></div>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-xl text-center">
                                <div class="text-xs font-semibold text-gray-500 uppercase">Month target</div>
                                <div class="text-xl font-extrabold text-gray-900 mt-1" x-text="fmt(monthTarget)"></div>
                                <div class="text-xs text-gray-400 mt-0.5">revenue</div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Revenue breakdown</div>
                            <div class="flex h-4 rounded-full overflow-hidden bg-gray-100">
                                <div class="bg-teal-500" :style="`width: ${(targetIncome / revenueNeeded * 100) || 0}%`" title="Take-home"></div>
                                <div class="bg-teal-300" :style="`width: ${(taxPortion / revenueNeeded * 100) || 0}%`" title="Tax"></div>
                                <div class="bg-amber-400" :style="`width: ${(expenses / revenueNeeded * 100) || 0}%`" title="Expenses"></div>
                                <div class="bg-gray-300" :style="`width: ${(profitPortion / revenueNeeded * 100) || 0}%`" title="Profit buffer"></div>
                            </div>
                            <div class="mt-3 space-y-1 text-sm">
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-teal-500"></span>Take-home</span><span class="font-semibold" x-text="fmt(targetIncome)"></span></div>
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-teal-300"></span>Tax</span><span class="font-semibold" x-text="fmt(taxPortion)"></span></div>
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-amber-400"></span>Expenses</span><span class="font-semibold" x-text="fmt(expenses)"></span></div>
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-3 h-3 rounded-sm bg-gray-300"></span>Profit buffer</span><span class="font-semibold" x-text="fmt(profitPortion)"></span></div>
                                <div class="flex justify-between pt-2 mt-2 border-t border-gray-100 text-gray-900"><span class="font-bold">Revenue needed</span><span class="font-bold" x-text="fmt(revenueNeeded)"></span></div>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-100 text-sm text-gray-600 space-y-1.5">
                            <div class="flex justify-between"><span>Billable weeks / year</span><span class="font-semibold" x-text="billableWeeks"></span></div>
                            <div class="flex justify-between"><span>Billable hours / week</span><span class="font-semibold" x-text="Math.round(billableHoursPerWeek)"></span></div>
                            <div class="flex justify-between"><span>Total billable hours / year</span><span class="font-semibold" x-text="Math.round(totalBillableHours)"></span></div>
                        </div>

                        <a href="{{ route('register', ['locale' => $locale]) }}"
                            class="mt-8 w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-xl font-semibold shadow-lg shadow-teal-600/25 transition">
                            Start invoicing at this rate
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-4">The formula nobody wants to tell you</h2>
            <p class="text-gray-700 leading-relaxed mb-6">
                The most common freelance pricing mistake is dividing your old salary by 2,080 hours (52 weeks × 40 hours) and calling it a day. That gives you an <em>employee</em> hourly cost. As a freelancer, you're paying your own tax, insurance, holidays, sick days, and equipment — and you're not billing anywhere near 40 hours a week. Do the maths honestly and most solo freelancers need to charge <strong>2–3× their old employee hourly rate</strong> just to break even.
            </p>

            <h3 class="text-xl font-bold text-gray-900 mt-8 mb-3">The realistic starting point</h3>
            <p class="text-gray-700 leading-relaxed mb-4">Multiply your desired take-home by these steps:</p>
            <ol class="space-y-2 text-gray-700 list-decimal pl-6">
                <li><strong>Gross it up for tax:</strong> take-home ÷ (1 − tax rate). €50k take-home at 35% tax = €76,923 pre-tax.</li>
                <li><strong>Add real business costs:</strong> software, coworking, insurance, phone, hardware, courses. Usually €3k–€8k/year for a solo digital freelancer.</li>
                <li><strong>Add a profit buffer:</strong> 10–20% for slow months, reinvestment, and eventual retirement. This is the part employees forget exists.</li>
                <li><strong>Divide by billable hours:</strong> if you work 40h/week for 44 weeks with 30% non-billable time, that's 44 × 40 × 0.7 = 1,232 billable hours/year — not 2,080.</li>
            </ol>

            <h3 class="text-xl font-bold text-gray-900 mt-10 mb-3">Common ranges by discipline (EU / US)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr><th class="text-left p-3 font-semibold text-gray-900">Discipline</th><th class="text-left p-3 font-semibold text-gray-900">Junior / mid</th><th class="text-left p-3 font-semibold text-gray-900">Senior</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="p-3">Web / mobile developer</td><td class="p-3">€40–75 / $50–95</td><td class="p-3">€80–150 / $100–200+</td></tr>
                        <tr><td class="p-3">UI / UX designer</td><td class="p-3">€40–70 / $50–90</td><td class="p-3">€75–130 / $95–175</td></tr>
                        <tr><td class="p-3">Copywriter / content</td><td class="p-3">€35–60 / $45–75</td><td class="p-3">€65–120 / $85–150</td></tr>
                        <tr><td class="p-3">Marketing / SEO consultant</td><td class="p-3">€45–80 / $60–100</td><td class="p-3">€90–180 / $115–225</td></tr>
                        <tr><td class="p-3">Management consultant</td><td class="p-3">€60–100 / $80–125</td><td class="p-3">€120–300+ / $150–400+</td></tr>
                        <tr><td class="p-3">Bookkeeper / accountant</td><td class="p-3">€35–55 / $45–70</td><td class="p-3">€60–100 / $75–125</td></tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 mt-3">Ranges are indicative — actual rates depend on niche, geography and portfolio.</p>
        </div>
    </section>

    <section class="py-16 bg-gray-50/50">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Frequently asked</h2>
            <div class="space-y-6">
                @foreach ([
                    ['What is a good hourly rate for a freelancer?', 'It depends on your country, specialisation and target income. A useful rule: charge 2–3× what an equivalent employee earns per hour, to cover tax, benefits, non-billable time and business risk. Use the calculator above with your actual numbers to get a realistic figure.'],
                    ['Should I charge hourly or per project?', 'Use the hourly rate to <em>price</em> your projects, but <em>quote</em> the project total. Clients hate open-ended hourly meters. Reserve hourly billing for maintenance, retainer and small ad-hoc work.'],
                    ['How many billable hours per week is realistic?', 'Most successful solo freelancers bill 20–30 hours per week. The rest goes to admin, sales, marketing, learning, breaks and downtime. Anyone claiming 40+ billable hours/week is either burning out or fudging the numbers.'],
                    ['How do I factor tax into my rate?', 'Divide your desired take-home by (1 − effective tax rate). If you want €50,000 take-home and pay 35% total tax and social contributions, you need €50,000 / 0.65 = €76,923 pre-tax.'],
                    ['Should I raise my rate for existing clients?', 'Yes, annually. A 5–10% yearly increase compounds. Long-term clients often expect a rate review. If they push back, you have leverage — you know their business and they don\'t want to onboard someone new.'],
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
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Got your rate? Send an invoice at it.</h2>
            <p class="text-teal-100 text-lg mb-8">Free multi-currency invoicing, no card required.</p>
            <a href="{{ route('register', ['locale' => $locale]) }}"
                class="inline-flex px-8 py-4 bg-white text-teal-700 hover:bg-teal-50 rounded-xl font-semibold text-lg shadow-lg transition">
                Start invoicing free
            </a>
            <p class="mt-6 text-sm text-teal-100">
                Or try the <a href="{{ route('public.invoices.create', ['locale' => $locale]) }}" class="underline hover:text-white">free invoice generator</a> — no account needed.
            </p>
        </div>
    </section>

</x-layouts.seo-layout>
