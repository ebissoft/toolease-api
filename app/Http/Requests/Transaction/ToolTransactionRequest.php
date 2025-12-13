<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class ToolTransactionRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'transaction_date' => 'required|date',
      'ref_doc_id' => 'required|integer|nullable',
      'store_id' => 'required|exists:stores,id',
      'transaction_type' => 'required|string|in:I,R,T,N,P,X,O',
      'status' => 'string|in:Pending,Completed,Cancelled,On-Transit',
    ];
  }
}
