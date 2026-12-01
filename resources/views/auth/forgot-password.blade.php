<x-guest-layout>
    <div
        class="min-h-screen flex items-center justify-center
               bg-gradient-to-br from-teal-50 via-white to-teal-100
               px-6 py-12">

        <div
            class="bg-white rounded-3xl shadow-xl
                   max-w-lg w-full
                   p-10 sm:p-12
                   space-y-10">

            {{-- Header --}}
            <div class="text-center space-y-3">
                <h2 class="text-3xl font-bold text-gray-900">
                    Forgot your password?
                </h2>
                <p class="text-gray-500 text-lg">
                    Enter your email and we’ll send you a reset link
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status :status="session('status')" />

            <form method="POST" action="{{ route('password.email', ['locale' => app()->getLocale()]) }}"
                class="space-y-8">
                @csrf

                <!-- Email -->
                <div class="space-y-3">
                    <x-input-label for="email" :value="__('Email Address')" />
                    <x-text-input id="email" type="email" name="email"
                        class="block w-full focus:ring-teal-500 focus:border-teal-500" :value="old('email')" required
                        autofocus />
                    <x-input-error :messages="$errors->get('email')" />
                </div>

                <!-- Action -->
                <div class="pt-4">
                    <x-primary-button
                        class="w-full py-4 text-base
                               bg-teal-600 hover:bg-teal-700
                               rounded-xl">
                        {{ __('Email Password Reset Link') }}
                    </x-primary-button>
                </div>

                <!-- Back to Login -->
                <div class="text-center pt-2">
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                        class="text-sm text-gray-500 hover:text-teal-600 transition">
                        Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
