<?php

namespace App\Http\Resources\Masters;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class ToolCatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $toolTypeName = DB::table('tooltypes')
            ->select('name')
            ->where('code', $this->tooltype_id)
            ->first();

        return [
            'id'            => $this->id,
            'category_code' => $this->category_code,
            'category_name' => $this->category_name,
            'tooltype_id'   => $this->tooltype_id,
            'tooltype_name' => $toolTypeName ? $toolTypeName->name : null, 
            'tool_tag'      => $this->tool_tag, 
            'last_tool_srl' => $this->last_tool_srl,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,
            'deleted_at'    => $this->deleted_at,
        ];
    }
}
