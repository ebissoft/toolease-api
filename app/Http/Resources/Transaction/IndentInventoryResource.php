<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndentInventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'indent_id' => $this->indent_id,
            'tool_id' => $this->tool_id,
            'qty_indent' => $this->qty_indent,
            'qty_issued' => $this->qty_issued,
            'uom' => $this->uom,
            'indent_item_status' => $this->indent_item_status,
            'tool_code' => $this->tool_code,
            'tool_name' => $this->tool_name,
            'store_id' => $this->store_id,
            'qty_available' => $this->qty_available,
        ];
    }
}
