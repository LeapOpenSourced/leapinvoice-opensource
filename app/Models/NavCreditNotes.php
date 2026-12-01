<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavCreditNotes extends Model
{
    protected $fillable = [
        'tenant_slug',
        'credit_note_id',
        'invoice_id',
        'status',
        'synced',
        'revision_index',
        'credit_number',
        'message',
        'errors',
    ];

    protected $casts = [
        'errors' => 'array',
    ];
}
