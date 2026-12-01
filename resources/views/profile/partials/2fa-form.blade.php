<a href="{{ route('2fa.settings') }}" class="flex items-center justify-between p-4 border rounded-xl m-2 transition
            {{ $user->google2fa_enabled
    ? 'bg-teal-50 border-teal-200 hover:bg-teal-100'
    : 'bg-red-50 border-red-200 hover:bg-red-100' }}">

    <div class="flex items-start gap-3">

        <div class="w-10 h-10 rounded-xl flex items-center justify-center
                    {{ $user->google2fa_enabled
    ? 'bg-teal-100 text-teal-600'
    : 'bg-red-100 text-red-600' }}">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">

                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V9a5 5 0 00-10 0v2H6a2 2 0 00-2 2v6a2 2 0 002 2zm3-10V9a3 3 0 016 0v2H9z" />
            </svg>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-gray-900">
                Two-Factor Authentication
            </h3>

            <p class="text-xs mt-1
                        {{ $user->google2fa_enabled
    ? 'text-teal-700'
    : 'text-red-700' }}">
                {{ $user->google2fa_enabled
    ? 'Your account is protected with 2FA.'
    : '2FA is currently disabled. Your account is less secure.' }}
            </p>
        </div>

    </div>

    <div class="flex items-center gap-3">

        <span class="text-xs font-semibold px-3 py-1 rounded-full
                    {{ $user->google2fa_enabled
    ? 'bg-teal-100 text-teal-700'
    : 'bg-red-100 text-red-700' }}">

            {{ $user->google2fa_enabled ? 'Enabled' : 'Disabled' }}

        </span>

        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>

    </div>

</a>