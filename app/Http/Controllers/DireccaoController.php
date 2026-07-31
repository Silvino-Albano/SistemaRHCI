<?php

namespace App\Http\Controllers;

use App\Models\Direcao;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DireccaoController extends Controller
{
    public function index()
    {
        $direcoes = Direcao::with('head')
            ->withCount(['employees' => fn ($q) => $q->where('status', 'ativu')])
            ->withCount('departamentos')
            ->orderBy('name')
            ->get();

        $employees = Employee::where('status', 'ativu')->orderBy('full_name')->get();

        return view('direcoes.index', compact('direcoes', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:150|unique:direcoes,name',
            'code'             => 'required|string|max:20|unique:direcoes,code',
            'head_employee_id' => 'nullable|exists:employees,id',
        ]);

        Direcao::create($validated);

        return back()->with('status', 'Diresaun foun kria ho susesu.');
    }

    /**
     * Update — uza ida-ne'e bainhira Diretor troka (mudansa liderança) ka
     * atribui Diretor foun ba Diresaun ne'ebé seidauk iha.
     */
    public function update(Request $request, Direcao $direcao)
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:150', Rule::unique('direcoes', 'name')->ignore($direcao->id)],
            'code'             => ['required', 'string', 'max:20', Rule::unique('direcoes', 'code')->ignore($direcao->id)],
            'head_employee_id' => 'nullable|exists:employees,id',
        ]);

        $oldHead = $direcao->head?->full_name;
        $direcao->update($validated);
        $newHead = $direcao->fresh()->head?->full_name;

        $msg = 'Diresaun "' . $direcao->name . '" update ho susesu.';
        if ($oldHead !== $newHead) {
            $msg .= ' Diretor troka: ' . ($oldHead ?? '—') . ' → ' . ($newHead ?? '—') . '.';
        }

        return back()->with('status', $msg);
    }

    /**
     * Hasai diresaun — funsionáriu/departamentu ne'ebé liga ba NÁ lakon
     * (FK "ON DELETE SET NULL"), mesak la iha diresaun tan.
     */
    public function destroy(Direcao $direcao)
    {
        $totalEmployees = $direcao->employees()->count();
        $totalDepartamentos = $direcao->departamentos()->count();

        if ($totalDepartamentos > 0) {
            return back()->withErrors([
                'direcao' => 'La bele hasai — diresaun ne\'e sei iha ' . $totalDepartamentos . ' departamentu liga ba. Favor hasai/troka departamentu sira uluk.',
            ]);
        }

        $direcao->delete();

        return back()->with('status', 'Diresaun "' . $direcao->name . '" hasai ona.' .
            ($totalEmployees > 0 ? " {$totalEmployees} funsionáriu liga ba antes agora laiha diresaun — favor atribui fila-fali." : ''));
    }
}
