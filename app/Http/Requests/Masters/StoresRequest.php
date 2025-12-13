<?php

namespace App\Http\Requests\Masters;

use Illuminate\Foundation\Http\FormRequest;

class StoresRequest extends FormRequest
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
            'store_name'                => 'required|string|max:255',
            'store_type'                => 'required|string|max:10',
            'store_consignee_name'      => 'required|string|max:255',
            'store_consignee_address'   => 'required|string|max:255',
            'store_location_address'    => 'required|string|max:255',
            'is_active'                 => 'boolean',
        ];
    }
}
