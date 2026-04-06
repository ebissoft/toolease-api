<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class IndentResource extends JsonResource
{
  public function toArray(Request $request): array
  {
    $approverName = DB::table('users')
      ->select('name')
      ->where('id', $this->approver_id)
      ->first();

    return [
      'id'                  => $this->id,
      'indent_number'       => $this->indent_number,
      'indent_date'         => $this->indent_date,
      'store_id'            => $this->store_id,
      'store_name'          => $this->store_name,
      'requirement_remarks' => $this->requirement_remarks,
      'status'              => $this->status,
      'user_id'             => $this->user_id,
      'approver_id'         => $this->approver_id,
      'approver_name'       => $approverName ? $approverName->name : null,
      'user_name'           => $this->user_name,
      'approved_by'         => $this->approved_by,
      'rejected_by'         => $this->rejected_by,
      'rejected_remarks'    => $this->rejected_remarks,
      'created_at'          => $this->created_at,
      'updated_at'          => $this->updated_at
    ];
  }
}
