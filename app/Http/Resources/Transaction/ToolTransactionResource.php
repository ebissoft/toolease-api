<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Models\Indent;
use App\Models\ToolTransaction;
use App\Models\Store;

class ToolTransactionResource extends JsonResource
{
  public function toArray(Request $request): array
  {
    $ref_doc_code = "";

    // Check transaction type
    switch ($this->transaction_type) {
      case 'O':
        $transaction_type_name = 'Opening';
        $ref_doc_code = "Opening";
        break;
      case 'I':
        $transaction_type_name = 'Issue';
        $ref_doc_code = Indent::where('id', $this->ref_doc_id)->value('indent_number');
        break;
      case 'R':
        $transaction_type_name = 'Receipt';
        $ref_doc_code = ToolTransaction::where('id', $this->ref_doc_id)->value('transaction_code');
        break;
      case 'N':
        $transaction_type_name = 'Return';
        $ref_doc_code = Store::where('id', $this->ref_doc_id)->value('store_name');
        break;
      case 'U':
        $transaction_type_name = 'Return Receipt';
        $ref_doc_code = ToolTransaction::where('id', $this->ref_doc_id)->value('transaction_code');
        break;
      case 'T':
        $transaction_type_name = 'Transfer';
        $ref_doc_code = Indent::where('id', $this->ref_doc_id)->value('indent_number');
        break;
      case 'P':
        $transaction_type_name = 'Purchase';
        $ref_doc_code = $this->ref_doc_number;
        break;
      case 'X':
        $transaction_type_name = 'Repair';
        $ref_doc_code = $this->ref_doc_number;
        break;
      case 'Y':
        $transaction_type_name = 'Repair Receipt';
        $ref_doc_code = $this->ref_doc_number;
        break;
      case 'C':
        $transaction_type_name = 'Calibration Out';
        $ref_doc_code = $this->ref_doc_number;
        break;
      case 'D':
        $transaction_type_name = 'Calibration In';
        $ref_doc_code = $this->ref_doc_number;
        break;
      default:
        $transaction_type_name = 'Unknown';
    }
    return [
      'id' => $this->id,
      'transaction_date' => $this->transaction_date,
      'transaction_code' => $this->transaction_code,
      'ref_doc_id' => $this->ref_doc_id,
      'ref_doc_code' => $ref_doc_code,
      'store_id' => $this->store_id,
      'store_name' => $this->store_name,
      'transaction_type' => $transaction_type_name,
      'status' => $this->status,
      'user_id' => $this->user_id,
      'user_name' => $this->user_name,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
      'deleted_at' => $this->deleted_at,
    ];
  }
}
