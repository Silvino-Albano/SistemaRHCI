<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PerformanceEvaluationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerformanceEvaluationConfigController extends Controller
{
    public function index(PerformanceEvaluationService $service)
    {
        $configs = $service->allConfigs();

        return view('admin.avaliasaun-config.index', compact('configs'));
    }

    public function create()
    {
        return view('admin.avaliasaun-config.form', ['config' => null]);
    }

    public function store(Request $request, PerformanceEvaluationService $service)
    {
        $validated = $this->validated($request);
        $service->createConfig($validated, $request->user()->employee_id);

        return redirect()->route('admin.avaliasaun-config.index')->with('status', 'Konfigurasaun foun kria ona.');
    }

    public function edit(int $id)
    {
        $config = DB::table('performance_evaluation_config')->find($id);
        abort_unless($config, 404);

        return view('admin.avaliasaun-config.form', compact('config'));
    }

    public function update(Request $request, int $id, PerformanceEvaluationService $service)
    {
        $validated = $this->validated($request);
        $service->updateConfig($id, $validated, $request->user()->employee_id);

        return redirect()->route('admin.avaliasaun-config.index')->with('status', 'Konfigurasaun atualiza ona.');
    }

    public function destroy(int $id, PerformanceEvaluationService $service)
    {
        $service->deleteConfig($id);

        return back()->with('status', 'Konfigurasaun hasai ona.');
    }

    public function setActive(int $id, PerformanceEvaluationService $service)
    {
        $service->setActiveConfig($id);

        return back()->with('status', 'Konfigurasaun ida-ne\'e agora ATIVU.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'label'                  => 'required|string|max:100',
            'muito_bom_min'          => 'required|integer|min:0|max:36',
            'bom_min'                => 'required|integer|min:0|max:36',
            'suficiente_min'         => 'required|integer|min:0|max:36',
            'muito_bom_streak_years' => 'required|integer|min:1|max:10',
            'bom_streak_years'       => 'required|integer|min:1|max:10',
            'is_active'              => 'nullable|boolean',
        ]);
    }
}
