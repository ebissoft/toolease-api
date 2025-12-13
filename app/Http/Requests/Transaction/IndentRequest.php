<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class IndentRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'indent_number'       => 'string|max:20',
      'indent_date'         => 'required|date',
      'store_id'            => 'required|exists:stores,id',
      'approver_id'         => 'required|exists:users,id',
      'requirement_remarks' => 'nullable|string|max:1000',
      'status'              => 'in:Pending,Approved,Rejected,Partially Approved',
      'approved_by'         => 'nullable|exists:users,id',
      'rejected_by'         => 'nullable|exists:users,id',
      'rejected_remarks'    => 'nullable|string|max:1000'
    ];
  }
}
