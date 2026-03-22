<?php
namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class InventoryTransactionController extends Controller {
    public function index() { return InventoryTransaction::with(['medicine','batch','supplier'])->get(); }
    public function store(Request $request) { return InventoryTransaction::create($request->all()); }
    public function show(InventoryTransaction $transaction) { return $transaction->load(['medicine','batch','supplier']); }
    public function update(Request $request, InventoryTransaction $transaction) { $transaction->update($request->all()); return $transaction; }
    public function destroy(InventoryTransaction $transaction) { $transaction->delete(); return response()->json(null,204); }
}