<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'payment_modes',
        'expense_categories',
        'taxes',
        'country',
    ];

    protected $casts = [
        'payment_modes' => 'array',
        'expense_categories' => 'array',
        'taxes' => 'array',
    ];
}
