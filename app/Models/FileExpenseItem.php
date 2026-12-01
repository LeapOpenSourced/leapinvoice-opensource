<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileExpenseItem extends Model
{
       //
    protected $fillable = [
        'file_expense_id',
        'amount',
        'currency',
        'transaction_date',
        'description',
        'counterparty',
        'category_id',
        'expense_id',
        'slug',
    ];

    public function fileExpense()
    {
        return $this->belongsTo(FileExpense::class);
    }

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
