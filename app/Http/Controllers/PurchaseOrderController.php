<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        return PurchaseOrder::with(['supplier', 'user', 'details'])->get();
    }

    public function store(Request $request)
    {
        $order = PurchaseOrder::create($request->all());
        return response()->json($order, 201);
    }

    public function show($id)
    {
        return PurchaseOrder::with('details')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $order = PurchaseOrder::findOrFail($id);
        $order->update($request->all());
        return $order;
    }

    public function destroy($id)
    {
        PurchaseOrder::destroy($id);
        return response()->json(null, 204);
    }
}