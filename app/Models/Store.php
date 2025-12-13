<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'store_name',
        'store_type',
        'dept_id',
        'store_consignee_name',
        'store_consignee_address',
        'store_location_address',
        'is_active'
    ];

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function transactions()
    {
        return $this->hasMany(ToolTransaction::class);
    }
}
