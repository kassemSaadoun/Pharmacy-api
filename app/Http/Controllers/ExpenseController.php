<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        return Expense::with('user')->get();
    }

    public function store(Request $request)
    {
        $expense = Expense::create($request->all());
        return response()->json($expense, 201);
    }

    public function show($id)
    {
        return Expense::with('user')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        $expense->update($request->all());
        return $expense;
    }

    public function destroy($id)
    {
        Expense::destroy($id);
        return response()->json(null, 204);
    }
}