<?php
namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller {
    public function index() { return Batch::with(['medicine','location'])->get(); }
    public function store(Request $request) { return Batch::create($request->all()); }
    public function show(Batch $batch) { return $batch->load(['medicine','location']); }
    public function update(Request $request, Batch $batch) { $batch->update($request->all()); return $batch; }
    public function destroy(Batch $batch) { $batch->delete(); return response()->json(null,204); }
}