<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 to-slate-100 px-4">

        <div class="w-full max-w-md">

            <div class="bg-white border border-slate-200 shadow-xl rounded-3xl p-8">

                {{-- HEADER --}}
                <div class="text-center mb-8">

                    <div
                        class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-md">
                        🔐
                    </div>

                    <h1 class="text-2xl font-bold text-slate-900">
                        Security Verification
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Enter your authentication code or recovery code
                    </p>

                </div>

                {{-- TOGGLE MODE --}}
                <div x-data="{ mode: 'otp' }">

                    <form method="POST" action="{{ route('2fa.verify') }}">
                        @csrf

                        <input type="hidden" name="mode" :value="mode">

                        {{-- MODE SWITCH --}}
                        <div class="flex bg-slate-100 rounded-2xl p-1 mb-6">

                            <button type="button" @click="mode = 'otp'"
                                :class="mode === 'otp' ? 'bg-white shadow text-slate-900' : 'text-slate-500'"
                                class="w-1/2 py-2 rounded-xl text-sm font-semibold transition">
                                Authenticator
                            </button>

                            <button type="button" @click="mode = 'recovery'"
                                :class="mode === 'recovery' ? 'bg-white shadow text-slate-900' : 'text-slate-500'"
                                class="w-1/2 py-2 rounded-xl text-sm font-semibold transition">
                                Recovery Code
                            </button>

                        </div>

                        {{-- INPUT --}}
                        <div class="mb-5">

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                <span x-text="mode === 'otp' ? 'Authentication Code' : 'Recovery Code'"></span>
                            </label>

                            <input type="text" name="otp" :placeholder="mode === 'otp' ? '123456' : 'ABCD-EFGH-IJKL'"
                                class="w-full text-center tracking-[0.3em] text-lg font-semibold
                                   rounded-2xl border border-slate-300 px-4 py-4
                                   focus:ring-2 focus:ring-slate-900 focus:border-slate-900 transition">

                        </div>

                        {{-- REMEMBER DEVICE --}}
                        <label
                            class="flex items-center justify-between mb-6 bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 cursor-pointer">

                            <div>
                                <p class="text-sm font-medium text-slate-800">
                                    Remember this device
                                </p>

                                <p class="text-xs text-slate-500">
                                    Skip 2FA next time on this browser
                                </p>
                            </div>

                            <input type="checkbox" name="remember_device"
                                class="w-5 h-5 rounded border-slate-300 text-slate-900 focus:ring-slate-900">

                        </label>

                        {{-- SUBMIT --}}
                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-4 rounded-2xl transition shadow-lg">

                            Verify & Continue

                        </button>

                    </form>

                    {{-- HELP --}}
                    <div class="mt-6 text-center text-sm text-slate-500">
                        Lost access?
                        <span class="text-slate-900 font-medium hover:underline cursor-pointer">
                            Contact support
                        </span>
                    </div>

                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-6">
                This step protects your account from unauthorized access
            </p>

        </div>

    </div>

</x-guest-layout>