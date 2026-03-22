<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        return AuditLog::with('user')->latest()->get();
    }

    public function show($id)
    {
        return AuditLog::with('user')->findOrFail($id);
    }
}