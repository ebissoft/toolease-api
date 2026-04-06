<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tooltype extends Model
{
    protected $fillable = [
        'code',
        'name'
    ];

    public function tools()
    {
        return $this->hasMany(Tool::class);
    }
}
