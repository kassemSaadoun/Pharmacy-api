<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrderDetail;
use Illuminate\Http\Request;

class PurchaseOrderDetailController extends Controller
{
    public function index()
    {
        return PurchaseOrderDetail::with(['order', 'medicine'])->get();
    }

    public function store(Request $request)
    {
        $detail = PurchaseOrderDetail::create($request->all());
        return response()->json($detail, 201);
    }

    public function show($id)
    {
        return PurchaseOrderDetail::with(['order', 'medicine'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $detail = PurchaseOrderDetail::findOrFail($id);
        $detail->update($request->all());
        return $detail;
    }

    public function destroy($id)
    {
        PurchaseOrderDetail::destroy($id);
        return response()->json(null, 204);
    }
}