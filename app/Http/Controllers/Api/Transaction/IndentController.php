<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Helpers\Message;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

use App\Http\Requests\Transaction\IndentRequest;
use App\Http\Requests\Transaction\IndentItemRequest;
use App\Http\Resources\Transaction\IndentResource;
use App\Http\Resources\Transaction\IndentItemCollection;
use App\Http\Resources\Transaction\IndentItemResource;
use App\Http\Resources\Transaction\IndentSummaryCollection;
use App\Http\Resources\Transaction\TransactionRefDocCollection;

use App\Models\FinYear;
use App\Models\Indent;
use App\Models\IndentItem;
use App\Models\User;
use App\Models\Store;

class IndentController extends Controller
{
  private $userRole = '';

  /** 
   * Display a listing of the resource.
   */
  public function index()
  {
    $user = Auth::user();
    
    if (!$user || $user->hasPermissionTo('view-indent') === false) {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }

    $dept_id = $user->department_id;
    $store_id = $user->store_id;

    try {
      if ($dept_id === 4) {
        // dept_id =4 is for Admin
        // Admin can view all indents
        $model = Indent::select(
          'indents.id',
          'indent_number',
          'indent_date',
          'store_id',
          'stores.store_name',
          'status',
          'requirement_remarks',
        )
          ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
          ->orderBy('indents.indent_date', 'desc')
          ->get();
      } else {
        $model = Indent::select(
          'indents.id',
          'indent_number',
          'indent_date',
          'store_id',
          'stores.store_name',
          'status',
          'requirement_remarks',
        )
          ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
          // ->where('stores.dept_id', $dept_id)
          ->where('indents.approver_id', $user->id)
          ->orWhere('indents.user_id', $user->id)
          ->orderBy('indents.indent_date', 'desc')
          ->get();
      }

      $recordSet = new IndentSummaryCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        $message = "No record found";
        return Message::sendError($message);
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }

    } catch (\Throwable $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $user = Auth::user();

    if (!$user || $user->hasPermissionTo('create-indent') == false) {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }

    $user_id = $user->id;

    try {
      // Validate the 1st row of request
      $validator = Validator::make($request->all()[0], [
        'indent_date'         => 'required|date',
        'store_id'            => 'required|integer|min:1',
        'approver_id'         => 'required|integer|min:1',
        'requirement_remarks' => 'nullable|string|max:255',
      ]);

      if ($validator->fails()) {
        return Message::sendError("Validation failed", $validator->errors());
      }

      // Check if user is attached to the selected store
      if ($request[0]['store_id'] != $user->store_id) {
        return Message::sendError("You are not authorized to create indent for this store");
      }
      // Generate the new indent number
      $lastIndent = Indent::orderBy('id', 'desc')->first();
      $lastIndentNumber = $lastIndent ? substr($lastIndent->indent_number, 8, 6) : '000000';
      $newIndentNumber = str_pad((int)substr($lastIndentNumber, -6) + 1, 6, '0', STR_PAD_LEFT);

      if ($request[0]['store_id'] < 10) {
        $store_id = '00' . $request[0]['store_id'];
      } else if ($request[0]['store_id'] < 100) {
        $store_id = '0' . $request[0]['store_id'];
      }

      $finyr = FinYear::select('fin_yr')->where('current', 1)->get();
      $curFinYr = $finyr->isNotEmpty() ? $finyr[0]->fin_yr : null;

      $newIndentNumber = $store_id . "D" . $curFinYr . $newIndentNumber;

      $indent_date = date('Y-m-d', strtotime($request[0]['indent_date']));
      $store_id = $request[0]['store_id'];
      $requirement_remarks = $request[0]['requirement_remarks'];
      $user_id = $user->id;
      $approver_id = $request[0]['approver_id'];

      DB::beginTransaction();

      $modelIndent = new Indent();
      $modelIndent->indent_number = $newIndentNumber;
      $modelIndent->indent_date = $indent_date;
      $modelIndent->store_id = $store_id;
      $modelIndent->requirement_remarks = $requirement_remarks;
      $modelIndent->status = 'Pending';
      $modelIndent->user_id = $user_id;
      $modelIndent->approver_id = $approver_id;

      if (!$modelIndent->save()) {
        throw new Exception();
      } else {
        // Create the indent items
        $arrLen = count($request->all());
        for ($i = 1; $i < $arrLen; $i++) {
          $modelIndentItem = new IndentItem();
          $modelIndentItem->indent_id = $modelIndent->id;
          $modelIndentItem->tool_name   = $request[$i]['tool_name'];
          $modelIndentItem->quantity  = $request[$i]['quantity'];
          $modelIndentItem->uom       = $request[$i]['uom'];
          $modelIndentItem->status    = 'Pending';

          if (!$modelIndentItem->save()) {
            throw new Exception();
          }
        }

        // Commit the transaction
        DB::commit();

        $data = [
          "indent_id" => $modelIndent->id
        ];
        return Message::sendSuccess("Indent created successfully", $data);
      }
    } catch (\Exception $e) {
      DB::rollBack();
      return Message::sendExceptions($e);
    }
  }

