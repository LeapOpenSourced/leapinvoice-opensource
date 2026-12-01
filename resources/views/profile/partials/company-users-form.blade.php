<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('profile.manage_users_title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('profile.manage_users_hint') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.users.store', ['locale' => app()->getLocale()]) }}" class="space-y-6">
        @csrf

        <div>
            <x-input-label for="team_name" :value="__('profile.new_user_name')" />
            <x-text-input id="team_name" name="team_name" type="text" class="mt-1 block w-full"
                :value="old('team_name')" required autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->companyUserCreation->get('team_name')" />
        </div>

        <div>
            <x-input-label for="team_email" :value="__('profile.new_user_email')" />
            <x-text-input id="team_email" name="team_email" type="email" class="mt-1 block w-full"
                :value="old('team_email')" required autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->companyUserCreation->get('team_email')" />
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="team_password" :value="__('profile.new_user_password')" />
                <x-text-input id="team_password" name="team_password" type="password" class="mt-1 block w-full" required
                    autocomplete="new-password" />
                <x-input-error class="mt-2" :messages="$errors->companyUserCreation->get('team_password')" />
            </div>

            <div>
                <x-input-label for="team_password_confirmation" :value="__('profile.new_user_password_confirmation')" />
                <x-text-input id="team_password_confirmation" name="team_password_confirmation" type="password"
                    class="mt-1 block w-full" required autocomplete="new-password" />
            </div>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('profile.add_user') }}</x-primary-button>

            @if (session('status') === 'company-user-created')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600">
                    {{ __('profile.user_created') }}
                </p>
            @endif
        </div>
    </form>

    <div>
        <h3 class="text-base font-medium text-gray-900">
            {{ __('profile.company_users') }}
        </h3>

        @if ($errors->companyUserActions->has('company_users'))
            <p class="mt-3 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                {{ $errors->companyUserActions->first('company_users') }}
            </p>
        @endif

        @if (session('status') === 'company-user-deleted')
            <p class="mt-3 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
                {{ __('profile.user_deleted') }}
            </p>
        @endif

        @if (session('status') === 'company-ownership-transferred')
            <p class="mt-3 rounded-md border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
                {{ __('profile.ownership_transferred') }}
            </p>
        @endif

        <div class="mt-3 overflow-hidden rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.name') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.email') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.access') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($companyUsers as $companyUser)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $companyUser->name }}
                                @if ($companyUser->id === $user->id)
                                    <span class="ml-2 rounded bg-teal-50 px-2 py-0.5 text-xs text-teal-700">
                                        {{ __('profile.you') }}
                                    </span>
                                @endif
                                @if ($companyUser->is_owner)
                                    <span class="ml-2 rounded bg-amber-50 px-2 py-0.5 text-xs text-amber-700">
                                        {{ __('profile.owner') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $companyUser->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $companyUser->is_owner ? __('profile.owner') : __('profile.full_access') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                @if ($user->is_owner && $companyUser->id !== $user->id)
                                    <div class="flex flex-wrap gap-2">
                                        <form method="post"
                                            action="{{ route('profile.users.transfer-ownership', ['locale' => app()->getLocale(), 'member' => $companyUser]) }}">
                                            @csrf
                                            <button type="submit"
                                                class="inline-flex items-center rounded-md border border-gray-300 px-2 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                                {{ __('profile.transfer_ownership') }}
                                            </button>
                                        </form>

                                        @if (! $companyUser->is_owner)
                                            <form method="post"
                                                action="{{ route('profile.users.destroy', ['locale' => app()->getLocale(), 'member' => $companyUser]) }}"
                                                onsubmit="return confirm('{{ __('profile.confirm_delete_user') }}');">
                                                @csrf
                                                @method('delete')
                                                <button type="submit"
                                                    class="inline-flex items-center rounded-md border border-red-300 px-2 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">
                                                    {{ __('profile.delete_user') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


       <h3 class="text-base font-medium text-gray-900 mt-5">
            {{ __('Partners') }}
        </h3>
        <div class="mt-3 overflow-hidden rounded-lg border border-gray-200">
            
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.name') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('Business') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.email') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.access') }}
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            {{ __('profile.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @foreach ($members as $partner_member)
                        <tr>
                             <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $partner_member->partner->name  ?? ""}}
                 
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $partner_member->partner->business_name ?? ""}}
                 
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $partner_member->partner->email ?? ""}}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                               ({{ __('profile.partner_mode') }})   {{  __('profile.full_access') }}
                            </td>
                           <td class="px-4 py-3 text-sm text-gray-700">

    <div x-data="{ confirmDelete:false }">

        <button
            @click="confirmDelete = true"
            class="inline-flex items-center rounded-md border border-red-300 px-2 py-1 text-xs font-semibold text-red-700 hover:bg-red-50 transition"
        >
            {{ __('Delete') }}
        </button>

        <!-- Modal -->
        <div
            x-show="confirmDelete"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center"
        >

            <!-- Overlay -->
            <div
                class="absolute inset-0 bg-black/40"
                @click="confirmDelete = false"
            ></div>

            <!-- Dialog -->
            <div
                x-transition
                class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6"
            >

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                        !
                    </div>

                    <div class="flex-1">

                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ __('Remove Partner') }}
                        </h3>

                        <p class="mt-2 text-sm text-gray-600">
                            {{ __('Remove access of this account to yours.') }}
                        </p>

                    </div>

                </div>

                <div class="mt-6 flex justify-end gap-3">

                    <button
                        @click="confirmDelete = false"
                        class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200 text-sm text-gray-700 transition"
                    >
                        {{ __('profile.cancel') }}
                    </button>

                    <form
                        method="POST"
                       action="{{ route('profile.partner.remove', ['locale' => app()->getLocale(),'member' => $partner_member]) }}" 
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm transition"
                        >
                            {{ __('Confirm') }}
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
