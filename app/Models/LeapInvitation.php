<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeapInvitation extends Model
{
    protected $fillable = [
        'partner_id',
        'invitee_id',
        'email',
        'accepted',
        'type',

    ];

    protected $casts = [
        'accepted' => 'boolean',

    ];

    protected function invitee()
    {
        return $this->belongsTo(User::class, 'invitee_id', 'id');
    }

    protected function inviter()
    {
        return $this->belongsTo(User::class, 'partner_id', 'id');
    }
}
