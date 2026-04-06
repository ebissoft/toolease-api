<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\Message;

use App\Http\Requests\Masters\ToolCatRequest;
use App\Http\Requests\Masters\ToolCatUpdateRequest;
use App\Http\Resources\Masters\ToolCatCollection;
use App\Http\Resources\Masters\ToolCatResource;

use App\Models\ToolCategory;
use App\Models\Store;

class ToolsCatController extends Controller
{
    /**
     * Display a listing of the tool categories
     */
    public function index()
    {
        $recordSet = new ToolCatCollection(ToolCategory::whereNull('deleted_at')->orderBy('category_name', 'asc')->get());

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
            $message = "No record found";
        } else {
            $message = strval($record_cnt) . " records found";
        }

        return Message::sendSuccess($message, $recordSet);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $record = ToolCategory::find($id);

        if ($record) {
            return Message::recordFound(new ToolCatResource($record));
        } else {
            return Message::recordNotFound();
        }
    }

    /**
     * Get tool categories by tool type id
     */
    public function getCategoryByToolTypeId(string $id)
    {
        $recordSet = new ToolCatCollection(ToolCategory::where('tooltype_id', $id)->whereNull('deleted_at')->orderBy('category_name', 'asc')->get());

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
            $message = "No record found";
        } else {
            $message = strval($record_cnt) . " records found";
        }

        return Message::sendSuccess($message, $recordSet);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ToolCatRequest $request)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('create-tool-category')) {

            //Create category code by incrementing the last category code by 1
            $lastRecord = ToolCategory::where('tooltype_id', $request->tooltype_id)->orderBy('category_code', 'desc')->first();

            if ($lastRecord) {
                $lastCode = $lastRecord->category_code;
                $lastSrl = $lastCode ? substr($lastCode, 1, 2) : 0;
                $nextSrl = (int)$lastSrl + 1;
                if ($nextSrl > 99) {
                    return Message::sendError("Category code limit exceeded for this tool type");
                }
                if ($nextSrl < 10) {
                    $newCode = '0' . $nextSrl;
                } else {
                    $newCode = strval($nextSrl);
                }   

                $newCode = $request->tooltype_id . $newCode;
            } else {
                $newCode = $request->tooltype_id . '01';
            }
            $request->merge(['category_code' => $newCode]);

            $model = ToolCategory::create($request->all());
            $record = ToolCategory::find($model->id);

            if ($record) {
                return Message::sendSuccess("Record created successfully", new ToolCatResource($record));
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
    public function update(ToolCatUpdateRequest $request)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('edit-tool-category')) {
            $model = ToolCategory::find($request->id);
            $model->category_name = $request->category_name;

            $model->save();

            if ($model) {
                return Message::sendSuccess("Record updated successfully", new ToolCatResource($model));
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
    public function destroy(string $id)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('delete-tool-category')) {
            $model = (ToolCategory::where('id', $id)->first());
            if ($model) {
                $model->delete();
                // $recordSet = new DeptCollection(Department::all()->where('deleted_at', null));
                return Message::sendSuccess("Record successfully deleted");
            } else {
                return Message::recordNotFound();
            }
        } else {
            return Message::forbiddenRequest();
        }
    }

    /**
     * Get Tool Categories for Heavy Tools
     */
    public function getHeavyToolsCategory() {
        $recordSet = ToolCategory::select('tool_categories.id', 'category_name')
            ->join('tools', 'tools.tool_category_id', '=', 'tool_categories.id') 
            ->whereNull('tool_categories.deleted_at')
            ->where('tools.tool_type', 'Heavy Tool')
            ->orderBy('tool_categories.category_name', 'asc')
            ->distinct()
            ->get();

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
            $message = "No record found";
        } else {
            $message = strval($record_cnt) . " records found";
        }

        return Message::sendSuccess($message, $recordSet);
    }

    /**
     * Get Tool Category by Store Type of the Store Linked to User
     * 
     * For Warehouse: all categories; For Site Store: tool and consumable categories only
     *  
     */
    public function getToolCategoryByStoreTypeOfLinkedUser() {
        $user = Auth::user();

        $storeId = $user->store_id;

        if ($storeId === 0) {
            $storeType = "Warehouse";
        } else {
            $modelStore = Store::select('store_type')->where('id', $storeId)->get();
            if (!$modelStore->isEmpty()) {
                foreach ($modelStore as $store) {
                    $storeType = $store->store_type;
                }
            } else {
                return Message::sendError("No record found");
            }
        }

        if ($storeType === "Warehouse") {
            $recordSet = new ToolCatCollection(ToolCategory::whereNull('deleted_at')
            ->orderBy('tooltype_id', 'asc')
            ->orderBy('category_name', 'asc')
            ->get());

            $record_cnt = count($recordSet);
            if ($record_cnt == 0) {
                $message = "No record found";
            } else {
                $message = strval($record_cnt) . " records found";
            }
        } else {
            $recordSet = new ToolCatCollection(ToolCategory::whereNull('deleted_at')
            ->where('tooltype_id', '<>', 1)
            ->orderBy('tooltype_id', 'asc')
            ->orderBy('category_name', 'asc')
            ->get());

            $record_cnt = count($recordSet);
            if ($record_cnt == 0) {
                $message = "No record found";
            } else {
                $message = strval($record_cnt) . " records found";
            }
        }

        return Message::sendSuccess($message, $recordSet);
        
    }
}
