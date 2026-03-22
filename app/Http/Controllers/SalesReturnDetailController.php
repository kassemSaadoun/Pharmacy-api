<?php

namespace App\Http\Controllers;

use App\Models\SalesReturnDetail;
use Illuminate\Http\Request;

class SalesReturnDetailController extends Controller
{
    public function index()
    {
        return SalesReturnDetail::with(['return', 'medicine', 'batch'])->get();
    }

    public function store(Request $request)
    {
        $detail = SalesReturnDetail::create($request->all());
        return response()->json($detail, 201);
    }

    public function show($id)
    {
        return SalesReturnDetail::with(['return', 'medicine', 'batch'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $detail = SalesReturnDetail::findOrFail($id);
        $detail->update($request->all());
        return $detail;
    }

    public function destroy($id)
    {
        SalesReturnDetail::destroy($id);
        return response()->json(null, 204);
    }
}