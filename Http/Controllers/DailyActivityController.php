<?php

namespace App\Http\Controllers;

use App\Models\DailyActivity;
use Illuminate\Http\Request;

class DailyActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;
        $date = $request->date ?? today()->toDateString();

        $query = DailyActivity::with('employee')->whereDate('activity_date', $date);

        if ($user->isFuncionario()) {
            $query->where('employee_id', $employee->id);
        } elseif ($user->isXefeDepartamento()) {
            $query->whereHas('employee', fn ($e) => $e->where('department_id', $employee->department_id));
        } elseif ($user->isDiretor()) {
            $query->whereHas('employee', fn ($e) => $e->where('direcao_id', $employee->direcao_id));
        }
        // presidente / conselheiro / admin → hotu-hotu

        $activities = $query->orderBy('start_time')->paginate(20);

        return view('activities.index', compact('activities', 'date'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after_or_equal:start_time',
            'status'      => 'required|in:planu,hala\'o,remata,atrasadu',
        ]);

        DailyActivity::create([
            ...$validated,
            'employee_id'   => $request->user()->employee_id,
            'activity_date' => today(),
        ]);

        return back()->with('status', 'Atividade rejista ona.');
    }

    public function update(Request $request, DailyActivity $activity)
    {
        if ($activity->employee_id !== $request->user()->employee_id) {
            abort(403, 'Ita só bele edita atividade ita-nia rasik.');
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after_or_equal:start_time',
            'status'      => 'required|in:planu,hala\'o,remata,atrasadu',
        ]);

        $activity->update($validated);

        return back()->with('status', 'Atividade update ona.');
    }

    public function destroy(Request $request, DailyActivity $activity)
    {
        if ($activity->employee_id !== $request->user()->employee_id) {
            abort(403, 'Ita só bele hasai atividade ita-nia rasik.');
        }

        $activity->delete();

        return back()->with('status', 'Atividade hasai ona.');
    }
}
