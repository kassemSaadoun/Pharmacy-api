<?php
namespace App\Http\Controllers;

use App\Models\SaleDetail;
use Illuminate\Http\Request;

class SaleDetailController extends Controller {
    public function index() { return SaleDetail::with(['sale','medicine'])->get(); }
    public function store(Request $request) { return SaleDetail::create($request->all()); }
    public function show(SaleDetail $saleDetail) { return $saleDetail->load(['sale','medicine']); }
    public function update(Request $request, SaleDetail $saleDetail) { $saleDetail->update($request->all()); return $saleDetail; }
    public function destroy(SaleDetail $saleDetail) { $saleDetail->delete(); return response()->json(null,204); }
}