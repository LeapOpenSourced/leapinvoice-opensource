<div class="flex min-h-screen ">
    <main class="flex-1 p-4 sm:p-8">

        <div class="max-w-6xl mx-auto">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold text-slate-900">
                            {{ __('invitations.title') }}
                        </h1>

                        @if($invitations->count())
                            <span
                                class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold">
                                {{ $invitations->total() }}
                            </span>
                        @endif
                    </div>

                    <p class="text-slate-500 mt-1">
                        {{ __('invitations.subtitle') }}
                    </p>
                </div>
            </div>

            {{-- ALERTS --}}
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- EMPTY STATE --}}
            @if ($invitations->isEmpty())
                <div class="bg-white rounded-3xl border border-dashed border-gray-300 p-14 text-center shadow-sm">

                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 text-gray-500">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-semibold text-slate-800">
                        {{ __('invitations.no_requests') }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        {{__('invitations.partner_send')}}
                    </p>
                </div>
            @else

                {{-- DESKTOP TABLE --}}
                <div class="hidden lg:block overflow-hidden rounded-3xl bg-white shadow-sm border border-gray-100">

                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    {{ __('invitations.partner') }}
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    {{ __('invitations.business') }}
                                </th>

                                <th
                                    class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    {{ __('invitations.contact') }}
                                </th>

                                <th
                                    class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    {{ __('invitations.actions') }}
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($invitations as $invitation)
                                <tr wire:key="invitation-{{ $invitation->id }}" class="hover:bg-gray-50/80 transition">

                                    {{-- PARTNER --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">

                                            <div
                                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-700 font-bold">
                                                {{ strtoupper(substr($invitation->inviter->name, 0, 1)) }}
                                            </div>

                                            <div>
                                                <div class="font-semibold text-slate-800">
                                                    {{ $invitation->inviter->name }}
                                                </div>

                                                <div class="text-sm text-slate-500">
                                                    {{ __('invitations.partner_invitations') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- BUSINESS --}}
                                    <td class="px-6 py-5">
                                        <div class="font-medium text-slate-700">
                                            {{ $invitation->inviter->business_name ?? 'No business name' }}
                                        </div>
                                    </td>

                                    {{-- CONTACT --}}
                                    <td class="px-6 py-5">
                                        <div class="space-y-1 text-sm">
                                            <div class="text-slate-700">
                                                {{ $invitation->inviter->email }}
                                            </div>

                                            <div class="text-slate-500">
                                                {{ $invitation->inviter->phone ?? 'No phone number' }}
                                            </div>
                                        </div>
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="px-6 py-5">
                                        <div class="flex justify-end gap-2" x-data="{ openAccept: false, openDecline: false }">

                                            {{-- ACCEPT --}}
                                            <button @click="openAccept = true"
                                                class="inline-flex items-center rounded-xl bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 transition">
                                                {{ __('invitations.accept') }}
                                            </button>

                                            {{-- DECLINE --}}
                                            <button @click="openDecline = true"
                                                class="inline-flex items-center rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-100 transition">
                                                {{ __('invitations.decline') }}
                                            </button>

                                            {{-- ACCEPT MODAL --}}
                                            <div x-show="openAccept" x-transition
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                                                style="display:none;">

                                                <div @click.outside="openAccept = false"
                                                    class="w-full max-w-md rounded-3xl bg-white shadow-2xl">

                                                    <div class="p-6">

                                                        <div class="flex items-start gap-3">

                                                            <div
                                                                class="flex h-12 w-12 items-center justify-center rounded-2xl  text-amber-600">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.66 18h16.68a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z" />
                                                                </svg>
                                                            </div>

                                                            <div>
                                                                <h3 class="text-lg font-semibold text-slate-900">
                                                                    {{ __('invitations.accept_invitations') }}
                                                                </h3>

                                                                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                                                    {{ __('invitations.accept_invitations_subtitle') }}
                                                                </p>
                                                            </div>

                                                        </div>

                                                        <div class="mt-6 flex justify-end gap-3">

                                                            <button type="button" @click="openAccept = false"
                                                                class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                                                {{ __('invitations.cancel') }}
                                                            </button>

                                                            <form method="POST"
                                                                action="{{ route('invitations.accept', ['locale' => app()->getLocale(), 'invitation' => $invitation]) }}">
                                                                @csrf
                                                                @method("POST")

                                                                <button
                                                                    class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-medium text-white hover:bg-teal-700 transition">
                                                                    {{ __('invitations.allow_access') }}
                                                                </button>
                                                            </form>

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            {{-- DECLINE MODAL --}}
                                            <div x-show="openDecline" x-transition
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                                                style="display:none;">

                                                <div @click.outside="openDecline = false"
                                                    class="w-full max-w-sm rounded-3xl bg-white shadow-2xl">

                                                    <div class="p-6">

                                                        <h3 class="text-lg font-semibold text-slate-900">
                                                            {{ __('invitations.decline_invitations') }}
                                                        </h3>

                                                        <p class="mt-2 text-sm text-slate-600">
                                                            {{ __('invitations.decline_invitations_subtitle') }}
                                                        </p>

                                                        <div class="mt-6 flex justify-end gap-3">

                                                            <button type="button" @click="openDecline = false"
                                                                class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                                                                {{ __('invitations.cancel') }}
                                                            </button>

                                                            <form method="POST"
                                                                action="{{ route('invitations.decline', ['locale' => app()->getLocale(), 'invitation' => $invitation]) }}">
                                                                @csrf
                                                                @method("DELETE")
                                                                <button
                                                                    class="rounded-xl bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition">
                                                                    {{ __('invitations.decline') }}
                                                                </button>
                                                            </form>

                                                        </div>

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

                {{-- MOBILE CARDS --}}
                <div class="grid gap-4 lg:hidden">

                    @foreach ($invitations as $invitation)
                        <div wire:key="mobile-invitation-{{ $invitation->id }}"
                            class="bg-white rounded-3xl border border-gray-100 shadow-sm p-5">

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-700 font-bold">
                                    {{ strtoupper(substr($invitation->inviter->name, 0, 1)) }}
                                </div>

                                <div class="flex-1 min-w-0">

                                    <div class="flex items-start justify-between gap-3">

                                        <div>
                                            <h3 class="font-semibold text-slate-800">
                                                {{ $invitation->inviter->name }}
                                            </h3>

                                            <p class="text-sm text-slate-500">
                                                {{ $invitation->inviter->business_name ?? 'No business name' }}
                                            </p>
                                        </div>

                                        <span
                                            class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-700">
                                            {{ __('invitations.pending') }}
                                        </span>
                                    </div>

                                    <div class="mt-4 space-y-1 text-sm">
                                        <p class="text-slate-700">
                                            {{ $invitation->inviter->email }}
                                        </p>

                                        <p class="text-slate-500">
                                            {{ $invitation->inviter->phone ?? 'No phone number' }}
                                        </p>
                                    </div>

                                    <div class="mt-5 flex gap-2">

                                        <form method="POST" action="" class="flex-1">
                                            @csrf

                                            <button
                                                class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 transition">
                                                {{ __('invitations.accept') }}
                                            </button>
                                        </form>

                                        <form method="POST" action="" class="flex-1">
                                            @csrf

                                            <button
                                                class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-100 transition">
                                                {{ __('invitations.decline') }}
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $invitations->links() }}
                </div>

            @endif
        </div>
    </main>
</div>
