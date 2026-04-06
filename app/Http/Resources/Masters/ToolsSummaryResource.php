<?php

namespace App\Http\Resources\Masters;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ToolsSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'tool_code'         => $this->tool_code,
            'tool_type'         => $this->tool_type,
            'tool_name'         => $this->tool_name,
            'tool_tag'          => $this->tool_tag,
            'tool_description'  => $this->tool_description,
            'tool_category_name'  => $this->tool_category_name,
            'require_calibration' => $this->require_calibration,
            'uom'               => $this->uom,
            'quantity'          => $this->quantity,
            'cpu'               => $this->cpu,
            'status'            => $this->status,
            'dept_name'         => $this->dept_name,
        ];
    }
}
