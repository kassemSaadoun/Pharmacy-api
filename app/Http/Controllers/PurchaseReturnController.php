<?php

namespace App\Http\Controllers;

use App\Models\PurchaseReturn;
use Illuminate\Http\Request;

class PurchaseReturnController extends Controller
{
    public function index()
    {
        return PurchaseReturn::with(['supplier', 'user', 'details'])->get();
    }

    public function store(Request $request)
    {
        $return = PurchaseReturn::create($request->all());
        return response()->json($return, 201);
    }

    public function show($id)
    {
        return PurchaseReturn::with('details')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $return = PurchaseReturn::findOrFail($id);
        $return->update($request->all());
        return $return;
    }

    public function destroy($id)
    {
        PurchaseReturn::destroy($id);
        return response()->json(null, 204);
    }
}