<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierController;

class StripeWebhookController extends CashierController
{
    public function handleWebhook(Request $request)
    {
        // Always let Cashier validate signature + process first
        $response = parent::handleWebhook($request);

        $payload = $request->all();
        $eventType = $payload['type'] ?? null;

        $customerId = $payload['data']['object']['customer'] ?? null;
        \Log::info('Stripe webhook received', [
            'event' => $eventType,
            'customer' => $customerId,
        ]);

        if (! $customerId) {
            return $response;
        }

        $user = User::where('stripe_id', $customerId)->first();

        if (! $user) {
            return $response;
        }

        switch ($eventType) {

            case 'invoice.paid':
            case 'customer.subscription.updated':

                $subscription = $payload['data']['object'];
                $item = $subscription['items']['data'][0] ?? null;

                $currentPeriodEnd = data_get($item, 'current_period_end');
                $cancelAt = $subscription['cancel_at'] ?? null;

                $endsAt = $currentPeriodEnd
                    ?? $cancelAt
                    ?? null;

                \Log::info('Stripe webhook received', [
                    'subscription' => $currentPeriodEnd,
                ]);

                $user->update([
                    'is_pro' => true,
                    'usage_count' => 0,

                    // IMPORTANT DATES
                    'subscription_starts_at' => isset($subscription['start_date'])
                        ? Carbon::createFromTimestamp($subscription['start_date'])
                        : null,

                    'subscription_ends_at' => ! empty($subscription['cancel_at'])
                        ? Carbon::createFromTimestamp($endsAt)
                        : null,
                    'subscription_status' => $subscription['status'],
                ]);

                break;

            case 'invoice.payment_failed':
                $user->update([
                    'subscription_status' => 'past_due',
                ]);
                break;

            case 'customer.subscription.deleted':
                $user->update([
                    'is_pro' => false,
                    'subscription_status' => 'canceled',
                    'subscription_ends_at' => null,
                ]);
                break;
        }

        return $response;
    }
}
