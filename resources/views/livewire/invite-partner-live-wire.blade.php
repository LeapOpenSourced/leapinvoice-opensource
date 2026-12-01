<div>

    <!-- Trigger -->
    <button wire:click="$set('open', true)"
        class="group inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-500  px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200  hover:shadow-lg hover:scale-[1.02]  hover:from-teal-600 hover:to-emerald-600">
        {{ __('invitations.invite_partner') }}
    </button>

    <!-- Modal -->
    @if($open)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">

            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold">
                        {{ __('invitations.invite_partner') }}
                    </h2>

                    <button wire:click="$set('open', false)" class="text-gray-400 hover:text-gray-600">
                        ✕
                    </button>
                </div>

                <form wire:submit="sendInvite" class="space-y-4">

                    <div>
                        <label class="text-sm font-medium text-gray-700">
                            {{ __('invitations.partner_email') }}
                        </label>

                        <input type="email" wire:model.live="email" class="mt-1 w-full rounded-xl border-gray-300"
                            placeholder="john@example.com">

                        @error('email')
                            <p class="text-sm text-red-500 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    @if(session('success'))
                        <div class="rounded-xl bg-green-50 p-3 text-sm text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex justify-end gap-2">

                        <button type="button" wire:click="$set('open', false)" class="px-4 py-2 rounded-xl border">
                            {{ __('invitations.cancel') }}
                        </button>

                        <button type="submit" class="px-4 py-2 rounded-xl bg-teal-600 text-white">
                            {{ __('invitations.send_invitation') }}
                        </button>

                    </div>

                </form>

            </div>

        </div>
    @endif

</div>
