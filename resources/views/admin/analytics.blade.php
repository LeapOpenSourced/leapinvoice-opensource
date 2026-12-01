<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
                ['label' => __('nav.dashboard'), 'url' => route('dashboard', ['locale' => app()->getLocale()])],
                ['label' => __('Admin Overview'), 'url' => route('admin.index', ['locale' => app()->getLocale()])],
                ['label' => 'Analytics'],
            ]" />
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header + period filter --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 mb-1">Analytics</h1>
                    <p class="text-slate-500">Page views, sign-up funnel, and marketing performance</p>
                </div>
                <div class="flex gap-2">
                    @foreach([7 => '7d', 30 => '30d', 90 => '90d', 365 => '1y'] as $d => $label)
                        <a href="{{ request()->fullUrlWithQuery(['days' => $d]) }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium transition
                                  {{ $days == $d ? 'bg-teal-500 text-white shadow' : 'bg-white text-slate-600 border border-slate-200 hover:border-teal-400' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Summary cards --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                @php
                    $cards = [
                        ['label' => 'Total views',     'value' => number_format($totalViews),     'color' => 'teal'],
                        ['label' => 'Unique sessions', 'value' => number_format($uniqueSessions),  'color' => 'slate'],
                        ['label' => 'Guest sessions',  'value' => number_format($guestSessions),   'color' => 'slate'],
                        ['label' => 'Register views',  'value' => number_format($registerViews),   'color' => 'amber'],
                        ['label' => 'Registrations',   'value' => number_format($registrations),   'color' => 'emerald'],
                        ['label' => 'First actions',   'value' => number_format($firstActions),    'color' => 'violet'],
                    ];
                @endphp
                @foreach($cards as $card)
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-500 mb-1 uppercase tracking-wide">{{ $card['label'] }}</p>
                        <p class="text-2xl font-bold
                            {{ $card['color'] === 'teal'    ? 'text-teal-600' : '' }}
                            {{ $card['color'] === 'slate'   ? 'text-slate-800' : '' }}
                            {{ $card['color'] === 'amber'   ? 'text-amber-600' : '' }}
                            {{ $card['color'] === 'emerald' ? 'text-emerald-600' : '' }}
                            {{ $card['color'] === 'violet'  ? 'text-violet-600' : '' }}
                        ">{{ $card['value'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Funnel --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-8">
                <h2 class="text-lg font-semibold text-slate-800 mb-5">Sign-up Funnel</h2>
                <div class="space-y-4">
                    @php
                        $funnelMax = max(1, $funnel[0]['count']);
                        $stageColors = [
                            null            => 'bg-slate-400',
                            'register_view' => 'bg-amber-400',
                            'registered'    => 'bg-emerald-500',
                            'first_action'  => 'bg-violet-500',
                        ];
                    @endphp
                    @foreach($funnel as $i => $step)
                        @php
                            $pct = $funnelMax > 0 ? round($step['count'] / $funnelMax * 100) : 0;
                            $convPct = $i > 0 && $funnel[$i-1]['count'] > 0
                                ? round($step['count'] / $funnel[$i-1]['count'] * 100)
                                : null;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-slate-700">{{ $step['label'] }}</span>
                                <div class="flex items-center gap-3">
                                    @if($convPct !== null)
                                        <span class="text-xs text-slate-400">{{ $convPct }}% from previous</span>
                                    @endif
                                    <span class="text-sm font-bold text-slate-900 w-16 text-right">{{ number_format($step['count']) }}</span>
                                </div>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-3">
                                <div class="h-3 rounded-full transition-all {{ $stageColors[$step['stage']] ?? 'bg-slate-400' }}"
                                     style="width: {{ max(1, $pct) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Daily trend + Top pages --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                {{-- Daily page views --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-slate-800 mb-4">Daily Views</h2>
                    @if($dailyViews->isEmpty())
                        <p class="text-slate-400 text-sm">No data yet.</p>
                    @else
                        @php $maxViews = max(1, $dailyViews->max('views')); @endphp
                        <div class="flex items-end gap-1 h-32">
                            @foreach($dailyViews as $day)
                                @php $barHeight = max(4, round($day->views / $maxViews * 100)); @endphp
                                <div class="flex-1 flex flex-col items-center gap-1 group relative"
                                     title="{{ $day->date }}: {{ $day->views }} views, {{ $day->sessions }} sessions">
                                    <div class="w-full rounded-t bg-teal-400 hover:bg-teal-500 transition"
                                         style="height: {{ $barHeight }}%"></div>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-between mt-2 text-xs text-slate-400">
                            <span>{{ $dailyViews->first()->date }}</span>
                            <span>{{ $dailyViews->last()->date }}</span>
                        </div>
                    @endif
                </div>

                {{-- Top pages --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-slate-800 mb-4">Top Pages</h2>
                    @if($topPages->isEmpty())
                        <p class="text-slate-400 text-sm">No data yet.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($topPages as $page)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-700 font-mono truncate max-w-[60%]">{{ $page->route_name ?? '(direct)' }}</span>
                                    <div class="flex items-center gap-4 shrink-0 text-right">
                                        <span class="text-slate-400 text-xs">{{ number_format($page->unique_sessions) }} uniq</span>
                                        <span class="font-semibold text-slate-800 w-12">{{ number_format($page->views) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Exit pages + Referrers --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                {{-- Exit pages (drop-off) --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-slate-800 mb-1">Drop-off Pages</h2>
                    <p class="text-xs text-slate-400 mb-4">Last page seen before each session ended</p>
                    @if($exitPages->isEmpty())
                        <p class="text-slate-400 text-sm">No data yet.</p>
                    @else
                        @php $exitMax = max(1, $exitPages->first()->sessions); @endphp
                        <div class="space-y-3">
                            @foreach($exitPages as $page)
                                @php $pct = round($page->sessions / $exitMax * 100); @endphp
                                <div>
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="font-mono text-slate-700 truncate max-w-[70%]">{{ $page->route_name ?? '(unknown)' }}</span>
                                        <span class="font-semibold text-slate-800">{{ number_format($page->sessions) }}</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5">
                                        <div class="h-1.5 rounded-full bg-rose-400" style="width: {{ max(2, $pct) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Organic referrers --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h2 class="text-lg font-semibold text-slate-800 mb-1">Organic Referrers</h2>
                    <p class="text-xs text-slate-400 mb-4">Non-UTM traffic sources</p>
                    @if($topReferrers->isEmpty())
                        <p class="text-slate-400 text-sm">No referrer data yet.</p>
                    @else
                        <div class="space-y-2">
                            @foreach($topReferrers as $ref)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-600 truncate max-w-[75%]" title="{{ $ref->referrer }}">
                                        {{ parse_url($ref->referrer, PHP_URL_HOST) ?? $ref->referrer }}
                                    </span>
                                    <span class="font-semibold text-slate-800 shrink-0">{{ number_format($ref->visits) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- ─────── MARKETING SECTION ─────── --}}
            <div class="border-t border-slate-200 pt-8 mb-8">
                <h2 class="text-2xl font-bold text-slate-900 mb-1">Marketing & Paid Ads</h2>
                <p class="text-slate-500 mb-6">UTM-tagged traffic — campaigns, sources, and channel breakdown</p>

                {{-- Traffic channels --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
                    <h3 class="text-base font-semibold text-slate-800 mb-4">Traffic Channels</h3>
                    @php $channelMax = max(1, collect($trafficChannels)->max('sessions')); @endphp
                    <div class="space-y-3">
                        @foreach($trafficChannels as $ch)
                            @php $pct = round($ch['sessions'] / $channelMax * 100); @endphp
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="font-medium text-slate-700">{{ $ch['label'] }}</span>
                                    <span class="font-semibold text-slate-900">{{ number_format($ch['sessions']) }}</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $ch['color'] }}" style="width: {{ max(1, $pct) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Sources + Mediums side by side --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                    {{-- UTM Sources --}}
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                        <h3 class="text-base font-semibold text-slate-800 mb-1">Sources <span class="text-xs font-normal text-slate-400">(utm_source)</span></h3>
                        <p class="text-xs text-slate-400 mb-4">e.g. google, newsletter, linkedin</p>
                        @if($utmSources->isEmpty())
                            <p class="text-slate-400 text-sm">No UTM source data yet.</p>
                        @else
                            @php $srcMax = max(1, $utmSources->max('sessions')); @endphp
                            <div class="space-y-3">
                                @foreach($utmSources as $src)
                                    @php
                                        $pct = round($src->sessions / $srcMax * 100);
                                        $cvr = $src->sessions > 0 ? round($src->registrations / $src->sessions * 100, 1) : 0;
                                    @endphp
                                    <div>
                                        <div class="flex items-center justify-between text-sm mb-1">
                                            <span class="font-medium text-slate-700 truncate max-w-[50%]">{{ $src->utm_source }}</span>
                                            <div class="flex items-center gap-3 shrink-0">
                                                <span class="text-xs {{ $cvr >= 5 ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">{{ $cvr }}% CVR</span>
                                                <span class="font-semibold text-slate-900 w-10 text-right">{{ number_format($src->sessions) }}</span>
                                            </div>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full bg-blue-400" style="width: {{ max(2, $pct) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- UTM Mediums --}}
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                        <h3 class="text-base font-semibold text-slate-800 mb-1">Mediums <span class="text-xs font-normal text-slate-400">(utm_medium)</span></h3>
                        <p class="text-xs text-slate-400 mb-4">e.g. email, cpc, social, organic</p>
                        @if($utmMediums->isEmpty())
                            <p class="text-slate-400 text-sm">No UTM medium data yet.</p>
                        @else
                            @php $medMax = max(1, $utmMediums->max('sessions')); @endphp
                            <div class="space-y-3">
                                @foreach($utmMediums as $med)
                                    @php
                                        $pct = round($med->sessions / $medMax * 100);
                                        $cvr = $med->sessions > 0 ? round($med->registrations / $med->sessions * 100, 1) : 0;
                                        $medColor = match($med->utm_medium) {
                                            'cpc', 'paid' => 'bg-blue-500',
                                            'email'       => 'bg-amber-400',
                                            'social'      => 'bg-pink-400',
                                            'organic'     => 'bg-emerald-400',
                                            default       => 'bg-slate-400',
                                        };
                                    @endphp
                                    <div>
                                        <div class="flex items-center justify-between text-sm mb-1">
                                            <span class="font-medium text-slate-700">{{ $med->utm_medium }}</span>
                                            <div class="flex items-center gap-3 shrink-0">
                                                <span class="text-xs {{ $cvr >= 5 ? 'text-emerald-600 font-semibold' : 'text-slate-400' }}">{{ $cvr }}% CVR</span>
                                                <span class="font-semibold text-slate-900 w-10 text-right">{{ number_format($med->sessions) }}</span>
                                            </div>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $medColor }}" style="width: {{ max(2, $pct) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Campaign performance table --}}
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h3 class="text-base font-semibold text-slate-800 mb-1">Campaigns</h3>
                    <p class="text-xs text-slate-400 mb-5">Performance per utm_campaign — sorted by sessions</p>
                    @if($utmCampaigns->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-slate-400 text-sm mb-2">No campaign data yet.</p>
                            <p class="text-xs text-slate-400">Add <code class="bg-slate-100 px-1 rounded">?utm_campaign=my-campaign&utm_source=newsletter&utm_medium=email</code> to your links.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="text-xs text-slate-500 uppercase tracking-wide border-b border-slate-100">
                                        <th class="text-left pb-3 font-medium">Campaign</th>
                                        <th class="text-left pb-3 font-medium">Source</th>
                                        <th class="text-left pb-3 font-medium">Medium</th>
                                        <th class="text-right pb-3 font-medium">Sessions</th>
                                        <th class="text-right pb-3 font-medium">Registrations</th>
                                        <th class="text-right pb-3 font-medium">1st Actions</th>
                                        <th class="text-right pb-3 font-medium">CVR</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($utmCampaigns as $camp)
                                        <tr class="hover:bg-slate-50 transition">
                                            <td class="py-3 font-medium text-slate-800 max-w-[180px] truncate">{{ $camp->utm_campaign }}</td>
                                            <td class="py-3 text-slate-500">{{ $camp->utm_source ?? '—' }}</td>
                                            <td class="py-3">
                                                @if($camp->utm_medium)
                                                    @php
                                                        $badge = match($camp->utm_medium) {
                                                            'cpc', 'paid'  => 'bg-blue-100 text-blue-700',
                                                            'email'        => 'bg-amber-100 text-amber-700',
                                                            'social'       => 'bg-pink-100 text-pink-700',
                                                            'organic'      => 'bg-emerald-100 text-emerald-700',
                                                            default        => 'bg-slate-100 text-slate-600',
                                                        };
                                                    @endphp
                                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badge }}">{{ $camp->utm_medium }}</span>
                                                @else
                                                    <span class="text-slate-400">—</span>
                                                @endif
                                            </td>
                                            <td class="py-3 text-right text-slate-700 font-medium">{{ number_format($camp->sessions) }}</td>
                                            <td class="py-3 text-right text-emerald-700 font-medium">{{ number_format($camp->registrations) }}</td>
                                            <td class="py-3 text-right text-violet-600 font-medium">{{ number_format($camp->first_actions) }}</td>
                                            <td class="py-3 text-right">
                                                <span class="font-semibold {{ $camp->cvr >= 10 ? 'text-emerald-600' : ($camp->cvr >= 5 ? 'text-amber-600' : 'text-slate-500') }}">
                                                    {{ $camp->cvr }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
