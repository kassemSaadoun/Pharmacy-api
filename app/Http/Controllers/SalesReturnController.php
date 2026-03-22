<?php

namespace App\Http\Controllers;

use App\Models\SalesReturn;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    public function index()
    {
        return SalesReturn::with(['sale', 'customer', 'user', 'details'])->get();
    }

    public function store(Request $request)
    {
        $return = SalesReturn::create($request->all());
        return response()->json($return, 201);
    }

    public function show($id)
    {
        return SalesReturn::with(['sale', 'customer', 'user', 'details'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $return = SalesReturn::findOrFail($id);
        $return->update($request->all());
        return $return;
    }

    public function destroy($id)
    {
        SalesReturn::destroy($id);
        return response()->json(null, 204);
    }
}