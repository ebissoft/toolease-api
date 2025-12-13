<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Tool;

class ToolTransactionItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Get tool name
        $modelTool = Tool::find($this->tool_id);
        $toolName = $modelTool ? $modelTool->tool_name : null;

        return [
            'id'                    => $this->id,
            'tool_transaction_id'   => $this->tool_transaction_id,
            'tool_id'               => $this->tool_id,
            'tool_name'             => $toolName,
            'quantity'              => $this->quantity,
            'uom'                   => $this->uom,
            'created_at'            => $this->created_at,
            'updated_at'            => $this->updated_at,
        ];
    }
}
