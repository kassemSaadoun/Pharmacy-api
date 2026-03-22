<?php

namespace App\Http\Controllers;

use App\Models\PurchaseReturnDetail;
use Illuminate\Http\Request;

class PurchaseReturnDetailController extends Controller
{
    public function index()
    {
        return PurchaseReturnDetail::with(['return', 'medicine', 'batch'])->get();
    }

    public function store(Request $request)
    {
        $detail = PurchaseReturnDetail::create($request->all());
        return response()->json($detail, 201);
    }

    public function show($id)
    {
        return PurchaseReturnDetail::with(['return', 'medicine', 'batch'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $detail = PurchaseReturnDetail::findOrFail($id);
        $detail->update($request->all());
        return $detail;
    }

    public function destroy($id)
    {
        PurchaseReturnDetail::destroy($id);
        return response()->json(null, 204);
    }
}