<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Traits\HasRoles;
use App\Http\Helpers\Message;

use App\Models\ToolTransaction;
use App\Models\ToolTransactionItem;
use App\Models\Tool;
use App\Models\Indent;
use App\Models\IndentItem;
use App\Models\Inventory;
use App\Models\Store;
use App\Models\FinYear;
use App\Models\LostItem;
use App\Models\User;
use App\Models\ToolRepair;
use App\Models\ToolInUse;

use App\Http\Resources\Transaction\ToolTransactionResource;
use App\Http\Resources\Transaction\ToolTransactionItemResource;
use App\Http\Resources\Transaction\ToolTransactionItemCollection;
use App\Http\Resources\Transaction\RefDocItemResource;
use App\Http\Resources\Transaction\IndentInventoryResource;
use App\Http\Resources\Transaction\IndentInventoryCollection;
use PhpParser\Node\Stmt\TryCatch;
use Carbon\Carbon;

class ToolTransactionController extends Controller
{
  private $userRole = '';

  public function index()
  {
    $user = Auth::user();

    $dept_id = $user->dept_id;

    if ($user) {
      if ($dept_id == 4) {
        // for department administration
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('transaction_type')
          ->orderBy('transaction_date', 'desc')
          ->orderBy('transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } else {
        // for departments other than administration
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.deleted_at', null)
          ->where('stores.dept_id', $dept_id)
          ->orderBy('transaction_type')
          ->orderBy('transaction_date', 'desc')
          ->orderBy('transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      }
       
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Get a specific tool transaction by ID
   * Parameter: id  
   */
  public function show(int $id)
  {
    $user = Auth::user();

    if ($user) {
      $toolTransaction = ToolTransaction::select(
        'tool_transactions.id',
        'tool_transactions.transaction_date',
        'tool_transactions.transaction_code',
        'tool_transactions.ref_doc_id',
        'tool_transactions.ref_doc_number',
        'tool_transactions.store_id',
        'stores.store_name',
        'tool_transactions.transaction_type',
        'tool_transactions.status',
        'tool_transactions.user_id',
        'users.name as user_name'
      )
        ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
        ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
        ->where('tool_transactions.deleted_at', null)
        ->where('tool_transactions.id', $id)
        ->get();

      if ($toolTransaction->isEmpty()) {
        return Message::sendError('No Tool Transaction found.');
      }

      $toolTransactionItems = ToolTransactionItem::select(
        'tool_transaction_items.id',
        'tool_transaction_items.tool_transaction_id',
        'tool_transaction_items.tool_id',
        'tools.tool_code',
        'tools.tool_tag',
        'tools.tool_description',
        'tools.tool_name',
        'tool_categories.id as category_id',
        'tool_categories.category_code',
        'tool_categories.category_name',
        'tool_transaction_items.quantity',
        'tool_transaction_items.uom'
      )
        ->leftJoin('tools', 'tool_transaction_items.tool_id', '=', 'tools.id')
        ->leftJoin('tool_categories', 'tools.tool_category_id', '=', 'tool_categories.id')
        ->where('tool_transaction_id', $id)
        ->get();

      if ($toolTransactionItems->isEmpty()) {
        return Message::sendError('No Tool Transaction Items found.');
      }

      $data = [
        'tool_transaction' => $toolTransaction,
        'tool_transaction_items' => $toolTransactionItems
      ];

      return Message::sendSuccess("Record Found:", $data);
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Get a specific issue transaction by ID
   * Parameter: id  (transaction id)
   */
  public function showToolIssueTransfer(int $id)
  {
    $user = Auth::user();

    if ($user) {
      $toolTransaction = ToolTransaction::select(
        'tool_transactions.id',
        'tool_transactions.transaction_date',
        'tool_transactions.transaction_code',
        'tool_transactions.ref_doc_id',
        'tool_transactions.ref_doc_number',
        'tool_transactions.transaction_type',
        'tool_transactions.status',
        'tool_transactions.user_id',
        'tool_transactions.store_id as store_id',
        'stores.store_name as store_name',
        'users.name as user_name'
      )
        ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
        ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
        ->where('tool_transactions.deleted_at', null)
        ->where('tool_transactions.id', $id)
        ->get();

      if ($toolTransaction->isEmpty()) {
        return Message::sendError('No Tool Transaction found.');
      }

      $toolTransactionItems = ToolTransactionItem::select(
        'tool_transaction_items.id',
        'tool_transaction_items.tool_transaction_id',
        'tool_transaction_items.tool_id',
        'tools.tool_code',
        'tools.tool_tag',
        'tools.tool_description',
        'tool_categories.id as category_id',
        'tool_categories.category_code',
        'tool_categories.category_name',
        'tool_transaction_items.quantity',
        'tool_transaction_items.uom'
      )
        ->leftJoin('tools', 'tool_transaction_items.tool_id', '=', 'tools.id')
        ->leftJoin('tool_categories', 'tools.tool_category_id', '=', 'tool_categories.id')
        ->where('tool_transaction_id', $id)
        ->get();

      if ($toolTransactionItems->isEmpty()) {
        return Message::sendError('No Tool Transaction Items found.');
      }

      $storeIssueTo = ToolTransaction::select('stores.store_name as store_to_name')      
        ->leftJoin('indents', 'indents.id', '=', 'tool_transactions.ref_doc_id')
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->where('tool_transactions.id', $id)
        ->where('indents.id', $toolTransaction[0]->ref_doc_id)
        ->get();

      if ($storeIssueTo->isEmpty()) {
        return Message::sendError('No Store Issued To found.');
      }

      $data = [
        'tool_transaction' => $toolTransaction,
        'tool_transaction_items' => $toolTransactionItems,
        'store_to_name' => $storeIssueTo
      ];

      return Message::sendSuccess("Record Found:", $data);
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Show items in a tool transaction
   */
  public function showToolTransactionItems(int $transactionId)
  {
    $user = Auth::user();

    if ($user) {
      $toolTransactionItems = ToolTransactionItem::where('tool_transaction_id', $transactionId)->get();
      if ($toolTransactionItems->isEmpty()) {
        return Message::sendError('No Tool Transaction Items found.');
      } else {
        return Message::sendSuccess("Records:" . count($toolTransactionItems), ToolTransactionItemResource::collection($toolTransactionItems));
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /** 
   * COPY of Oriaginal Create a new tool transaction - Issue, Transfer, Repair, Return,
   */
  public function storeToolTransactionCopy(Request $request)
  {
    $user = Auth::user();

    // --- Check if user is attached to the selected store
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
    // return Message::sendSuccess("User Role in ToolTransactionAdd: " . $this->userRole);

    if ($this->userRole != "Administrator") {
      if ($request[0]['store_id'] != $user->store_id) {
        return Message::sendError("You are not authorized to make transactions from this store");
      }
    }
    // ---- end check  if user is attached to the selected store

    if ($user && $user->hasPermissionTo('create-tool-transaction')) {
      try {
        // Validate the 1st row of request
        $validator = Validator::make($request->all()[0], [
          'transaction_type'  => 'required|string|in:I,T,N,X,P',
          'transaction_date'  => 'required|date',
          'store_id'          => 'required|integer|min:1',
          'ref_doc_id'        => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
          return Message::sendError("Validation failed: ", $validator->errors());
        }

        $arrLen = count($request->all());
        $transactionType  = $request[0]['transaction_type'];
        $storeId          = $request[0]['store_id'];
        $refDocId         = $request[0]['ref_doc_id'];
        $transactionDate  = $request[0]['transaction_date'];
        $status = 'Pending';
        $ref_doc_number    = '';

        // Validate inventory for transaction type = 'Issue' OR type = 'Transfer'
        if ($transactionType == 'I' || $transactionType == 'T') {
          // Check Issue and Indent stores are different
          $indent = Indent::select('id', 'store_id', 'indent_number')
            ->where('id', $refDocId)
            ->get();
          if ($indent->isNotEmpty()) {
            $indentStoreId = $indent[0]->store_id;
            $ref_doc_number = $indent[0]->indent_number;
          } else {
            $indentStoreId = null;
          }

          if ($indentStoreId == $storeId) {
            return Message::sendError('You cannot issue to the same store from which indent is made !!!');
          }

          for ($i = 1; $i < $arrLen; $i++) {
            $store = Store::select('store_name')
              ->where('id', $storeId)
              ->get();
            $storeName = $store->isNotEmpty() ? $store[0]->store_name : null;

            $tool = Tool::select('tool_code')
              ->where('id', $request[$i]['tool_id'])
              ->get();
            $toolCode = $tool->isNotEmpty() ? $tool[0]->tool_code : null;

            $invAvl = Inventory::select('quantity')
              ->where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            if ($invAvl->isNotEmpty()) {
              foreach ($invAvl as $rec) {
                $avlQty = $rec->quantity;
              }
              // Check if quantity issued is greater than available quantity
              if ($request[$i]['quantity'] > $avlQty) {
                return Message::sendError('Quantity issued cannot be greater than quantity available for tool ');
              }
            } else {
              if ($request[$i]['quantity'] > 0) {
                return Message::sendError('No inventory available in store ' . $storeName . ' for tool ' . $toolCode);
              }
            }
          }
        }

        // Process Transaction type = 'Repair'
        if ($transactionType == 'X') {
          // Check if tool is available in store
          for ($i = 1; $i < $arrLen; $i++) {
            $store = Store::select('store_name')
              ->where('id', $storeId)
              ->get();
            $storeName = $store->isNotEmpty() ? $store[0]->store_name : null;

            $tool = Tool::select('tool_code', 'status')
              ->where('id', $request[$i]['tool_id'])
              ->get();
            foreach ($tool as $t) {
              // $t->status = 'In-Repair';
              $toolCode = $t->tool_code;
            }

            $invAvl = Inventory::select('quantity')
              ->where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            if ($invAvl->isNotEmpty()) {
              foreach ($invAvl as $rec) {
                $avlQty = $rec->quantity;
              }
              // Check if quantity issued is greater than available quantity
              if ($request[$i]['quantity'] > $avlQty) {
                return Message::sendError('Quantity issued cannot be greater than quantity available for tool ');
              }
            } else {
              if ($request[$i]['quantity'] > 0) {
                return Message::sendError('No inventory available in store ' . $storeName . ' for tool ' . $toolCode);
              }
            }

            $repair_shop = Store::select('store_name')
              ->where('id', $refDocId)
              ->get();
            $ref_doc_number = $repair_shop->isNotEmpty() ? substr($repair_shop[0]->store_name, 0, 14) : null;
          }
        }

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

        // Create the tool transaction
        DB::beginTransaction();

        // Create transaction header
        $toolTransaction = ToolTransaction::create([
          'transaction_date'   => $transactionDate,
          'transaction_code'   => $newTransactionCode,
          'ref_doc_id'         => $refDocId,  // Indent ID, Repair Shop ID
          'ref_doc_number'     => $ref_doc_number,
          'store_id'           => $storeId,
          'transaction_type'   => $transactionType,
          'status'             => $status,
          'user_id'            => $user->id
        ]);

        if (!$toolTransaction) {
          DB::rollBack();
          return Message::sendError('Failed to create Tool Transaction Header.');
        }

        // Create transaction detail
        for ($i = 1; $i < $arrLen; $i++) {
          if ($request[$i]['quantity'] > 0) {
            $toolTransactionItem = ToolTransactionItem::create([
              'tool_transaction_id' => $toolTransaction->id,
              'tool_id'             => $request[$i]['tool_id'],
              'quantity'            => $request[$i]['quantity'],
              'uom'                 => $request[$i]['uom']
            ]);

            if (!$toolTransactionItem) {
              DB::rollBack();
              return Message::sendError('Failed to create Tool Transaction Item.');
            }

            $tranType = $request[0]['transaction_type'];

            // Update inventory for each tool in the transaction
            $inventory = Inventory::where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            $inventory->each(function ($inv) use ($request, $i) {
              $inv->quantity -= $request[$i]['quantity'];
              $inv->save();
            });

            // Update indent item issued quantity and status 
            if ($tranType == 'I' || $tranType == 'T') {
              $indentItem = IndentItem::where('id', $request[$i]['indent_item_id'])
                ->get();

              if ($indentItem->isEmpty()) {
                DB::rollBack();
                return Message::sendError("Indent Item not found for indent_item_id: " . $request[$i]['indent_item_id']);
              } else {
                foreach ($indentItem as $item) {
                  if ($item->quantity < $item->qty_issued + $request[$i]['quantity']) {
                    DB::rollBack();
                    return Message::sendError('Quantity issued cannot be greater than quantity requested.');
                  } else {
                    if ($item->quantity == $item->qty_issued + $request[$i]['quantity']) {
                      $item->status = 'Closed';
                    }
                    $item->qty_issued += $request[$i]['quantity'];
                    $item->save();
                  }
                }
              }
            }

            // Update the tool status in tool master AND inventory in repair shop for transaction Sent for Repair.
            // Also create a new ToolRepair record
            if ($tranType == 'X') {
              // Create a new ToolRepair record
              $modelToolRepair = ToolRepair::create([
                'tool_id'          => $request[$i]['tool_id'],
                'repair_shop_id'   => $refDocId,
                'dor'              => Carbon::now(),
                'user_id'          => $user->id
              ]);
              if (!$modelToolRepair) {
                DB::rollBack();
                return Message::sendError('Failed to create Tool Repair record.');
              }

              // Update status in tool master
              $tool = Tool::where('id', $request[$i]['tool_id'])->get();
              if ($tool->isNotEmpty()) {
                foreach ($tool as $t) {
                  $t->status = 'In-Repair';
                  if (!$t->save()) {
                    DB::rollBack();
                    return Message::sendError('Failed to update Status in Tool Master.');
                  }
                }
              } else {
                DB::rollBack();
                return Message::sendError('Tool not found.');
              }

              // Update inventory for tool in repair shop
              $inventory = Inventory::where('tool_id', $request[$i]['tool_id'])
                ->where('store_id', $refDocId)
                ->get();
              if ($inventory->isNotEmpty()) {
                foreach ($inventory as $inv) {
                  $inv->quantity += $request[$i]['quantity'];
                  if (!$inv->save()) {
                    DB::rollBack();
                    return Message::sendError('Failed to update Inventory in repair shop.');
                  }
                }
              } else {
                // Create new inventory record if it doesn't exist
                $newInventory = Inventory::create([
                  'tool_id'   => $request[$i]['tool_id'],
                  'store_id'  => $refDocId,
                  'quantity'  => $request[$i]['quantity'],
                  'user_id'   => $user->id
                ]);
                if (!$newInventory) {
                  DB::rollBack();
                  return Message::sendError('Failed to create Inventory in repair shop.');
                }
              }
            }
          }
        }

        DB::commit();

        // Create a new TransactionResource for the response
        $newTtoolTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.id', $toolTransaction->id)
          ->get();

        return Message::sendSuccess('Tool Transaction created successfully.', ToolTransactionResource::collection($newTtoolTransaction));
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /** 
   * Create a new tool transaction - Issue, Transfer, Repair, Return,
   */
  public function storeToolTransaction(Request $request)
  {
    $user = Auth::user();

    // --- Check if user is attached to the selected store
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
    // return Message::sendSuccess("User Role in ToolTransactionAdd: " . $this->userRole);

    if ($this->userRole != "Administrator") {
      if ($request[0]['store_id'] != $user->store_id) {
        return Message::sendError("You are not authorized to make transactions from this store");
      }
    }
    // ---- end check  if user is attached to the selected store

    if ($user && $user->hasPermissionTo('create-tool-transaction')) {
      try {
        // Validate the 1st row of request
        $validator = Validator::make($request->all()[0], [
          'transaction_type'  => 'required|string|in:I,T,N,X,P',
          'transaction_date'  => 'required|date',
          'store_id'          => 'required|integer|min:1',
          'ref_doc_id'        => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
          return Message::sendError("Validation failed: ", $validator->errors());
        }

        $arrLen = count($request->all());
        $transactionType  = $request[0]['transaction_type'];
        $storeId          = $request[0]['store_id'];
        $refDocId         = $request[0]['ref_doc_id'];
        $transactionDate  = $request[0]['transaction_date'];
        
        $status = 'Pending';
        $ref_doc_number    = '';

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

        // Create the tool transaction
        DB::beginTransaction();

        // Create transaction header
        $toolTransaction = ToolTransaction::create([
          'transaction_date'   => $transactionDate,
          'transaction_code'   => $newTransactionCode,
          'ref_doc_id'         => $refDocId,  // Indent ID, Repair Shop ID
          'ref_doc_number'     => $ref_doc_number,
          'store_id'           => $storeId,
          'transaction_type'   => $transactionType,
          'status'             => $status,
          'user_id'            => $user->id
        ]);

        if (!$toolTransaction) {
          DB::rollBack();
          return Message::sendError('Failed to create Tool Transaction Header.');
        }

        // Create transaction detail
        for ($i = 1; $i < $arrLen; $i++) {
          if ($request[$i]['quantity'] > 0) {
            $toolTransactionItem = ToolTransactionItem::create([
              'tool_transaction_id' => $toolTransaction->id,
              'tool_id'             => $request[$i]['tool_id'],
              'quantity'            => $request[$i]['quantity'],
              'uom'                 => $request[$i]['uom']
            ]);

            if (!$toolTransactionItem) {
              DB::rollBack();
              return Message::sendError('Failed to create Tool Transaction Item.');
            }

            $tranType = $request[0]['transaction_type'];

            // Update inventory for each tool in the transaction
            $inventory = Inventory::where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            $inventory->each(function ($inv) use ($request, $i) {
              $inv->quantity -= $request[$i]['quantity'];
              $inv->save();
            });

            // Update indent item issued quantity and status 
            if ($tranType == 'I' || $tranType == 'T') {
              $indentItem = IndentItem::where('id', $request[$i]['indent_item_id'])
                ->get();

              if ($indentItem->isEmpty()) {
                DB::rollBack();
                return Message::sendError("Indent Item not found for indent_item_id: " . $request[$i]['indent_item_id']);
              } else {
                foreach ($indentItem as $item) {
                  if ($item->quantity < $item->qty_issued + $request[$i]['quantity']) {
                    DB::rollBack();
                    return Message::sendError('Quantity issued cannot be greater than quantity requested.');
                  } else {
                    if ($item->quantity == $item->qty_issued + $request[$i]['quantity']) {
                      $item->status = 'Closed';
                    }
                    $item->qty_issued += $request[$i]['quantity'];
                    $item->save();
                  }
                }
              }
            }
          }
        }

        DB::commit();

        // Create a new TransactionResource for the response
        $newTtoolTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.id', $toolTransaction->id)
          ->get();

        return Message::sendSuccess('Tool Transaction created successfully.', ToolTransactionResource::collection($newTtoolTransaction));
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /** 
   * Create a new tool transaction - Issue, Transfer, Repair, Return,
   */
  public function storeToolIssueTransfer(Request $request)
  {
    $user = Auth::user();

    // --- Check if user is attached to the selected store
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
    // return Message::sendSuccess("User Role in ToolTransactionAdd: " . $this->userRole);

    if ($this->userRole != "Administrator") {
      if ($request[0]['store_id'] != $user->store_id) {
        return Message::sendError("You are not authorized to make transactions from this store");
      }
    }
    // ---- end check  if user is attached to the selected store

    if ($user && $user->hasPermissionTo('create-tool-transaction')) {
      try {
        // Validate the 1st row of request
        $validator = Validator::make($request->all()[0], [
          'transaction_type'  => 'required|string|in:I,T,N,X,P',
          'transaction_date'  => 'required|date',
          'store_id'          => 'required|integer|min:1',
          'ref_doc_id'        => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
          return Message::sendError("Validation failed: ", $validator->errors());
        }

        $arrLen = count($request->all());
        $transactionType  = $request[0]['transaction_type'];
        $storeId          = $request[0]['store_id'];
        $refDocId         = $request[0]['ref_doc_id'];
        $transactionDate  = $request[0]['transaction_date'];
        $status = 'Pending';
        $ref_doc_number    = '';

        // Validate inventory for transaction type = 'Issue' OR type = 'Transfer'
        if ($transactionType == 'I' || $transactionType == 'T') {
          // Check Issue and Indent stores are different
          $indent = Indent::select('id', 'store_id', 'indent_number')
            ->where('id', $refDocId)
            ->get();
          if ($indent->isNotEmpty()) {
            $indentStoreId = $indent[0]->store_id;
            $ref_doc_number = $indent[0]->indent_number;
          } else {
            $indentStoreId = null;
          }

          if ($indentStoreId == $storeId) {
            return Message::sendError('You cannot issue to the same store from which indent is made !!!');
          }

          for ($i = 1; $i < $arrLen; $i++) {
            $store = Store::select('store_name')
              ->where('id', $storeId)
              ->get();
            $storeName = $store->isNotEmpty() ? $store[0]->store_name : null;

            $tool = Tool::select('tool_code')
              ->where('id', $request[$i]['tool_id'])
              ->get();
            $toolCode = $tool->isNotEmpty() ? $tool[0]->tool_code : null;

            $invAvl = Inventory::select('quantity')
              ->where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            if ($invAvl->isNotEmpty()) {
              foreach ($invAvl as $rec) {
                $avlQty = $rec->quantity;
              }
              // Check if quantity issued is greater than available quantity
              if ($request[$i]['quantity'] > $avlQty) {
                return Message::sendError('Quantity issued cannot be greater than quantity available for tool ');
              }
            } else {
              if ($request[$i]['quantity'] > 0) {
                return Message::sendError('No inventory available in store ' . $storeName . ' for tool ' . $toolCode);
              }
            }
          }
        }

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

        // Create the tool transaction
        DB::beginTransaction();

        // Create transaction header
        $toolTransaction = ToolTransaction::create([
          'transaction_date'   => $transactionDate,
          'transaction_code'   => $newTransactionCode,
          'ref_doc_id'         => $refDocId,  // Indent ID, Repair Shop ID
          'ref_doc_number'     => $ref_doc_number,
          'store_id'           => $storeId,
          'transaction_type'   => $transactionType,
          'status'             => $status,
          'user_id'            => $user->id
        ]);

        if (!$toolTransaction) {
          DB::rollBack();
          return Message::sendError('Failed to create Tool Transaction Header.');
        }

        // Create transaction detail
        for ($i = 1; $i < $arrLen; $i++) {
          if ($request[$i]['quantity'] > 0) {
            $toolTransactionItem = ToolTransactionItem::create([
              'tool_transaction_id' => $toolTransaction->id,
              'tool_id'             => $request[$i]['tool_id'],
              'quantity'            => $request[$i]['quantity'],
              'uom'                 => $request[$i]['uom']
            ]);

            if (!$toolTransactionItem) {
              DB::rollBack();
              return Message::sendError('Failed to create Tool Transaction Item.');
            }

            $tranType = $request[0]['transaction_type'];

            // Update inventory for each tool in the transaction
            $inventory = Inventory::where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            $inventory->each(function ($inv) use ($request, $i) {
              $inv->quantity -= $request[$i]['quantity'];
              $inv->save();
            });

            // Update indent item issued quantity and status 
            if ($tranType == 'I' || $tranType == 'T') {
              $indentItem = IndentItem::where('id', $request[$i]['indent_item_id'])
                ->get();

              if ($indentItem->isEmpty()) {
                DB::rollBack();
                return Message::sendError("Indent Item not found for indent_item_id: " . $request[$i]['indent_item_id']);
              } else {
                foreach ($indentItem as $item) {
                  if ($item->quantity < $item->qty_issued + $request[$i]['quantity']) {
                    DB::rollBack();
                    return Message::sendError('Quantity issued cannot be greater than quantity requested.');
                  } else {
                    if ($item->quantity == $item->qty_issued + $request[$i]['quantity']) {
                      $item->status = 'Closed';
                    }
                    $item->qty_issued += $request[$i]['quantity'];
                    $item->save();
                  }
                }
              }
            }
            
          }
        }

        DB::commit();

        // Create a new TransactionResource for the response
        $newTtoolTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.id', $toolTransaction->id)
          ->get();

        return Message::sendSuccess('Tool Transaction created successfully.', ToolTransactionResource::collection($newTtoolTransaction));
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Update an item in a tool transaction
   * Body: id, quantity, store_id, tool_id
   */
  public function updateToolTransactionItem(Request $request)
  {
    $user = Auth::user();

    if ($user->hasPermissionTo('edit-tool-transaction')) {
      try {
        DB::beginTransaction();

        $tranType = '';
        $ref_doc_id = '';
        $tool_transaction_id = '';
        $tool_id = '';
        $tool_code = '';
        $tool_name = "";
        $oldQuantity = 0;

        $newQuantity = $request->input('quantity');

        if ($newQuantity < 0) {
          DB::rollBack();
          return Message::sendError('Quantity cannot be zero or negative.');
        }

        $toolTransactionItem = ToolTransactionItem::where('id', $request->input('id'))->get();

        if ($toolTransactionItem->isEmpty()) {
          return Message::sendError('Tool Transaction Item not found.');
        } else {
          foreach ($toolTransactionItem as $tran) {
            $tool_transaction_id = $tran->tool_transaction_id;
            $tool_id = $tran->tool_id;
            $oldQuantity = $tran->quantity;
          }
        }

        // Get tool code and name
        $tool = Tool::select('tool_code', 'tool_name')
          ->where('id', $tool_id)
          ->get();
        if ($tool->isNotEmpty()) {
          foreach ($tool as $t) {
            $tool_code = $t->tool_code;
            $tool_name = $t->tool_name;
          }
        } else {
          DB::rollBack();
          return Message::sendError('Tool not found.');
        } 
        //
        // Get transaction type anf ref doc id
        $toolTransaction = ToolTransaction::where('id', $tool_transaction_id)->get();
        if ($toolTransaction->isEmpty()) {
          return Message::sendError('Tool Transaction not found.');
        } else {
          foreach ($toolTransaction as $tran) {
            $tranType = $tran->transaction_type;
            $ref_doc_id = $tran->ref_doc_id;
          }
        }

        // Process inventory and Indent for transaction type = 'Issue' or 'Transfer before updating
        if ($tranType == 'I' || $tranType == 'T') {
          // Issue/Transfer quantity cannot be zero
          if ($newQuantity == 0) {
            DB::rollBack();
            return Message::sendError('Quantity issued cannot be zero.');
          }

          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();
          if ($inventory->isNotEmpty()) {
            foreach ($inventory as $inv) {
              $avlQty = $inv->quantity;
              // 
              // Check if quantity issued is greater than available quantity
              if ($newQuantity > ($avlQty + $oldQuantity)) {
                DB::rollBack();
                return Message::sendError('Quantity issued cannot be greater than quantity available for item ' . $tool_code . "- " . $tool_name );
              } else {
                // Update Indent item issued quantity and status
                $indentItem = IndentItem::select('id', 'quantity', 'qty_issued')
                  ->where('tool_id', $tool_id)
                  ->where('indent_id', $ref_doc_id)
                  ->get();
                if ($indentItem->isEmpty()) {
                  DB::rollBack();
                  return Message::sendError("Indent Item not found for tool ID: " . $tool_id);
                } else {
                  foreach ($indentItem as $item) {
                    if ($item->quantity < ($item->qty_issued - $oldQuantity) + $newQuantity) {
                      DB::rollBack();
                      return Message::sendError('Quantity issued cannot be greater than quantity requested for item ' . $tool_code . "- " . $tool_name);
                    } else {
                      if ($item->quantity == ($item->qty_issued - $oldQuantity) + $newQuantity) {
                        $item->status = 'Closed';
                      }
                      $item->qty_issued += ($newQuantity - $oldQuantity);
                      if (!$item->save()) {
                        DB::rollBack();
                        return Message::sendError('Failed to update Indent Item.');
                      }
                    }
                  }
                }
                // Update inventory for each tool in the transaction
                $inv->quantity = $inv->quantity - ($newQuantity - $oldQuantity);
                // return response()->json(["Qty Avl Old" => $avlQty, "Qty Avl New" => $inv->quantity]);
                if (!$inv->save()) {
                  DB::rollBack();
                  return Message::sendError('Failed to update Inventory.');
                }
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No inventory available in store ' . $request->input('store_id') . ' for tool ' . $tool_id);
          }
        }

        // Process inventory for transaction type = 'Return'
        if ($tranType == 'N') {
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();
          if ($inventory->isNotEmpty()) {
            foreach ($inventory as $inv) {
              $inv->quantity -= ($newQuantity - $oldQuantity);
              if (!$inv->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Inventory.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No inventory available in store ' . $request->input('store_id') . ' for tool ' . $tool_id);
          }
        }

        // Process inventory for transaction type = 'Receipt' OR 'Return Receipt'
        if ($tranType == 'R' || $tranType == 'U') {
          // Check against issued quantity
          $issuedItem = ToolTransactionItem::where('tool_transaction_id', $ref_doc_id)
            ->where('tool_id', $tool_id)
            ->get();
          if ($issuedItem->isNotEmpty()) {
            foreach ($issuedItem as $item) {
              if ($item->quantity < $newQuantity) {
                DB::rollBack();
                return Message::sendError('Receipt quantity cannot be greater than issued/returned quantity.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No issued/returned item found for tool ' . $tool_id);
          }
          // Update inventory for each tool in the transaction
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();
          if ($inventory->isNotEmpty()) {
            foreach ($inventory as $inv) {
              $inv->quantity += ($newQuantity - $oldQuantity);
              if (!$inv->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Inventory.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No inventory available in store ' . $request->input('store_id') . ' for tool ' . $tool_id);
          }

          // Process Lost quantity
          $lostItem = LostItem::where('tool_id', $tool_id)
            ->where('tool_transaction_id', $request->input('id'))
            ->get();
          if ($lostItem->isNotEmpty()) {
            foreach ($lostItem as $item) {
              $item->quantity += ($newQuantity - $oldQuantity);
              if (!$item->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Lost Item.');
              }
            }
          }
        }

        // Process inventory for transaction type = 'Purchase'
        if ($tranType == "P") {
          // Update inventory for each tool in the transaction
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();
          if ($inventory->isNotEmpty()) {
            foreach ($inventory as $inv) {
              $inv->quantity += ($newQuantity - $oldQuantity);
              if (!$inv->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Inventory.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No inventory available in store ' . $request->input('store_id') . ' for tool ' . $tool_id);
          }
        }

        // Process inventory for transaction type = 'Repair'
        if ($tranType == "X") {
          // Update inventory for each tool in the transaction
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();
          if ($inventory->isNotEmpty()) {
            foreach ($inventory as $inv) {
              $inv->quantity += ($newQuantity - $oldQuantity);
              if (!$inv->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Inventory.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('No inventory available in store ' . $request->input('store_id') . ' for tool ' . $tool_id);
          }
        }

        // Update the tool transaction item
        foreach ($toolTransactionItem as $tran) {
          $tran->quantity = $newQuantity;
          if (!$tran->save()) {
            DB::rollBack();
            return Message::sendError('Failed to update Tool Transaction Item.');
          } else {
            DB::commit();
            $toolTransactionItem = ToolTransactionItem::where('id', $request->input('id'))->get();
            return Message::sendSuccess('Tool Transaction Item updated successfully.', $toolTransactionItem);
          }
        }
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      DB::rollBack();
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Create a new tool transaction - Receipt
   */
  public function storeToolTransactionReceipt(Request $request)
  {
    $user = Auth::user();

    // Check if user is attached to the selected store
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
    // return Message::sendSuccess("User Role: : ", ["userRole" => $this->userRole]);

    if ($this->userRole != "Administrator") {
      if ($request[0]['store_id'] != $user->store_id) {
        return Message::sendError("You are not authorized to make transactions from this store");
      }
    }
    // ---- end check  if user is attached to the selected store

    if ($user && $user->hasPermissionTo('create-tool-transaction')) {
      try {
        // Validate the request
        if ($request[0]['transaction_type'] == 'P') {
          $validator = Validator::make($request->all()[0], [
            'transaction_type' => 'required|string|in:R,U,P', // Receipt, Return Receipt, Purchase
            'transaction_date' => 'required|date',
            'store_id'         => 'required|integer|min:1',
            'ref_doc_number'   => 'required|string',
          ]);
        } else {
          $validator = Validator::make($request->all()[0], [
            'transaction_type' => 'required|string|in:R,U,Y', // Receipt, Return Receipt, Return from repair shop
            'transaction_date' => 'required|date',
            'store_id'         => 'required|integer|min:1',
            'ref_doc_id'       => 'required|integer|min:1',
            'ref_doc_number'   => 'required|string',
          ]);
        }

        if ($validator->fails()) {
          return Message::sendError("Validation failed", $validator->errors());
        }

        $arrLen           = count($request->all());
        $transactionType  = $request[0]['transaction_type'];
        $storeId          = $request[0]['store_id'];
        $refDocId         = $request[0]['ref_doc_id'];  // 0 - for Purchase
        $refDocNum        = $request[0]['ref_doc_number'];  // Purchase Order Number entered manually for transaction_type == "P"
        $transactionDate  = $request[0]['transaction_date'];
        $indentId         = $request[0]['indent_id']; // 0 - for Purchase, Return Receipt, Return from repair shop
        $status           = 'Closed';
        $newToolTranId    = null;
        $repair_shop_id   = 0;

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

        // Create the tool transaction
        DB::beginTransaction();

        // Create transaction header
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

        //
        // Create transaction detail
        //
        for ($i = 1; $i < $arrLen; $i++) {
          // Validate Quantity for Heavy Tool
          $toolType = Tool::select('tool_type')->where('id', $request[$i]['tool_id'])->first();
          if ($toolType->tool_type == 'Heavy Tool' && $request[$i]['quantity_rcvd'] > 1) {
            DB::rollBack();
            return Message::sendError('Quantity cannot be more than ONE for Tools of type Heavy Tool.');
          }

          if ($request[$i]['quantity_rcvd'] > 0) {
            // Create tool transaction item
            $toolTransactionItem = ToolTransactionItem::create([
              'tool_transaction_id' => $toolTransaction->id,
              'tool_id'             => $request[$i]['tool_id'],
              'quantity'            => $request[$i]['quantity_rcvd'],
              'uom'                 => $request[$i]['uom']
            ]);

            if (!$toolTransactionItem) {
              DB::rollBack();
              return Message::sendError('Failed to create Tool Transaction Item.');
            }

            // Update inventory for each tool in the transaction
            $inventory = Inventory::where('tool_id', $request[$i]['tool_id'])
              ->where('store_id', $storeId)
              ->get();
            if ($inventory->isNotEmpty()) {
              foreach ($inventory as $inv) {
                $inv->quantity += $request[$i]['quantity_rcvd'];
                if (!$inv->save()) {
                  DB::rollBack();
                  return Message::sendError('Failed to update Inventory.');
                }
              }
            } else {
              // Create new inventory record if it doesn't exist
              $newInventory = Inventory::create([
                'tool_id'   => $request[$i]['tool_id'],
                'store_id'  => $storeId,
                'quantity'  => $request[$i]['quantity_rcvd'],
                'user_id'   => $user->id
              ]);
              if (!$newInventory) {
                DB::rollBack();
                return Message::sendError('Failed to create Inventory.');
              }
            }

            //
            // Update the tool master for purchase
            //
            if ($transactionType == 'P') {
              $cost_of_item = $request[$i]['purchase_cost'];
              $tool = Tool::where('id', $request[$i]['tool_id'])->get();
              if ($tool->isNotEmpty()) {
                foreach ($tool as $t) {
                  $total_cost_new = ($t->quantity * $t->cpu) + $cost_of_item;
                  $cpu = $total_cost_new / ($t->quantity + $request[$i]['quantity_rcvd']);
                  $t->cpu = $cpu;
                  $t->quantity += $request[$i]['quantity_rcvd'];
                  $t->dop = $transactionDate;
                  $t->status = 'Ok';
                  if (!$t->save()) {
                    DB::rollBack();
                    return Message::sendError('Failed to update Tool Master.');
                  }
                }
              } else {
                DB::rollBack();
                return Message::sendError('Tool not found.');
              }
            }

            //
            //  RETURN FROM REPAIR SHOP
            // 
            if ($transactionType == 'Y') {
              // 1. Update transaction master and detail for
              $toolTransactionRepair = ToolTransaction::where('id', $refDocId)->get();
              if ($toolTransactionRepair->isNotEmpty()) {
                foreach ($toolTransactionRepair as $tran) {
                  // Update status in transaction master
                  $tran->status = 'Closed';
                  if (!$tran->save()) {
                    DB::rollBack();
                    return Message::sendError('Failed to update Tool Transaction Status for Repair Shop.');
                  }

                  // Update status in tool master
                  $tool = Tool::where('id', $request[$i]['tool_id'])->get();
                  if ($tool->isNotEmpty()) {
                    foreach ($tool as $t) {
                      $t->status = 'Ok';
                      if (!$t->save()) {
                        DB::rollBack();
                        return Message::sendError('Failed to update status in Tool Master.');
                      }
                    }
                  } else {
                    DB::rollBack();
                    return Message::sendError('Tool not found.');
                  }
                  // Find repair shop id (which is ref_doc_id) from transaction master for transaction type X
                  $repairTransaction = ToolTransaction::where('ref_doc_id', $tran->ref_doc_id)->get();
                  if ($repairTransaction->isNotEmpty()) {
                    foreach ($repairTransaction as $repair) {
                      $repair_shop_id = $repair->ref_doc_id;
                    }
                  } else {
                    DB::rollBack();
                    return Message::sendError('Repair Shop not found.');
                  }
                  // Update quantity in inventory of Repair Shop
                  $inventoryRepair = Inventory::where('tool_id', $request[$i]['tool_id'])
                    ->where('store_id', $repair_shop_id)
                    ->get();

                  if ($inventoryRepair->isNotEmpty()) {
                    foreach ($inventoryRepair as $inv) {
                      $inv->quantity -= $request[$i]['quantity_rcvd'];
                      if (!$inv->save()) {
                        DB::rollBack();
                        return Message::sendError('Failed to update Inventory in Repair Shop.');
                      }
                    }
                  } else {
                    DB::rollBack();
                    return Message::sendError('No inventory available in Repair Shop ' . $repair_shop_id . ' for tool ' . $request[$i]['tool_id']);
                  }
                }
              } else {
                DB::rollBack();
                return Message::sendError('Tool Transaction for Repair Shop not found.');
              }

              // 2. Update Repair Date in Tool master
              $tool = Tool::where('id', $request[$i]['tool_id'])->get();
              if ($tool->isNotEmpty()) {
                foreach ($tool as $t) {
                  $t->dor = $transactionDate;
                  if (!$t->save()) {
                    DB::rollBack();
                    return Message::sendError('Failed to update Repair Date in Tool Master.');
                  }
                }
              } else {
                DB::rollBack();
                return Message::sendError('Tool not found.');
              }
            }
            // --------- End of RETURN FROM REPAIR SHOP ---------

            //
            // Check for lost item quantity
            //
            if ($transactionType != "P" && $transactionType != "Y") {
              $lostItemQty = $request[$i]['quantity'] - $request[$i]['quantity_rcvd'];
              if ($lostItemQty > 0) {
                // Record lost item
                $lostItem = LostItem::create([
                  'tool_transaction_id'      => $newToolTranId,           // receipt tran id
                  'tool_transaction_ref_id'  => $refDocId,                // issue tran id
                  'tool_id'                  => $request[$i]['tool_id'],
                  'quantity'                 => $lostItemQty,
                  'uom'                      => $request[$i]['uom'],
                  'user_id'                  => $user->id
                ]);
                if (!$lostItem) {
                  DB::rollBack();
                  return Message::sendError('Failed to record lost item.');
                }
              }
            }
            // --------- End of lost item quantity check ---------

          } else {
            // If quantity received is zero, record lost item except for Purchase(P) and Return(Y) from Repair Shop
            if ($transactionType != "P" && $transactionType != "Y") {
              $lostItem = LostItem::create([
                'tool_transaction_id'      => $newToolTranId,           // receipt tran id
                'tool_transaction_ref_id'  => $refDocId,                // issue tran id
                'tool_id'                  => $request[$i]['tool_id'],
                'quantity'                 => $request[$i]['quantity'],
                'uom'                      => $request[$i]['uom'],
                'user_id'                  => $user->id
              ]);
              if (!$lostItem) {
                DB::rollBack();
                return Message::sendError('Failed to record lost item.');
              }
            }
          }
        }
        // --------- End of creating transaction detail ---------

        //
        // Update Indent status if transaction type is Receipt
        //
        if ($transactionType == "R") {
          $indentItems = IndentItem::where('indent_id', $indentId)->where('status', "Pending")->get();
          if ($indentItems->isEmpty()) {
            $indents = Indent::where('id', $indentId)->get();
            if ($indents->isNotEmpty()) {
              foreach ($indents as $indent) {
                $indent->status = 'Closed';
                if (!$indent->save()) {
                  DB::rollBack();
                  return Message::sendError('Failed to update Indent status.');
                }
              }
            } else {
              DB::rollBack();
              return Message::sendError('Indent not found.');
            }
          }
        }

        //
        // Update ref doc status
        //
        if ($transactionType != "P") {
          $toolTransactionRef = ToolTransaction::where('id', $refDocId)->get();
          if ($toolTransactionRef->isNotEmpty()) {
            foreach ($toolTransactionRef as $tran) {
              $tran->status = 'Closed';
              if (!$tran->save()) {
                DB::rollBack();
                return Message::sendError('Failed to update Reference Tool Transaction Document status.');
              }
            }
          } else {
            DB::rollBack();
            return Message::sendError('Reference Tool Transaction Document not found.');
          }
        }

        DB::commit();

        // Create a new TransactionResource for the response  
        $newToolTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.id', $toolTransaction->id)
          ->get();
        return Message::sendSuccess('Tool Transaction created successfully.', ToolTransactionResource::collection($newToolTransaction));
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      DB::rollBack();
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Delete a tool transaction item
   * Body: tool-transaction-detail-id, store_id
   */
  public function deleteToolTransactionItem(Request $request)
  {
    $user = Auth::user();

    if ($user->hasPermissionTo('delete-tool-transaction')) {
      try {
        DB::beginTransaction();

        $tranType = '';
        $ref_doc_id = '';
        $tool_transaction_id = '';
        $tool_id = '';
        $oldQuantity = 0;

        $toolTransactionItem = ToolTransactionItem::where('id', $request->input('id'))->get();
        foreach ($toolTransactionItem as $tran) {
          $tool_transaction_id = $tran->tool_transaction_id;
          $tool_id = $tran->tool_id;
          $oldQuantity = $tran->quantity;
        }

        $toolTransaction = ToolTransaction::where('id', $tool_transaction_id)->get();
        foreach ($toolTransaction as $tran) {
          $tranType = $tran->transaction_type;
          $ref_doc_id = $tran->ref_doc_id;
        }

        if ($tranType == 'I' || $tranType == 'T') {
          // Process inventory 
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();

          foreach ($inventory as $inv) {
            $inv->quantity += $oldQuantity;
            if (!$inv->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Inventory.');
            }
          }

          // Update Indent item issued quantity and status
          $indentItem = IndentItem::select('id', 'quantity', 'qty_issued', 'status')
            ->where('tool_id', $tool_id)
            ->where('indent_id', $ref_doc_id)
            ->get();

          foreach ($indentItem as $item) {
            $item->qty_issued -= $oldQuantity;
            $item->status = 'Pending';

            if (!$item->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Indent Item.');
            }
          }
        }

        if ($tranType == 'R' || $tranType == 'U') {
          // Process inventory 
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();

          foreach ($inventory as $inv) {
            $inv->quantity -= $oldQuantity;
            if (!$inv->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Inventory.');
            }
          }

          // Update lost item quantity
          $lostItem = LostItem::where('tool_id', $tool_id)
            ->where('tool_transaction_id', $request->input('id'))
            ->get();

          if ($lostItem->isNotEmpty()) {
            if (!$lostItem->delete()) {
              DB::rollBack();
              return Message::sendError('Failed to delete Lost Item.');
            }
          }

          // Change status of reference document to 'On-Transit'
          $toolTransactionRef = ToolTransaction::where('id', $ref_doc_id)->get();
          foreach ($toolTransactionRef as $tran) {
            $tran->status = 'On-Transit';
            if (!$tran->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Reference Tool Transaction Document status.');
            }
          }
        }

        if ($tranType == 'X') {
          // Increase issue store inventory 
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $request->input('store_id'))
            ->get();

          foreach ($inventory as $inv) {
            $inv->quantity += $oldQuantity;
            if (!$inv->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Inventory.');
            }
          }

          // Decrease repair shop inventory
          $inventory = Inventory::where('tool_id', $tool_id)
            ->where('store_id', $ref_doc_id)
            ->get();

          foreach ($inventory as $inv) {
            $inv->quantity -= $oldQuantity;
            if (!$inv->save()) {
              DB::rollBack();
              return Message::sendError('Failed to update Inventory.');
            }
          }
        }

        // Delete the tool transaction item
        $toolTransactionItem = ToolTransactionItem::find($request->input('id'));
        if (!$toolTransactionItem->delete()) {
          DB::rollBack();
          return Message::sendError('Failed to delete Tool Transaction Item.');
        } else {
          $tooltransactionItems = ToolTransactionItem::where('tool_transaction_id', $tool_transaction_id)->get();
          if ($tooltransactionItems->isEmpty()) {
            $toolTransaction = ToolTransaction::find($tool_transaction_id);
            if ($toolTransaction->delete()) {
              DB::commit();
              return Message::sendSuccess('Tool Transaction and Tool Transaction Item deleted successfully.');
            } else {
              DB::rollBack();
              return Message::sendError('Failed to delete Tool Transaction.');
            }
          } else {
            DB::commit();
            return Message::sendSuccess('Tool Transaction Item deleted successfully.');
          }
        }
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      DB::rollBack();
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Show a specific tool transaction item
   */
  public function showToolTransactionItem(int $id)
  {
    $user = Auth::user();

    if ($user) {
      $toolTransactionItem = ToolTransactionItem::where('id', $id)->get();
      if ($toolTransactionItem->isEmpty()) {
        return Message::sendError('No Tool Transaction Item found.');
      } else {
        return Message::sendSuccess("Record Found:", new ToolTransactionItemCollection($toolTransactionItem));
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Get Pending Indent Items for Indent selected in Issue Transaction
   */
  public function getPendingRefDocItems(int $ref_doc_id)
  {
    $user = Auth::user();

    if ($user) {
      $pendingIndentItems = IndentItem::select(
        'indent_items.tool_id',
        'tools.tool_code',
        'tools.tool_name',
        'indent_items.quantity',
        'indent_items.uom'
      )
        ->join('tools', 'indent_items.tool_id', '=', 'tools.id')
        ->where('indent_items.indent_id', $ref_doc_id)
        ->where('indent_items.status', 'Pending')
        ->get();
      if ($pendingIndentItems->isEmpty()) {
        return Message::recordNotFound('No Pending Indent Items found.');
      } else {
        return Message::sendSuccess("Records:" . count($pendingIndentItems), RefDocItemResource::collection($pendingIndentItems));
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  public function destroy($id)
  {
    // Logic to delete a tool transaction
  }

  /** 
   * Fetch tool transactions by store ID
   * @param storeId
   * */
  public function getToolTransactionByStore(int $storeId)
  {
    $modelTransaction = ToolTransaction::where('store_id', $storeId)
      ->where('deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->get();
    if ($modelTransaction->isEmpty()) {
      return Message::sendError('No Tool Transactions found for this store.');
    } else {
      return Message::sendSuccess("Records:" . count($modelTransaction), ToolTransactionResource::collection($modelTransaction));
    }
  }

  /**
   * Fetch tool transactions by type
   * Param: transaction_type
   */
  public function getToolTransactionByType(string $type)
  {
    $user = Auth::user();

    $toolTransactions = ToolTransaction::select(
      'tool_transactions.id',
      'tool_transactions.transaction_date',
      'tool_transactions.transaction_code',
      'tool_transactions.ref_doc_id',
      'tool_transactions.ref_doc_number',
      'tool_transactions.store_id',
      'stores.store_name',
      'tool_transactions.transaction_type',
      'tool_transactions.status',
      'tool_transactions.user_id',
      'users.name as user_name'
    )
      ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
      ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
      ->where('transaction_type', $type)
      ->where('tool_transactions.deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->orderBy('transaction_code', 'desc')
      ->get();

    if ($toolTransactions->isEmpty()) {
      return Message::sendError('No Tool Transactions found for this type.');
    } else {
      return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
    }
  }

  /**
   * Fetch tool transactions by store, transaction type and status
   * body: store_id, transaction_type, status
   */
  public function getToolTransactionByTypeStoreStatusDate(Request $request)
  {
    $user = Auth::user();

    if (!$user) { 
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }

    $dept_id = $user->dept_id;

    $type     = $request->input('transaction_type');
    $status   = $request->input('status');
    $storeId  = $request->input('store_id');
    $dtFrom   = $request->input('date_from');
    $dtTo     = $request->input('date_to');

    // $dtFrom = $dtFrom ? Carbon::parse($dtFrom)->startOfDay() : null;
    // $dtTo = $dtTo ? Carbon::parse($dtTo)->endOfDay() : null;

    $data = [
      'transaction_type' => $type,
      'status'           => $status,
      'store_id'         => $storeId,
      'date_from'        => $dtFrom,
      'date_to'          => $dtTo
    ];
    // return Message::sendSuccess("Request Parameters:", $data);

    if ($dtFrom && !$dtTo) {
      return Message::sendError('Missing  parameters: Date To');
    }

    if (!$dtFrom && $dtTo) {
      return Message::sendError('Missing  parameters: Date From');
    }

    if ($dtFrom && $dtTo && $dtFrom > $dtTo) {
      return Message::sendError('Invalid date range: Date From cannot be greater than Date To');
    }

    // ALL TRANSACTIONS
    if (!$type && !$status && !$storeId && !$dtFrom && !$dtTo) {
      if ($dept_id != 4) {
        try {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.deleted_at', null)
            ->where('stores.dept_id', $dept_id)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();

          if ($toolTransactions->isEmpty()) {
            return Message::sendError('No Tool Transactions found.');
          } else {
            return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      } else {
        try {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();

          if ($toolTransactions->isEmpty()) {
            return Message::sendError('No Tool Transactions found.');
          } else {
            return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }
      
    }

    // TRANSACTIONS FOR TYPE
    if ($type && !$storeId && !$status && !$dtFrom && !$dtTo) {
      try {
        if ($dept_id == 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($dept_id != 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('stores.dept_id', $dept_id)
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR STORE
    if (!$type && $storeId && !$status && !$dtFrom && !$dtTo) {
      try {
        if ($dept_id == 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($dept_id != 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('stores.dept_id', $dept_id)
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }
         

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR STATUS
    if (!$type && !$storeId && $status && !$dtFrom && !$dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.status', $request->input('status'))
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR DATE RANGE
    if (!$type && !$storeId && !$status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('tool_transactions.deleted_at', null)
          ->where('stores.dept_id', $dept_id)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, STORE
    if ($type && $storeId && !$status && !$dtFrom && !$dtTo) {
      try {
        if ($dept_id ==4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($dept_id != 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('stores.dept_id', $dept_id)
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, STATUS
    if ($type && !$storeId && $status && !$dtFrom && !$dtTo) {
      // return response()->json(["Alert" => "TRANSACTIONS FOR TYPE, STATUS"]);
      // return Message::sendAlert("TRANSACTIONS FOR TYPE, STATUS");
      try {
        if ($dept_id == 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.status', $request->input('status'))
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($dept_id != 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.status', $request->input('status'))
            ->where('stores.dept_id', $dept_id)
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR STORE, STATUS
    if (!$type && $storeId && $status && !$dtFrom && !$dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.store_id', $request->input('store_id'))
          ->where('tool_transactions.status', $request->input('status'))
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, STORE, STATUS
    if ($type && $storeId && $status && !$dtFrom && !$dtTo) {
      // return Message::sendAlert("TRANSACTIONS FOR TYPE, STORE, STATUS");
      try {

        if ($dept_id == 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.status', $request->input('status'))
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($dept_id != 4) {
          $toolTransactions = ToolTransaction::select(
            'tool_transactions.id',
            'tool_transactions.transaction_date',
            'tool_transactions.transaction_code',
            'tool_transactions.ref_doc_id',
            'tool_transactions.ref_doc_number',
            'tool_transactions.store_id',
            'stores.store_name',
            'tool_transactions.transaction_type',
            'tool_transactions.status',
            'tool_transactions.user_id',
            'users.name as user_name'
          )
            ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
            ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
            ->where('tool_transactions.store_id', $request->input('store_id'))
            ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
            ->where('tool_transactions.status', $request->input('status'))
            ->where('stores.dept_id', $dept_id)
            ->where('tool_transactions.deleted_at', null)
            ->orderBy('tool_transactions.transaction_date', 'desc')
            ->orderBy('tool_transactions.transaction_code', 'desc')
            ->get();
        }

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, STORE, STATUS, DATE RANGE
    if ($type && $storeId && $status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.store_id', $request->input('store_id'))
          ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
          ->where('tool_transactions.status', $request->input('status'))
          ->where('stores.dept_id', $dept_id)
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, DATE RANGE
    if ($type && !$storeId && !$status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR STORE, DATE RANGE
    if (!$type && $storeId && !$status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.store_id', $request->input('store_id'))
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR STATUS, DATE RANGE
    if (!$type && !$storeId && $status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.status', $request->input('status'))
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

    // TRANSACTIONS FOR TYPE, STORE, DATE RANGE
    if ($type && $storeId && !$status && $dtFrom && $dtTo) {
      try {
        $toolTransactions = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
          'tool_transactions.user_id',
          'users.name as user_name'
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
          ->where('tool_transactions.store_id', $request->input('store_id'))
          ->where('tool_transactions.transaction_type', $request->input('transaction_type'))
          ->whereBetween('tool_transactions.transaction_date', [$dtFrom, $dtTo])
          ->where('stores.dept_id', $dept_id)
          ->where('tool_transactions.deleted_at', null)
          ->orderBy('tool_transactions.transaction_date', 'desc')
          ->orderBy('tool_transactions.transaction_code', 'desc')
          ->get();

        if ($toolTransactions->isEmpty()) {
          return Message::sendError('No Tool Transactions found.');
        } else {
          return Message::sendSuccess("Records:" . count($toolTransactions), ToolTransactionResource::collection($toolTransactions));
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    }

  }

  /**
   * Fetch tool transactions by reference document ID
   * parameter: ref_doc_id
   */
  public function getToolTransactionByRefDoc(string $refDocId)
  {
    $tranHdr = ToolTransaction::select(
      'tool_transactions.id',
      'tool_transactions.transaction_date',
      'tool_transactions.transaction_code',
      'tool_transactions.ref_doc_id',
      'tool_transactions.store_id',
      'stores.store_name',
      'tool_transactions.transaction_type',
      'tool_transactions.status',
      'tool_transactions.user_id',
      'users.name as user_name'
    )
      ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
      ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
      ->where('ref_doc_id', $refDocId)
      ->where('tool_transactions.deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->orderBy('transaction_code', 'desc')
      ->get();

    return Message::sendSuccess("Transaction Headers: ", $tranHdr);
  }

  /**
   * Fetch tool transactions by reference document ID
   * parameter: ref_doc_id
   */
  public function getPendingToolTransactionByRefDoc(string $refDocId)
  {
    $tranHdr = ToolTransaction::select(
      'tool_transactions.id',
      'tool_transactions.transaction_date',
      'tool_transactions.transaction_code',
      'tool_transactions.ref_doc_id',
      'tool_transactions.store_id',
      'stores.store_name',
      'tool_transactions.transaction_type',
      'tool_transactions.status',
      'tool_transactions.user_id',
      'users.name as user_name'
    )
      ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
      ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
      ->where('ref_doc_id', $refDocId)
      ->where('tool_transactions.status', 'Pending')
      ->where('tool_transactions.deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->orderBy('transaction_code', 'desc')
      ->get();

    return Message::sendSuccess("Transaction Headers: ", $tranHdr);
  }

  /**
   * Fetch tool transactions by reference document ID
   * parameter: ref_doc_id
   */
  public function getToolTransactionOnTransitByRefDoc(string $refDocId)
  {
    $tranHdr = ToolTransaction::select(
      'tool_transactions.id',
      'tool_transactions.transaction_date',
      'tool_transactions.transaction_code',
      'tool_transactions.ref_doc_id',
      'tool_transactions.store_id',
      'stores.store_name',
      'tool_transactions.transaction_type',
      'tool_transactions.status',
      'tool_transactions.user_id',
      'users.name as user_name'
    )
      ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
      ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
      ->where('ref_doc_id', $refDocId)
      ->where('tool_transactions.status', 'On-Transit')
      ->where('tool_transactions.deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->orderBy('transaction_code', 'desc')
      ->get();

    if ($tranHdr->isEmpty()) {
      return Message::sendError('No Tool Transactions found for this type.');
    } else {
      return Message::sendSuccess("Records:" . count($tranHdr), ToolTransactionResource::collection($tranHdr));
    }
  }

  /**
   * Fetch on-transit return tool transactions by store 
   * parameter: ref_doc_id
   */
  public function  getOnTransitReturnByRefDoc(string $refDocId)
  {
    $tranHdr = ToolTransaction::select(
      'tool_transactions.id',
      'tool_transactions.transaction_date',
      'tool_transactions.transaction_code',
      'tool_transactions.ref_doc_id',
      'tool_transactions.store_id',
      'stores.store_name',
      'tool_transactions.transaction_type',
      'tool_transactions.status',
      'tool_transactions.user_id',
      'users.name as user_name'
    )
      ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
      ->leftJoin('users', 'tool_transactions.user_id', '=', 'users.id')
      ->where('ref_doc_id', $refDocId)
      ->where('transaction_type', 'N')
      ->where('tool_transactions.status', 'On-Transit')
      ->where('tool_transactions.deleted_at', null)
      ->orderBy('transaction_date', 'desc')
      ->orderBy('transaction_code', 'desc')
      ->get();

    if ($tranHdr->isEmpty()) {
      return Message::sendError('No Tool Transactions found for this type.');
    } else {
      return Message::sendSuccess("Records:" . count($tranHdr), ToolTransactionResource::collection($tranHdr));
    }
  }

  /**
   * Set tool transaction status to On-Transit
   * Parameter: transaction ID
   */
  public function setToolTransactionOnTransit(Int $id)
  {
    $user = Auth::user();

    if ($user->hasPermissionTo('approve-tool-transaction')) {
      try {
        DB::beginTransaction();

        $toolTransaction = ToolTransaction::where('id', $id)->get();
        if (!$toolTransaction) {
          return Message::recordNotFound('Tool Transaction not found.');
        }

        foreach ($toolTransaction as $tran) {
          // Check store attached to the user
          // store_id == 0 is for Administrator, Manage, Coordinator
          if ($user->store_id != 0) {
            if ($tran->store_id != $user->store_id) {
              return Message::sendError('You are not authorized to change the status of this Tool Transaction.');
            }
          }

          // Check if the transaction is already closed
          if ($tran->status == 'Closed') {
            DB::rollBack();
            return Message::sendError('Tool Transaction is already closed.');
          }
          $tran->status = 'On-Transit';
          if (!$tran->save()) {
            DB::rollBack();
            return Message::sendError('Failed to update Tool Transaction status.');
          } else {
            DB::commit();
            return Message::sendSuccess('Tool Transaction status updated successfully.', $tran);
          }
        }
      } catch (\Exception $e) {
        DB::rollBack();
        return Message::sendExceptions($e);
      }
    } else {
      DB::rollBack();
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  public function getToolTransactionByUser(Request $request, $userId)
  {
    // Logic to fetch tool transactions by user ID
  }
  public function getToolTransactionByDate(Request $request, $date)
  {
    // Logic to fetch tool transactions by date
  }
  public function getToolTransactionByStatus(Request $request, $status)
  {
    // Logic to fetch tool transactions by status
  }
  public function getToolTransactionByTransactionCode(Request $request, $transactionCode)
  {
    // Logic to fetch tool transactions by transaction code
  }

  // Fetch Ref_Doc ID by Transaction type
  public function getRefDocIdByTransactionType(Request $request)
  {
    switch ($request->transactionType) {
      case 'I': // issue
        return $this->getApprovedIndentNumbers();
      case 'R': // receipt
        return 'R';
      case 'N': // return
        return 'N';
      case 'T': // transfer
        return $this->getApprovedIndentNumbers();
      case 'X': // repair
        return $this->getApprovedIndentNumbers();
      case 'P': // purchase
        return 'P';
      case 'O':
        return response()->json(['id' => null, 'indent_number' => null]);
      default:
        return null;
    }
  }

  // Fetch Approved Indents
  public function getApprovedIndentNumbers()
  {
    $approvedIndents = Indent::select('id', 'indent_number')
      ->where('status', 'Approved')
      ->orderBy('indent_number', 'asc')
      ->get();

    return response()->json($approvedIndents);
  }

  // Fetch Tool Transaction of Type 'Issue' having status 'On-Transit
  // storeId is the receiving store. Find approved indents for that store. Next find Issue against this indent
  public function getOnTransitToolTransactionOfTypeIssue(int $storeId)
  {
    $indents = Indent::select('id', 'indent_number')
      ->where('status', 'Approved')
      ->where('store_id', $storeId)
      ->orderBy('indent_number', 'asc')
      ->get();
    if ($indents->isEmpty()) {
      return Message::sendError('No Approved Indents found for this store.');
    }

    $toolTransactions = ToolTransaction::where('transaction_type', 'Issue')
      ->where('status', 'Closed')
      ->get();

    return response()->json($toolTransactions);
  }

  /**
   * Get inventory of tools in a store for items in selected Indent
   * 
   * @body indent_id, store_id
   */
  public function getIndentItemInventoryDetail(Request $request) {
    $indentId = $request->input('indent_id');
    $storeId = $request->input('store_id');

    try {
        $recordSet = DB::select("call INDENT_ITEM_INVENTORY(?, ?)", [$storeId, $indentId]);

        if (count($recordSet) == 0) {
          return Message::sendError("No items found in this store having ID: $storeId for this indent having ID: $indentId ");
        } else {
          return Message::sendSuccess("Items found in this indent", new IndentInventoryCollection($recordSet));
        }
        return response()->json($model);
    } catch (\Exception $e) {
        return Message::sendExceptions($e);
    }
  }

  /**
   * Get inventory of tools in a store for items pending for delivery in selected Indent
   * 
   * @body indent_id, store_id
   */
  public function getIndentPendingItemInventoryDetail(Request $request)
  {
    $indentId = $request->input('indent_id');
    $storeId = $request->input('store_id');

    try {
      $recordSet = DB::select("call INDENT_ITEM_INVENTORY_STATUS(?, ?, ?)", [$storeId, $indentId, "Pending"]);

      if (count($recordSet) == 0) {
        return Message::sendError("No items found in this store having ID: $storeId for this indent having ID: $indentId ");
      } else {
        return Message::sendSuccess("Items found in this indent", new IndentInventoryCollection($recordSet));
      }
      return response()->json($model);
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }
    

  /**
   * Print Returnable Challan
   * This function is used to generate a returnable challan for a tool transaction of type Issue/Return/Transfer/Repair
   * 
   * @param int $id The ID of the tool transaction for which the returnable challan is to be printed
   */
  public function printReturnableChallan(int $id) {
    $user = Auth::user();

    if ($user->hasPermissionTo('view-tool-transaction')) {
      try {
        // Fetch tool transaction header
        $toolTransaction = ToolTransaction::select(
          'tool_transactions.id',
          'tool_transactions.transaction_date',
          'tool_transactions.transaction_code',
          'tool_transactions.ref_doc_id',
          'tool_transactions.ref_doc_number',
          'tool_transactions.store_id',
          'stores.store_name',
          'tool_transactions.transaction_type',
          'tool_transactions.status',
        )
          ->leftJoin('stores', 'tool_transactions.store_id', '=', 'stores.id')
          ->where('tool_transactions.id', $id)
          ->get();

        if ($toolTransaction->isEmpty()) {
          return Message::recordNotFound('Tool Transaction not found.');
        }

        // Fetch transaction items
        $transactionItems = ToolTransactionItem::select(
          'tools.tool_code', 
          'tools.tool_name', 
          'tools.tool_description',
          'tool_transaction_items.quantity',
          'tool_transaction_items.uom'
          )
          ->leftJoin('tools', 'tool_transaction_items.tool_id', '=', 'tools.id')
          ->where('tool_transaction_id', $id)->get();
        if ($transactionItems->isEmpty()) {
          return Message::recordNotFound('No Tool Transaction Items found for this transaction.');
        }

        // Fetch consignee details
        $storeId = 0;
        foreach ($toolTransaction as $tran) {
          $tranType = $tran->transaction_type;
          $refDocId = $tran->ref_doc_id;

          switch ($tranType) {
            case 'I':
              $storeId = Indent::select('store_id')
                ->where('id', $refDocId)
                ->first()
                ->store_id;
              break;

            case 'T':
              $storeId = Indent::select('store_id')
                ->where('id', $refDocId)
                ->first()
                ->store_id;
              break;

            case 'N':
              $storeId = $refDocId;
              break;
          }
        }
        
        $consignee = Store::select(
          'store_consignee_name as consignee', 
          'store_consignee_address as delivery_address'
          )
          ->where('id', $storeId)
          ->first();

        // Prepare data for the view
        $data = [
          'consignee' => $consignee,
          'transaction' => $toolTransaction,
          'items' => $transactionItems,
        ];

        // Return the view with the data
        return Message::sendSuccess('returnable_challan', $data);
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }
  }

  /**
   * Issue tools in use
   */
  public function issueToolsInUse(Request $request) {
    $user = Auth::user();

    if (!$user->hasPermissionTo('create-tool-transaction')) {
      return Message::forbiddenRequest('You are not authorized to perform this action.');
    }

    $data = $request->validate([
      'transaction_type'  => 'required|string|in:I,R',
      'store_id'          => 'required|integer|exists:stores,id',
      'tool_id'           => 'required|integer|exists:tools,id',
      'qty_on_site'       => 'required|integer|min:1'
    ]);

    $msg = "";

    try {      
      DB::beginTransaction();

      $modelInventory = Inventory::select('id', 'quantity', 'qty_in_use')
        ->where('store_id', $data['store_id'])
        ->where('tool_id', $data['tool_id'])
        ->get();

      foreach ($modelInventory as $inventory) {
        if ($data['transaction_type'] == 'I') {
          // Issue
          if ($inventory->quantity < $data['qty_on_site']) {
            return Message::sendError('Insufficient stock available in the store.');
          }
          $inventory->quantity -= $data['qty_on_site'];
          $inventory->qty_in_use += $data['qty_on_site'];
        } else {
          // Return
          if ($inventory->qty_in_use < $data['qty_on_site']) {
            return Message::sendError('Returned quantity cannot be greater than in-use quantity.');
          }
          $inventory->quantity += $data['qty_on_site'];
          $inventory->qty_in_use -= $data['qty_on_site'];
        }
        // return Message::sendSuccess(['Qty' => $inventory->quantity, 'Qty in Use' => $inventory->qty_in_use]);
        // Save the updated inventory
        if (!$inventory->save()) {
          DB::rollBack();
          return Message::sendError('Failed to update inventory.');
        } else {
          $msg = 'Inventory updated successfully.';
        }
      }

      // Create on-site tool transaction record
      $modelToolInUse = new ToolInUse();

      $modelToolInUse->doi = Carbon::now();
      $modelToolInUse->transaction_type = $data['transaction_type'];
      $modelToolInUse->store_id = $data['store_id'];
      $modelToolInUse->tool_id = $data['tool_id'];
      $modelToolInUse->qty = $data['qty_on_site'];
      $modelToolInUse->user_id = $user->id;

      if (!$modelToolInUse->save()) {
        DB::rollBack();
        return Message::sendError('On-site tool transaction failed.');
      }

      DB::commit();
      return Message::sendSuccess('On-site tool transaction successfully done. ' . $msg, $modelToolInUse);
    } catch (\Exception $e) {
      DB::rollBack();
      return Message::sendExceptions($e);
    }
  }

  /**
   *  Issue: Get only warehouse stores for Department of selected Indent 
   */
  public function getWarehouseStoresForIssue(int $indentId)
  {
    $user = Auth::user();

    $model = Indent::select('stores.dept_id as deptId')
      ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
      ->leftJoin('departments', 'departments.id', '=', 'stores.dept_id')
      ->where('indents.id', $indentId)
      ->get();

    if ($model) {
      foreach ($model as $record) {
        $dept_id = $record->deptId;

        $recSetStores = Store::select('id as store_id', 'store_name')
          ->where('dept_id', $dept_id)
          ->where('store_type', 'warehouse')
          ->get();

        if ($recSetStores->isEmpty()) {
          return Message::sendError("No warehouse store found for the department of this indent");
        } else {
          return Message::sendSuccess("Warehouse stores found for this indent", $recSetStores);
        }
      }
    } else {
      return Message::sendError("Department Id not found for the indent");
    }
  }



  /**
   *  Transfer: Get only site stores for Department of selected Indent 
   */
  public function getSiteStoresForTransfer(int $indentId)
  {
    $user = Auth::user();

    $model = Indent::select('stores.id as storeId', 'stores.dept_id as deptId')
      ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
      ->leftJoin('departments', 'departments.id', '=', 'stores.dept_id')
      ->where('indents.id', $indentId)
      ->get();

    if ($model) {
      foreach ($model as $record) {
        $dept_id = $record->deptId;
        $storeI_d = $record->storeId;

        $recSetStores = Store::select('id as store_id', 'store_name')
          ->where('dept_id', $dept_id)
          ->where('id', '!=', $storeI_d)
          ->where('store_type', 'Site')
          ->get();

        if ($recSetStores->isEmpty()) {
          return Message::sendError("No site store found for the department of this indent");
        } else {
          return Message::sendSuccess("Site stores found for this indent", $recSetStores);
        }
      }
    } else {
      return Message::sendError("Department Id not found for the indent");
    }
  }

}


