<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingInvoiceRequest extends Model
{
    //
    protected $fillable = [
        'from_user_id',
        'user_email',
        'company_name',
        'meta_data',
        'is_approved',
        'invoice_id',
        'currency_name',
        'note',
        'total',
        'total_tax',
        'is_due',
        'invoice_link',
        'slug',
        'tenant_id',
    ];

    protected $casts = [
        'meta_data' => 'array',
        'is_approved' => 'boolean',
        'is_due' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }
}
