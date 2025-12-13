<?php

namespace App\Http\Resources\Masters;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class StoresResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $store_type_description = '';
        if ($this->store_type == 'site') {
            $store_type_description = 'Site Store';
        } elseif ($this->store_type == 'warehouse') {
            $store_type_description = 'Warehouse';
        } else {
            $store_type_description = 'Repair Shop';
        }

        $dept = "";
        $dept = DB::table('departments')->select('dept_name')->where('id', $this->dept_id)->first();

        return [
            'id'                        => $this->id,
            'store_name'                => $this->store_name,
            'store_type'                => $this->store_type,
            'dept_name'                 => $dept ? $dept->dept_name : null, 
            'store_type_description'    => $store_type_description,
            'store_consignee_name'      => $this->store_consignee_name,
            'store_consignee_address'   => $this->store_consignee_address,
            'store_location_address'    => $this->store_location_address,
            'is_active'                 => $this->is_active,
            'created_at'                => $this->created_at,
            'updated_at'                => $this->updated_at,
        ];
    }
}
