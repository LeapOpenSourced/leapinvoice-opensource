<section>
    <div class="mt-2">
        @if ($user->hasEconomic())
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 px-3 py-1.5 text-sm font-medium text-green-800">
                    <svg class="h-4 w-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('profile.economic_connected') }}
                </span>

                <form method="post" action="{{ route('profile.economic.disconnect', ['locale' => app()->getLocale()]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 underline hover:text-red-800 transition">
                        {{ __('profile.economic_disconnect') }}
                    </button>
                </form>
            </div>
        @else
            <a href="{{ route('profile.economic.connect', ['locale' => app()->getLocale()]) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
                {{ __('profile.economic_connect') }}
            </a>

            @if ($errors->has('economic_credentials'))
                <p class="mt-2 text-sm text-red-600">{{ $errors->first('economic_credentials') }}</p>
            @endif
        @endif
    </div>
</section>
