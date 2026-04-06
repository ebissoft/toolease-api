<?php

namespace App\Http\Requests\Masters;

use Illuminate\Foundation\Http\FormRequest;

class ToolsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tool_type'         => 'required|string|max:10',
            'tool_name'         => 'required|string|max:255',
            'tool_tag'          => 'max:100',
            'tool_description'  => 'nullable|string|max:1000',
            'tool_category_id'  => 'required|integer|exists:tool_categories,id',
            'uom'               => 'required|string|max:10',
            'dop'               => 'nullable|date',
            'dor'               => 'nullable|date',
        ];
    }
}
