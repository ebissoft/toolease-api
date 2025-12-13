<?php

namespace App\Http\Requests\Masters;

use Illuminate\Foundation\Http\FormRequest;

class ToolCatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_code' => 'required|string|min:3|max:3|unique:tool_categories,category_code,',
            'category_name' => 'required|string|max:255',
        ];
    }
}
