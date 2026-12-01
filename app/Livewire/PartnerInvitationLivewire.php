<?php

namespace App\Livewire;

use Auth;
use Livewire\Component;
use Livewire\WithPagination;

class PartnerInvitationLivewire extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();
        $invitations = $user->partner_invitations()->paginate(15);

        return view('livewire.partner-invitation-livewire', ['invitations' => $invitations]);
    }
}
