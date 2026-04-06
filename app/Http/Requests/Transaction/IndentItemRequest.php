<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class IndentItemRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      // 'indent_id' => 'required|exists:indents,id',
      'tool_name' => 'required|exists:tools,tool_name',
      'quantity' => 'required|integer|min:1',
      'uom' => 'required|string|max:10',
      // 'status' => 'in:Pending,Approved,Rejected',
    ];
  }
}
