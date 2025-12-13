<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionRefDocResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'ref_doc_id'    => $this->id,
            'ref_doc_number'  => $this->indent_number,
        ];
    }
}
