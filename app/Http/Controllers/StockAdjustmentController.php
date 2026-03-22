<?php

namespace App\Http\Controllers;

use App\Models\StockAdjustment;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        return StockAdjustment::with(['medicine', 'batch', 'user'])->get();
    }

    public function store(Request $request)
    {
        $adjustment = StockAdjustment::create($request->all());
        return response()->json($adjustment, 201);
    }

    public function show($id)
    {
        return StockAdjustment::with(['medicine', 'batch', 'user'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $adjustment = StockAdjustment::findOrFail($id);
        $adjustment->update($request->all());
        return $adjustment;
    }

    public function destroy($id)
    {
        StockAdjustment::destroy($id);
        return response()->json(null, 204);
    }
}