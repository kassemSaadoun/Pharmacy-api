<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Pharmacy System
|--------------------------------------------------------------------------
| تم تقسيم الراوتات حسب الوحدات (Modules) لسهولة التنظيم والصيانة.
|
*/

/* ============================
   المرحلة الأولى — الجداول الأساسية
   ============================ */

Route::apiResource('users', App\Http\Controllers\UserController::class);
Route::apiResource('roles', App\Http\Controllers\RoleController::class);
Route::apiResource('permissions', App\Http\Controllers\PermissionController::class);

Route::apiResource('customers', App\Http\Controllers\CustomerController::class);
Route::apiResource('suppliers', App\Http\Controllers\SupplierController::class);
Route::apiResource('manufacturers', App\Http\Controllers\ManufacturerController::class);

Route::apiResource('therapeutic-classes', App\Http\Controllers\TherapeuticClassController::class);
Route::apiResource('dosage-forms', App\Http\Controllers\DosageFormController::class);
Route::apiResource('units', App\Http\Controllers\UnitController::class);
Route::apiResource('drug-locations', App\Http\Controllers\DrugLocationController::class);
Route::apiResource('payment-methods', App\Http\Controllers\PaymentMethodController::class);

Route::apiResource('medicines', App\Http\Controllers\MedicineController::class);
Route::apiResource('medicine-barcodes', App\Http\Controllers\MedicineBarcodeController::class);


/* ============================
   المرحلة الثانية — المخزون والمبيعات
   ============================ */

Route::apiResource('batches', App\Http\Controllers\BatchController::class);
Route::apiResource('inventory-transactions', App\Http\Controllers\InventoryTransactionController::class);

Route::apiResource('sales', App\Http\Controllers\SaleController::class);
Route::apiResource('sale-details', App\Http\Controllers\SaleDetailController::class);


/* ============================
   المرحلة الثالثة — المشتريات والمرتجعات
   ============================ */

Route::apiResource('purchase-orders', App\Http\Controllers\PurchaseOrderController::class);
Route::apiResource('purchase-order-details', App\Http\Controllers\PurchaseOrderDetailController::class);

Route::apiResource('purchase-returns', App\Http\Controllers\PurchaseReturnController::class);
Route::apiResource('purchase-return-details', App\Http\Controllers\PurchaseReturnDetailController::class);


/* ============================
   المرحلة الرابعة — بدون الوصفات والأطباء
   ============================ */

Route::apiResource('stock-adjustments', App\Http\Controllers\StockAdjustmentController::class);

Route::apiResource('sales-returns', App\Http\Controllers\SalesReturnController::class);
Route::apiResource('sales-return-details', App\Http\Controllers\SalesReturnDetailController::class);

Route::apiResource('expenses', App\Http\Controllers\ExpenseController::class);

Route::apiResource('audit-logs', App\Http\Controllers\AuditLogController::class)->only(['index', 'show']);