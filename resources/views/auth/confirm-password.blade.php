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
                    Confirm your password
                </h2>
                <p class="text-gray-500 text-lg">
                    This is a secure area of the application. Please confirm your password before continuing.
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm', ['locale' => app()->getLocale()]) }}"
                class="space-y-8">
                @csrf

                <!-- Password -->
                <div class="space-y-3">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" type="password" name="password"
                        class="block w-full focus:ring-teal-500 focus:border-teal-500" required
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <!-- Action -->
                <div class="pt-4">
                    <x-primary-button
                        class="w-full py-4 text-base
                               bg-teal-600 hover:bg-teal-700
                               rounded-xl">
                        {{ __('Confirm') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
