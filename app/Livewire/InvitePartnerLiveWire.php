<?php

namespace App\Livewire;

use App\Enums\InvitationType;
use App\Models\ClientMember;
use App\Models\LeapInvitation;
use App\Models\User;
use Livewire\Component;

class InvitePartnerLiveWire extends Component
{
    public function render()
    {
        return view('livewire.invite-partner-live-wire');
    }

    public bool $open = false;

    public string $email = '';

    public function sendInvite()
    {
        $this->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $this->email)->where('is_partner', true)->first();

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

        $member = ClientMember::where('partner_id', $user->id)->where('client_owner_id', auth()->id())->first();

        if ($member) {
            $this->addError('email', __('http_messages.already_partner'));

            return;
        }

        $invitation = LeapInvitation::where('invitee_id', auth()->id())->where('partner_id', $user->id)->where('type', InvitationType::PARTNER_REQUEST->value)->first();

        if ($invitation) {

            $this->addError('email', __('http_messages.already_invited'));

            return;
        }

        LeapInvitation::updateOrCreate([
            'partner_id' => $user->id,
            'invitee_id' => auth()->id(),
            'type' => InvitationType::PARTNER_REQUEST->value,

        ], [
            'email' => $user->email,
        ]);

        return redirect(request()->header('Referer'));

    }
}
