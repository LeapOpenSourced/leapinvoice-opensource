<form method="POST" action="{{ route('profile.vat.update', ['locale' => app()->getLocale()]) }}"
    x-data="{ loading: false }" class="flex items-center justify-between p-4 border rounded-xl bg-gray-50 m-2">

    @csrf
    @method('PATCH')

    <div>
        <h3 class="text-sm font-semibold text-gray-900">
            {{ __('profile.vat_enabled') }}
        </h3>
        <p class="text-xs text-gray-500">
            {{__('profile.vat_enabled_desc')}}
        </p>
    </div>

    <!-- Hidden fallback -->
    <input type="hidden" name="tax_on" value="0">

    <label class="relative inline-flex items-center cursor-pointer">
        <input type="checkbox" name="tax_on" value="1" class="sr-only peer" :disabled="loading" {{ $user->tax_on ? 'checked' : '' }} @change="
                                                loading = true;
                                                $el.closest('form').submit();
                                           ">

        <div
            class="w-11 h-6 bg-gray-300 peer-focus:ring-2 peer-focus:ring-teal-500 rounded-full peer peer-checked:bg-teal-600 transition">
        </div>

        <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-5"></div>
    </label>

</form>
