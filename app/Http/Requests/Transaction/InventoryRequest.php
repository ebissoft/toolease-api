<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class InventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tool_id' => 'required|integer|exists:tools,id',
            'store_id' => 'required|integer|exists:stores,id',
            'quantity' => 'required|integer|min:1',
        ];
    }
}
