<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'dept_name',
        'dept_description',
        'has_tools',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'has_tools' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
