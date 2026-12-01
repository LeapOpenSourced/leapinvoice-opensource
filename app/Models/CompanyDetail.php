<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyDetail extends Model
{
    //
    protected $fillable = [
        'tenant_id',
        'email',
        'slug',
    ];
}
