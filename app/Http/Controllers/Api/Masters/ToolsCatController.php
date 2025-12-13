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

class ToolsCatController extends Controller
{
    /**
     * Display a listing of the tool categories
     */
    public function index()
    {
        $recordSet = new ToolCatCollection(ToolCategory::whereNull('deleted_at')->orderBy('category_code', 'asc')->get());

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
     * Store a newly created resource in storage.
     */
    public function store(ToolCatRequest $request)
    {
        $user = Auth::user();

        if ($user->hasPermissionTo('create-tool-category')) {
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
            ->where('tools.tool_type', '=', 'Heavy Tool')
            ->orderBy('category_code', 'asc')
            ->distinct()
            ->get();

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
            $message = "No record found";
        } else {
            $message = strval($record_cnt) . " records found";
        }

        return Message::sendSuccess($message, new ToolCatCollection($recordSet));
    }
}
