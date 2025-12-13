<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Indent extends Model
{
  protected $fillable = [
    'indent_number',
    'indent_date',
    'store_id',
    'requirement_remarks',
    'status',
    'user_id',
    'approver_id',
    'approved_by',
    'rejected_by',
    'rejected_remarks',
    'created_at',
    'updated_at'
  ];

  public function store()
  {
    return $this->belongsTo(Store::class);
  }

  public function tool()
  {
    return $this->belongsTo(Tool::class);
  }

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function approvedBy()
  {
    return $this->belongsTo(User::class);
  }

  public function rejectedBy()
  {
    return $this->belongsTo(User::class);
  }
}
