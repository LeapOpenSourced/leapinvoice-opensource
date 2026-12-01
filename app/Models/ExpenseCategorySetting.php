<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategorySetting extends Model
{
    protected $fillable = [
        'tenant_slug',
        'category_id',
        'vat_deductible_rate',
        'economic_account_number',
    ];

    protected $casts = [
        'vat_deductible_rate' => 'decimal:2',
    ];
}
