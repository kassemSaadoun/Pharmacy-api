<?php
namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller {
    public function index() { return Sale::with(['customer','paymentMethod','details'])->get(); }
    public function store(Request $request) { return Sale::create($request->all()); }
    public function show(Sale $sale) { return $sale->load(['details.medicine']); }
    public function update(Request $request, Sale $sale) { $sale->update($request->all()); return $sale; }
    public function destroy(Sale $sale) { $sale->delete(); return response()->json(null,204); }
}