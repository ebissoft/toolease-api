<?php

namespace App\Imports;

use App\Models\Tool;

use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ToolImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        return new Tool([
            'tool_code' => $row['tool_code'],
            'tool_type' => $row['tool_type'],
            'tool_name' => $row['tool_name'],
            'tool_description' => $row['tool_description'],
            'tool_category_id' => $row['tool_category_id'],
            'uom'       => $row['uom'],
            'cpu'       => $row['cpu'],
            'dop'       => $row['dop'],
            'quantity'  => $row['quantity'],
            'dor'       => $row['dor'],
            'is_hired'  => $row['is_hired'],
            'status'    => $row['status'],
            'user_id'   => $row['user_id'],
        ]);
    }

    public function rules(): array
    {
        return [
            'tool_code'         => 'required|string|max:6',
            'tool_type'         => 'required|string|max:10',
            'tool_name'         => 'required|string|max:255',
            'tool_description' => 'nullable|string|max:255',
            'tool_category_id' => 'required|integer',
            'uom'               => 'required|string|max:10',
            'cpu'               => 'required|numeric',
            'dop'               => 'nullable',
            'quantity'          => 'required|integer|min:1',
            'dor'               => 'nullable',
            'is_hired'          => 'nullable|boolean',
            'status'            => 'required|string|max:20',
            'user_id'           => 'required|integer',
        ];
    }
}
