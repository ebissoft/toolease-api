<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Helpers\Message;
use Illuminate\Support\Facades\DB;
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
    public function actionsRequired_X()
    {
        // Process Indents
        $PendingIndents = Indent::where('status', 'Pending')->count();
        $ApprovedIndents = Indent::where('status', 'Approved')->count();

        // Process Issues
        $PendingIssues = ToolTransaction::where('transaction_type', 'I')
            ->where('status', 'Pending')
            ->count();
        $InTransitIssues = ToolTransaction::where('transaction_type', 'I')
            ->where('status', 'In-Transit')
            ->count();

        // Process Returns
        $inTransitReturns = ToolTransaction::where('transaction_type', 'N')
            ->where('status', 'In-Transit')
            ->count();

        // Process Transfers
        $inTransitTransfers = ToolTransaction::where('transaction_type', 'T')
            ->where('status', 'In-Transit')
            ->count();

        $data = [
            'pendingIndents' => $PendingIndents,
            'approvedIndents' => $ApprovedIndents,
            'pendingIssues' => $PendingIssues,
            'inTransitIssues' => $InTransitIssues,
            'inTransitReturns' => $inTransitReturns,
            'inTransitTransfers' => $inTransitTransfers
        ];
        return Message::sendSuccess('Actions Required Overview', $data);
    }

    public function actionsRequiredPending()
    {
        $tranStat = DB::table('TransactionStatusPending')->get();
        return Message::sendSuccess("Record found: " . count($tranStat), $tranStat);
    }

    public function actionsRequiredInTransit()
    {
        $tranStat = DB::table('TransactionStatusInTransit')->get();
        return Message::sendSuccess("Record found: " . count($tranStat), $tranStat);
    }
}
