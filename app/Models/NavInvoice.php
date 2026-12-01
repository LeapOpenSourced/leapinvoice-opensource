<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavInvoice extends Model
{
    //
    protected $fillable = [
        'tenant_slug',
        'invoice_id',
        'status',
        'synced',
        'revision_index',
        'invoice_number',
        'errors',
    ];

    protected $casts = [
        'errors' => 'array',
    ];
}
