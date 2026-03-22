<?php
namespace App\Http\Controllers;

use App\Models\DosageForm;
use Illuminate\Http\Request;

class DosageFormController extends Controller {
    public function index() { return DosageForm::all(); }
    public function store(Request $request) { return DosageForm::create($request->all()); }
    public function show(DosageForm $dosageForm) { return $dosageForm; }
    public function update(Request $request, DosageForm $dosageForm) { $dosageForm->update($request->all()); return $dosageForm; }
    public function destroy(DosageForm $dosageForm) { $dosageForm->delete(); return response()->json(null,204); }
}