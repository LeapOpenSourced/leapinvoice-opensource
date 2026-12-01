<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('profile.nav_title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('profile.nav_desc') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.nav.update', ['locale' => app()->getLocale()]) }}"
        enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Business Identification --}}
        <div>
            <x-input-label for="nav_login" :value="__('profile.nav_username')" />
            <x-text-input required id="nav_login" name="nav_login" type="text" class="mt-1 block w-full"
                :value="old('nav_login', $user->nav->nav_login ?? '')" />

            <x-input-error class="mt-2" :messages="$errors->get('nav_login')" />
        </div>

        <div>
            <x-input-label for="nav_password" :value="__('profile.nav_password')" />
            <x-text-input required id="nav_password" name="nav_password" type="text" class="mt-1 block w-full"
                :value="old('nav_password', $user->nav->nav_password ?? '')" />

            <x-input-error class="mt-2" :messages="$errors->get('nav_password')" />
        </div>

        <div>
            <x-input-label for="nav_tax" :value="__('profile.nav_tax')" />
            <x-text-input required id="nav_tax" name="nav_tax" type="text" class="mt-1 block w-full"
                :value="old('nav_tax', $user->nav->nav_tax ?? '')" />

            <x-input-error class="mt-2" :messages="$errors->get('nav_tax')" />
        </div>


        <div>
            <x-input-label for="nav_sign_key" :value="__('profile.sign_key')" />
            <x-text-input required id="nav_sign_key" name="nav_sign_key" type="text" class="mt-1 block w-full"
                :value="old('nav_sign_key', $user->nav->nav_sign_key ?? '')" />

            <x-input-error class="mt-2" :messages="$errors->get('nav_sign_key')" />
        </div>

        <div>
            <x-input-label for="nav_ex_key" :value="__('profile.ex_key')" />
            <x-text-input required id="nav_ex_key" name="nav_ex_key" type="text" class="mt-1 block w-full"
                :value="old('nav_ex_key', $user->nav->nav_ex_key ?? '')" />

            <x-input-error class="mt-2" :messages="$errors->get('nav_ex_key')" />
        </div>



        {{-- Actions --}}
        <div class="flex items-center gap-4">
            <x-primary-button> {{ __('profile.save') }}</x-primary-button>

            @if (session('status') === 'nav-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">
                    {{ __('profile.saved') }}
                </p>
            @endif

            @if ($errors->has('nav_credentials'))
                <div class="text-red-600 text-sm mt-2">
                    {{ $errors->first('nav_credentials') }}
                </div>
            @endif
        </div>
    </form>
</section>
