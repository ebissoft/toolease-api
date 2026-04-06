<?php

namespace App\Http\Controllers\Api\Masters;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Helpers\Message;
use Exception;


use Spatie\Permission\Traits\HasRoles;

use App\Http\Requests\Masters\ToolsRequest;
use App\Http\Resources\Masters\ToolsSummaryCollection;
use App\Http\Resources\Masters\ToolsResource;
use App\Http\Resources\Masters\ToolsCollection;
use App\Http\Resources\Masters\ToolUomResource;

use App\Models\Tool;
use App\Models\ToolCategory;
use App\Models\ToolType;
use App\Imports\ToolImport;
use App\Models\Uom;
use App\Models\User;
use App\Models\Inventory;

class ToolsController extends Controller
{
  private $userRole = '';

  /**
   * Display a listing of the tools
   */
  public function index()
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    $user_dept_id = $user->dept_id;
      
    try {
      if($user_dept_id == 4) {
        // If user is from Admin department, fetch all tools
        $model = Tool::select(
          'tools.id',
          'tool_code',
          'tool_type',
          'tool_name',
          'tool_tag',
          'tool_description',
          'tools.tool_category_id',
          'tool_categories.category_name as tool_category_name',
          'tools.require_calibration',
          'uom',
          'quantity',
          'status',
          'cpu',
          'tools.dept_id',
          'departments.dept_name as dept_name'
        )->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->leftJoin('departments', 'departments.id', '=', 'tools.dept_id')
          ->where('tools.deleted_at', null)
          ->orderBy('tools.dept_id', 'asc')
          ->orderBy('tools.tool_code', 'asc')
          ->get();
      } else {
        // For other departments, filter by dept_id
        $model = Tool::select(
          'tools.id',
          'tool_code',
          'tool_type',
          'tool_name',
          'tool_tag',
          'tool_description',
          'tools.tool_category_id',
          'tool_categories.category_name as tool_category_name',
          'tools.require_calibration',
          'uom',
          'quantity',
          'status',
          'cpu',
          'tools.dept_id',
          'departments.dept_name as dept_name'
        )->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->leftJoin('departments', 'departments.id', '=', 'tools.dept_id')
          ->where('tools.deleted_at', null)
          ->where('tools.dept_id', $user_dept_id)
          ->orderBy('tools.dept_id', 'asc')
          ->orderBy('tools.tool_code', 'asc')
          ->get();
      }

      $recordSet = new ToolsSummaryCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        $message = "No record found";
      } else {
        $message = strval($record_cnt) . " records found";
      }

      return Message::sendSuccess($message, $recordSet);
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools by Name using LIKE operator
   */
  public function getToolsLike(string $searchStr)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'quantity',
        'status',
        'cpu',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_name', 'LIKE', '%' . $searchStr . '%')
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::recordNotFound();
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools by Description using LIKE operator
   */
  public function getToolsLikeDesc(string $searchStr)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'quantity',
        'status',
        'cpu',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_description', 'LIKE', '%' . $searchStr . '%')
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::recordNotFound();
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools for selected Type
   */
  public function getToolTypeWise(string $toolType)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'quantity',
        'status',
        'cpu',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_type', $toolType)
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::recordNotFound();
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools for selected Category
   */
  public function getToolCategoryWise(int $categoryId)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    $user_dept_id = $user->dept_id;

    // Get user role
    $modelUserRole = User::select(
      'users.id',
      'roles.id as role_id',
      'roles.name as role',
    )
      ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
      ->where('model_has_roles.model_type', 'App\Models\User')
      ->where('users.id', $user->id)
      ->get();

    if ($modelUserRole->isEmpty()) {
      return Message::sendError("User not found");
    } else {
      foreach ($modelUserRole as $role) {
        $this->userRole = $role->role;
      }
    }
    // end get user role

