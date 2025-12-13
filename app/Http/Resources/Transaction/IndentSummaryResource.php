<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndentSummaryResource extends JsonResource
{
  public function toArray(Request $request): array
  {
    return [
      'id'                  => $this->id,
      'indent_number'       => $this->indent_number,
      'indent_date'         => $this->indent_date,
      'store_id'            => $this->store_id,
      'store_name'          => $this->store_name,
      'requirement_remarks' => $this->requirement_remarks,
      'status'              => $this->status,
    ];
  }
}
