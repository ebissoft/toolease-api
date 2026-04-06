<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Masters\ToolsCatController;
use App\Http\Controllers\Api\Masters\ToolsController;
use App\Http\Controllers\Api\Masters\StoresController;
use App\Http\Controllers\Api\Transaction\InventoryController;
use App\Http\Controllers\Api\Transaction\IndentController;
use App\Http\Controllers\Api\Transaction\ToolTransactionController;
use App\Http\Controllers\Api\Dashboard\OverviewController;
use App\Http\Controllers\Api\Dashboard\ActionRequiredController;
use App\Http\Controllers\Api\Masters\DeptController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::group(['middleware' => 'auth:sanctum'], function () { 
    /**
     * User Routes
     */
    Route::get('/users', [AuthController::class, 'index']);
    Route::get('/user/{id}', [AuthController::class, 'show']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::patch('/updateUser', [AuthController::class, 'update']);
    Route::delete('/deleteUser/{id}', [AuthController::class, 'destroy']);
    Route::post('/changePassword', [AuthController::class, 'changePassword']);
    Route::patch('/resetPassword/{id}', [AuthController::class, 'resetPassword']);

    Route::get('/Roles', [AuthController::class, 'getRoles']);
    Route::get('/userRole/{id}', [AuthController::class, 'getUserRole']);
    Route::post('/CreateRole', [AuthController::class, 'createRole']);
    Route::patch('/EditRoleName/{id}', [AuthController::class, 'editRoleName']);
    Route::post('/ChangeRole', [AuthController::class, 'changeRole']);
    Route::get('/SiteEngineerStoreInchargeRoleIds', [AuthController::class, 'getSiteEngineerStoreInchargeRoleIds']);

    Route::get('/Permissions', [AuthController::class, 'getPermissions']);
    Route::get('/RolePermissions/{role_id}', [AuthController::class, 'getRolePermissions']);
    Route::post('/CreatePermission', [AuthController::class, 'createPermission']);
    Route::patch('/EditPermissionName/{id}', [AuthController::class, 'editPermissionName']);
    Route::post('/AssignPermissionToRole', [AuthController::class, 'assignPermissionToRole']);
    Route::post('/RevokePermissionFromRole', [AuthController::class, 'revokePermissionsFromRole']);


    /**
     * Department Routes
     */
    Route::get('/Departments', [DeptController::class, 'index']);
    Route::get('/DepartmentHasTools', [DeptController::class, 'getDeptHasTools']);
    Route::get('/Department/{id}', [DeptController::class, 'show']);
    Route::post('/DepartmentAdd', [DeptController::class, 'store']);
    Route::patch('/DepartmentUpdate', [DeptController::class, 'update']);
    Route::delete('/DepartmentDelete/{id}', [DeptController::class, 'destroy']);

    /**
     * Tools Type Routes
     */
    
    Route::get('/ToolTypes', [ToolsController::class, 'getToolTypes']);
    Route::get('/ToolType/{id}', [ToolsController::class, 'getToolType']);

    /**
     * Tool Category Routes
     */
    Route::get('/ToolCategories', [ToolsCatController::class, 'index']);
    Route::get('/ToolCategory/{id}', [ToolsCatController::class, 'show']);
    Route::get('/HeavyToolsCategory', [ToolsCatController::class, 'getHeavyToolsCategory']);
    Route::get('/ToolCategoriesByToolTypeId/{toolTypeId}', [ToolsCatController::class, 'getCategoryByToolTypeId']);
    Route::get('/ToolCategoryByStoreTypeOfLinkedUser', [ToolsCatController::class, 'getToolCategoryByStoreTypeOfLinkedUser']);
    Route::post('/ToolCategoryAdd', [ToolsCatController::class, 'store']);
    Route::patch('/ToolCategoryUpdate', [ToolsCatController::class, 'update']);
    Route::delete('/ToolCategoryDelete/{id}', [ToolsCatController::class, 'destroy']);

    /**
     * Tools Routes
     */
    Route::get('/Tools', [ToolsController::class, 'index']);
    Route::get('/Tool/{id}', [ToolsController::class, 'show']);
    Route::get('/UomList', [ToolsController::class, 'getUomList']);
    Route::get('/Uom/{id}', [ToolsController::class, 'getUom']);
    Route::get('/ToolsLike/{searchStr}', [ToolsController::class, 'getToolsLike']);
    Route::get('/ToolsLikeDesc/{searchStr}', [ToolsController::class, 'getToolsLikeDesc']);
    Route::get('/ToolTypeWise/{toolType}', [ToolsController::class, 'getToolTypeWise']);
    Route::get('/DamagedToolsStoreWise/{storeId}', [ToolsController::class, 'getDamagedToolsStoreWise']);
    Route::get('/ToolCategoryWise/{categoryId}', [ToolsController::class, 'getToolCategoryWise']);
    Route::get('/ToolStatusWise/{status}', [ToolsController::class, 'getToolStatusWise']);
    Route::get('/ToolCategoryId/{id}', [ToolsController::class, 'getToolCategory']);
    Route::get('/DistinctToolNamesByCategory/{categoryId}', [ToolsController::class, 'getDistinctToolNamesByCategory']);
    Route::get('/HeavyToolMovementHistory/{toolCode}', [ToolsController::class, 'getHeavyToolMovementHistory']);
    Route::get('/ToolsByToolName/{toolName}', [ToolsController::class, 'getToolsByToolName']);
    Route::get('/ToolsForPurchase/{categoryId}', [ToolsController::class, 'getToolsForPurchase']);
    Route::post('/ToolAdd', [ToolsController::class, 'store']);
    Route::post('/ToolImport', [ToolsController::class, 'ImportTools']);
    Route::post('/ToolQuantityInStore', [ToolsController::class, 'getToolQuantityInStore']);
    Route::post('/ToolCategoryAndStatusWise', [ToolsController::class, 'getToolCategoryAndStatusWise']);
    Route::patch('/ToolUpdate', [ToolsController::class, 'update']);
    Route::delete('/ToolDelete/{id}', [ToolsController::class, 'destroy']);

    /**
     * Stores Routes
     */
    Route::get('/AllStores', [StoresController::class, 'index']);
    Route::get('/SiteStores', [StoresController::class, 'getSiteStores']);
    Route::get('/WarehouseStores', [StoresController::class, 'getWarehouseStores']);
    Route::get('/WarehouseStoresForDepartment/{deptId}', [StoresController::class, 'getWarehouseStoresForDepartment']);
    Route::get('/RepairShops', [StoresController::class, 'getRepairStores']);
    Route::get('/Stores', [StoresController::class, 'getWarehouseAndSiteStores']); // Exclude repair stores
    Route::get('/StoresByDept', [StoresController::class, 'getStoresbydept']); // stores under dept to which the user belongs
    Route::get('/StoreLinkedToUser', [StoresController::class, 'getStoreLinkedToUser']);
    Route::get('/Store/{id}', [StoresController::class, 'show']);
    Route::post('/StoreAdd', [StoresController::class, 'store']);
    Route::patch('/StoreUpdate', [StoresController::class, 'update']);
    Route::patch('/toggleStoreActiveInactive/{id}', [StoresController::class, 'toggleActiveInactive']);

    /**
     * Inventory Routes
     */
    Route::get('/Inventories', [InventoryController::class, 'index']);
    Route::get('/AllToolsInventory', [InventoryController::class, 'getAllToolsInventory']);
    Route::get('/Inventory/{id}', [InventoryController::class, 'show']);
    Route::get('/InventoryByStore/{storeId}', [InventoryController::class, 'getInventoryByStore']);
    Route::get('/InventoryByToolType/{toolType}', [InventoryController::class, 'getInventoryByToolType']);
    Route::get('/PendingIndentItemsNotInInventory', [InventoryController::class, 'getPendingIndentItemsNotInInventory']);
    Route::get('/ToolsByStore/{storeId}', [InventoryController::class, 'getToolsByStore']);
    Route::get('InventoryAndCostByToolType/{toolType}', [InventoryController::class, 'getInventoryAndCostByToolType']);
    Route::get('ToolCallibrationCertificate/{toolId}', [InventoryController::class, 'getToolCallibrationCertificate']);
    Route::get('InventoryByToolNameInAllStores/{toolName}', [InventoryController::class, 'getInventoryByToolNameInAllStores']);
    Route::post('/InventoryByToolTypeAndStore', [InventoryController::class, 'getInventoryByToolTypeAndStore']);
    Route::post('/InventoryByToolTypeStoreAndNameSearchString', [InventoryController::class, 'getInventoryByToolTypeStoreAndNameSearchString']);
    Route::post('/InventoryByToolTypeStoreAndDescSearchString', [InventoryController::class, 'getInventoryByToolTypeStoreAndDescSearchString']);
    Route::post('/InventoryByStoreAndToolName', [InventoryController::class, 'getInventoryByStoreAndToolName']);
    Route::post('/InventoryForIndentItemsInStore', [InventoryController::class, 'getInventoryForIndentItemsInStore']);
    Route::post('/InventoryAddOpening', [InventoryController::class, 'store']);
    Route::patch('/InventoryUpdate', [InventoryController::class, 'update']);
    Route::post('/MarkToolAsDamaged', [InventoryController::class, 'markToolAsDamaged']);
    Route::post('/InUseAndSpareStock', [InventoryController::class, 'getInUseAndSpareStock']);
    Route::post('/ToolCalibrationIssue', [InventoryController::class, 'ToolCalibrationIssue']);
    Route::post('/ToolCalibrationReceipt', [InventoryController::class, 'ToolCalibrationReceipt']);
    Route::post('/OpeningInventoryForItemInStore', [InventoryController::class, 'getOpeningInventoryForItemInStore']);


    /**
     * Indent Routes
     */
    Route::get('/Indents', [IndentController::class, 'index']);
    Route::get('/Indent/{id}', [IndentController::class, 'show']);
    Route::get('/IndentByStatus/{status}', [IndentController::class, 'getIndentsByStatus']);
    Route::get('/IndentByStore/{storeId}', [IndentController::class, 'getIndentsByStore']);
    Route::get('/PendingIndentByStore/{storeId}', [IndentController::class, 'getPendingIndentByStore']);
    Route::get('/PendingIndentsNotOfOwnStore', [IndentController::class, 'getPendingIndentsNotOfOwnStore']);
    Route::get('/AllPendingIndents', [IndentController::class, 'getAllPendingIndents']);
    Route::get('/AllApprovedIndentsIdAndNumber', [IndentController::class, 'getAllApprovedIndentsIdAndNumber']);
    Route::get('/AllApprovedIndentsIdAndNumberNotOfOwnStore', [IndentController::class, 'getAllApprovedIndentsIdAndNumberNotOfOwnStore']);
    Route::get('IndentApproversList', [IndentController::class, 'getIndentApproversList']);
    Route::post('/IndentByStoreAndStatus', [IndentController::class, 'getIndentsByStoreAndStatus']);
    Route::get('/IndentItems/{id}', [IndentController::class, 'getIndentItems']);
    Route::get('/PendingIndentItems/{id}', [IndentController::class, 'getPendingIndentItems']);
    Route::get('/IndentItem/{id}', [IndentController::class, 'getIndentItem']);
    Route::post('/IndentAdd', [IndentController::class, 'store']);
    Route::post('/IndentItemAdd', [IndentController::class, 'storeIndentItem']);
    Route::patch('/IndentUpdate/{id}', [IndentController::class, 'update']);
    Route::patch('/IndentItemUpdate/{id}', [IndentController::class, 'updateIndentItem']);
    Route::post('/IndentApprove/{indentId}', [IndentController::class, 'approveIndent']);
    Route::patch('/IndentReject/{id}', [IndentController::class, 'rejectIndent']);
    Route::delete('/IndentDelete/{id}', [IndentController::class, 'destroy']);
    Route::delete('/IndentItemDelete/{id}', [IndentController::class, 'deleteIndentItem']);
    Route::get('/ToolNamesInIndent/{indentId}', [IndentController::class, 'getToolNamesInIndent']);
    Route::post('/IndentQtyForToolName', [IndentController::class, 'getIndentQtyForToolName']);
    Route::get('DepartmentOfIndent/{indentId}', [IndentController::class, 'getDepartmentOfIndent']);


    /**
     * Tool Transaction Routes
     */
    Route::get('/ToolTransactions', [ToolTransactionController::class, 'index']);
    Route::get('/ToolTransaction/{id}', [ToolTransactionController::class, 'show']);
    Route::get('/ToolIssueTransfer/{id}', [ToolTransactionController::class, 'showToolIssueTransfer']);
    Route::get('/ToolTransactionItems/{transactionId}', [ToolTransactionController::class, 'showToolTransactionItems']);
    Route::get('/ToolTransactionItem/{id}', [ToolTransactionController::class, 'showToolTransactionItem']);
    Route::get('/ToolTransactionRefDocId', [ToolTransactionController::class, 'getRefDocIdByTransactionType']);
    Route::get('/ToolTransactionByType/{type}', [ToolTransactionController::class, 'getToolTransactionByType']);
    Route::get('/PendingRefDocItems/{ref_doc_id}', [ToolTransactionController::class, 'getPendingRefDocItems']);
    Route::get('/ToolTransactionByStore/{storeId}', [ToolTransactionController::class, 'getToolTransactionByStore']);
    Route::get('/ToolTransactionByRefDoc/{refDocId}', [ToolTransactionController::class, 'getToolTransactionByRefDoc']);
    Route::get('/PendingToolTransactionByRefDoc/{refDocId}', [ToolTransactionController::class, 'getToolTransactionByRefDoc']);
    Route::get('/ToolTransactionOnTransitByRefDoc/{refDocId}', [ToolTransactionController::class, 'getToolTransactionOnTransitByRefDoc']);
    Route::get('/OnTransitReturnByRefDoc/{refDocId}', [ToolTransactionController::class, 'getOnTransitReturnByRefDoc']);
    Route::get('/printReturnableChallan/{id}', [ToolTransactionController::class, 'printReturnableChallan']);
    Route::post('/IndentItemInventoryDetail', [ToolTransactionController::class, 'getIndentItemInventoryDetail']);
    Route::post('/IndentPendingItemInventoryDetail', [ToolTransactionController::class, 'getIndentPendingItemInventoryDetail']);
    Route::post('/ToolTransactionByTypeStoreStatusDate', [ToolTransactionController::class, 'getToolTransactionByTypeStoreStatusDate']);
    Route::post('/ToolTransactionAdd', [ToolTransactionController::class, 'storeToolTransaction']);
    Route::post('/ToolIssueTransferAdd', [ToolTransactionController::class, 'storeToolIssueTransfer']);
    Route::post('/ToolTransactionReceiptAdd', [ToolTransactionController::class, 'storeToolTransactionReceipt']);
    Route::post('/ToolTransactionItemAdd', [ToolTransactionController::class, 'storeToolTransactionItem']);
    Route::post('/IssueToolsInUse', [ToolTransactionController::class, 'issueToolsInUse']);
    Route::patch('/ToolTransactionUpdate/{id}', [ToolTransactionController::class, 'update']);
    Route::patch('/ToolTransactionItemUpdate', [ToolTransactionController::class, 'updateToolTransactionItem']);
    Route::patch('/ToolTransactionOnTransit/{id}', [ToolTransactionController::class, 'setToolTransactionOnTransit']);
    Route::delete('/ToolTransactionDelete/{id}', [ToolTransactionController::class, 'destroy']);
    Route::delete('/ToolTransactionItemDelete', [ToolTransactionController::class, 'deleteToolTransactionItem']);
    Route::get('/WarehouseStoresForIssue/{indentId}', [ToolTransactionController::class, 'getWarehouseStoresForIssue']);
    Route::get('/SiteStoresForTransfer/{indentId}', [ToolTransactionController::class, 'getSiteStoresForTransfer']);


    Route::get('/ToolTransactionByStoreAndDate/{storeId}/{date}', [ToolTransactionController::class, 'getToolTransactionByStoreAndDate']);
    Route::get('/ToolTransactionByStoreAndDateRange/{storeId}/{startDate}/{endDate}', [ToolTransactionController::class, 'getToolTransactionByStoreAndDateRange']);
    Route::get('/ToolTransactionByStoreAndDateRangeWithStatus/{storeId}/{startDate}/{endDate}/{status}', [ToolTransactionController::class, 'getToolTransactionByStoreAndDateRangeWithStatus']);
    Route::get('/ToolTransactionByUser/{userId}', [ToolTransactionController::class, 'getToolTransactionByUser']);
    Route::get('/ToolTransactionByDate/{date}', [ToolTransactionController::class, 'getToolTransactionByDate']);
    Route::get('/ToolTransactionByStatus/{status}', [ToolTransactionController::class, 'getToolTransactionByStatus']);
    Route::get('/ToolTransactionByTransactionCode/{transactionCode}', [ToolTransactionController::class, 'getToolTransactionByTransactionCode']);


    /**
     * Dashboard Routes
     */
    Route::get('/HeavyToolsOverview', [OverviewController::class, 'heavyToolsOverview']);
    Route::get('/ToolsOverview', [OverviewController::class, 'toolsOverview']);
    Route::get('/ConsumableOverview', [OverviewController::class, 'consumableOverview']);
    Route::get('/ConsumableOverview', [OverviewController::class, 'consumableOverview']);
    Route::get('/InvSumQtyByStore/{storeType}', [OverviewController::class, 'getInvSumQtyByStore']);
    Route::get('/InvSummaryByStore_ok/{storeType}', [OverviewController::class, 'getInvSummaryByStore_ok']);
    Route::get('/InvValueSummaryByStore/{toolType}', [OverviewController::class, 'getInvValueSummaryByStore']);
    Route::get('/PendingIndentsCnt', [ActionRequiredController::class, 'pendingIndentsCnt']);
    Route::get('/ApprovedIndentsCnt', [ActionRequiredController::class, 'approvedIndentsCnt']);
    Route::get('/RejectedIndentsCnt', [ActionRequiredController::class, 'rejectedIndentsCnt']);
    Route::get('/PendingDocumentsCnt', [ActionRequiredController::class, 'pendingDocumentsCnt']);
    Route::get('/OntransitDocumentsCnt', [ActionRequiredController::class, 'ontransitDocumentsCnt']);
});
