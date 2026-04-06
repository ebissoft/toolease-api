<?php

namespace App\Http\Resources\Masters;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class ToolsResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @return array<string, mixed>
   */
  public function toArray(Request $request): array
  {
    $deptName = DB::table('departments')
      ->select('dept_name')
      ->where('id', $this->dept_id)
      ->first();

    return [
      'id'                => $this->id,
      'tool_code'         => $this->tool_code,
      'tool_type'         => $this->tool_type,
      'tool_name'         => $this->tool_name,
      'tool_tag'          => $this->tool_tag,
      'tool_description'  => $this->tool_description,
      'tool_category_id'  => $this->tool_category_id,
      'tool_category_name'=> $this->tool_category_name,
      'require_calibration' => $this->require_calibration,
      'uom'               => $this->uom,
      'cpu'               => $this->cpu,
      'dop'               => $this->dop,
      'quantity'          => $this->quantity,
      'status'            => $this->status,
      'dor'               => $this->dor,
      'dept_name'         => $deptName ? $deptName->dept_name : null,
      'user_id'           => $this->user_id,
      'created_at'        => $this->created_at,
      'updated_at'        => $this->updated_at,
      'deleted_at'        => $this->deleted_at,
    ];
  }
}
