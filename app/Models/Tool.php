<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tool extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tool_category_id',
        'uom',
        'cpu',  // cost per unit
        'dop',  // date of purchase
        'quantity',
        'status',
        'dor',  // date of repair
        'doc',  // date of calibration
        'is_hired',
        'dept_id',
        'user_id',
    ];
    protected $casts = [
        'tool_code'         => 'string',
        'tool_type'         => 'string',
        'tool_name'         => 'string',
        'tool_tag'          => 'string',
        'tool_description'  => 'string',
        'tool_category_id'  => 'integer',
        'uom'               => 'string',
        'cpu'               => 'decimal:2',
        'dop'               => 'date',
        'quantity'          => 'integer',
        'status'            => 'string',
        'dor'               => 'date',
        'deleted_at'        => 'datetime',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];
}
