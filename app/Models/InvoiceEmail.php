<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceEmail extends Model
{
    //
    protected $fillable = [
        'invoice_id',
        'recipient_email',
        'subject',
        'body',
        'fields',
        'slug',
    ];

    protected $casts = [
        'fields' => 'array',
    ];
}
