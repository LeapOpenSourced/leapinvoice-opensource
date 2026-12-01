<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseAttachment extends Model
{
    //
    protected $fillable = [
        'slug',              // tenant / company prefix
        'expense_id',        // relation to expense

        'file_name',         // stored filename (hashed or unique)
        'original_name',     // user uploaded name
        'file_path',         // storage path
        'file_type',         // mime type (pdf, jpg, png, xml, etc.)
        'file_size',         // in bytes
        'file_extension',    // pdf, jpg, etc.

        'disk',              // local, s3, r2, etc.
        'uploaded_by',       // team_id or user_id
        'description',       // optional label
    ];
}
