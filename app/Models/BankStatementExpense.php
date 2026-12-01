<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankStatementExpense extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'bank_statement_file_id',
        'amount',
        'currency',
        'transaction_date',
        'description',
        'counterparty',
        'category_id',
        'expense_id',
        'slug',
    ];

    public function bankStatementFile()
    {
        return $this->belongsTo(BankStatementFile::class);
    }

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
