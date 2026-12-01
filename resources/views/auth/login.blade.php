<x-guest-layout>

  @if(session('error'))
    <div class="mb-4 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">


        <div>
            <p class="font-medium">Authentication Required</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>
    </div>
@endif

    <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-slate-50/80 px-5 py-4 shadow-sm">
        <div class="flex items-center gap-4">
            <div
                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-teal-900 to-teal-700 text-white shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 21h16.5M4.5 3h15a.75.75 0 0 1 .75.75v11.25a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V3.75A.75.75 0 0 1 4.5 3Zm3 18v-4.5h9V21" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-slate-900"> Want to become a partner? </p>
                <p class="text-xs text-slate-500"> Create a partner workspace and manage clients, invoices, and
                    collaborations. </p>
            </div>
        </div> <a href="{{ route('register.partner', ['locale' => app()->getLocale()]) }}"
            class="shrink-0 rounded-xl bg-gradient-to-r from-teal-900 to-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-teal-900/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl">
            Join </a>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-8" :status="session('status')" />

    <form method="POST" action="{{ route('login', ['locale' => app()->getLocale()]) }}"
        class="mx-auto max-w-md space-y-6">
        @csrf

        <!-- Email -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('login.email_address')" />
            <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500" type="email"
                name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <x-input-label for="password" :value="__(__('login.password'))" />
            <x-text-input id="password" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-teal-600 focus:ring-teal-500" />
                <span class="text-sm text-gray-600">
                    {{ __('login.remember_me') }}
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
            <x-primary-button class="w-full rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl">
                {{ __('login.login') }}
            </x-primary-button>

            @if (\App\Support\Features::googleLogin())
            <!-- Divider -->
            <div class="my-6 flex items-center">
                <div class="flex-grow h-px bg-gray-200"></div>
                <span class="px-3 text-sm text-gray-400">or</span>
                <div class="flex-grow h-px bg-gray-200"></div>
            </div>

            <!-- Google Login -->
            <a href="{{ route('google.redirect') }}"
                class="group flex w-full items-center justify-center gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-3 font-medium text-slate-700 shadow-sm transition-all duration-200 hover:bg-slate-50 hover:shadow-md">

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

            <div class="mt-4 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register', ['locale' => app()->getLocale()]) }}"
                    class="ml-1 font-semibold text-teal-600 transition hover:text-teal-700">
                    Register
                </a>
            </div>

        </div>

    </form>

</x-guest-layout>