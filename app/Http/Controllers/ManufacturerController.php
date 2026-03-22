<?php
namespace App\Http\Controllers;

use App\Models\Manufacturer;
use Illuminate\Http\Request;

class ManufacturerController extends Controller {
    public function index() { return Manufacturer::all(); }
    public function store(Request $request) { return Manufacturer::create($request->all()); }
    public function show(Manufacturer $manufacturer) { return $manufacturer; }
    public function update(Request $request, Manufacturer $manufacturer) { $manufacturer->update($request->all()); return $manufacturer; }
    public function destroy(Manufacturer $manufacturer) { $manufacturer->delete(); return response()->json(null,204); }
}