  /**
   * Display the specified resource.
   */
  public function show(int $id)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    } else {
      if ($user->hasPermissionTo('view-indent') === false) {
        return Message::forbiddenRequest("You are not authorized to perform this action");
      }
    }

    $indentHdr = Indent::select(
      'indents.id',
      'indents.indent_number',
      'indents.indent_date',
      'indents.store_id',
      'stores.store_name',
      'indents.requirement_remarks',
      'indents.status',
      'indents.user_id',
      'users.name as user_name',
      'indents.approver_id',
      'indents.approved_by',
      'indents.rejected_by',
      'indents.rejected_remarks'
    )
      ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
      ->leftJoin('users', 'users.id', '=', 'indents.user_id')
      ->where('indents.id', $id)
      ->first();

    if (!$indentHdr) {
      return Message::sendError("No indent found");
    }

    $indentItems = IndentItem::select(
      'indent_items.id',
      'indent_items.indent_id',
      'indent_items.tool_name',
      'indent_items.quantity',
      'indent_items.qty_issued',
      'indent_items.uom',
      'indent_items.status',
    )
      ->where('indent_items.indent_id', $id)
      ->orderBy('indent_items.tool_name', 'asc')
      ->get();

    if (count($indentItems) == 0) {
      return Message::sendError("No items found in this indent");
    } 

    $data = [
      "indent_hdr" => new IndentResource($indentHdr),
      "indent_items" => new IndentItemCollection($indentItems),
    ];

    return Message::sendSuccess("Indent detail:", $data);
  }

  /**
   * Update the specified resource in storage.
   * Param: indent.id
   */
  public function update(int $id, IndentRequest $request)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    } else {
      $user_id = $user->id;
    }

    if ($user->hasPermissionTo('edit-indent') == false) {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }

    try {
      DB::beginTransaction();

      // Update Header
      $model = Indent::find($id);

      if ($model) {
        if ($model->user_id != $user_id) {
          return Message::forbiddenRequest("You are not authorized to edit this indent");
        }
      }

      if ($model) {
        $model->indent_date = $request->input('indent_date');
        $model->store_id = $request->input('store_id');
        $model->requirement_remarks = $request->input('requirement_remarks');
        $model->user_id = $user_id;
        $model->approver_id = $request->input('approver_id');
        $model->save();

        if ($model) {
          DB::commit();
          return Message::sendSuccess("Indent updated successfully", new IndentResource($model));
        } else {
          return Message::sendError("Indent header not updated");
        }
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Throwable $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Delete Indent
   */
  public function destroy(string $id)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    }

    if ($user->hasPermissionTo('delete-indent') == false) {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }

    try {
      $model = Indent::find($id);

      if ($model) {
        if($model->status != 'Pending') {
          return Message::sendError("Indent is not in Pending status. Indent cannot be deleted");
        }
        $model->delete();
        return Message::sendSuccess("Indent deleted successfully");
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Indents by Status
   */
  public function getIndentsByStatus(string $status)
  {
    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
        'indent_date',
        'store_id',
        'stores.store_name',
        'status',
        'requirement_remarks',
      )
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->where('indents.status', $status)
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      $recordSet = new IndentSummaryCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::sendError("Record not found");
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Indents by Store
   */
  public function getIndentsByStore(string $storeId)
  {
    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
        'indent_date',
        'store_id',
        'stores.store_name',
        'status',
        'requirement_remarks',
      )
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->where('indents.store_id', $storeId)
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      $recordSet = new IndentSummaryCollection($model);

      $record_cnt = count($recordSet);
      if ($record_cnt == 0) {
        return Message::sendError("Record not found");
      } else {
        $message = strval($record_cnt) . " records found";
        return Message::sendSuccess($message, $recordSet);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Indents by Store By Status
   * Body: storeId, status
   */
  public function getIndentsByStoreAndStatus(Request $request)
  {
    $user = Auth::user();
    $dept_id = $user->dept_id;

    $storeId = $request->input('storeId');
    $status = $request->input('status');

    // return Message::recordFound(["storeId" => $storeId, "status" => $status, "dept_id" => $dept_id]);

    // for administrator department, return all indents from all site stores
    if ($dept_id == 4) {
      if ($storeId && $status) {
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('indents.store_id', $storeId)
            ->where('indents.status', $status)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if ($storeId && !$status) {
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('indents.store_id', $storeId)
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if (!$storeId && $status) {
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('indents.status', $status)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if (!$storeId && !$status) {
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

    }

    // for department other than administration
    if ($dept_id != 4) {
      // if ($storeId != "") {
      //   $storeId = $user->store_id;
      // }
      
      // return Message::recordFound(["storeId" => $storeId, "status" => $status, "dept_id" => $dept_id]);

      if ($storeId && $status) {

        // return Message::sendError("For selected Store & Status in Dept ", $dept_id);
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('indents.store_id', $storeId)
            ->where('indents.status', $status)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if ($storeId && !$status) {
        // return Message::sendError("For selected Store only in Dept ", $dept_id);
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('indents.store_id', $storeId)
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if (!$storeId && $status) {
        // return Message::sendError("For selected Status only in Dept ", $dept_id);
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'stores.dept_id',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('stores.dept_id', $dept_id)
            ->where('indents.status', $status)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }

      if (!$storeId && !$status) {
        // return Message::sendError("For all Store & Status in Dept ", $dept_id);
        try {
          $model = Indent::select(
            'indents.id',
            'indent_number',
            'indent_date',
            'store_id',
            'stores.store_name',
            'stores.dept_id',
            'status',
            'requirement_remarks',
          )
            ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
            ->where('stores.dept_id', $dept_id)
            ->orderBy('stores.store_name', 'asc')
            ->orderBy('indents.indent_date', 'desc')
            ->get();

          $recordSet = new IndentSummaryCollection($model);

          $record_cnt = count($recordSet);
          if ($record_cnt == 0) {
            return Message::sendError("Record not found");
          } else {
            $message = strval($record_cnt) . " records found";
            return Message::sendSuccess($message, $recordSet);
          }
        } catch (\Exception $e) {
          return Message::sendExceptions($e);
        }
      }
    }
  }

  /**
   * Get Pending Indent Id and Number by Store
   */
  public function getPendingIndentByStore(string $storeId)
  {
    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
      )
        ->where('indents.store_id', $storeId)
        ->where('indents.status', 'Pending')
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      if ($model->isEmpty()) {
        return Message::sendError("No pending indent found for this store");
      } else {
        return Message::sendSuccess("Pending Indent found for this store", new TransactionRefDocCollection($model));
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Pending indent for all stores in a department other than the store, logged-in user belongs to 
   */
  public function getPendingIndentsNotOfOwnStore()
  {
    $user = Auth::user(); 
    $dept_id = $user->dept_id;
    $store_id = $user->store_id;

    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
        'stores.id'
      )
      ->leftJoin('stores', 'id', '=', 'indents.store_id')
        ->where('stores.dept_id', $dept_id)
        ->where('stores.id', '<>', $store_id)
        ->where('indents.status', 'Pending')
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      if ($model->isEmpty()) {
        return Message::sendError("No pending indent found for this store");
      } else {
        return Message::sendSuccess("Pending Indent found for this store", new TransactionRefDocCollection($model));
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get all Pending Indent Id and Number
   */
  public function getAllPendingIndents()
  {
    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
        'store_name'
      )
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->where('indents.status', 'Pending')
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      if (count($model) == 0) {
        return Message::sendError("No pending indent found");
      } else {
        $data = [];
        foreach ($model as $record) {
          $cboIdx = $record->id;
          $cboVal = $record->indent_number . " (" . $record->store_name . ")";
          $rec = [
            'indentId' => $cboIdx,
            'indentCode' => $cboVal
          ];
          array_push($data, $rec);
        }
        return Message::sendSuccess("All Pending Indents", $data);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get all Approved Indent Id and Number
   */
  public function getAllApprovedIndentsIdAndNumber()
  {
    try {
      $model = Indent::select(
        'indents.id',
        'indent_number',
        'store_name'
      )
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->where('indents.status', 'Approved')
        ->orderBy('indents.indent_date', 'desc')
        ->get();

      if (count($model) == 0) {
        return Message::sendError("No approved indent found.");
      } else {
        $data = [];
        foreach ($model as $record) {
          $cboIdx = $record->id;
          $cboVal = $record->indent_number . " (" . $record->store_name . ")";
          $rec = [
            'indentId' => $cboIdx,
            'indentCode' => $cboVal
          ];
          array_push($data, $rec);
        }
        return Message::sendSuccess("All Approved Indents", $data);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get all Approved Indent Id and Number Not In Own Store
   */
  public function getAllApprovedIndentsIdAndNumberNotOfOwnStore()
  {
    $user = Auth::user();
    if(!$user) {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    } else {
      if (!$user->hasPermissionTo('view-indent')) {
        return Message::forbiddenRequest("You are not authorized to perform this action");
      }
    }

    $dept_id = $user->dept_id;
    $store_id = $user->store_id;

    try {
      // Check if user Role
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

      if($this->userRole == 'Administrator') {
        // For Super Admin, return all approved indents from all stores
        $model = Indent::select(
          'indents.id',
          'indents.indent_number',
          'stores.store_name'
        )
          ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
          ->where('indents.status', 'Approved')
          ->orderBy('indents.indent_date', 'desc')
          ->get();
      } else {
        $model = Indent::select(
          'indents.id',
          'indents.indent_number',
          'stores.store_name'
        )
          ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
          ->where('indents.status', 'Approved')
          ->where('stores.dept_id', $dept_id)
          ->where('stores.id', '<>', $store_id)
          ->orderBy('indents.indent_date', 'desc')
          ->get();
      }

      if (count($model) == 0) {
        return Message::sendError("No approved indent found.");
      } else {
        $data = [];
        foreach ($model as $record) {
          $cboIdx = $record->id;
          $cboVal = $record->indent_number . " (" . $record->store_name . ")";
          $rec = [
            'indentId' => $cboIdx,
            'indentCode' => $cboVal
          ];
          array_push($data, $rec);
        }
        return Message::sendSuccess("All Approved Indents", $data);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Items in Indent
   */
  public function getIndentItems(string $id)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    } else {
      if ($user->hasPermissionTo('view-indent') === false) {
        return Message::forbiddenRequest("You are not authorized to perform this action");
      }
    }

    try {
      $model = Indent::find($id);

      if ($model) {
        $recordSet = IndentItem::select(
          'indent_items.id',
          'indent_items.indent_id',
          'indent_items.tool_name',
          'indent_items.quantity',
          'indent_items.qty_issued',
          'indent_items.uom',
          'indent_items.is_approved',
          'indent_items.remarks',
          'indent_items.status',
          'users.name as user_name',
        )
          ->leftJoin('indents', 'indents.id', '=', 'indent_items.indent_id')
          ->leftJoin('users', 'users.id', '=', 'indents.user_id')
          ->where('indent_items.indent_id', $id)
          ->orderBy('indent_items.tool_name', 'asc')
          ->get();

        if (count($recordSet) == 0) {
          return Message::sendError("No items found in this indent");
        } else {
          return Message::sendSuccess("Items found in this indent", new IndentItemCollection($recordSet));
        }
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Items in Indent
   * Param: indents.id
   */
  public function getPendingIndentItems(string $id)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    } else {
      if ($user->hasPermissionTo('view-indent') === false) {
        return Message::forbiddenRequest("You are not authorized to perform this action");
      }
    }

    try {
      $model = Indent::find($id);

      if ($model) {
        $recordSet = IndentItem::select(
          'indent_items.id',
          'indent_items.indent_id',
          'indent_items.tool_id',
          'tools.tool_code',
          'tools.tool_name',
          'indent_items.quantity',
          'indent_items.qty_issued',
          'tools.tool_category_id',
          'indent_items.qty_issued',
          'indent_items.uom',
          'indent_items.status',
        )
          ->leftJoin('tools', 'tools.id', '=', 'indent_items.tool_id')
          ->where('indent_items.indent_id', $id)
          ->where('indent_items.status', 'Pending')
          ->orderBy('indent_items.tool_id', 'asc')
          ->get();

        if (count($recordSet) == 0) {
          return Message::sendError("No items found in this indent");
        } else {
          return Message::sendSuccess("Items found in this indent", new IndentItemCollection($recordSet));
        }
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Tool names for selected Indent
   */
  public function getToolNamesInIndent(int $indentId)
  {
    try {
      $model = IndentItem::select('id','tool_name')
        ->where('indent_id', $indentId)
        ->get();

      if (count($model) == 0) {
        return Message::sendError("No items found in this indent");
      } else {
        return Message::sendSuccess("Tool names found in this indent", $model);
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get Indent Qty for Selected Tool Name
   */
  public function getIndentQtyForToolName(Request $request)
  {
    $indentId = $request->input('indentId');
    $toolName = $request->input('toolName');

    try {
      $model = IndentItem::select('quantity', 'qty_issued', 'uom')
        ->where('indent_id', $indentId)
        ->where('tool_name', $toolName)
        ->first();

      if ($model) {
        return Message::sendSuccess("Indent quantity found for the selected tool name", $model);
      } else {
        return Message::sendError("No items found in this indent for the selected tool name");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Get One Item in Indent
   * Param: indentitems.id
   */
  public function getIndentItem(string $id)
  {
    try {
      $model = IndentItem::select(
        'indent_items.id',
        'indent_items.indent_id',
        'indent_items.tool_name',
        'indent_items.quantity',
        'indent_items.uom',
        'indent_items.qty_issued',
        'indent_items.is_approved',
        'indent_items.remarks',
        'indent_items.status',
      )
       ->where('indent_items.id', $id)
        ->first();

      if ($model) {
        return Message::sendSuccess("Item found in this indent", new IndentItemResource($model));
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Store Indent Items
   */
  public function storeIndentItem(IndentItemRequest $request)
  {
    try {
      $modelIndent = Indent::select('status')->where('id', $request->input('indent_id'))->first();
      if ($modelIndent->status != 'Pending') {
        return Message::sendError("Indent is not in Pending status. New item cannot be added");
      }

      if (!$modelIndentItem = IndentItem::create($request->all())) {
        throw new Exception();
      } else {
        return Message::sendSuccess("Indent created successfully", new IndentItemResource($modelIndentItem));
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Update Item in indent
   * param: indentitems.id
   */
  public function updateIndentItem(Request $request, int $id)
  {
    $user = Auth::user();
    if (!$user) {
      return Message::sendError("User not found");
    } else {
      $user_id = $user->id;
    }
    try {
      // Check if the indent is in Pending status. If not, item cannot be updated
      // $modelIndent = Indent::select('status')->where('id', $request->input('indent_id'))->first();
      // if ($modelIndent->status != 'Pending') {
      //   return Message::sendError("Indent is not in Pending status. New item cannot be added");
      // }

      $model = IndentItem::find($id);

      if ($model) {
        // $model->indent_id = $request->input('indent_id');
        // $model->tool_name = $request->input('tool_name');
        $model->quantity = $request->input('quantity');
        // $model->uom = $request->input('uom');
        
        if (!$model->save()) {
          throw new Exception();
        } else {
          return Message::sendSuccess("Indent item updated successfully", new IndentItemResource($model));
        }        
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Throwable $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Delete Indent Item
   */
  public function deleteIndentItem(string $id)
  {
    try {
      $model = IndentItem::find($id);

      if ($model) {
        $model->delete();
        return Message::sendSuccess("Indent item deleted successfully");
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

  /**
   * Approve Indent
   * 
   * @param: indentId
   * @body: tool_id, is_approved, remarks
   */
  public function approveIndent(string $indentId, Request $request)
  {
    $user = Auth::user();

    // if (!$user->hasRole('Administrator || $user->id != $request->input("approver_id")')) {
    //   return Message::forbiddenRequest("You are not authorized to approve this indent");
    // }

    if ($user->hasPermissionTo('approve-indent') == true) {
      try {
        $model = Indent::find($indentId);

        if ($model) {
          if ($model->status == 'Rejected') {
            return Message::sendError("Indent status is Rejected. Indent cannot be approved");
          }
          if ($model->status == 'Closed') {
            return Message::sendError("Indent status is Closed. Indent cannot be approved");
          }
          if ($model->status == 'Approved') {
            return Message::sendError("Indent is already approved");
          }

          // Update is_approved state of each item in indent
          $arrLen = count($request->all());
          // return Message::sendError("Array Length: " . $arrLen);
          for ($i = 0; $i < $arrLen; $i++) {
            $modelIndentItem = IndentItem::where('indent_id', $indentId)
                                          ->where('tool_name', $request[$i]['tool_name'])
                                          ->first();
            if ($modelIndentItem) {
              $modelIndentItem->is_approved = $request[$i]['is_approved'];
              $modelIndentItem->remarks = $request[$i]['remarks'];
              if (!$modelIndentItem->save()) {
                throw new Exception("Failed to update indent item approval status");
              }
            } 
          }

          // Update the indent status to Approved
          $model->status = 'Approved';
          $model->approved_by = Auth::user()->id;
          $model->save();

          return Message::sendSuccess("Indent approved successfully", new IndentResource($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }
  }

  /**
   * Reject Indent
   */
  public function rejectIndent(string $id, Request $request)
  {
    $user = Auth::user();

    if ($user->hasPermissionTo('reject-indent') == true) {
      try {
        $model = Indent::find($id);

        if ($model) {
          if($model->status == 'Approved') {
            return Message::sendError("Indent status is Approved. Indent cannot be rejected");
          }
          if ($model->status == 'Closed') {
            return Message::sendError("Indent status is Closed. Indent cannot be rejected");
          }
          $model->status = 'Rejected';
          $model->rejected_by = $user->id;
          $model->rejected_remarks = $request->input('rejected_remarks');
          $model->save();

          return Message::sendSuccess("Indent rejected successfully", new IndentResource($model));
        } else {
          return Message::sendError("Record not found");
        }
      } catch (\Exception $e) {
        return Message::sendExceptions($e);
      }
    } else {
      return Message::forbiddenRequest("You are not authorized to perform this action");
    }
  }

  /**
   * List of Users having permission to approve indent
   * Used in the dropdown of Approver field in the Indent form
   */
  public function getIndentApproversList()
  {
    $users = User::permission('approve-indent')->get();
    return Message::sendSuccess("Approvers list fetched successfully", $users);
  
  }

  /**
   * Get Department from which Indent is raised
   */
  public function getDepartmentOfIndent(string $indentId) {
    try {
      $model = Indent::select('stores.dept_id', 'departments.dept_name')
        ->leftJoin('stores', 'stores.id', '=', 'indents.store_id')
        ->leftJoin('departments', 'departments.id', '=', 'stores.dept_id')
        ->where('indents.id', $indentId)
        ->first();

      if ($model) {
        return Message::sendSuccess("Department found for this indent", $model);
      } else {
        return Message::sendError("Record not found");
      }
    } catch (\Exception $e) {
      return Message::sendExceptions($e);
    }
  }

}
