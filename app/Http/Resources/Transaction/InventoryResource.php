<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'tool_id'           => $this->tool_id,   
            'tool_code'         => $this->tool_code,
            'tool_type'         => $this->tool_type,
            'tool_name'         => $this->tool_name,
            'tool_tag'          => $this->tool_tag,
            'tool_description'  => $this->tool_description,
            'uom'               => $this->uom,
            'status'            => $this->status,
            'tool_category_id'  => $this->tool_category_id,
            'require_calibration'=> $this->require_calibration,
            'category_name'     => $this->category_name,
            'store_id'          => $this->store_id,
            'store_name'        => $this->store_name,
            'quantity'          => $this->quantity,
            'qty_in_use'       => $this->qty_in_use,
            'user_id'           => $this->user_id,
            'user_name'         => $this->user_name,
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
