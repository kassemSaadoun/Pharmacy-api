<?php
namespace App\Http\Controllers;

use App\Models\DrugLocation;
use Illuminate\Http\Request;

class DrugLocationController extends Controller {
    public function index() { return DrugLocation::all(); }
    public function store(Request $request) { return DrugLocation::create($request->all()); }
    public function show(DrugLocation $drugLocation) { return $drugLocation; }
    public function update(Request $request, DrugLocation $drugLocation) { $drugLocation->update($request->all()); return $drugLocation; }
    public function destroy(DrugLocation $drugLocation) { $drugLocation->delete(); return response()->json(null,204); }
}