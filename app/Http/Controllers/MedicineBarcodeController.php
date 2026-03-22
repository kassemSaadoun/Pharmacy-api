<?php
namespace App\Http\Controllers;

use App\Models\MedicineBarcode;
use Illuminate\Http\Request;

class MedicineBarcodeController extends Controller {
    public function index() { return MedicineBarcode::with('medicine')->get(); }
    public function store(Request $request) { return MedicineBarcode::create($request->all()); }
    public function show(MedicineBarcode $barcode) { return $barcode->load('medicine'); }
    public function update(Request $request, MedicineBarcode $barcode) { $barcode->update($request->all()); return $barcode; }
    public function destroy(MedicineBarcode $barcode) { $barcode->delete(); return response()->json(null,204); }
}