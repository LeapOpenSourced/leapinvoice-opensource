<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceCredited extends Model
{
    //
    protected $fillable = [
        'tenant_slug',
        'credit_note_id',
        'invoice_id',

    ];
}
