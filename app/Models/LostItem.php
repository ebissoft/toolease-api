<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LostItem extends Model
{
    protected $fillable = [
        'tool_transaction_id',
        'tool_transaction_ref_id',
        'tool_id',
        'quantity',
        'uom',
        'user_id',
    ];

    public function tool()
    {
        return $this->belongsTo(Tool::class, 'tool_id');
    }
}
