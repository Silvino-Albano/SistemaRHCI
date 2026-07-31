<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CivilServiceGrade;
use Illuminate\Http\Request;

class CivilServiceGradeController extends Controller
{
    public function index()
    {
        $grades = CivilServiceGrade::orderBy('sort_order')->get();

        $grades->each(function ($grade) {
            $grade->employees_count = \App\Models\Employee::where('grade_code', $grade->code)->count();
        });

        return view('admin.grades.index', compact('grades'));
    }

    public function update(Request $request, CivilServiceGrade $grade)
    {
        $validated = $request->validate([
            'category'    => 'required|string|max:60',
            'sort_order'  => 'required|integer|min:1|max:99',
            'description' => 'nullable|string',
        ]);

        $grade->update($validated);

        return back()->with('status', 'Parâmetru Grau ' . $grade->code . ' update ona.');
    }
}
