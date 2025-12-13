<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndentItem extends Model
{
    protected $fillable = [
        'indent_id',
        'tool_id',
        'quantity',
        'uom',
        'qty_issued',
        'is_approved',
        'remarks',
        'status',
        'created_at',
        'updated_at',
    ];

    public function indent()
    {
        return $this->belongsTo(Indent::class);
    }

    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }
}
