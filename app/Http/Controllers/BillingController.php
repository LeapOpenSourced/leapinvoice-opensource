<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Paddle\Checkout;

class BillingController extends Controller
{
    public function index($locale)
    {
        $monthlyCheckout = null;
        $yearlyCheckout = null;

        if (config('services.paddle.enabled', false)) {
            $monthlyPriceId = config('services.paddle.monthly_checkout_id');
            $yearlyPriceId = config('services.paddle.yearly_checkout_id');

            if (filled($monthlyPriceId)) {
                $monthlyCheckout = auth()->user()?->checkout($monthlyPriceId)
                    ->returnTo(route('dashboard', ['locale' => $locale]));
            }

            if (filled($yearlyPriceId)) {

                $yearlyCheckout = auth()->user()?->checkout($yearlyPriceId)
                    ->returnTo(route('dashboard', ['locale' => $locale]));

            }
        }


        return view('billing.plans', compact('monthlyCheckout', 'yearlyCheckout'));
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:monthly,yearly',
        ]);

        $locale = app()->getLocale();
        $plan = $request->plan;

        if (config('services.paddle.enabled', false)) {
            $checkoutId = match ($plan) {
                'yearly' => config('services.paddle.yearly_checkout_id'),
                default => config('services.paddle.monthly_checkout_id'),
            };

            if (filled($checkoutId)) {
                $checkout = $request->user()?->checkout($checkoutId)
                    ->returnTo(route('dashboard', ['locale' => $locale]));

                return view('billing.checkout', compact('checkout'));
            }

            return back()->with('error', 'Paddle checkout is not configured yet. Please add your Paddle checkout IDs to the environment first.');
        }

        return back()->with('error', 'Paddle checkout is enabled, so the Stripe billing path is not used.');
    }

}
