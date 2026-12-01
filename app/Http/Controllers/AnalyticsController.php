<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsPageview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request, string $locale)
    {
        $days = (int) $request->get('days', 30);
        if (! in_array($days, [7, 30, 90, 365])) {
            $days = 30;
        }

        $since = now()->subDays($days);
        $base = fn () => AnalyticsPageview::where('created_at', '>=', $since);

        // --- Core metrics ---
        $totalViews = $base()->count();
        $uniqueSessions = $base()->distinct('session_id')->count('session_id');
        $guestSessions = $base()->whereNull('user_id')->distinct('session_id')->count('session_id');
        $registerViews = $base()->where('funnel_stage', 'register_view')->distinct('session_id')->count('session_id');
        $registrations = $base()->where('funnel_stage', 'registered')->distinct('user_id')->count('user_id');
        $firstActions = $base()->where('funnel_stage', 'first_action')->distinct('user_id')->count('user_id');

        $funnel = [
            ['label' => 'Visited site',      'count' => $uniqueSessions,  'stage' => null],
            ['label' => 'Viewed register',   'count' => $registerViews,   'stage' => 'register_view'],
            ['label' => 'Registered',        'count' => $registrations,   'stage' => 'registered'],
            ['label' => 'Took first action', 'count' => $firstActions,    'stage' => 'first_action'],
        ];

        // --- Pages ---
        $topPages = $base()
            ->select('route_name', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT session_id) as unique_sessions'))
            ->groupBy('route_name')
            ->orderByDesc('views')
            ->limit(15)
            ->get();

        $lastSeenSub = AnalyticsPageview::where('created_at', '>=', $since)
            ->select('session_id', DB::raw('MAX(created_at) as last_activity'))
            ->groupBy('session_id');

        $exitPages = DB::table('analytics_pageviews as a')
            ->joinSub($lastSeenSub, 'b', function ($join) {
                $join->on('a.session_id', '=', 'b.session_id')
                    ->on('a.created_at', '=', 'b.last_activity');
            })
            ->where('a.created_at', '>=', $since)
            ->select('a.route_name', DB::raw('COUNT(*) as sessions'))
            ->groupBy('a.route_name')
            ->orderByDesc('sessions')
            ->limit(10)
            ->get();

        // --- Referrers ---
        $topReferrers = $base()
            ->whereNotNull('referrer')
            ->whereNull('utm_source')
            ->select('referrer', DB::raw('COUNT(DISTINCT session_id) as visits'))
            ->groupBy('referrer')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        // --- Daily trend ---
        $dailyViews = AnalyticsPageview::where('created_at', '>=', $since)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT session_id) as sessions'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // --- Marketing: UTM campaigns ---
        $utmCampaigns = DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->whereNotNull('utm_campaign')
            ->select(
                'utm_campaign',
                'utm_source',
                'utm_medium',
                DB::raw('COUNT(DISTINCT session_id) as sessions'),
                DB::raw("COUNT(DISTINCT CASE WHEN funnel_stage = 'registered' THEN session_id END) as registrations"),
                DB::raw("COUNT(DISTINCT CASE WHEN funnel_stage = 'first_action' THEN session_id END) as first_actions")
            )
            ->groupBy('utm_campaign', 'utm_source', 'utm_medium')
            ->orderByDesc('sessions')
            ->limit(20)
            ->get()
            ->map(function ($row) {
                $row->cvr = $row->sessions > 0
                    ? round($row->registrations / $row->sessions * 100, 1)
                    : 0;

                return $row;
            });

        // --- Marketing: UTM sources ---
        $utmSources = DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->whereNotNull('utm_source')
            ->select(
                'utm_source',
                DB::raw('COUNT(DISTINCT session_id) as sessions'),
                DB::raw("COUNT(DISTINCT CASE WHEN funnel_stage = 'registered' THEN session_id END) as registrations")
            )
            ->groupBy('utm_source')
            ->orderByDesc('sessions')
            ->limit(15)
            ->get();

        // --- Marketing: UTM mediums ---
        $utmMediums = DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->whereNotNull('utm_medium')
            ->select(
                'utm_medium',
                DB::raw('COUNT(DISTINCT session_id) as sessions'),
                DB::raw("COUNT(DISTINCT CASE WHEN funnel_stage = 'registered' THEN session_id END) as registrations")
            )
            ->groupBy('utm_medium')
            ->orderByDesc('sessions')
            ->limit(10)
            ->get();

        // --- Marketing: paid vs organic vs email ---
        $paidSessions = DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->where('utm_medium', 'cpc')
            ->distinct('session_id')
            ->count('session_id');

        $emailSessions = DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->where('utm_medium', 'email')
            ->distinct('session_id')
            ->count('session_id');

        $organicSessions = $uniqueSessions - DB::table('analytics_pageviews')
            ->where('created_at', '>=', $since)
            ->whereNotNull('utm_source')
            ->distinct('session_id')
            ->count('session_id');

        $trafficChannels = [
            ['label' => 'Organic / Direct', 'sessions' => max(0, $organicSessions), 'color' => 'bg-slate-400'],
            ['label' => 'Paid (CPC)',        'sessions' => $paidSessions,             'color' => 'bg-blue-500'],
            ['label' => 'Email',             'sessions' => $emailSessions,            'color' => 'bg-amber-400'],
        ];

        return view('admin.analytics', compact(
            'days', 'totalViews', 'uniqueSessions', 'guestSessions',
            'registerViews', 'registrations', 'firstActions',
            'funnel', 'topPages', 'exitPages', 'topReferrers', 'dailyViews',
            'utmCampaigns', 'utmSources', 'utmMediums', 'trafficChannels'
        ));
    }
}
