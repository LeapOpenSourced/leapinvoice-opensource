<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankStatementFile extends Model
{
    //
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'user_id',
        'original_name',
        'stored_path',
        'extension',
        'tenant_id',
        'expense_id',
        'parsed',
        'converted',
        'parsing',
        'success',
        'error',
        'notified',

    ];

    // Optional: define relationship to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expenses()
    {
        return $this->hasMany(BankStatementExpense::class);
    }
}
