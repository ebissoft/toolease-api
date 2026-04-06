<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenInvEdit extends Model
{
    protected $fillable = [
        'store_id',
        'tool_id',
        'qty_prev',
        'qty_new',
        'cpu_prev',
        'cpu_new',
        'user_id',
    ];

    protected $casts = [
        'store_id' => 'integer',
        'tool_id' => 'integer',
        'qty_prev' => 'integer',
        'qty_new' => 'integer',
        'cpu_prev' => 'decimal:2',
        'cpu_new' => 'decimal:2',
        'user_id' => 'integer',
    ];
};
