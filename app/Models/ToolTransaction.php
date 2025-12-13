<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ToolTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_date',
        'transaction_code',
        'ref_doc_id',
        'ref_doc_number',
        'store_id',
        'transaction_type',
        'status',
        'user_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
    protected $casts = [
        'transaction_date' => 'date',
    ];
    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
