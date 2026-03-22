<?php
namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller {
    public function index() { return Medicine::with(['dosageForm','unit','therapeuticClass','manufacturer','supplier','location'])->get(); }
    public function store(Request $request) { return Medicine::create($request->all()); }
    public function show(Medicine $medicine) { return $medicine->load(['barcodes','batches']); }
    public function update(Request $request, Medicine $medicine) { $medicine->update($request->all()); return $medicine; }
    public function destroy(Medicine $medicine) { $medicine->delete(); return response()->json(null,204); }
}