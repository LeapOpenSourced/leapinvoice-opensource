<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceShareLink extends Model
{
    //
    protected $fillable = [
        'user_id',
        'owner_id',
        'email',
        'token_hash',
        'slug',

    ];
}
