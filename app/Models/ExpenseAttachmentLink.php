<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseAttachmentLink extends Model
{
    //
    protected $fillable = [
        'slug',
        'owner_id',
        'invoice_id',
        'expense_id',
        'sender_slug',
    ];
}