    if ($this->userRole == "Administrator" || $this->userRole == "Top Management" || $this->userRole == "Accountant") {
      try {
        $model = Tool::select(
          'tools.id',
          'tool_code',
          'tool_type',
          'tool_name',
          'tool_tag',
          'tool_description',
          'tool_categories.category_name as tool_category_name',
          'tools.require_calibration',
          'uom',
          'quantity',
          'status',
          'cpu',
          'dept_id'
        )
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_category_id', $categoryId)
          ->where('tools.deleted_at', null)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        $recordSet = new ToolsCollection($model);

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
          return Message::recordNotFound();
        } else {
          $message = strval($record_cnt) . " records found";
          return Message::sendSuccess($message, $recordSet);
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      try {
        $model = Tool::select(
          'tools.id',
          'tool_code',
          'tool_type',
          'tool_name',
          'tool_tag',
          'tool_description',
          'tool_categories.category_name as tool_category_name',
          'tools.require_calibration',
          'uom',
          'quantity',
          'status',
          'cpu',
          'dept_id'
        )
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_category_id', $categoryId)
          ->where('tools.dept_id', $user_dept_id)
          ->where('tools.deleted_at', null)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        $recordSet = new ToolsCollection($model);

        $record_cnt = count($recordSet);
        if ($record_cnt == 0) {
          return Message::recordNotFound();
        } else {
          $message = strval($record_cnt) . " records found";
          return Message::sendSuccess($message, $recordSet);
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }
  }

  /**
   * Get Tools for selected status
   */
  public function getToolStatusWise(string $status)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'quantity',
        'status',
        'cpu',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.status', $status)
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::sendError("No record found", $recordSet);
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Damaged Tools for selected Store
   */
  public function getDamagedToolsStoreWise(int $storeId)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tools.require_calibration',
        'tools.uom',
        'tools.status',
        'tools.cpu',
        'tool_categories.category_name as tool_category_name',
        'inventories.quantity',
        "stores.store_name",
        'tools.dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->leftJoin('inventories', 'inventories.tool_id', '=', 'tools.id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->where('inventories.store_id', $storeId)
        ->where('tools.status', "Damaged")
        ->where('inventories.quantity', '>', 0)
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        $message = "No record found";
      } else {
        $message = strval($record_cnt) . " records found";
      }

      return Message::sendSuccess($message, $recordSet);
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   *  Get Distinct Tool Names for selected Category 
   */
   
  public function getDistinctToolNamesByCategory(int $categoryId)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    } 

    try {
      $sub = DB::table('tools')
        ->select(
          'tool_name',
          'uom',
          DB::raw('ROW_NUMBER() OVER (PARTITION BY tool_name) as rn')
        )
        ->where('tool_category_id', $categoryId);

      $tools = DB::query()
        ->fromSub($sub, 't')
        ->where('rn', 1)
        ->get(['tool_name', 'uom']);

      $record_cnt = count($tools);
      if ($record_cnt == 0) {
        return Message::sendError("No record found", $tools);
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $tools);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools for selected Tool name
   */
  public function getToolsByToolName(string $toolName)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'status',
        'cpu',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_name', $toolName)
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_tag', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::recordNotFound();
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools for selected Category
   */
  public function getToolCategoryAndStatusWise(Request $request)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("list-tools")) {
      return Message::forbiddenRequest();
    }


