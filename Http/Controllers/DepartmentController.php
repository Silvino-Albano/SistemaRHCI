<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departamentos = Departamento::with(['direcao', 'head'])->withCount('employees')->orderBy('name')->get();
        $direcoes = Direcao::orderBy('name')->get();

        return view('departments.index', compact('departamentos', 'direcoes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:120|unique:departamentos,name',
            'code'       => 'required|string|max:20|unique:departamentos,code',
            'direcao_id' => 'required|exists:direcoes,id',
        ]);

        Departamento::create($validated);

        return back()->with('status', 'Departamentu foun kria ho susesu.');
    }
}
