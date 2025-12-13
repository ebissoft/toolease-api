<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetChallanHdr extends Model
{
    protected $fillable = [
        'transaction_id',
        'challan_no',
        'challan_date',
        'order_no',
        'order_date',
        'ref_pack_list_no',
        'vehicle_no',
        'cn_no',
        'user_id'
    ];

    public function transaction()
    {
        return $this->belongsTo(ToolTransaction::class, 'transaction_id');
    }
}
