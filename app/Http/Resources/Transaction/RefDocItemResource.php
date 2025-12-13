<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RefDocItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'tool_id' => $this->tool_id,
            'tool_code' => $this->tool_code,
            'tool_name' => $this->tool_name,
            'quantity' => $this->quantity,
            'uom' => $this->uom,
        ];
    }
}
