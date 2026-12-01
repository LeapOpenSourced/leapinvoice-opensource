<x-guest-layout>

    {{-- Header --}}
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-gray-900">
            {{ __('Partner Portal') }}
        </h2>
        <p class="text-gray-500 mt-3 text-lg">
            {{ __('Login to manage your services and dashboard') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-8" :status="session('status')" />

    <form method="POST" action="" class="space-y-8 max-w-md mx-auto">
        @csrf

        <!-- Email -->
        <div class="space-y-3">
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="mt-2 block w-full focus:ring-blue-500 focus:border-blue-500" type="email"
                name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="space-y-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="mt-2 block w-full focus:ring-blue-500 focus:border-blue-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                <span class="text-sm text-gray-600">
                    Remember me
                </span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request', ['locale' => app()->getLocale()]) }}"
                    class="text-sm text-gray-500 hover:text-teal-600 transition">
                    {{ __('login.forget') }}
                </a>
            @endif
        </div>

        <!-- Action -->
        <div class="pt-6">
            <x-primary-button class="w-full py-4 text-base bg-blue-600 hover:bg-blue-700 rounded-xl">
                Login as Partner
            </x-primary-button>
            @if (\App\Support\Features::googleLogin())
            <!-- Google Login -->
            <a href="{{ route('google.redirect') }}"
                class="group flex items-center justify-center gap-3 w-full px-5 py-3 border mt-2 border-gray-300 rounded-xl bg-white text-gray-700 font-medium shadow-sm hover:shadow-md hover:bg-gray-50 transition-all duration-200">

                <svg class="w-5 h-5" viewBox="0 0 48 48">
                    <path fill="#EA4335"
                        d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.86-6.86C35.9 2.3 30.37 0 24 0 14.63 0 6.44 5.48 2.56 13.44l7.98 6.2C12.36 13.6 17.72 9.5 24 9.5z" />
                    <path fill="#4285F4"
                        d="M46.5 24.5c0-1.63-.15-3.2-.43-4.73H24v9.01h12.69c-.55 2.98-2.22 5.51-4.73 7.2l7.27 5.66C43.9 37.63 46.5 31.65 46.5 24.5z" />
                    <path fill="#FBBC05"
                        d="M10.54 28.64A14.5 14.5 0 019.5 24c0-1.62.38-3.15 1.04-4.64l-7.98-6.2A23.92 23.92 0 000 24c0 3.84.92 7.48 2.56 10.84l7.98-6.2z" />
                    <path fill="#34A853"
                        d="M24 48c6.37 0 11.72-2.1 15.63-5.7l-7.27-5.66c-2.02 1.36-4.61 2.16-8.36 2.16-6.28 0-11.64-4.1-13.46-9.64l-7.98 6.2C6.44 42.52 14.63 48 24 48z" />
                </svg>

                <span class="text-sm sm:text-base">
                    {{ __('login.google_login') }}
                </span>
            </a>
            @endif

            <!-- Back to User Login -->
            <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="group flex items-center mt-4 justify-center gap-2 w-full px-5 py-3
                       border border-gray-300 rounded-xl bg-white text-gray-600
                       hover:bg-gray-50 transition-all duration-200">

                <svg class="w-5 h-5 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>

                <span class="text-sm sm:text-base">
                    Back to User Login
                </span>
            </a>
        </div>

    </form>

</x-guest-layout>