<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolInUse extends Model
{
    protected $fillable = [
        'doi',              // Date of Issue
        'transaction_type', // Type of transaction (e.g., issue-I, receipt-R)
        'store_id',         // Store ID where the tool is issued from
        'tool_id',
        'qty',              // Quantity issued or received
        'user_id'
    ];
}
