<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavAccount extends Model
{
    //
    protected $fillable = [
        'nav_login',
        'nav_password',
        'nav_tax',
        'nav_sign_key',
        'nav_ex_key',
        'nav_url',
        'user_id',

    ];

    protected $casts = [
        'nav_password' => 'encrypted',
        'nav_tax' => 'encrypted',
        'nav_sign_key' => 'encrypted',
        'nav_ex_key' => 'encrypted',
        'nav_login' => 'encrypted',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
