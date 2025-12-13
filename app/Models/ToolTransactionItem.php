<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolTransactionItem extends Model
{

    protected $fillable = [
        'tool_transaction_id',
        'tool_id',
        'quantity',
        'uom',
    ];
}
