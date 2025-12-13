<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class ToolTransactionItemRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'tool_transaction_id' => 'required|integer|exists:tool_transactions,id',
      'tool_id'             => 'required|integer|exists:tools,id',
      'quantity'            => 'required|numeric|min:0',
      'uom'                 => 'required|string|max:255',
      'transaction_type'    => 'required|string|in:I,R,T,X,N,P,O',
      'ref_doc_id'          => 'required|integer',
    ];
  }
}
