<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndentItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'indent_id'         => $this->indent_id,
            'tool_category_id'  => $this->tool_category_id,
            'tool_id'           => $this->tool_id,
            'tool_code'         => $this->tool_code,
            'tool_name'         => $this->tool_name,
            'quantity'          => $this->quantity,
            'qty_issued'        => $this->qty_issued,
            'uom'               => $this->uom,
            'is_approved'       => $this->is_approved,
            'remarks'           => $this->remarks,
            'status'            => $this->status,
            'user_name'         => $this->user_name,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
