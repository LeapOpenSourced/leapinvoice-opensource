<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientMember extends Model
{
    //

    protected $fillable = [
        'tenant_id',
        'client_owner_id',
        'partner_id',
        'partnership_name',
        'metadata',
    ];

    protected function casts(): array
    {
        return [

            'metadata' => 'json',
        ];
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'client_owner_id');
    }

    public function partner()
    {
        return $this->hasOne(User::class, 'id', 'partner_id');
    }
}
