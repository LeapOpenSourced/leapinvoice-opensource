<section>
    <form method="post" action="{{ route('profile.business.update', ['locale' => app()->getLocale()]) }}"
        enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        {{-- Business Name --}}
        <div>
            <x-input-label for="business_name">
                {{ __('profile.business_name') }} <span class="text-red-500 ml-0.5">*</span>
            </x-input-label>
            <x-text-input id="business_name" name="business_name" type="text" class="mt-1 block w-full"
                :value="old('business_name', $user->business_name)" required autocomplete="organization" />
            <p class="mt-1 text-xs text-gray-500">The legal name of your business. Appears on all invoices.</p>
            <x-input-error class="mt-2" :messages="$errors->get('business_name')" />
        </div>

        {{-- Business Identification --}}
        <div>
            <x-input-label for="identification" :value="__('profile.business_identification')" />
            <x-text-input id="identification" name="identification" type="text" class="mt-1 block w-full"
                :value="old('identification', $user->identification)" />
            <p class="mt-1 text-xs text-gray-500">{{ __('profile.business_identification_hint') }} Used for legal and tax compliance on invoices.</p>
            <x-input-error class="mt-2" :messages="$errors->get('identification')" />
        </div>

        {{-- Business Address --}}
        <div>
            <x-input-label for="business_address" :value="__('profile.business_address')" />
            <x-text-input id="business_address" name="business_address" type="text" class="mt-1 block w-full"
                :value="old('business_address', $user->business_address)" autocomplete="street-address" />
            <p class="mt-1 text-xs text-gray-500">Street address of your business. Printed on invoice headers.</p>
            <x-input-error class="mt-2" :messages="$errors->get('business_address')" />
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="business_city" :value="__('profile.city')" />
                <x-text-input id="business_city" name="business_city" type="text" class="mt-1 block w-full"
                    :value="old('business_city', $user->business_city)" autocomplete="address-level2" />
                <x-input-error class="mt-2" :messages="$errors->get('business_city')" />
            </div>
            <div>
                <x-input-label for="business_state" :value="__('profile.state')" />
                <x-text-input id="business_state" name="business_state" type="text" class="mt-1 block w-full"
                    :value="old('business_state', $user->business_state)" autocomplete="address-level1" />
                <x-input-error class="mt-2" :messages="$errors->get('business_state')" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="business_postal_code" :value="__('profile.postal_code')" />
                <x-text-input id="business_postal_code" name="business_postal_code" type="text" class="mt-1 block w-full"
                    :value="old('business_postal_code', $user->business_postal_code)" autocomplete="postal-code" />
                <x-input-error class="mt-2" :messages="$errors->get('business_postal_code')" />
            </div>
            <div>
                <x-input-label for="country" :value="__('customer_create.form.country')" />
                <select id="country" name="country"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="" disabled {{ $user->country ? '' : 'selected' }}>
                        {{ __('customer_create.form.select_country') }}
                    </option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->country_id }}"
                            {{ $user->country === $country->country_id ? 'selected' : '' }}>
                            {{ $country->iso2 }} — {{ $country->short_name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">Your country affects tax rules and invoice formatting.</p>
                <x-input-error class="mt-2" :messages="$errors->get('country')" />
            </div>
        </div>

        {{-- Company Logo --}}
        <div>
            <x-input-label for="company_logo" :value="__('profile.company_logo')" />
            <p class="mt-1 text-xs text-gray-500">{{ __('profile.company_logo_hint') }}</p>
            @if ($user->company_logo)
                <div class="mt-2 flex items-center gap-4">
                    <img src="{{ asset('storage/' . $user->company_logo) }}" alt="Company Logo"
                        class="h-16 w-16 rounded-lg object-contain border bg-white" />
                    <span class="text-sm text-gray-500">{{ __('profile.current_logo') }}</span>
                </div>
            @endif
            <input id="company_logo" name="company_logo" type="file" accept="image/*"
                class="mt-2 block w-full text-sm text-gray-700
                       file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                       file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100" />
            <x-input-error class="mt-2" :messages="$errors->get('company_logo')" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>{{ __('profile.save') }}</x-primary-button>
            @if (session('status') === 'Business information updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">{{ __('profile.saved') }}</p>
            @endif
        </div>
    </form>
</section>
