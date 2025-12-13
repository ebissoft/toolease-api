<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'file_name',
        'file_path',
        'tool_id',
        'issued_date',
        'expiry_date',
        'issued_by',
        'user_id',
    ];
}
