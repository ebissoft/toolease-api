<?php

namespace App\Http\Resources\Masters;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ToolUomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return[
            'uom' => $this->uom,
        ];
    }
}
