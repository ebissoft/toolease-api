<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Helpers\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\Indent;
use App\Models\ToolTransaction;

class ActionRequiredController extends Controller
{
    /**
     * Actions Required
     *
     * @return Pending Indents, Pending Issues, On-Transit Issue-Return-Transfer
     */

    public function pendingIndentsCnt()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        if($dept_id == 4) {
            // If the user is from the admin department, return all pending documents
            $indents = Indent::where('status', 'Pending')
                ->count();
        } else {
            // If the user is a department manager, return only the pending transactions that belong to their department
            if($store_id == 0) {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                    )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('indents.status', 'Pending')
                    ->get();
            } else {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('indents.store_id', $store_id)
                    ->where('indents.status', 'Pending')
                    ->get();
            }
        }
 
        return Message::sendSuccess("Pending Indents Count: ", count($indents));
    }

    public function approvedIndentsCnt()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        if ($dept_id == 4) {
            // If the user is from the admin department, return all pending documents
            $indents = Indent::where('status', 'Approved')
                ->count();
        } else {
            // If the user is a department manager, return only the Approved transactions that belong to their department
            if ($store_id == 0) {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('indents.status', 'Approved')
                    ->get();
            } else {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('indents.store_id', $store_id)
                    ->where('indents.status', 'Approved')
                    ->get();
            }
        }

        return Message::sendSuccess("Approved Indents Count: ", count($indents));
    }

    public function rejectedIndentsCnt()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        if ($dept_id == 4) {
            // If the user is from the admin department, return all pending documents
            $indents = Indent::where('status', 'Rejected')
                ->count();
        } else {
            // If the user is a department manager, return only the pending transactions that belong to their department
            if ($store_id == 0) {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('indents.status', 'Rejected')
                    ->get();
            } else {
                $indents = Indent::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'indents.store_id',
                    'stores.store_name',
                    'indents.id as indent_id',
                    'indents.indent_number',
                    'indents.status',
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('indents.store_id', $store_id)
                    ->where('indents.status', 'Rejected')
                    ->get();
            }
        }

        return Message::sendSuccess("Rejected Indents Count: ", count($indents));
    }

    public function pendingDocumentsCnt()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        /**
         * Pending Transactions and Union of Pending Indents
         */
        if($dept_id == 4) {
            // If the user is from the admin department, return all pending indents
            $pendingIndentsAll = Indent::select(
                'departments.dept_name as Department',
                DB::raw("'D' as Type"),
                'indents.status as Status',
                DB::raw('COUNT(status) as TrCount'),
            )
                ->join('stores', 'indents.store_id', '=', 'stores.id')
                ->join('departments', 'stores.dept_id', '=', 'departments.id')
                ->where('indents.status', 'Pending')
                ->groupBy('departments.dept_name', 'indents.status');

            // If the user is from the admin department, return all pending documents
            $pendingTransactionsCnt = ToolTransaction::select(
                'departments.dept_name as Department',
                'tool_transactions.transaction_type as Type',
                'tool_transactions.status as Status',
                DB::raw('COUNT(transaction_type) as TrCount')
            )
                ->join('stores', 'tool_transactions.store_id', '=', 'stores.id')
                ->join('departments', 'stores.dept_id', '=', 'departments.id')
                ->where('tool_transactions.status', 'Pending')
                ->groupBy('departments.dept_name', 'tool_transactions.transaction_type', 'tool_transactions.status')
                ->union($pendingIndentsAll)
                ->get();
        } else {
            // If the user is a department manager, return only the pending transactions that belong to their department
            if ($store_id == 0) {
                $endingIndentsDept = Indent::select(
                    'departments.dept_name as Department',
                    DB::raw("'D' as Type"),
                    'indents.status as Status',
                    DB::raw('COUNT(status) as TrCount'),
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('indents.status', 'Pending')
                    ->groupBy('departments.dept_name', 'indents.status');

                $pendingTransactionsCnt = ToolTransaction::select(
                    'departments.dept_name as Department',
                    'tool_transactions.transaction_type as Type',
                    'tool_transactions.status as Status',
                    DB::raw('COUNT(transaction_type) as TrCount')
                )
                    ->join('stores', 'tool_transactions.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('tool_transactions.status', 'Pending')
                    ->groupBy('departments.dept_name', 'tool_transactions.transaction_type', 'tool_transactions.status')
                    ->union($endingIndentsDept)
                    ->get();
            } else {
                $endingIndentsStore = Indent::select(
                    'stores.store_name as Store',
                    DB::raw("'D' as Type"),
                    'indents.status as Status',
                    DB::raw('COUNT(status) as TrCount'),
                )
                    ->join('stores', 'indents.store_id', '=', 'stores.id')
                    ->where('indents.store_id', $store_id)
                    ->where('indents.status', 'Pending')
                    ->groupBy('stores.store_name', 'indents.status');

                $pendingTransactionsCnt = ToolTransaction::select(
                    'stores.store_name as Store',
                    'tool_transactions.transaction_type as Type',
                    'tool_transactions.status as Status',
                    DB::raw('COUNT(transaction_type) as TrCount')
                )
                    ->join('stores', 'tool_transactions.store_id', '=', 'stores.id')
                    ->where('tool_transactions.store_id', $store_id)
                    ->where('tool_transactions.status', 'Pending')
                    ->groupBy('stores.store_name','tool_transactions.transaction_type', 'tool_transactions.status')
                    ->union($endingIndentsStore)
                    ->get();
            }
        }

        return Message::sendSuccess("Pending Transactions Count: ", $pendingTransactionsCnt);
    }

    public function ontransitTransactionsCnt()
    {
        $user = Auth::user();

        $dept_id = $user->dept_id;
        $store_id = $user->store_id;

        if ($dept_id == 4) {
            // If the user is from the admin department, return all pending documents
            $ontransitTransactionsCnt = ToolTransaction::where('status', 'On-Transit')
                ->count();
        } else {
            // If the user is a department manager, return only the On-Transit transactions that belong to their department
            if ($store_id == 0) {
                $ontransitTransactionsCnt = ToolTransaction::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'tool_transactions.store_id',
                    'stores.store_name',
                    'tool_transactions.id as indent_id',
                    'tool_transactions.indent_number',
                    'tool_transactions.status',
                )
                    ->join('stores', 'tool_transactions.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('departments.id', $dept_id)
                    ->where('tool_transactions.status', 'On-Transit')
                    ->count();
            } else {
                $ontransitTransactionsCnt = ToolTransaction::select(
                    'stores.dept_id',
                    'departments.dept_name',
                    'tool_transactions.store_id',
                    'stores.store_name',
                    'tool_transactions.id as indent_id',
                    'tool_transactions.indent_number',
                    'tool_transactions.status',
                )
                    ->join('stores', 'tool_transactions.store_id', '=', 'stores.id')
                    ->join('departments', 'stores.dept_id', '=', 'departments.id')
                    ->where('tool_transactions.store_id', $store_id)
                    ->where('tool_transactions.status', 'On-Transit')
                    ->count();
            }
        }

        return Message::sendSuccess("On-Transit Transactions Count: ", $ontransitTransactionsCnt);
    }
}
