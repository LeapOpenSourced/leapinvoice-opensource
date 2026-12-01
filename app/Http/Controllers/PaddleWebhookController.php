<?php

namespace App\Http\Controllers;

use App\Models\PaddleCustomer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaddleWebhookController extends Controller
{
    protected const SUBSCRIPTION_EVENTS = [
        'subscription.activated',
        'subscription.canceled',
        'subscription.created',
        'subscription.imported',
        'subscription.past_due',
        'subscription.paused',
        'subscription.resumed',
        'subscription.trialing',
        'subscription.updated',
    ];

    public function __invoke(Request $request)
    {
        $payload = $request->all();
        $eventType = $payload['event_type'] ?? $payload['event'] ?? null;
        $eventData = $payload['data'] ?? [];

        Log::info('Paddle webhook received', [
            'event' => $eventType,
            'data' => $eventData,
        ]);

        if (! in_array($eventType, self::SUBSCRIPTION_EVENTS, true) && ! $this->isSuccessfulTransaction($eventType, $eventData)) {
            return response()->json(['status' => 'ignored']);
        }

        $user = $this->resolveUser($eventData, $payload);

        Log::info('Paddle webhook resolved user', [
            'event' => $eventType,
            'customer_id' => $eventData['customer_id'] ?? null,
            'user_id' => $user?->id,
            'email' => $user?->email,
        ]);

        if (! $user) {
            return response()->json(['status' => 'user_not_found'], 404);
        }

        [$subscriptionStatus, $isPro] = $this->resolveSubscriptionState($eventType, $eventData);
        $startDate = $this->extractStartDate($eventData);
        $endDate = $this->extractEndDate($eventData);

        $user->forceFill([
            'is_pro' => $isPro,
            'subscription_status' => $subscriptionStatus,
            'subscription_starts_at' => $isPro ? $startDate : $user->subscription_starts_at,
            'subscription_ends_at' => $isPro ? null : $endDate,
        ])->save();

        if (in_array($eventType, self::SUBSCRIPTION_EVENTS, true)) {
            $this->syncSubscriptionRecord($user, $eventData, $subscriptionStatus);
        }

        return response()->json(['status' => 'ok']);
    }

    protected function isSuccessfulTransaction(?string $eventType, array $eventData): bool
    {
        return $eventType === 'transaction.completed'
            && in_array(strtolower((string) ($eventData['status'] ?? '')), ['completed', 'paid', 'succeeded'], true);
    }

    protected function extractStartDate(array $eventData): ?Carbon
    {
        $candidates = [
            $eventData['started_at'] ?? null,
            $eventData['created_at'] ?? null,
            $eventData['current_billing_period']['starts_at'] ?? null,
            $eventData['first_billed_at'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (empty($candidate)) {
                continue;
            }

            try {
                return Carbon::parse($candidate);
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    protected function extractEndDate(array $eventData): ?Carbon
    {
        $candidates = [
            $eventData['canceled_at'] ?? null,
            $eventData['scheduled_change']['effective_at'] ?? null,
            $eventData['current_billing_period']['ends_at'] ?? null,
        ];

        foreach ($candidates as $candidate) {
            if (empty($candidate)) {
                continue;
            }

            try {
                return Carbon::parse($candidate);
            } catch (\Throwable) {
                continue;
            }
        }

        return null;
    }

    protected function resolveSubscriptionState(?string $eventType, array $eventData): array
    {
        $status = strtolower((string) ($eventData['status'] ?? ''));

        return match ($eventType) {
            'subscription.canceled' => ['canceled', false],
            'subscription.paused' => ['paused', false],
            'subscription.past_due' => ['past_due', false],
            'subscription.trialing' => ['trialing', true],
            'subscription.activated', 'subscription.resumed' => ['active', true],
            'subscription.created', 'subscription.imported', 'subscription.updated' => $this->fromStatus($status),
            default => ['active', true],
        };
    }

    protected function fromStatus(string $status): array
    {
        return match ($status) {
            'active' => ['active', true],
            'trialing' => ['trialing', true],
            'canceled' => ['canceled', false],
            'paused' => ['paused', false],
            'past_due' => ['past_due', false],
            default => ['active', true],
        };
    }

    protected function syncSubscriptionRecord(User $user, array $eventData, string $status): void
    {
        $subscriptionId = $eventData['id'] ?? null;
        $canceledAt = $this->extractEndDate($eventData);
        $pausedAt = isset($eventData['paused_at']) ? Carbon::parse($eventData['paused_at']) : null;
        $trialEndsAt = $status === 'trialing' && isset($eventData['next_billed_at'])
            ? Carbon::parse($eventData['next_billed_at'])
            : null;

        $items = $eventData['items'] ?? [];
        $price = $items[0]['price'] ?? [];
        $billingInterval = $price['billing_cycle']['interval'] ?? null;
        $type = match ($billingInterval) {
            'year' => 'yearly',
            'month' => 'monthly',
            default => 'default',
        };

        $payload = [
            'billable_type' => User::class,
            'billable_id' => $user->id,
            'type' => $type,
            'paddle_id' => $subscriptionId ?? 'paddle-'.$user->id,
            'status' => $status,
            'trial_ends_at' => $trialEndsAt,
            'paused_at' => $pausedAt,
            'ends_at' => $canceledAt,
        ];

        DB::table('subscriptions')->updateOrInsert(
            ['paddle_id' => $payload['paddle_id']],
            array_merge($payload, [
                'created_at' => now(),
                'updated_at' => now(),
            ])
        );
    }

    protected function resolveUser(array $eventData, array $payload): ?User
    {
        $customerId = $eventData['customer_id'] ?? $payload['customer_id'] ?? null;

        if ($customerId) {
            $customer = PaddleCustomer::query()
                ->where('paddle_id', $customerId)
                ->first();

            if ($customer) {
                $billable = $customer->billable()->first();

                if ($billable instanceof User) {
                    Log::info('Paddle webhook matched user by customer id', [
                        'customer_id' => $customerId,
                        'user_id' => $billable->id,
                        'email' => $billable->email,
                    ]);

                    return $billable;
                }
            }
        }

        $email = $eventData['customer_email'] ?? $eventData['email'] ?? null;

        if ($email) {
            $user = User::where('email', $email)->first();

            if ($user) {
                return $user;
            }
        }

        $customData = $eventData['custom_data'] ?? $payload['custom_data'] ?? [];
        $userId = $customData['user_id'] ?? null;

        if (is_numeric($userId)) {
            return User::find((int) $userId);
        }

        return null;
    }
}
