<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VatReport extends Model
{
    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'year',
        'quarter',
        'vat_collected',
        'vat_paid',
        'vat_due',
        'currency',
        'status',
        'submitted_at',
        'date_reported',
    ];

    // Optional: cast submitted_at to Carbon
    protected $casts = [
        'date_reported' => 'date',
        'submitted_at' => 'datetime',
        'vat_collected' => 'decimal:2',
        'vat_paid' => 'decimal:2',
        'vat_due' => 'decimal:2',
    ];

    // Relationship to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
