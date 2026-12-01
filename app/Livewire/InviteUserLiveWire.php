<?php

namespace App\Livewire;

use App\Enums\InvitationType;
use App\Models\ClientMember;
use App\Models\LeapInvitation;
use App\Models\User;
use Livewire\Component;

class InviteUserLiveWire extends Component
{
    public function render()
    {

        return view('livewire.invite-user-live-wire');
    }

    public bool $open = false;

    public string $email = '';

    public function sendInvite()
    {
        $this->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $this->email)->where('is_partner', false)->first();

        if (! $user) {

            $this->addError('email', __('http_messages.no_user_found_email'));

            return;
        }

        // optional:
        // prevent inviting yourself
        if ($user->id === auth()->id()) {

            $this->addError('email', __('http_messages.cannot_invite_self'));

            return;
        }

        $member = ClientMember::where('partner_id', auth()->id())->where('client_owner_id', $user->id)->first();

        if ($member) {
            $this->addError('email', __('http_messages.already_client'));

            return;
        }

        $invitation = LeapInvitation::where('partner_id', auth()->id())->where('invitee_id', $user->id)->where('type', InvitationType::ACCESS_REQUEST->value)->first();

        if ($invitation) {

            $this->addError('email', __('http_messages.already_invited'));

            return;
        }

        LeapInvitation::updateOrCreate([
            'partner_id' => auth()->id(),
            'invitee_id' => $user->id,
            'type' => InvitationType::ACCESS_REQUEST->value,

        ], [
            'email' => $user->email,
        ]);

        // send invitation here

        return redirect(request()->header('Referer'));

    }
}
