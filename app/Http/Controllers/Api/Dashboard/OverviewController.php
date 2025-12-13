<?php

namespace App\Http\Controllers\Api\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Helpers\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Tool;
use App\Models\Inventory;
use App\Models\RejectedItem;

class OverviewController extends Controller
{
	private $HeavyToolCnt = 0;
	private $HeavyToolOkCnt = 0;
	private $HeavyToolInUseCnt = 0;
	private $HeavyToolDamagedCnt = 0;
	private $HeavyToolInRepairCnt = 0;

	private $HeavyToolCost = 0;
	private $HeavyToolOkCost = 0;
	private $HeavyToolInUseCost = 0;
	private $HeavyToolDamagedCost = 0;
	private $HeavyToolInRepairCost = 0;

	private $ToolCnt = 0;
	private $ToolInUseCnt = 0;
	private $ToolDamagedCnt = 0;

	private $ToolCost = 0;
	private $ToolInUseCost = 0;
	private $ToolDamagedCost = 0;

	private $ConsumableCnt = 0;
	private $ConsumableInUseCnt = 0;
	private $ConsumableDamagedCnt = 0;

	private $ConsumableCost = 0;
	private $ConsumableInUseCost = 0;
	private $ConsumableDamagedCost = 0;

	/**
	 * Get the overview of HEAVY TOOLS
	 *
	 */
	public function heavyToolsOverview()
	{
		// Count all Heavy Tools
		$HeavyTool = Tool::select('id', 'quantity', 'cpu')
			->where('tool_type', 'Heavy Tool')
			->get();
		if ($HeavyTool->isEmpty()) {
			$this->HeavyToolCnt = 0;
			$this->HeavyToolCost = 0;
		} else {
			foreach ($HeavyTool as $tool) {
				$this->HeavyToolCnt += $tool->quantity;
				$this->HeavyToolCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all Ok HeavyTool
		$HeavyTool = Tool::select('id', 'quantity', 'cpu')
							->where('tool_type', 'Heavy Tool')
							->where('status', 'Ok')
							->get();
		if ($HeavyTool->isEmpty()) {
			$this->HeavyToolOkCnt = 0;
			$this->HeavyToolOkCost = 0;
		} else {
			foreach ($HeavyTool as $tool) {
				$this->HeavyToolOkCnt += $tool->quantity;
				$this->HeavyToolOkCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all in use Heavy tools 
		$toolsInUse = Inventory::select(
			'inventories.tool_id',
			'inventories.store_id', 
			'inventories.quantity',
			'tools.cpu'
		)
		->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
		->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
		->where('tools.tool_type', 'Heavy Tool')
		->where('tools.status', 'Ok')
		->where('stores.store_type', 'site')
		->get();
		if ($toolsInUse->isEmpty()) {
			$this->HeavyToolInUseCnt = 0;
			$this->HeavyToolInUseCost = 0;
		} else {
			foreach ($toolsInUse as $tool) {
				$this->HeavyToolInUseCnt += $tool->quantity;
				$this->HeavyToolInUseCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all damaged Heavy tools
		$damagedTools = Tool::select('id', 'quantity', 'cpu')
							->where('tool_type', 'Heavy Tool')
							->where('status', 'Damaged')
							->get();
		if ($damagedTools->isEmpty()) {
			$this->HeavyToolDamagedCnt = 0;
			$this->HeavyToolDamagedCost = 0;
		} else {
			foreach ($damagedTools as $tool) {
				$this->HeavyToolDamagedCnt += $tool->quantity;
				$this->HeavyToolDamagedCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all Heavy tools in repair
		$inRepairTools = Tool::select('id', 'quantity', 'cpu')
							->where('tool_type', 'Heavy Tool')
							->where('status', 'In-Repair')
							->get();
		if ($inRepairTools->isEmpty()) {
			$this->HeavyToolInRepairCnt = 0;
			$this->HeavyToolInRepairCost = 0;
		} else {
			foreach ($inRepairTools as $tool) {
				$this->HeavyToolInRepairCnt += $tool->quantity;
				$this->HeavyToolInRepairCost += $tool->quantity * $tool->cpu;
			}
		}

		$data = [
			'HeavyToolCnt' => $this->HeavyToolCnt,
			'HeavyToolCost' => $this->HeavyToolCost,

			'HeavyToolOkCnt' => $this->HeavyToolOkCnt,
			'HeavyToolOkCost' => $this->HeavyToolOkCost,

			'HeavyToolInUseCnt' => $this->HeavyToolInUseCnt,
			'HeavyToolInUseCost' => $this->HeavyToolInUseCost,

			'HeavyToolDamagedCnt' => $this->HeavyToolDamagedCnt,
			'HeavyToolDamagedCost' => $this->HeavyToolDamagedCost,

			'HeavyToolInRepairCnt' => $this->HeavyToolInRepairCnt,
			'HeavyToolInRepairCost' => $this->HeavyToolInRepairCost
		];
		// Return the data as a success message
		return Message::sendSuccess('Heavy Tools Summary: ', $data);
	}

	/**
	 * Get the overview of TOOLS
	 *
	 */
	public function toolsOverview()
	{
		// Count all Tools
		$Tool = Tool::select('id', 'quantity', 'cpu')
			->where('tool_type', 'Tool')
			->get();
		if ($Tool->isEmpty()) {
			$this->ToolCnt = 0;
			$this->ToolCost = 0;
		} else {
			foreach ($Tool as $tool) {
				$this->ToolCnt += $tool->quantity;
				$this->ToolCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all in use tools 
		$toolsInUse = Inventory::select(
			'inventories.tool_id',
			'inventories.store_id',
			'inventories.quantity',
			'tools.cpu'
		)
			->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
			->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
			->where('tools.tool_type', 'Tool')
			->where('tools.status', 'Ok')
			->where('stores.store_type', 'site')
			->get();
		if ($toolsInUse->isEmpty()) {
			$this->ToolInUseCnt = 0;
			$this->ToolInUseCost = 0;
		} else {
			foreach ($toolsInUse as $tool) {
				$this->ToolInUseCnt += $tool->quantity;
				$this->ToolInUseCost += $tool->quantity * $tool->cpu;
			}
		}

		// Count all rejected tools
		$damagedTools = RejectedItem::select('tool_id', 'rejected_items.quantity', 'cpu')
			->leftJoin('tools', 'tools.id', '=', 'rejected_items.tool_id')
			->where('tool_type', 'Tool')
			->get();
		if ($damagedTools->isEmpty()) {
			$this->ToolDamagedCnt = 0;
			$this->ToolDamagedCost = 0;
		} else {
			foreach ($damagedTools as $tool) {
				$this->ToolDamagedCnt += $tool->quantity;
				$this->ToolDamagedCost += $tool->quantity * $tool->cpu;
			}
		}

		$data = [
			'ToolCnt' => $this->ToolCnt,
			'ToolCost' => $this->ToolCost,

			'ToolInUseCnt' => $this->ToolInUseCnt,
			'ToolInUseCost' => $this->ToolInUseCost,

			'ToolDamagedCnt' => $this->ToolDamagedCnt,
			'ToolDamagedCost' => $this->ToolDamagedCost,
		];
		// Return the data as a success message
		return Message::sendSuccess('Tools Summary: ', $data);
	}

	/**
	 * Get the overview of CONSUMABLE
	 *
	 */
	public function consumableOverview()
	{
		// Count all Tools
		$Consumable = Tool::select('id', 'quantity', 'cpu')
			->where('tool_type', 'Consumable')
			->get();
		if ($Consumable->isEmpty()) {
			$this->ConsumableCnt = 0;
			$this->ConsumableCost = 0;
		} else {
			foreach ($Consumable as $consumable) {
				$this->ConsumableCnt += $consumable->quantity;
				$this->ConsumableCost += $consumable->quantity * $consumable->cpu;
			}
		}

		// Count all in use tools 
		$consumableInUse = Inventory::select(
			'inventories.tool_id',
			'inventories.store_id',
			'inventories.quantity',
			'tools.cpu'
		)
			->leftJoin('tools', 'tools.id', '=', 'inventories.tool_id')
			->leftJoin('stores', 'stores.id', '=', 'inventories.store_id')
			->where('tools.tool_type', 'Consumable')
			->where('tools.status', 'Ok')
			->where('stores.store_type', 'site')
			->get();
		if ($consumableInUse->isEmpty()) {
			$this->ConsumableInUseCnt = 0;
			$this->ConsumableInUseCost = 0;
		} else {
			foreach ($consumableInUse as $con) {
				$this->ConsumableInUseCnt += $con->quantity;
				$this->ConsumableInUseCost += $con->quantity * $con->cpu;
			}
		}

		// Count all rejected tools
		$rejectedConsumable = RejectedItem::select('tool_id', 'rejected_items.quantity', 'cpu')
			->leftJoin('tools', 'tools.id', '=', 'rejected_items.tool_id')
			->where('tool_type', 'Consumable')
			->get();
		if ($rejectedConsumable->isEmpty()) {
			$this->ConsumableDamagedCnt = 0;
			$this->ConsumableDamagedCost = 0;
		} else {
			foreach ($rejectedConsumable as $con) {
				$this->ConsumableDamagedCnt += $con->quantity;
				$this->ConsumableDamagedCost += $con->quantity * $con->cpu;
			}
		}

		$data = [
			'ConsumableCnt' => $this->ConsumableCnt,
			'ConsumableCost' => $this->ConsumableCost,

			'ConsumableInUseCnt' => $this->ConsumableInUseCnt,
			'ConsumableInUseCost' => $this->ConsumableInUseCost,

			'ConsumableDamagedCnt' => $this->ConsumableDamagedCnt,
			'ConsumableDamagedCost' => $this->ConsumableDamagedCost,
		];
		// Return the data as a success message
		return Message::sendSuccess('Consumables Summary: ', $data);
	}

	/*
	* Get total quantity of each product type by store 
	* @param: $storeType (warehouse/sire/repair)
	*/
	public function getInvSumQtyByStore(string $storeType)
	{
		$InvSummaryByStore = DB::table('InvSumQtyByStore')->where('store_type', $storeType)->orderBy('store_name', 'asc')->get();
		return Message::sendSuccess("Record found: " . count($InvSummaryByStore), $InvSummaryByStore);
	}

	/*
	* Get total OK quantity of each product type by store 
	* @param: $storeType (warehouse/sire/repair)
	*/
	public function getInvSummaryByStore_ok(string $storeType)
	{
		$InvSummaryByStore_ok = DB::table('InvSummaryByStore_ok')->where('store_type', $storeType)->orderBy('store_name', 'asc')->get();
		return Message::sendSuccess("Record found: " . count($InvSummaryByStore_ok), $InvSummaryByStore_ok);
	}

	/*
	* Get total value of selected tool type by store 
	* @param: $toolType (Heavy Tool/Tool/Consumable)
	*/
	public function getInvValueSummaryByStore(string $toolType)
	{
		$InvValueByStore = DB::table('InvValueSummaryByStore')
											->where('ToolType', $toolType)
											->where('ToolValue', '>', 0 )
											->orderBy('StoreName', 'asc')
											->get();
		return Message::sendSuccess("Record found: " . count($InvValueByStore), $InvValueByStore);
	}


}
