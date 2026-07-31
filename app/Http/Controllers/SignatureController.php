<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SignatureController extends Controller
{
    public function edit(Request $request)
    {
        $employee = $request->user()->employee;

        return view('security.signature', compact('employee'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'signature' => 'required|image|mimes:png,jpg,jpeg|max:1024',
        ]);

        $employee = $request->user()->employee;

        $file = $request->file('signature');
        $base64 = base64_encode(file_get_contents($file->getRealPath()));
        $mimeType = $file->getMimeType();

        $employee->saveSignatureBase64($base64, $mimeType);

        return back()->with('status', 'Asinatura digital rai ho susesu.');
    }

    public function destroy(Request $request)
    {
        $employee = $request->user()->employee;

        \Illuminate\Support\Facades\DB::table('employee_signatures')->where('employee_id', $employee->id)->delete();

        return back()->with('status', 'Asinatura digital hasai ona.');
    }
}