    try {
      $model = Tool::select(
        'tools.id',
        'tool_code',
        'tool_type',
        'tool_name',
        'tool_tag',
        'tool_description',
        'tools.tool_category_id',
        'tools.cpu',
        'tool_categories.category_name as tool_category_name',
        'tools.require_calibration',
        'uom',
        'quantity',
        'status',
        'dept_id'
      )
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_category_id', $request->categoryId)
        ->where('tools.status', $request->status)
        ->where('tools.deleted_at', null)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      $recordSet = new ToolsCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::sendError("Record Not found");
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get UOM List
   */
  public function getUomList()
  {
    $user = Auth::user();
    if (!$user) {
      return Message::forbiddenRequest();
    }

    try {
      $uomList = Uom::orderBy('uom')->get();

      if ($uomList->isEmpty()) {
        return Message::recordNotFound();
      } else {
        return Message::sendSuccess("UOM list retrieved successfully", $uomList);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get UOM
   */
  public function getUom($id)
  {
    try {
      $model = Tool::select('uom')
        ->where('id', $id)
        ->get();
      if ($model && count($model) > 0) {
        foreach ($model as $rec) {
          return Message::recordFound(new ToolUomResource($rec));
        }
      } else {
        return Message::recordNotFound();
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get All Tool Types
   */
  public function getToolTypes()
  {
      $user = Auth::user();
      if (!$user) {
          return Message::forbiddenRequest();
      } 

      $toolTypes = ToolType::orderBy('name')->get();

      if ($toolTypes->isEmpty()) {
        return Message::recordNotFound();
      } else {
        return Message::sendSuccess("Tool Types retrieved successfully", $toolTypes);
      }
  }

  /**
   * Get Tool Type
   */
  public function getToolType($id)
  {
    try {
      $model = Tool::select('code', 'name')
        ->where('id', $id)
        ->get();
      if ($model && count($model) > 0) {
        foreach ($model as $rec) {
          return Message::sendSuccess("Record found", [
            'tool_type_code' => $rec->code,
            'tool_type_name' => $rec->name,
          ]);
        }
      } else {
        return Message::recordNotFound();
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tool Category
   */
  public function getToolCategory($id)
  {
    try {
      $model = Tool::select('tool_category_id')
        ->where('id', $id)
        ->get();
      if ($model && count($model) > 0) {
        foreach ($model as $rec) {
          return Message::sendSuccess("Record found", [
            'tool_category_id' => $rec->tool_category_id,
          ]);
        }
      } else {
        return Message::recordNotFound();
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tool Quantity in a Store
   */
  public function getToolQuantityInStore(Request $request)
  {
    $toolId = $request->toolId;
    $storeId = $request->storeId;
    
    try {
      $model = Inventory::select('quantity', 'qty_in_use')
        ->where('tool_id', $toolId)
        ->where('store_id', $storeId)
        ->get();
      
      if ($model && count($model) > 0) {
        foreach ($model as $rec) {
          $quantity = $rec->quantity;
          $qty_in_use = $rec->qty_in_use;
        }
        return Message::sendSuccess("Record found", [
          'quantity' => $quantity,
          'qty_in_use' => $qty_in_use,
        ]);
      } else {
        return Message::sendError("No inventory record found for the given Tool ID and Store ID");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tools Description for Purchase Entry
   * 
   * If heavy tool (tooltype_id = 1), fetch tools with 0 quantity only, else all tools and cosumables
   */
  public function getToolsForPurchase(int $categoryId) {
    $toolTypes = ToolCategory::select('tooltype_id')
                  ->where('id', $categoryId)
                  ->get();

    foreach($toolTypes as $rec) {
      $toolType = $rec->tooltype_id;
    }

    if ($toolType === 1) {
      $recordset = Tool::select(
            'tools.id', 
            'tools.tool_description',
            'uom'
            )
            ->where('tool_category_id', $categoryId)
            ->where('quantity', 0)
            ->get();
    } else {
      $recordset = Tool::select(
        'tools.id',
        'tools.tool_description',
      )
        ->where('tool_category_id', $categoryId)
        ->get();
    }

    if (!$recordset->isEmpty()) {
      return Message::sendSuccess("Tools found: " . count($recordset), $recordset);
    } else {
      if ($toolType === 1) {
        return Message::sendError("No heavy tool found having ZERO quantity for selected category");
      } else {
        return Message::sendError("No tool found for selected category");
      }
      
    }
    
  }

  /**
   * Display the specified resource.
   */
  public function show(int $id)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("view-tools")) {
      return Message::forbiddenRequest();
    }


    $model = Tool::select(
      'tools.id',
      'tool_code',
      'tool_type',
      'tool_name',
      'tool_tag',
      'tool_description',
      'tools.tool_category_id',
      'tool_categories.category_name as tool_category_name',
      'tools.require_calibration',
      'uom',
      'quantity',
      'status',
      'cpu',
      'tools.dept_id',
      'departments.dept_name as dept_name'
    )->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
      ->leftJoin('departments', 'departments.id', '=', 'tools.dept_id')
      ->where('tools.id', $id)
      ->orderBy('tools.dept_id', 'asc')
      ->orderBy('tools.tool_code', 'asc')
      ->get();

    if ($model && count($model) > 0) {
      return Message::recordFound(new ToolsCollection($model));
    } else {
      return Message::recordNotFound();
    }
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(ToolsRequest $request)
  {
    $user = Auth::user();
    $user_dept_id = $user->dept_id;

    // return Message::sendSuccess("User Permissions: " . $user->getPermissionsViaRoles());
    try {
      if ($user->hasPermissionTo("create-tools")) {
        // DB::beginTransaction();

        // Check Tool Tag for Heavy Tool type
        if ($request->tool_type == "Heavy Tool" && !$request->tool_tag) {
          // DB::rollBack();
          return Message::sendError("Heavy Tool should have a Tool Tag");
        }

        // Check Tool Quantity for Heavy Tool type
        if ($request->tool_type == "Heavy Tool" && $request->quantity > 1) {
          // DB::rollBack();
          return Message::sendError("Heavy Tool type should have quantity 1");
        }

        // Check duplicate Tool Tag
        $duplicateTool = Tool::where('tool_tag', $request->tool_tag)
          ->where('tool_type', "Heavy Tool")
          ->where('deleted_at', null)
          ->first();
        if ($duplicateTool) {
          // DB::rollBack();
          return Message::sendError("Tool Tag already exists. Duplicate Tool Tag is not allowed.");
        }

        // Get Category Code
        $modelCat = ToolCategory::find($request->tool_category_id);
        if (!$modelCat) {
          // DB::rollBack();
          return Message::sendError("Tool Category not found");
        }

        // Create Tool_Code
        $lastTool = Tool::where('tool_category_id', $request->tool_category_id)
          ->orderBy('tool_code', 'desc')
          ->first();
        $lastToolSrl = $lastTool ? substr($lastTool->tool_code, 3, 3) : 0;
        $nextSrlNo = $lastToolSrl + 1;

        if ($nextSrlNo < 10) {
          $nextSrlNo = "00" . $nextSrlNo;
        } else if ($nextSrlNo < 100) {
          $nextSrlNo = "0" . $nextSrlNo;
        }

        $tool_code = $modelCat->category_code . $nextSrlNo;

        $request->merge([
          'tool_code' => $tool_code,
          'user_id' => $user->id,
        ]);

        if(!$request->require_calibration) {
          $require_calibration = 0;
        } else {
          $require_calibration = 1;
        }

        // Create Tool
        $modelTool = new Tool;
        $modelTool->tool_code         = $request->tool_code;
        $modelTool->tool_type         = $request->tool_type;
        $modelTool->tool_name         = $request->tool_name;
        $modelTool->tool_tag          = $request->tool_tag;
        $modelTool->tool_description  = $request->tool_description;
        $modelTool->tool_category_id  = $request->tool_category_id;
        $modelTool->uom               = $request->uom;
        $modelTool->require_calibration = $require_calibration;
        $modelTool->dop               = $request->dop;
        $modelTool->dor               = $request->dor;
        $modelTool->dept_id           = $request->dept_id;
        $modelTool->user_id           = $request->user_id;
        $modelTool->save();

        // Check if Tool was created successfully
        $record = Tool::find($modelTool->id);

        if (!$record) {
          // DB::rollBack();
          return Message::sendError("Failed to create Tool");
        } else {
          // DB::commit();
          return Message::sendSuccess("Record created successfully", new ToolsResource($record));
        }
      } else {
        return Message::forbiddenRequest();
      }
    } catch (Exception $e) {
      // DB::rollBack();
      return Message::sendExceptions($e);
    }
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(ToolsRequest $request)
  {
    $user = Auth::user();

    try {

      if ($user->hasPermissionTo("edit-tools")) {
        $model = Tool::find($request->id);

        $model->tool_type           = $request->tool_type;
        $model->tool_name           = $request->tool_name;
        $model->tool_tag            = $request->tool_tag;
        $model->tool_description    = $request->tool_description;
        $model->tool_category_id    = $request->tool_category_id;
        $model->require_calibration   = $request->require_calibration;
        $model->uom                   = $request->uom;
        $model->cpu                   = $request->cpu;
        $model->dop                   = $request->dop;
        $model->dor                   = $request->dor;
        $model->user_id               = $user->id;
        // return Message::sendSuccess("Testing Update", new ToolsResource($model));
        $model->save();

        if ($model) {
          return Message::sendSuccess("Record updated successfully", new ToolsResource($model));
        } else {
          return Message::sendError("Record updation failed");
        }
      } else {
        return Message::forbiddenRequest();
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $user = Auth::user();

    if ($user->hasPermissionTo("delete-tools")) {
      $model = (Tool::where('id', $id)->first());
      if ($model) {
        // Check if there is any transaction record exists for this tool in inventory or not
        $inventoryRecord = DB::table('inventories')->where('tool_id', $id)->first();
        if ($inventoryRecord) {
          return Message::sendError("Tool cannot be deleted because it has inventory records.");
        }
        // If no transaction record found, then delete the tool record permanently from database
        $model->delete();
        return Message::sendSuccess("Record successfully deleted");
      } else {
        return Message::recordNotFound();
      }
    } else {
      return Message::forbiddenRequest();
    }
  }

  /**
   * IMPORT Tools from Excel file
   */
  public function ImportTools(Request $request)
  {
    $user = Auth::user();

    if ($user->role === "sm" || $user->role === "admin") {
      try {
        $file = $request->file('file');
        Excel::import(new ToolImport, $request->file(key: 'file'));

        return Message::sendSuccess("Tools imported successfully");
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest();
    }
  }

  /*
  * Get Heavy Tool Movement History
  * @param: string $toolCode
  */
  public function getHeavyToolMovementHistory(string $toolCode)
  {
    $user = Auth::user();
    if (!$user->hasPermissionTo("view-tools")) {
      return Message::forbiddenRequest();
    }

    try {
      $movementDetail = DB::select('call HT_History(?)', [$toolCode]);
      if (count($movementDetail) > 0) {
        return Message::sendSuccess("Heavy Tool Movement History found", $movementDetail);
      } else {
        return Message::sendError("No Heavy Tool Movement History found for Tool Code: " . $toolCode);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }
}
