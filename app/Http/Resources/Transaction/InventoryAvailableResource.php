<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryAvailableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'tool_id'           => $this->tool_id,   
            'tool_code'         => $this->tool_code,
            'tool_name'         => $this->tool_name,
            'tool_description'  => $this->tool_description,
            'store_id'          => $this->store_id,
            'quantity'          => $this->quantity,
        ];
    }
}
