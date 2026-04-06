<?php

namespace App\Http\Controllers\Api\Transaction;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Message;
use Exception;

use App\Http\Requests\Transaction\InventoryRequest;
use App\Http\Resources\Transaction\InventoryResource;
use App\Http\Resources\Transaction\InventoryCollection;
use App\Http\Resources\Transaction\InventoryAvailableCollection;

use App\Models\Inventory;
use App\Models\Certificate;
use App\Models\IndentItem;
use App\Models\ToolTransaction;
use App\Models\ToolTransactionItem;
use App\Models\Tool;
use App\Models\RejectedItem;
use App\Models\Store;
use App\Models\User;
use App\Models\FinYear;
use App\Models\OpenInvEdit;

class InventoryController extends Controller
{
  private $userRole = "";
  /**
   * display a listing of the inventory of all stores 
   * condition: quantity > 0
   */
  public function index()
  {
    try {
      $model = Inventory::select(
        'inventories.id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_type',
        'tools.tool_name',
        'tools.tool_description',
        'tools.tool_category_id',
        'tools.uom',
        "tools.status",
        'tool_categories.category_name',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at',
        'inventories.deleted_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('inventories.quantity', '>', 0)
        ->where('inventories.deleted_at', null)
        ->orderBy('stores.store_name', 'asc')
        ->orderBy('tools.tool_code', 'asc')
        ->get();

      $recordSet = new InventoryCollection($model);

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
   * display the specified record in inventories table.
   * Param: id
   */
  public function show(string $id)
  {
    try {
      $model = Inventory::select(
        'inventories.id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_type',
        'tools.tool_name',
        'tools.tool_description',
        'tools.tool_category_id',
        'tools.uom',
        'tool_categories.category_name',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at',
        'inventories.deleted_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('inventories.id', $id)
        ->orderBy('stores.store_name', 'asc')
        ->orderBy('tools.tool_code', 'asc')
        ->get();

      if ($model) {
        return Message::recordFound(new InventoryResource($model));
      } else {
        return Message::recordNotFound();
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of all tools and consumables
   * Param: none
   */
  public function getAllToolsInventory()
  {
    try {
      $model = Tool::select(
        'tools.id',
        'tools.tool_type',
        'tools.tool_code',
        'tools.tool_name',
        'tools.tool_description',
        'inventories.quantity',
        'tools.uom',
        'tools.status',
        'inventories.store_id',
        'stores.store_name'
      )
        ->leftJoin('inventories', 'inventories.tool_id', '=', 'tools.id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->where('inventories.quantity', '>', 0)
        ->where('inventories.deleted_at', null)
        ->orderBy('tools.tool_code', 'asc')
        ->get();
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of selected store
   * Param: store_id
   */
  public function getToolsByStore(int $storeId)
  {
    try {
      $model = Inventory::select(
        'tools.tool_code',
        'tools.tool_name',
        'tools.tool_description',
        'tools.tool_type',
        'tools.uom',
        'tools.status',
        'tools.tool_category_id',
        'tool_categories.category_name',
        'inventories.tool_id'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->where('inventories.store_id', $storeId)
        ->orderBy('tools.tool_code', 'asc')
        ->get();

      if ($model->isNotEmpty()) {
        return Message::recordFound($model);
      } else {
        return Message::sendError("Record not found");
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of selected store
   * Param: store_id
   */
  public function getInventoryByStore(string $storeId)
  {
    try {
      $store = Store::find($storeId);

      if ($store->store_type == "warehouse") {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.store_id', $storeId)
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_code', 'asc')
          ->get();
      } else {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.store_id', $storeId)
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_code', 'asc')
          ->get();
      }



      if ($model) {
        return Message::recordFound(new InventoryCollection($model));
      } else {
        return Message::recordNotFound();
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of selected tool type
   * @param: toolType
   */
  public function getInventoryByToolType(string $toolType)
  {
    try {
      $model = Inventory::select(
        'inventories.id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_type',
        'tools.tool_name',
        'tools.tool_description',
        'tools.uom',
        'tools.status',
        'tools.tool_category_id',
        'tool_categories.category_name',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at',
        'inventories.deleted_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_type', $toolType)
        ->where('inventories.quantity', '>', 0)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      if ($model) {
        return Message::recordFound(new InventoryCollection($model));
      } else {
        return Message::recordNotFound();
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of selected tool type and store
   * body: toolType, storeId
   */
  public function getInventoryByToolTypeAndStore(Request $request)
  {
    $user = Auth::user();

    if (!$user) {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }

    $dept_id = $user->dept_id;
    $user_store_id = $user->store_id;
    $toolType = $request->input('toolType');
    $storeId = $request->input('storeId');

    if (!$toolType && !$storeId) {
      if ($dept_id != 4) {
        if ($user_store_id == 0) {
          // Users from non-Admin department and not linked to a store can see inventory of their department stores only
          try {
            $model = Inventory::select(
              'inventories.id',
              'inventories.tool_id',
              'tools.tool_code',
              'tools.tool_type',
              'tools.tool_name',
              'tools.tool_tag',
              'tools.tool_description',
              'tools.uom',
              'tools.status',
              'tools.tool_category_id',
              'tool_categories.category_name',
              'tools.require_calibration',
              'inventories.store_id',
              'stores.store_name',
              'inventories.quantity',
              'inventories.qty_in_use',
              'inventories.user_id',
              'users.name as user_name',
              'inventories.created_at',
              'inventories.updated_at',
              'inventories.deleted_at'
            )
              ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
              ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
              ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
              ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
              ->where('stores.dept_id', $dept_id)
              ->orderBy('stores.store_name', 'asc')
              ->orderBy('tools.tool_name', 'asc')
              ->get();

            if (count($model) > 0) {
              $record_cnt = count($model);
              $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
              return Message::sendSuccess($msg, new InventoryCollection($model));
            } else {
              return Message::sendError("Record not found");
            }
          } catch (Exception $e) {
            return Message::sendExceptions($e);
          }
        } else {
          // Users from non-Admin department and linked to a store can see inventory of their store only
          try {
            $model = Inventory::select(
              'inventories.id',
              'inventories.tool_id',
              'tools.tool_code',
              'tools.tool_type',
              'tools.tool_name',
              'tools.tool_tag',
              'tools.tool_description',
              'tools.uom',
              'tools.status',
              'tools.tool_category_id',
              'tool_categories.category_name',
              'tools.require_calibration',
              'inventories.store_id',
              'stores.store_name',
              'inventories.quantity',
              'inventories.qty_in_use',
              'inventories.user_id',
              'users.name as user_name',
              'inventories.created_at',
              'inventories.updated_at',
              'inventories.deleted_at'
            )
              ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
              ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
              ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
              ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
              ->where('stores.id', $user_store_id)
              ->orderBy('stores.store_name', 'asc')
              ->orderBy('tools.tool_name', 'asc')
              ->get();

            if (count($model) > 0) {
              $record_cnt = count($model);
              $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
              return Message::sendSuccess($msg, new InventoryCollection($model));
            } else {
              return Message::sendError("Record not found");
            }
          } catch (Exception $e) {
            return Message::sendExceptions($e);
          }
        }
        
      } else {
        // Users from Admin department can see inventory of all stores
        try {
          $model = Inventory::select(
            'inventories.id',
            'inventories.tool_id',
            'tools.tool_code',
            'tools.tool_type',
            'tools.tool_name',
            'tools.tool_tag',
            'tools.tool_description',
            'tools.uom',
            'tools.status',
            'tools.tool_category_id',
            'tool_categories.category_name',
            'tools.require_calibration',
            'inventories.store_id',
            'stores.store_name',
            'inventories.quantity',
            'inventories.qty_in_use',
            'inventories.user_id',
            'users.name as user_name',
            'inventories.created_at',
            'inventories.updated_at',
            'inventories.deleted_at'
          )
            ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
            ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
            ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
            ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
            ->where('inventories.quantity', '>', 0)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('tools.tool_name', 'asc')
            ->get();

          if (count($model) > 0) {
            $record_cnt = count($model);
            $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
            return Message::sendSuccess($msg, new InventoryCollection($model));
          } else {
            return Message::sendError("Record not found");
          }
        } catch (Exception $e) {
          return Message::sendExceptions($e);
        }
      }
    }

    if ($toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_tag',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('inventories.store_id', $storeId)
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if (!$toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_tag',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.store_id', $storeId)
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if ($toolType && !$storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_tag',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }
  }

  /**
   * Inventory of selected store and tool name
   * body: toolName, storeId
   */
  public function getInventoryByStoreAndToolName(Request $request) {
    $user = Auth::user();

    if (!$user) {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }

    $dept_id = $user->dept_id;
    $user_store_id = $user->store_id;
    $toolName = $request->input('toolName');
    $storeId = $request->input('storeId');

    if($dept_id != 4 && $user_store_id != $storeId) {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }

    try {
      $model = Inventory::select(
        'inventories.id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_type',
        'tools.tool_name',
        'tools.tool_description',
        'tools.uom',
        'tools.status',
        'tools.tool_category_id',
        'tool_categories.category_name',
        'tools.require_calibration',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.qty_in_use',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at',
        'inventories.deleted_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('inventories.store_id', $storeId)
        ->where('tools.tool_name', $toolName)
        ->where('inventories.quantity', '>', 0)
        ->orderBy('tools.tool_name', 'asc')
        ->get();

      if (count($model) > 0) {
        $record_cnt = count($model);
        $msg = strval($record_cnt) . " records found for tool name: " . $toolName . " in store: " . $storeId;
        return Message::sendSuccess($msg, new InventoryCollection($model));
      } else {
        return Message::sendError("Record not found");
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get inventory in all Stores by Tool Name
   */

  public function getInventoryByToolNameInAllStores(string $toolName) {
    try {
      $model = Inventory::select(
        'inventories.id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_type',
        'tools.tool_name',
        'tools.tool_description',
        'tools.uom',
        'tools.status',
        'tools.tool_category_id',
        'tool_categories.category_name',
        'tools.require_calibration',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.qty_in_use',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at',
        'inventories.deleted_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
        ->where('tools.tool_name', $toolName)
        ->where('inventories.quantity', '>', 0)
        ->orderBy('stores.store_name', 'asc')
        ->orderBy('tools.tool_description', 'asc')
        ->get();

      if (count($model) > 0) {
        $record_cnt = count($model);
        $msg = strval($record_cnt) . " records found for tool name: " . $toolName;
        return Message::sendSuccess($msg, new InventoryCollection($model));
      } else {
        return Message::sendError("Record not found");
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Inventory of selected tool type and store and name search string
   * body: toolType, storeId, searchStr
   */
  public function getInventoryByToolTypeStoreAndNameSearchString(Request $request)
  {
    $toolType = $request->input('toolType');
    $storeId = $request->input('storeId');
    $searchStr = $request->input('searchStr');

    if ($toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('inventories.store_id', $storeId)
          ->where('tools.tool_name', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if (!$toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.store_id', $storeId)
          ->where('tools.tool_name', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if ($toolType && !$storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('tools.tool_name', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if (!$toolType && !$storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.quantity', '>', 0)
          ->where('tools.tool_name', 'LIKE', '%' . $searchStr . '%')
          ->orderBy('stores.store_name', 'asc')
          ->orderBy('tools.tool_name', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }
  }

  /**
   * Inventory of selected tool type and store and description search string
   * body: toolType, storeId, searchStr
   */
  public function getInventoryByToolTypeStoreAndDescSearchString(Request $request)
  {
    $toolType = $request->input('toolType');
    $storeId = $request->input('storeId');
    $searchStr = $request->input('searchStr');

    if ($toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('inventories.store_id', $storeId)
          ->where('tools.tool_description', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_description', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if (!$toolType && $storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.store_id', $storeId)
          ->where('tools.tool_description', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_description', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if ($toolType && !$storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('tools.tool_type', $toolType)
          ->where('tools.tool_description', 'LIKE', '%' . $searchStr . '%')
          ->where('inventories.quantity', '>', 0)
          ->orderBy('tools.tool_description', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    if (!$toolType && !$storeId) {
      try {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_type',
          'tools.tool_name',
          'tools.tool_description',
          'tools.uom',
          'tools.status',
          'tools.tool_category_id',
          'tool_categories.category_name',
          'tools.require_calibration',
          'inventories.store_id',
          'stores.store_name',
          'inventories.quantity',
          'inventories.qty_in_use',
          'inventories.user_id',
          'users.name as user_name',
          'inventories.created_at',
          'inventories.updated_at',
          'inventories.deleted_at'
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
          ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
          ->leftJoin('tool_categories', 'tool_categories.id', '=', 'tools.tool_category_id')
          ->where('inventories.quantity', '>', 0)
          ->where('tools.tool_description', 'LIKE', '%' . $searchStr . '%')
          ->orderBy('stores.store_name', 'asc')
          ->orderBy('tools.tool_description', 'asc')
          ->get();

        if (count($model) > 0) {
          $record_cnt = count($model);
          $msg = strval($record_cnt) . " records found for tool type: " . $toolType . " in store: " . $storeId;
          return Message::sendSuccess($msg, new InventoryCollection($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    }
  }

  /**
   * store a newly created resource in storage.
   */
  public function store(InventoryRequest $request)
  {
    $user = Auth::user();

    try {
      if ($user->hasPermissionTo('create-opening-inventory')) {
        // Check if opening inventory transaction already exists
        $existsOpeningTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'transaction_code',
          'tool_transaction_items.tool_transaction_id'
        )
          ->leftJoin('tool_transaction_items', 'tool_transaction_items.tool_transaction_id', '=', 'tool_transactions.id')
          ->where('store_id', $request->input('store_id'))
          ->where('tool_transaction_items.tool_id', $request->input('tool_id'))
          ->where('transaction_type', 'O')
          ->first();
        if ($existsOpeningTransaction) {
          return Message::sendError('Opening Inventory already exists for this store and tool.');
        }
        //
        // Generate a unique transaction code
        $storeId = $request->input('store_id');
        if ($storeId < 10) {
          $storeId = '00' . $storeId;
        } else if ($storeId < 100) {
          $storeId = '0' . $storeId;
        }

        $lastTransaction = ToolTransaction::latest()->where('transaction_type', "O")->first();
        $lastTransactionSrl = $lastTransaction ? substr($lastTransaction->transaction_code, 4, 6) : '000000';
        $newTransactionSrl = str_pad((int)substr($lastTransactionSrl, -6) + 1, 6, '0', STR_PAD_LEFT);
        $newTransactionCode = $storeId . "O" . $newTransactionSrl;

        // Prepare the transaction header request data
        $tranHdr = [
          'transaction_code' => $newTransactionCode,
          'transaction_type' => 'O',
          'transaction_date' => now(),
          'status' => 'Closed',
          'user_id' => $user->id,
          'store_id' => $request->input('store_id'),
        ];

        DB::beginTransaction();

        // Create tool transaction record
        if ($modelTranHdr = ToolTransaction::create($tranHdr)) {
          // Prepare the transaction item request data
          $tranItem = [
            'tool_transaction_id' => $modelTranHdr->id,
            'tool_id' => $request->input('tool_id'),
            'quantity' => $request->input('quantity'),
            'uom' => $request->input('uom'),
          ];

          if (ToolTransactionItem::create($tranItem)) {
            // Prepare the inventory request data
            $inventoryData = [
              'tool_id' => $request->input('tool_id'),
              'store_id' => $request->input('store_id'),
              'quantity' => $request->input('quantity'),
              'user_id' => $user->id,
            ];
            // Create inventory record
            if ($model = Inventory::create($inventoryData)) {
              // Update the tool quantity in tool master
              $tool = Tool::find($request->input('tool_id'));

              // Check quantity for heavy tools
              if ($tool->tool_type == "Heavy Tool") {
                if ($request->input('quantity') > 1) {
                  DB::rollBack();
                  return Message::sendError("Heavy tool quantity should be 1");
                }
              }

              $tool->quantity = $request->input('quantity');
              $tool->cpu = $request->input('cpu');
              $tool->status = "Ok";
              if (!$tool->save()) {
                DB::rollBack();
                return Message::sendError("Quantity updatation failed in Tool Master");
              }

              DB::commit();

              $record = Inventory::select(
                'inventories.id as inventory_id',
                'inventories.tool_id',
                'tools.tool_code',
                'tools.tool_name',
                'tools.tool_category_id',
                'inventories.store_id',
                'stores.store_name',
                'inventories.quantity',
                'inventories.user_id',
                'users.name as user_name',
                'inventories.created_at',
                'inventories.updated_at'
              )
                ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
                ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
                ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
                ->where('inventories.id', $model->id)
                ->get();

              $recordSet = new InventoryCollection($record);
              return Message::sendSuccess("Record created successfully", $recordSet);
            } else {
              DB::rollBack();
              return Message::sendError("Inventory record creation failed");
            }
          } else {
            DB::rollBack();
            return Message::sendError("Tool record creation failed");
          }
        } else {
          DB::rollBack();
          return Message::sendError("Header record creation failed");
        }
      } else {
        return Message::forbiddenRequest();
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * update a resource in storage.
   */
  public function update(Request $request)
  {
    $user = Auth::user();

    try {
      if ($user->hasPermissionTo('edit-opening-inventory')) {
        $tranId = $request->input('transaction_id');
        $toolId = $request->input('tool_id');
        $storeId = $request->input('store_id');
        $qtyPrev = $request->input('qtyPrev');
        $qtyNew = $request->input('qtyNew');
        $cpuPrev = $request->input('cpuPrev');
        $cpuNew = $request->input('cpuNew');

        DB::beginTransaction();

        // Update transaction item record
        $modelTran = ToolTransactionItem::select('id')
          ->where('tool_transaction_id', $tranId)
          ->where('tool_id', $toolId)
          ->get();
      
        $modelTranUpdate = ToolTransactionItem::find($modelTran[0]->id);
        $modelTranUpdate->quantity = $qtyNew;
        if(!$modelTranUpdate->save()) {
          DB::rollBack();
          return Message::sendError("Transaction item record updation failed");
        }

        // Create opening inventory edit history record
        $openInvEditRecord = [
          'tool_id' => $toolId,
          'store_id' => $storeId,
          'qty_prev' => $qtyPrev,
          'qty_new' => $qtyNew,
          'cpu_prev' => $cpuPrev,
          'cpu_new' => $cpuNew,
          'user_id' => $user->id,
        ];

        if (!OpenInvEdit::create($openInvEditRecord)) {
          DB::rollBack();
          return Message::sendError("Failed to create opening inventory edit history record");
        }

        // Update tool record
        $modelTool = Tool::find($toolId);
        $modelTool->quantity = $modelTool->quantity - $qtyPrev + $qtyNew;
        $modelTool->cpu = $cpuNew;
        if (!$modelTool->save()) {
          DB::rollBack();
          return Message::sendError("Quantity/CPU record updation in Tools failed");
        }

        // Update inventory record
        $modelInv = Inventory::select('id')
          ->where('tool_id', $toolId)
          ->where('store_id', $storeId)
          ->get();

        if ($modelInv->isEmpty()) {
          DB::rollBack();
          return Message::sendError("Inventory record not found");
        }

        $modelInvUpdate = Inventory::find($modelInv[0]->id);
        $modelInvUpdate->quantity = $modelInvUpdate->quantity - $qtyPrev + $qtyNew;
        $modelInvUpdate->user_id = $user->id;

        if (!$modelInvUpdate->save()) {
          DB::rollBack();
          return Message::sendError("Failed to update inventory record");
        } else {
          DB::commit();
          return Message::sendSuccess("Inventory updated successfully", $openInvEditRecord);
        }
      } else {
        return Message::forbiddenRequest();
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Opening Inventory of a given Item in a given Store
   * Request: store_id, tool_id
   */
  public function getOpeningInventoryForItemInStore(Request $request)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::forbiddenRequest();
    } 

    try {
      $model = ToolTransactionItem::select(
        'tool_transactions.id as transaction_id',
        'tools.tool_name',
        'tools.tool_description',
        'tool_transaction_items.quantity',
        'tool_transaction_items.uom',
        'tools.cpu',
      )
        ->leftJoin('tools', 'tools.id', '=', 'tool_transaction_items.tool_id')
        ->leftJoin('tool_transactions', 'tool_transactions.id', '=', 'tool_transaction_items.tool_transaction_id')
        ->where('tool_transactions.store_id', $request->store_id)
        ->where('tool_transaction_items.tool_id', $request->tool_id)
        ->where('tool_transactions.transaction_type', "O")
        ->get();

      if (count($model) > 0) {
        return Message::sendSuccess("Record found", $model);
      } else {
        return Message::sendError("Record not found");
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }


  /**
   * Inventory available for Indent Items for a given Store
   * Request: store_id, indent_id
   */
  public function getInventoryForIndentItemsInStore(Request $request)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::forbiddenRequest();
    }

    try {
      $indentItems = IndentItem::select('tool_id')
        ->where('indent_id', $request->indent_id)
        ->where('status', '=', 'Pending')
        ->get();

      if ($indentItems->isEmpty()) {
        return Message::sendError("No pending indent items found");
      }

      $data = [];
      foreach ($indentItems as $item) {
        $model = Inventory::select(
          'inventories.id',
          'inventories.tool_id',
          'tools.tool_code',
          'tools.tool_name',
          'tools.tool_description',
          'inventories.store_id',
          'inventories.quantity',
        )
          ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
          ->where('inventories.deleted_at', null)
          ->where('inventories.stores_id', $request->store_id)
          ->orderBy('inventories.created_at', 'desc')
          ->get();

        array_push($data, $model);
      }

      return Message::sendSuccess("Record found", new InventoryAvailableCollection($data));
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Mark a tool as damaged
   * Request: tool_id, store_id, quantity
   */
  public function markToolAsDamaged(Request $request)
  {
    $user = Auth::user();

    // ---- Check if user is attached to the selected store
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

    if ($this->userRole != "Administrator") {
      if ($request->store_id != $user->store_id) {
        return Message::sendError("You are not authorized to make transactions from this store");
      }
    }
    // ---- end check  if user is attached to the selected store

    if ($user->hasPermissionTo('edit-tool-transaction')) {
      try {

        DB::beginTransaction();

        $tools = Tool::where('id', $request->tool_id)->get();
        if (!$tools) {
          return Message::sendError("Tool not found");
        }

        $tool_type = "";
        foreach ($tools as $tool) {
          $tool_type = $tool->tool_type;
          // Only heavy toll can be marked as damaged
          // tools and consumables will be sent to RejectedItem table and hence inventory should be updated accordingly
          if ($tool_type == "Heavy Tool") {
            $tool->status = "Damaged";
            if (!$tool->save()) {
              DB::rollBack();
              return Message::sendError("Heavy Tool status update failed");
            }
          } else {
            // Update inventory record for Tool or Consumables
            $invventory = Inventory::where('tool_id', $request->tool_id)
              ->where('store_id', $request->store_id)
              ->get();

            if ($invventory) {
              foreach ($invventory as $inv) {
                $inv->quantity -= $request->quantity;
                $inv->user_id = $user->id;
                if (!$inv->save()) {
                  return Message::sendError("Inventory record cannot be updated");
                }
              }
            } else {
              return Message::sendError("Inventory record not found");
            }

            // Create a new record in the RejectedItem table
            $request->merge([
              "user_id" => $user->id,
            ]);
            if (!RejectedItem::create($request->all())) {
              DB::rollBack();
              return Message::sendError("Damaged record creation failed");
            }
          }
        }

        DB::commit();
        return Message::sendSuccess("Damaged record created successfully");
      } catch (Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest();
    }
  }

  /**
   ****** This api is for Apu to test a view he creted *********
   */
  public function getInventoryAndCostByToolType(string $toolType)
  {
    $inventory = DB::table('StoreWiseInventory')->where('tool_type', $toolType)->get();
    return Message::sendSuccess("Record found: " . count($inventory), $inventory);
  }

  /**
   * Get In-Use and Spare stock for a given tool
   * @body: tool_id, store_id
   */
  public function getInUseAndSpareStock(Request $request)
  {
    $toolId = $request->input('tool_id');
    $storeId = $request->input('store_id');

    $inUseStock = 0;
    $spareStock = 0;

    $modelStock = Inventory::select(
      'inventories.quantity as stock',
      'inventories.qty_in_use as qtyInUse',
      'tools.tool_type as toolType',
      'tools.tool_code as toolCode',
      'tools.tool_name as toolName',
      'tools.tool_description as toolDescription',
      'tools.uom as uom',
    )
      ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
      ->where('inventories.deleted_at', null)
      ->where('tool_id', $toolId)
      ->where('store_id', $storeId)
      ->get();

    foreach ($modelStock as $stock) {
      $tool_code = $stock->toolCode;
      $tool_name = $stock->toolName;
      $tool_description = $stock->toolDescription;
      $uom = $stock->uom;
      $inUseStock = $stock->qtyInUse;
      $spareStock = $stock->stock - $inUseStock;
    }

    return Message::sendSuccess("Record found", [
      'tool_code' => $tool_code,
      'tool_name' => $tool_name,
      'tool_description' => $tool_description,
      'in_use' => $inUseStock,
      'spare' => $spareStock,
      'uom' => $uom,
    ]);
  }

  /**
   * Indent item pending but not available in warehouse report
   */
  public function getPendingIndentItemsNotInInventory()
  {
    $arrRequisionReqd = [];
    try {
      $modelIndentItem = IndentItem::select(
        'indent_items.indent_id',
        'indent_items.tool_id',
        'indent_items.quantity',
        'indent_items.qty_issued',
        'indents.indent_number',
        'indents.store_id',
        'stores.store_name as indent_from_store',
        'tools.tool_name',
        'tools.tool_description ',
      )
        ->leftJoin('indents', 'indent_items.indent_id', '=', 'indents.id')
        ->leftJoin('stores', 'indents.store_id', '=', 'stores.id')
        ->leftJoin('tools', 'indent_items.tool_id', '=', 'tools.id')
        ->where('indent_items.status', 'Pending')
        ->get();

      if ($modelIndentItem->isEmpty()) {
        return Message::sendError('No Pending Indent Items found.');
      } else {
        foreach ($modelIndentItem as $item) {
          $qty_reqd = $item->quantity - $item->qty_issued;
          $modelStock = Inventory::select(
            'stores.store_name as despatch_store',
            DB::raw('(inventories.quantity - inventories.qty_in_use) as available_qty')
          )
            ->leftJoin('stores', 'inventories.store_id', '=', 'stores.id')
            ->where('inventories.tool_id', $item->tool_id)
            ->whereRaw('(inventories.quantity - inventories.qty_in_use) < ?', [$qty_reqd])
            ->get();

          if (!$modelStock->isEmpty()) {
            foreach ($modelStock as $stock) {
              $arrRequisionReqd[] = [
                'indent_from_store' => $item->indent_from_store,
                'indent_number' => $item->indent_number,
                'tool_id' => $item->tool_id,
                'tool_name' => $item->tool_name,
                'tool_description' => $item->toolDescription,
                'qty_reqd' => $qty_reqd,
                'despatch_store' => $stock->despatch_store,
                'available_qty' => $stock->available_qty,
              ];
            }
          }
        }
        return Message::sendSuccess("Record found: " . count($arrRequisionReqd), $arrRequisionReqd);
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Tool Calibration Issue
   * @body: tool_id, store_id, repair_shop_id, date_of_issue, ref_doc_number (PO number)
   * default: transaction_type = C, quantity=1, status="Out"
   */
  public function ToolCalibrationIssue(Request $request)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::forbiddenRequest();
    }

    $msg = "";

    try {
      $validator = Validator::make($request->all(), [
        'transaction_date'  => 'required|date',
        'tool_id'           => 'required|integer',
        'store_id'          => 'required|integer|min:1',
        'repair_shop_id'    => 'required|integer|min:1',
        'ref_doc_no'        => 'required|string|max:14',
      ]);

      if ($validator->fails()) {
        return Message::sendError("Validation failed: ", $validator->errors());
      }

      $transactionType  = 'C'; // Calibration Issue];
      $transactionDate  = $request->transaction_date;
      $toolId           = $request->tool_id;
      $storeId          = $request->store_id;
      $repairShopId     = $request->repair_shop_id;
      $ref_doc_number    = $request->ref_doc_no;
      $status = 'Callibration Out';

      DB::beginTransaction();

      // Generate a unique transaction code
      if ($storeId < 10) {
        $padStoreId = '00' . $storeId;
      } else if ($storeId < 100) {
        $padStoreId = '0' . $storeId;
      }

      $finyr = FinYear::select('fin_yr')->where('current', 1)->get();
      $curFinYr = $finyr->isNotEmpty() ? $finyr[0]->fin_yr : null;

      $lastTransaction = ToolTransaction::latest()->where('transaction_type', $transactionType)->first();
      $lastTransactionSrl = $lastTransaction ? substr($lastTransaction->transaction_code, 8, 6) : '000000';
      $newTransactionSrl = str_pad((int)substr($lastTransactionSrl, -6) + 1, 6, '0', STR_PAD_LEFT);
      $newTransactionCode = $padStoreId . $transactionType . $curFinYr . $newTransactionSrl;

      // Create transaction header
      $toolTransaction = new ToolTransaction;
      $toolTransaction->transaction_date   = $transactionDate;
      $toolTransaction->transaction_code   = $newTransactionCode;
      $toolTransaction->ref_doc_id         = $repairShopId;
      $toolTransaction->ref_doc_number     = $ref_doc_number;
      $toolTransaction->store_id           = $storeId;
      $toolTransaction->transaction_type   = $transactionType;
      $toolTransaction->status             = $status;
      $toolTransaction->user_id            = $user->id;

      // $toolTransaction->save();
      // DB::commit();
      // $tranHdr = ToolTransaction::select()->where('id', $toolTransaction->id)->first();
      // return Message::sendSuccess("Tool Transaction Header recorded successfully", $tranHdr);




      if (!$toolTransaction->save()) {
        DB::rollBack();
        return Message::sendError('Failed to create Tool Transaction Header.');
      } 

      // Update Tool master Status
      $tool = Tool::find($toolId);
      if (!$tool) {
        DB::rollBack();
        return Message::sendError('Tool not found.');
      } else {
        $tool->status = 'Calibration Out';
        if (!$tool->save()) {
          DB::rollBack();
          return Message::sendError('Failed to update Tool status.');
        }
      }

      // Create transaction item
      $toolTransactionItem = ToolTransactionItem::create([
        'tool_transaction_id' => $toolTransaction->id,
        'tool_id'             => $toolId,
        'quantity'            => 1, // Default quantity for calibration issue
        'uom'                 => $tool->uom,
      ]);

      if (!$toolTransactionItem) {
        DB::rollBack();
        return Message::sendError('Failed to create Tool Transaction Item.');
      }
      // Update Inventory
      $inventory = Inventory::where('tool_id', $toolId)
        ->where('store_id', $storeId)
        ->first();
      if (!$inventory) {
        DB::rollBack();
        return Message::sendError('Inventory record not found for the tool.');
      } else {
        $inventory->quantity -= 1; // Decrease quantity by 1 for calibration issue
        $inventory->user_id = $user->id;
        if (!$inventory->save()) {
          DB::rollBack();
          return Message::sendError('Failed to update Inventory record.');
        }
      }
      DB::commit();

      $record = Inventory::select(
        'inventories.id as inventory_id',
        'inventories.tool_id',
        'tools.tool_code',
        'tools.tool_name',
        'tools.tool_description',
        'tools.tool_category_id',
        'inventories.store_id',
        'stores.store_name',
        'inventories.quantity',
        'inventories.user_id',
        'users.name as user_name',
        'inventories.created_at',
        'inventories.updated_at'
      )
        ->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
        ->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
        ->leftJoin('users', 'users.id', '=', 'inventories.user_id')
        ->where('inventories.id', $inventory->id)
        ->get();
      $recordSet = new InventoryCollection($record);
      return Message::sendSuccess("Tool Calibration Issue recorded successfully", $recordSet);
    } catch (\Throwable $e) {
      DB::rollBack();
      return Message::sendExceptions($e);
    }
  }

  /**
   * Tol Calibration Receipt
   */
  public function ToolCalibrationReceipt(Request $request)
  {
    $user = Auth::user();
    $msg = "";
    $data = [];

    if ($user && $user->hasPermissionTo('create-tool-transaction')) {
      $request->validate([
        'calcert' => 'required | file |  max:10240', // Example validation rules
      ]);

      $transactionType  = "D"; // Calibration Receipt
      $storeId          = $request->store_id;
      $refDocId         = $request->ref_doc_id;
      $refDocNum        = $request->ref_doc_number;
      $transactionDate  = $request->transaction_date;
      $status           = 'Callibration In';
      $toolId           = $request->tool_id;

      $ref_doc_id_in_issue_callibration = ToolTransaction::select('ref_doc_id')
        ->where('id', $refDocId)
        ->first();
      if($ref_doc_id_in_issue_callibration){
        $repair_shop_id = $ref_doc_id_in_issue_callibration->ref_doc_id;
      } else {
        return Message::sendError("Reference Document ID not found in Calibration Issue transaction");
      }

      // Handle the uploaded file
      $certFile = $request->file(key: 'calcert');
      if (!$certFile) {
        return Message::sendError("Failed to get certificate file name !!!");
      }

      $fileName = $certFile->getClientOriginalName();

      $uploadFolder = 'certificates';   // /storage/app/public/certificates
      $filePath = $certFile->store($uploadFolder, 'public', $fileName);

      DB::beginTransaction();

      if ($filePath) {
        $certificate = new Certificate;
        $certificate->file_name   = $fileName;
        $certificate->file_path    = $filePath;
        $certificate->tool_id      = $toolId;
        $certificate->issued_date  = $request->issued_date;
        $certificate->expiry_date  = $request->expiry_date;
        $certificate->issued_by    = $repair_shop_id;
        $certificate->user_id      = $user->id;

        if ($certificate->save()) {
          $data = [
            'tool_id' => $request->tool_id,
            'file_name' => $fileName,
            'file_path' => $filePath,
            'issued_date' => $request->issued_date,
            'expiry_date' => $request->expiry_date,
            'issued_by' => $repair_shop_id,
          ];

          $msg = "file uploaded successfully";
        } else {
          DB::rollBack();
          return Message::sendError("Failed to save certificate record !!!");
        }
      } else {
        return Message::sendError("Failed to upload file");
      }

      // Create transaction record
      // Generate a unique transaction code
      if ($storeId < 10) {
        $padStoreId = '00' . $storeId;
      } else if ($storeId < 100) {
        $padStoreId = '0' . $storeId;
      }

      $finyr = FinYear::select('fin_yr')->where('current', 1)->get();
      $curFinYr = $finyr->isNotEmpty() ? $finyr[0]->fin_yr : null;

      $lastTransaction = ToolTransaction::latest()->where('transaction_type', $transactionType)->first();
      $lastTransactionSrl = $lastTransaction ? substr($lastTransaction->transaction_code, 8, 6) : '000000';
      $newTransactionSrl = str_pad((int)substr($lastTransactionSrl, -6) + 1, 6, '0', STR_PAD_LEFT);
      $newTransactionCode = $padStoreId . $transactionType . $curFinYr . $newTransactionSrl;

      // Tool transaction header
      $toolTransaction = ToolTransaction::create([
        'transaction_date'   => $transactionDate,
        'transaction_code'   => $newTransactionCode,
        'ref_doc_id'         => $refDocId,
        'ref_doc_number'     => $refDocNum,
        'store_id'           => $storeId,
        'transaction_type'   => $transactionType,
        'status'             => $status,
        'user_id'            => $user->id
      ]);

      if (!$toolTransaction) {
        DB::rollBack();
        return Message::sendError('Failed to create Tool Transaction Header.');
      } else {
        $newToolTranId = $toolTransaction->id;
      }

      // Tool transaction detail
      $toolTransactionItem = ToolTransactionItem::create([
        'tool_transaction_id' => $toolTransaction->id,
        'tool_id'             => $toolId,
        'quantity'            => 1,
        'uom'                 => $request->uom
      ]);

      if (!$toolTransactionItem) {
        DB::rollBack();
        return Message::sendError('Failed to create Tool Transaction Item.');
      }

      // Update Inventory
      $inventory = Inventory::where('tool_id', $toolId)
        ->where('store_id', $storeId)
        ->first();
      if (!$inventory) {
        DB::rollBack();
        return Message::sendError('Inventory record not found for the tool.');
      } else {
        $inventory->quantity += 1; // Increase quantity by 1 for calibration recpt
        $inventory->user_id = $user->id;
        if (!$inventory->save()) {
          DB::rollBack();
          return Message::sendError('Failed to update Inventory record.');
        }
      }

      // Update Tool master Status
      $tool = Tool::find($toolId);
      if (!$tool) {
        DB::rollBack();
        return Message::sendError('Tool not found.');
      } else {
        $tool->status = 'Ok';
        if (!$tool->save()) {
          DB::rollBack();
          return Message::sendError('Failed to update Tool status.');
        }
      }

      DB::commit();
      return Message::sendSuccess("Tool Calibration Receipt recorded successfully", $data);
    } else {
      return Message::forbiddenRequest();
    }
  }

  /**
   * Get callibration certificate for a tool
   * @param: tool_id
   */
  public function getToolCallibrationCertificate($tool_id) {
    $user = Auth::user();
    if (!$user) {
      return Message::forbiddenRequest();
    }

    try {
      $model = Certificate::select(
        'certificates.id',
        'certificates.tool_id',
        'tools.tool_code',
        'tools.tool_name',
        'tools.tool_description',
        'certificates.file_name',
        'certificates.file_path',
        'certificates.issued_date',
        'certificates.expiry_date',
        'stores.store_name as issued_by',
        'certificates.created_at',
        'certificates.updated_at'
      )
      ->leftJoin('tools', 'tools.id', '=', 'certificates.tool_id')
      ->leftJoin('stores', 'stores.id', '=', 'certificates.issued_by')
      ->where('certificates.tool_id', $tool_id)
      ->orderBy('certificates.created_at', 'desc')
      ->get();

      if ($model->isEmpty()) {
        return Message::sendError("No certificate found for the tool");
      } else {
        $record_cnt = count($model);
        $msg = strval($record_cnt) . " certificates found for the tool";
        return Message::sendSuccess($msg, $model);
      }
    } catch (Exception $e) {
      return Message::sendExceptions($e);
    }
  }



  
}
