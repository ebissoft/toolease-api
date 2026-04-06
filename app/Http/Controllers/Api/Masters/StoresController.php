<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Helpers\Message;

use App\Http\Requests\Masters\StoresRequest;
use App\Http\Resources\Masters\StoresCollection;
use App\Http\Resources\Masters\StoresResource;

use App\Models\Store;
use App\Models\Department;

class StoresController extends Controller
{
    /**
     * Display a listing of the tool categories
     */
    public function index()
    {
        $user = Auth::user();
        $dept_id = $user->dept_id;

        if ($dept_id == 4) {
            // If the user is from the admin department, return all stores
            $recordSet = new StoresCollection(Store::orderBy('store_type', 'desc')->orderBy('store_name')->get());
        } else {
            // If the user is a department manager, return only the stores that belong to their department
            $recordSet = new StoresCollection(Store::where('dept_id', $dept_id)->orderBy('store_type', 'desc')->orderBy('store_name')->get());
        }

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
            $message = "No record found";
        } else {
            $message = strval($record_cnt) . " records found";
        }

        return Message::sendSuccess($message, $recordSet);
    }

    /**
     *  Get only site stores
     */
    public function getSiteStores()
    {
        $user = Auth::user();

        if (!$user->hasPermissionTo('view-stores')) {
            return Message::forbiddenRequest();
        }

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;


        // if ($dept_id == 4) {
        //     // If the user is from the admin department, return all site stores
        //     $recordSet = new StoresCollection(Store::where('store_type', 'site')->orderBy('store_name')->get());
        // } else {
        //     // If the user is  department manager, return only the store they belong to his department
        //     // dept manager store id is 0
        //     if ($store_id == 0) {
        //         $recordSet = new StoresCollection(Store::where('store_type', 'site')->where('dept_id', $dept_id)->orderBy('store_name')->get());
        //     } else {
        //         $recordSet = new StoresCollection(Store::where('store_type', 'site')->where('id', $store_id)->get());
        //     }
        // }

        if ($dept_id == 4) {
            // If the user is from the admin department, return all stores
            $recordSet = new StoresCollection(Store::orderBy('store_name')->get());
        } else {
            if ($store_id == 0) {
                $recordSet = new StoresCollection(Store::where('store_type', 'site')->where('dept_id', $dept_id)->orderBy('store_name')->get());
            } else {
                $recordSet = new StoresCollection(Store::where('id', $store_id)->get());
            }
        }

        if (count($recordSet) == 0) {
            return Message::sendError("No stores found");
        } else {
            $message = strval(count($recordSet)) . " records found";
            return Message::sendSuccess($message, $recordSet);
        }
    }

    /**
     *  Get only warehouse stores
     */
    public function getWarehouseStores()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        if ($dept_id == 4) {
            $recordSet = new StoresCollection(Store::where('store_type', 'warehouse')->orderBy('store_name')->get());
        } else {
            $recordSet = new StoresCollection(Store::where('store_type', 'warehouse')->where('dept_id', $dept_id)->orderBy('store_name')->get());
        }

        if (count($recordSet) == 0) {
            return Message::sendError("No stores found");
        } else {
            $message = strval(count($recordSet)) . " records found";
            return Message::sendSuccess($message, $recordSet);
        }
    }

    /**
     *  Get only warehouse stores for a department
     */
    public function getWarehouseStoresForDepartment(int $deptId)
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        $recordSet = new StoresCollection(Store::where('store_type', 'warehouse')
            ->where('dept_id', $deptId)
            ->orderBy('store_name')
            ->get());

        if (count($recordSet) == 0) {
            return Message::sendError("No stores found");
        } else {
            $message = strval(count($recordSet)) . " records found";
            return Message::sendSuccess($message, $recordSet);
        }
    }

    /**
     *  Get only site stores
     */
    public function getRepairStores()
    {
        $recordSet = new StoresCollection(Store::where('store_type', 'repair')->orderBy('store_name')->get());

        if ($recordSet->isEmpty()) {
            return Message::sendError("No stores found");
        } else {
            $message = strval(count($recordSet)) . " records found";
            return Message::sendSuccess($message, $recordSet);
        }
    }

    /**
     *  Get only warehouse and site stores
     */
    public function getWarehouseAndSiteStores()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;

        if ($dept_id == 4) {
            // If the user is from the admin department, return all site stores
            $recordSet = new StoresCollection(Store::where('store_type', '<>', 'repair')->orderBy('store_name')->get());
        } else {
            // Stores for the department, user belongs to
            $recordSet = new StoresCollection(Store::where('store_type', '<>', 'repair')->where('dept_id', $dept_id)->orderBy('store_name')->get());
        }

        if (count($recordSet) == 0) {
            return Message::sendError("No stores found");
        } else {
            $message = strval(count($recordSet)) . " records found";
            return Message::sendSuccess($message, $recordSet);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $record = Store::find($id);

        if ($record) {
            return Message::recordFound(new StoresResource($record));
        } else {
            return Message::recordNotFound();
        }
    }

    /**
     * Get store linked to Loggeg In user.
     */
    public function getStoreLinkedToUser()
    {
        $user = Auth::user();

        // Admin Dept acn see all stores
        if ($user->dept_id == 4) {
            $record = Store::select('id', 'store_name')->where('is_active', 1)->orderBy('store_name')->get();
        }
        // Coordinator and Dept. Manager can see all stores under the dept
        if ($user->dept_id != 4 and $user->store_id == 0) {
            $record = Store::select('id', 'store_name')->where('dept_id', $user->dept_id)->where('is_active', 1)->orderBy('store_name')->get();
        }
        // Other users see only the linke store
        if ($user->dept_id != 4 and $user->store_id != 0) {
            $record = Store::select('id', 'store_name')->where('id', $user->store_id)->get();
        }

        if ($record) {
            return Message::sendSuccess("Record found", $record);
        } else {
            return Message::recordNotFound();
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoresRequest $request)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('create-stores')) {
            $model = Store::create($request->all());
            $record = Store::find($model->id);

            if ($record) {
                return Message::sendSuccess("Record created successfully", new StoresResource($record));
            } else {
                return Message::sendError("Record creation failed");
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoresRequest $request)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('edit-stores')) {
            $model = Store::find($request->id);

            $model->store_name              = $request->store_name;
            $model->store_type              = $request->store_type;
            $model->store_consignee_name    = $request->store_consignee_name;
            $model->store_consignee_address = $request->store_consignee_address;
            $model->store_location_address  = $request->store_location_address;

            $model->save();

            if ($model) {
                return Message::sendSuccess("Record updated successfully", new StoresResource($model));
            } else {
                return Message::sendError("Record updation failed");
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggleActiveInactive(string $id)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('delete-stores')) {
            $model = (Store::where('id', $id)->first());
            if ($model) {
                $model->is_active = !$model->is_active;
                $model->save();

                return Message::sendSuccess("Active/Inactive status of store updated successfully");
            } else {
                return Message::recordNotFound();
            }
        } else {
            return Message::forbiddenRequest();
        }
    }
}
