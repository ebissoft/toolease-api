<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolRepair extends Model
{
    protected $fillable = [
        'tool_id',
        'repair_shop_id',
        'dor',              // Date of Repair
        'user_id'
    ];
}
