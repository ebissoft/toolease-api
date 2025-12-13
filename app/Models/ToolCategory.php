<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolCategory extends Model
{
    protected $fillable = [
        'category_code',
        'category_name',
        'last_tool_srl',
        'created_at',
        'updated_at',
    ];
}
