<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FingerprintImportService;
use Illuminate\Http\Request;

class FingerprintImportController extends Controller
{
    public function index()
    {
        return view('admin.fingerprint-import.index');
    }

    public function store(Request $request, FingerprintImportService $service)
    {
        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx|max:10240',
        ]);

        try {
            $stats = $service->import(
                $request->file('file')->getRealPath(),
                $request->file('file')->getClientOriginalName(),
                $request->user()->employee_id
            );
        } catch (\Throwable $e) {
            return back()->with('importError', $e->getMessage());
        }

        return back()->with('importStats', $stats);
    }
}
