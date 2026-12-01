<section class="space-y-6">
    @php
        $user = auth()->user();
        $subscription = $user?->subscription('monthly') ?? $user?->subscription('yearly');
        $isPaused = $subscription?->paused() || $subscription?->onPausedGracePeriod();
        $isCanceling = $subscription?->onGracePeriod();

        $planName = 'Pro Plan';
        $nextPayment = $user?->subscription_ends_at;

        if ($subscription) {
            $planName = match ($subscription->type ?? null) {
                'yearly' => 'Pro Yearly',
                'monthly' => 'Pro Monthly',
                default => 'Promo Pro Plan',
            };
        }
    @endphp

    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('profile.subscription_management') }}
        </h2>

        @if($subscription)
            <p class="mt-1 text-sm text-gray-600">
                {{ __('profile.subscription_cancel_sub1') }} <strong>{{ $planName }}</strong>.
            </p>

            {{-- ✅ NEXT PAYMENT FROM DB --}}
            @if($nextPayment)
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('profile.subscription_cancel_sub2') }} {{ \Carbon\Carbon::parse($nextPayment)->format('F d, Y') }}
                </p>
            @endif

            @if ($isPaused)
                <p class="mt-1 text-sm text-orange-600">
                    Subscription is paused. Resume it to reactivate billing.
                </p>
            @elseif ($isCanceling)
                <p class="mt-1 text-sm text-orange-600">
                    {{ __('profile.subscription_cancel_sub3') }}
                </p>
            @else
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('profile.subscription_cancel_sub4') }}
                </p>
            @endif
        @else
            <p class="mt-1 text-sm text-gray-600">
                {{ __('profile.subscription_cancel_sub5') }}
            </p>
        @endif

        <div class="text-xs text-gray-400">
            {{ __('profile.subscription_cancel_sub6') }}
        </div>

    </header>

    {{-- ACTIVE → SHOW CANCEL --}}
    @if($subscription && !$isPaused && !$isCanceling)

        <x-danger-button class="bg-orange-600 hover:bg-orange-700" x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-cancel-subscription')">
            {{ __('profile.cancel_subscription') }}
        </x-danger-button>

        <x-modal name="confirm-cancel-subscription" focusable>
            <form method="post" action="{{ route('profile.subscription.cancel', ['locale' => app()->getLocale()]) }}"
                class="p-6">

                @csrf

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('profile.cancel_subscription') }}
                </h2>

                <p class="mt-2 text-sm text-gray-600">
                    {{__('profile.subscription_cancel_sub7')}}
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('profile.keep_subscription') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('profile.cancel_subscription') }}
                    </x-danger-button>
                </div>

            </form>
        </x-modal>

        {{-- CANCELLED → SHOW RESUME --}}
    @elseif($subscription && $isPaused)

        <form method="POST" action="{{ route('profile.subscription.resume', ['locale' => app()->getLocale()]) }}">
            @csrf

            <x-primary-button class="bg-green-600 hover:bg-green-700">
                {{ __('profile.resume_subscription') }}
            </x-primary-button>
        </form>

    @elseif($subscription && $isCanceling)

        <form method="POST" action="{{ route('profile.subscription.resume', ['locale' => app()->getLocale()]) }}">
            @csrf

            <x-primary-button class="bg-green-600 hover:bg-green-700">
                {{ __('profile.keep_subscription') }}
            </x-primary-button>
        </form>

    @endif
</section>
