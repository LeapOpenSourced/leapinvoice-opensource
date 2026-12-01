<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('branding.name') }} — {{ __('Set up') }}</title>
    @include('partials.brand-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900 bg-gradient-to-br from-teal-50 via-white to-emerald-50 min-h-screen">
    <main class="min-h-screen flex items-center justify-center px-6 py-12"
        x-data="{ mode: @js(old('mode', $currentMode ?? 'local')) }">
        <div class="w-full max-w-2xl">
            <div class="text-center mb-10">
                <div class="text-3xl font-bold tracking-tight text-gray-900">
                    <x-brand-wordmark accent="text-teal-600" />
                </div>
                <p class="mt-3 text-gray-600">{{ __('How do you want to use the app?') }}</p>
            </div>

            <form method="POST" action="{{ route('desktop.setup.store') }}" class="space-y-6">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="cursor-pointer rounded-2xl border-2 bg-white p-5 shadow-sm transition"
                        :class="mode === 'local' ? 'border-teal-500 ring-4 ring-teal-500/10' : 'border-gray-200 hover:border-gray-300'">
                        <input type="radio" name="mode" value="local" x-model="mode" class="sr-only">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" /></svg>
                            </div>
                            <span class="font-semibold">{{ __('On this computer') }}</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ __('Your data stays in a private database on this computer. Works offline. Best for working on your own.') }}</p>
                    </label>

                    <label class="cursor-pointer rounded-2xl border-2 bg-white p-5 shadow-sm transition"
                        :class="mode === 'server' ? 'border-teal-500 ring-4 ring-teal-500/10' : 'border-gray-200 hover:border-gray-300'">
                        <input type="radio" name="mode" value="server" x-model="mode" class="sr-only">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 0 0 4.5 4.5H18a3.75 3.75 0 0 0 1.332-7.257 3 3 0 0 0-3.758-3.848 5.25 5.25 0 0 0-10.233 2.33A4.502 4.502 0 0 0 2.25 15Z" /></svg>
                            </div>
                            <span class="font-semibold">{{ __('Connect to a server') }}</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ __('Use your team\'s hosted installation. Same data as the web version; needs an internet connection.') }}</p>
                    </label>
                </div>

                <div x-show="mode === 'server'" x-cloak class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <label for="server_url" class="block text-sm font-medium text-gray-700">{{ __('Server address') }}</label>
                    <input id="server_url" name="server_url" type="url" inputmode="url" placeholder="https://invoices.example.com"
                        value="{{ old('server_url', $serverUrl) }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    <p class="mt-2 text-xs text-gray-500">{{ __('The address you open in your browser to use the web version.') }}</p>
                    @error('server_url')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-show="mode === 'local'" x-cloak class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <label for="ai_key" class="block text-sm font-medium text-gray-700">{{ __('Anthropic API key (optional)') }}</label>
                    <input id="ai_key" name="ai_key" type="password" autocomplete="off"
                        placeholder="{{ $hasAiKey ? __('Saved — leave empty to keep it') : 'sk-ant-…' }}"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:border-teal-500 focus:ring-teal-500">
                    <p class="mt-2 text-xs text-gray-500">{{ __('Enables reading receipts and bank statements with AI. Stored only on this computer.') }}</p>
                    @if ($hasAiKey)
                        <label class="mt-3 inline-flex items-center gap-2 text-sm text-gray-600">
                            <input type="checkbox" name="forget_ai_key" value="1" class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                            {{ __('Remove the saved key') }}
                        </label>
                    @endif
                    @error('ai_key')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                @error('mode')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit"
                    class="w-full rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                    {{ __('Continue') }}
                </button>

                <p class="text-center text-xs text-gray-500">{{ __('You can change this later from the app menu.') }}</p>
            </form>
        </div>
    </main>
</body>

</html>
