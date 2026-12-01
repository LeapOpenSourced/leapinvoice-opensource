<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('profile.reset_account_title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('profile.action_irreversible') }}
        </p>
    </header>

    <x-danger-button class="bg-orange-600 hover:bg-orange-700 focus:bg-orange-700 active:bg-orange-900" x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-account-reset')">
        {{ __('profile.reset_account') }}
    </x-danger-button>

    <x-modal name="confirm-account-reset" :show="$errors->accountReset->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.reset', ['locale' => app()->getLocale()]) }}""
            class=" p-6">
            @csrf
            @method('post')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('profile.confirm_reset_account') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('profile.confirm_reset_account_description') }}
            </p>

            <div class="mt-6">
                <x-input-label for="reset_password" value="{{ __('profile.password') }}" class="sr-only" />

                <x-text-input id="reset_password" name="password" type="password" class="mt-1 block w-3/4"
                    placeholder="{{ __('profile.password') }}" />

                <x-input-error :messages="$errors->accountReset->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('profile.cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-orange-600 hover:bg-orange-700">
                    {{ __('profile.reset_account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>