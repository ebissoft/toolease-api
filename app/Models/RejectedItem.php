<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RejectedItem extends Model
{
    protected $fillable = [
        'store_id',
        'tool_id',
        'user_id',
        'quantity',
    ];
}
