<?php
namespace App\Http\Controllers;

use App\Models\TherapeuticClass;
use Illuminate\Http\Request;

class TherapeuticClassController extends Controller {
    public function index() { return TherapeuticClass::all(); }
    public function store(Request $request) { return TherapeuticClass::create($request->all()); }
    public function show(TherapeuticClass $therapeuticClass) { return $therapeuticClass; }
    public function update(Request $request, TherapeuticClass $therapeuticClass) { $therapeuticClass->update($request->all()); return $therapeuticClass; }
    public function destroy(TherapeuticClass $therapeuticClass) { $therapeuticClass->delete(); return response()->json(null,204); }
}