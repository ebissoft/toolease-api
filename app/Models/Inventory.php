<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
  use SoftDeletes;

  protected $fillable = [
    'tool_id',
    'store_id',
    'quantity',
    'qty-in_use',
    'user_id',
  ];

  protected $casts = [
    'tool_id'   => 'integer',
    'store_id'  => 'integer',
    'quantity'  => 'integer',
    'qty_in_use'  => 'integer',
    'user_id'   => 'integer',
  ];

  protected $with = [
    'tool',
    'store',
  ];

  public function tool()
  {
    return $this->belongsTo(Tool::class);
  }

  public function store()
  {
    return $this->belongsTo(Store::class);
  }

  public function scopeFilter($query, array $filters)
  {
    $query->when($filters['search'] ?? false, function ($query, $search) {
      $query->where('tool_id', 'like', '%' . $search . '%')
        ->orWhere('store_id', 'like', '%' . $search . '%');
    });
  }
}
