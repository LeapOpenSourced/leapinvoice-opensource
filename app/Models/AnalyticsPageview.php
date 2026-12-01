<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AnalyticsPageview extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'user_id',
        'url',
        'route_name',
        'referrer',
        'ip_hash',
        'funnel_stage',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public static function recordFunnelStage(Request $request, string $stage, ?int $userId): void
    {
        try {
            $utms = $request->hasSession() ? $request->session()->get('analytics_utms', []) : [];

            static::create([
                'session_id' => $request->hasSession() ? $request->session()->getId() : 'cli',
                'user_id' => $userId,
                'url' => $request->fullUrl(),
                'route_name' => $request->route()?->getName(),
                'referrer' => substr((string) $request->headers->get('referer', ''), 0, 1000) ?: null,
                'ip_hash' => hash('sha256', $request->ip()),
                'funnel_stage' => $stage,
                'utm_source' => $utms['utm_source'] ?? null,
                'utm_medium' => $utms['utm_medium'] ?? null,
                'utm_campaign' => $utms['utm_campaign'] ?? null,
                'utm_content' => $utms['utm_content'] ?? null,
                'utm_term' => $utms['utm_term'] ?? null,
            ]);
        } catch (\Throwable) {
            // Never break the app for analytics
        }
    }
}
