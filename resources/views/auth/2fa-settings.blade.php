<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-breadcrumbs :items="[
        [
            'label' => __('invoice_create.dashboard'),
            'url' => route('dashboard', ['locale' => app()->getLocale()]),
        ],
        [
            'label' => __('Profile Settings'),
            'url' => route('profile.edit', ['locale' => app()->getLocale()]),
        ],
        ['label' => __('2FA Authentication')],
    ]" />
        </div>
    </x-slot>
<div class="max-w-6xl mx-auto px-4 py-10 space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">
            Security & Authentication
        </h1>
        <p class="text-slate-500 mt-2">
            Manage two-factor authentication and recovery access to protect your account.
        </p>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="flex gap-3 p-4 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-700">
            <span>✔</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="flex gap-3 p-4 rounded-2xl border border-red-200 bg-red-50 text-red-700">
            <span>!</span>
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- MAIN --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- 2FA CARD --}}
            <div class="bg-white border border-slate-200 rounded-3xl shadow-sm overflow-hidden">

                {{-- HEADER --}}
                <div class="flex items-center justify-between p-6 border-b border-slate-100">

                    <div class="flex items-center gap-4">

                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center
                            {{ $user->google2fa_enabled ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                            🔐
                        </div>

                        <div>
                            <h2 class="text-lg font-semibold text-slate-900">
                                Two-Factor Authentication
                            </h2>

                            <p class="text-sm mt-1
                                {{ $user->google2fa_enabled ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $user->google2fa_enabled
    ? 'Enabled — your account is protected'
    : 'Disabled — add extra security to your account' }}
                            </p>
                        </div>

                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        {{ $user->google2fa_enabled
    ? 'bg-emerald-100 text-emerald-700'
    : 'bg-rose-100 text-rose-700' }}">
                        {{ $user->google2fa_enabled ? 'Active' : 'Inactive' }}
                    </span>

                </div>

                {{-- BODY --}}
                <div class="p-6">

                    @if(!$user->google2fa_enabled)

                        <div class="grid md:grid-cols-2 gap-10 items-center">

                            {{-- QR --}}
                            <div class="flex justify-center">
                                <div class="p-5 border rounded-3xl bg-slate-50">
                                    <img class="w-56 h-56"
                                        src="https://quickchart.io/qr?text={{ urlencode($qrCodeUrl) }}">
                                </div>
                            </div>

                            {{-- STEPS --}}
                            <div class="space-y-5">

                                <h3 class="text-base font-semibold text-slate-900">
                                    Setup in 3 steps
                                </h3>

                                @foreach([
        'Install an authenticator app',
        'Scan the QR code',
        'Enter the 6-digit code'
    ] as $i => $step)

                                    <div class="flex gap-3">
                                        <div class="w-7 h-7 rounded-full bg-slate-900 text-white text-xs flex items-center justify-center">
                                            {{ $i + 1 }}
                                        </div>

                                        <div>
                                            <p class="font-medium text-slate-800">{{ $step }}</p>
                                        </div>
                                    </div>

                                @endforeach

                                <form method="POST" action="{{ route('2fa.enable') }}" class="space-y-4">
                                    @csrf

                                    <input
                                        name="otp"
                                        maxlength="6"
                                        placeholder="Enter 6-digit code"
                                        class="w-full text-center tracking-[0.3em] text-lg font-semibold rounded-2xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-slate-900"
                                    >

                                    <button class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3 rounded-2xl font-semibold">
                                        Enable 2FA
                                    </button>
                                </form>

                            </div>
                        </div>

                    @else

                        <div class="space-y-6">

                            {{-- SUCCESS --}}
                            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex gap-3">
                                <span>✔</span>
                                <div>
                                    <p class="font-semibold text-emerald-800">2FA is active</p>
                                    <p class="text-sm text-emerald-700">Login requires a verification code</p>
                                </div>
                            </div>

                            {{-- RECOVERY --}}
                            <div>
                                <h3 class="font-semibold text-slate-900 mb-3">Recovery Codes</h3>

                                <div class="grid sm:grid-cols-2 gap-2">
                                    @foreach($user->google2fa_recovery_codes as $code)
                                        <div class="font-mono text-sm bg-slate-100 border rounded-xl px-3 py-2">
                                            {{ $code }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- DISABLE --}}
                            <div class="pt-4 border-t">
                                <button
                                    x-data
                                    @click="$dispatch('open-disable-2fa')"
                                    class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-3 rounded-2xl font-semibold">
                                    Disable 2FA
                                </button>
                            </div>

                        </div>

                    @endif

                </div>
            </div>

        </div>

        {{-- SIDEBAR --}}
        <div class="space-y-6">

            <div class="bg-white border rounded-3xl p-6 shadow-sm">
                <h3 class="font-semibold text-slate-900 mb-4">Why enable 2FA?</h3>

                <div class="space-y-4 text-sm text-slate-600">
                    <p>🔒 Prevent unauthorized access</p>
                    <p>🛡️ Protect even if password is leaked</p>
                    <p>⚡ Quick login verification</p>
                </div>
            </div>

        </div>

    </div>

</div>

{{-- MODAL --}}
<div
    x-data="{ open: false }"
    x-on:open-disable-2fa.window="open = true"
    x-show="open"
    class="fixed inset-0 z-50 flex items-center justify-center"
    style="display:none"
>

    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>

    <div class="relative bg-white w-full max-w-md rounded-3xl p-6 shadow-xl">

        <h2 class="text-lg font-semibold mb-2">Disable 2FA?</h2>
        <p class="text-sm text-slate-500 mb-4">
            This will reduce your account security.
        </p>

        <form method="POST" action="{{ route('2fa.disable') }}" class="space-y-4">
            @csrf

            <input
                type="password"
                name="password"
                placeholder="Confirm password"
                class="w-full rounded-2xl border px-4 py-3 focus:ring-2 focus:ring-rose-500"
            >

            <div class="flex justify-end gap-2">
                <button type="button" @click="open = false"
                    class="px-4 py-2 rounded-xl bg-slate-100">
                    Cancel
                </button>

                <button class="px-4 py-2 rounded-xl bg-rose-600 text-white">
                    Disable
                </button>
            </div>

        </form>

    </div>
</div>

</x-app-layout>
