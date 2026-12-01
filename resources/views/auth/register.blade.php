<x-guest-layout>

    <div class="relative mx-auto flex min-h-screen max-w-5xl items-center px-3 py-6 sm:px-4 lg:px-6">

        <!-- Background Glow -->
        <div class="absolute inset-0 -z-10 overflow-hidden">
            <div class="absolute left-0 top-0 h-72 w-72 rounded-full bg-teal-400/20 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-72 w-72 rounded-full bg-emerald-400/20 blur-3xl"></div>
        </div>

        <!-- Card -->
        <div class="w-full overflow-hidden rounded-[32px] border border-white/50 bg-white/95 shadow-[0_25px_80px_-25px_rgba(15,23,42,0.35)] backdrop-blur-xl">

            <!-- Header -->
            <div class="relative overflow-hidden border-b border-slate-100 bg-gradient-to-r from-teal-600 via-teal-500 to-emerald-500 px-6 py-5 text-white sm:px-8 sm:py-6">

                <div class="absolute right-0 top-0 opacity-10">
                    <svg xmlns="http://www.w3.org/2000/svg" width="260" height="260" fill="currentColor" viewBox="0 0 256 256">
                        <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,48a16,16,0,1,1-16,16A16,16,0,0,1,128,72Zm24,112H104a8,8,0,0,1,0-16h16V128h-8a8,8,0,0,1,0-16h16a8,8,0,0,1,8,8v48h16a8,8,0,0,1,0,16Z"></path>
                    </svg>
                </div>

                <div class="relative">

                    <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-medium backdrop-blur sm:text-sm">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                        </span>
                        {{__('registration.secure_registration')}}
                    </div>

                    <h1 class="text-2xl font-black tracking-tight sm:text-3xl">
                        {{ __('registration.create_account') }}
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm text-white/90">
                        {{__('registration.secure_registration_desc')}}
                    </p>

                </div>

            </div>

            <!-- Body -->
            <div class="p-5 sm:p-6 lg:p-8">

                <!-- Errors -->
                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-5 shrink-0 text-red-500">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <div>
                                <p class="font-semibold">{{ __('registration.error_title') }}</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Form -->
                <form x-ref="registerForm" method="POST"
                    action="{{ route('register', ['locale' => app()->getLocale()]) }}" enctype="multipart/form-data"
                    x-data="registerForm" class="space-y-8" @submit.prevent="startSubmission()" x-init="$nextTick(() => { const el = $refs.nameInput; if (el) { el.focus(); el.scrollIntoView({ behavior: 'smooth', block: 'center' }); } })">

                    @csrf
                    @method("POST")
                    <input type="hidden" name="promo" value="{{ request()->query('promo') ?? '' }}">
                    <input type="hidden" name="account_type" value="normal">
                    <input type="hidden" name="business_name" value="{{ old('business_name', old('name', '')) }}">

                    <!-- Loading Overlay -->
                    <div x-show="loading" x-transition.opacity x-cloak
                        class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-950/80 backdrop-blur-xl">
                        <div class="mx-4 w-full max-w-md overflow-hidden rounded-[32px] border border-white/10 bg-white/10 p-8 text-center shadow-2xl backdrop-blur-2xl">
                            <div class="relative mx-auto mb-6 h-20 w-20">
                                <div class="absolute inset-0 rounded-full border-4 border-white/10"></div>
                                <div class="absolute inset-0 animate-spin rounded-full border-4 border-transparent border-t-teal-400 border-r-emerald-400"></div>
                                <div class="absolute inset-3 rounded-full bg-white/5 backdrop-blur"></div>
                            </div>
                            <h2 class="text-2xl font-black tracking-tight text-white">
                                {{ __('registration.create_workspace') }}
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">
                                {{ __('registration.personal_info_desc') }}
                            </p>
                            <div class="mt-5 flex items-center justify-center gap-2 text-xs text-slate-400">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-teal-400"></span>
                                </span>
                                {{ __('registration.take_a_minute') }}
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-4">
                            <h3 class="text-lg font-bold text-slate-900">Create your account</h3>
                            <p class="mt-1 text-sm text-slate-500">Just add the basics and we’ll get you started.</p>
                        </div>

                        <div class="grid gap-4">
                            <div>
                                <x-input-label for="name">
                                    {{ __('registration.full_name') }}
                                    <span class="text-red-500 ml-0.5">*</span>
                                </x-input-label>
                                <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus x-ref="nameInput"
                                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500" />
                                <x-input-error :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="email">
                                    {{ __('registration.email') }}
                                    <span class="text-red-500 ml-0.5">*</span>
                                </x-input-label>
                                <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" required
                                    autocomplete="email"
                                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500" />
                                <x-input-error :messages="$errors->get('email')" />
                            </div>

                            <div>
                                <x-input-label for="country">
                                    {{ __('customer_create.form.country') }}
                                    <span class="text-red-500 ml-0.5">*</span>
                                </x-input-label>
                                <select id="country" name="country" required
                                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500">
                                    <option value="" disabled {{ old('country') ? '' : 'selected' }}>
                                        {{ __('customer_create.form.select_country') }}
                                    </option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->country_id }}" {{ old('country') == $country->country_id ? 'selected' : '' }}>
                                            {{ $country->iso2 }} — {{ $country->short_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('country')" />
                            </div>

                            <div>
                                <x-input-label for="password">
                                    {{ __('registration.password') }}
                                    <span class="text-red-500 ml-0.5">*</span>
                                </x-input-label>
                                <x-text-input id="password" name="password" type="password" required
                                    autocomplete="new-password"
                                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500" />
                                <x-input-error :messages="$errors->get('password')" />
                            </div>

                            <div>
                                <x-input-label for="password_confirmation">
                                    {{ __('registration.confirm_password') }}
                                    <span class="text-red-500 ml-0.5">*</span>
                                </x-input-label>
                                <x-text-input id="password_confirmation" name="password_confirmation" type="password" required
                                    autocomplete="new-password"
                                    class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-sm shadow-sm focus:border-teal-500 focus:bg-white focus:ring-teal-500" />
                                <x-input-error :messages="$errors->get('password_confirmation')" />
                            </div>
                        </div>

                        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('login', ['locale' => app()->getLocale()]) }}"
                                class="text-center text-sm text-slate-500 transition-colors hover:text-teal-600 sm:text-left">
                                Already have an account? <span class="font-semibold text-teal-600">Sign in</span>
                            </a>
                            <button type="submit" :disabled="loading"
                                class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-teal-500 to-emerald-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-teal-500/20 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl disabled:cursor-not-allowed disabled:opacity-60">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                {{ __('registration.create_workspace') }}
                            </button>
                        </div>
                    </div>

                </form>

            </div>


        </div>

    </div>

</x-guest-layout>
