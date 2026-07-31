<?php

namespace App\Http\Controllers;

use App\Exports\ActivityMonthlyExport;
use App\Models\DailyActivity;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DailyActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;
        $date = $request->date ?? today()->toDateString();

        $query = DailyActivity::with('employee')->whereDate('activity_date', $date);
        $this->applyScope($query, $user, $employee);

        $activities = $query->orderBy('start_time')->paginate(20);

        return view('activities.index', [
            'activities'   => $activities,
            'date'         => $date,
            'canRegister'  => $this->withinRegistrationWindow(),
            'windowNotice' => $this->windowNotice(),
        ]);
    }

    /**
     * Relatóriu mensál compiladu — funsionáriu ida-ida (an-rasik ka
     * subordinadu, tuir permisaun) + indikador loron ne'ebé LAIHA rejistu.
     */
    public function monthly(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);

        // Hili funsionáriu: an-rasik ka (se manager) subordinadu ida
        $targetEmployeeId = $request->employee_id ?? $viewerEmployee->id;
        $targetEmployee = Employee::findOrFail($targetEmployeeId);

        // Verifika permisaun haree funsionáriu ne'e
        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $activities = DailyActivity::where('employee_id', $targetEmployee->id)
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', $monthNum)
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($a) => $a->activity_date->format('Y-m-d'));

        // Jera lista loron servisu (segunda-sexta) ba fulan ne'e, marka
        // "laiha rejistu" ba loron ne'ebé mamuk (ajuda kontrola/monitora)
        $calendar = $this->buildWorkCalendar($year, $monthNum, $activities);

        // Lista subordinadu (se manager) ba dropdown "hili funsionáriu"
        $subordinates = $this->subordinateOptions($user, $viewerEmployee);

        return view('activities.monthly', compact('calendar', 'targetEmployee', 'month', 'subordinates'));
    }

    public function exportExcel(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $targetEmployee = Employee::findOrFail($request->employee_id ?? $viewerEmployee->id);
        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $query = DailyActivity::where('employee_id', $targetEmployee->id)
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', $monthNum)
            ->orderBy('activity_date')->orderBy('start_time');

        $filename = 'atividade_' . $targetEmployee->employee_code . '_' . $month . '.xlsx';

        return Excel::download(new ActivityMonthlyExport($query), $filename);
    }

    public function exportPdf(Request $request)
    {
        $user = $request->user();
        $viewerEmployee = $user->employee;

        $month = $request->month ?? now()->format('Y-m');
        [$year, $monthNum] = explode('-', $month);
        $targetEmployee = Employee::with(["department","direcao"])->findOrFail($request->employee_id ?? $viewerEmployee->id);
        $this->authorizeViewing($user, $viewerEmployee, $targetEmployee);

        $activities = DailyActivity::where('employee_id', $targetEmployee->id)
            ->whereYear('activity_date', $year)
            ->whereMonth('activity_date', $monthNum)
            ->orderBy('activity_date')->orderBy('start_time')
            ->get()
            ->groupBy(fn ($a) => $a->activity_date->format('Y-m-d'));

        $calendar = $this->buildWorkCalendar($year, $monthNum, $activities);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.activity-monthly', [
            'calendar'       => $calendar,
            'targetEmployee' => $targetEmployee,
            'month'          => $month,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('atividade_' . $targetEmployee->employee_code . '_' . $month . '.pdf');
    }

    public function store(Request $request)
    {
        $this->guardRegistrationWindow();

        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after_or_equal:start_time',
            'status'      => "required|in:planu,hala'o,remata,atrasadu",
        ]);

        $employeeId = $request->user()->employee_id;

        $this->guardNoOverlap($employeeId, today(), $validated['start_time'] ?? null, $validated['end_time'] ?? null);

        DailyActivity::create([
            ...$validated,
            'employee_id'   => $employeeId,
            'activity_date' => today(), // sempre "ohin" — la bele manipula husi cliente
        ]);

        return back()->with('status', 'Atividade rejista ona.');
    }

    public function update(Request $request, DailyActivity $activity)
    {
        if ($activity->employee_id !== $request->user()->employee_id) {
            abort(403, 'Ita só bele edita atividade ita-nia rasik.');
        }

        $this->guardEditWindow($activity);

        $validated = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i|after_or_equal:start_time',
            'status'      => "required|in:planu,hala'o,remata,atrasadu",
        ]);

        $this->guardNoOverlap($activity->employee_id, $activity->activity_date, $validated['start_time'] ?? null, $validated['end_time'] ?? null, excludeId: $activity->id);

        $activity->update($validated);

        return back()->with('status', 'Atividade update ona.');
    }

    public function destroy(Request $request, DailyActivity $activity)
    {
        if ($activity->employee_id !== $request->user()->employee_id) {
            abort(403, 'Ita só bele hasai atividade ita-nia rasik.');
        }

        $this->guardEditWindow($activity);

        $activity->delete();

        return back()->with('status', 'Atividade hasai ona.');
    }

    /* ============================================================= */
    /* Helper privadu                                                 */
    /* ============================================================= */

    /**
     * Verifika atividade LOLOOS la sobre-eskreve (overlap) ho atividade seluk
     * husi funsionáriu hanesan, loron hanesan. Mesak valida se AMBAS rejistu
     * (foun no existente) iha start_time+end_time — se ida-idak laiha oras
     * (mesak título/deskrisaun sein oras), la iha buat atu kompara, entaun
     * la bloka (oras opsionál, hanesan antes).
     */
    protected function guardNoOverlap(int $employeeId, $date, ?string $startTime, ?string $endTime, ?int $excludeId = null): void
    {
        if (! $startTime || ! $endTime) {
            return; // sein oras kompletu — la bele/presiza verifika overlap
        }

        $query = DailyActivity::where('employee_id', $employeeId)
            ->whereDate('activity_date', $date)
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            // Interval overlap standard: existente.start < foun.end AND existente.end > foun.start
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $conflict = $query->first();

        if ($conflict) {
            $conflictStart = substr((string) $conflict->start_time, 0, 5);
            $conflictEnd = substr((string) $conflict->end_time, 0, 5);

            throw \Illuminate\Validation\ValidationException::withMessages([
                'start_time' => "Oras {$startTime}–{$endTime} sobre-eskreve ho atividade \"{$conflict->title}\" ({$conflictStart}–{$conflictEnd}) ne'ebé ona rejistadu iha loron hanesan.",
            ]);
        }
    }

    protected function applyScope($query, $user, $employee)
    {
        if ($user->isFuncionario()) {
            $query->where('employee_id', $employee->id);
        } elseif ($user->isXefeDepartamento()) {
            $query->whereHas('employee', fn ($e) => $e->where('department_id', $employee->headedDepartmentId()));
        } elseif ($user->isDiretor()) {
            $query->whereHas('employee', fn ($e) => $e->where('direcao_id', $employee->headedDirecaoId()));
        }
        // diretor_executivo / diretor_rh / presidente / conselheiro / fiskal_unico / admin → hotu-hotu
    }

    protected function authorizeViewing($user, $viewerEmployee, $targetEmployee)
    {
        if ($targetEmployee->id === $viewerEmployee->id) {
            return; // an-rasik, sempre permite
        }

        if ($user->isXefeDepartamento() && $targetEmployee->department_id === $viewerEmployee->department_id) {
            return;
        }
        if ($user->isDiretor() && $targetEmployee->direcao_id === $viewerEmployee->direcao_id) {
            return;
        }
        if ($user->isManagement() && ($user->isTopLevel() || $user->isAdmin())) {
            return; // presidente/conselheiro/fiskal_unico/diretor_rh/admin
        }

        abort(403, 'Ita la iha permisaun atu haree atividade funsionáriu ida-ne\'e.');
    }

    protected function subordinateOptions($user, $viewerEmployee)
    {
        if ($user->isXefeDepartamento()) {
            return Employee::where('department_id', $viewerEmployee->department_id)->orderBy('full_name')->get();
        }
        if ($user->isDiretor()) {
            return Employee::where('direcao_id', $viewerEmployee->direcao_id)->orderBy('full_name')->get();
        }
        if ($user->isManagement() && ($user->isTopLevel() || $user->isAdmin())) {
            return Employee::where('status', 'ativu')->orderBy('full_name')->get();
        }

        return collect([$viewerEmployee]);
    }

    protected function buildWorkCalendar(string $year, string $monthNum, $activitiesByDate): array
    {
        $start = Carbon::createFromDate((int) $year, (int) $monthNum, 1);
        $end = $start->copy()->endOfMonth();
        $workdays = config('daily_activity.workdays');

        $calendar = [];
        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            if (! in_array($day->dayOfWeekIso, $workdays)) {
                continue; // salta sábadu/domingu
            }

            $key = $day->format('Y-m-d');
            $holidayName = \App\Models\PublicHoliday::nameForDate($day);

            $calendar[] = [
                'date'         => $day->copy(),
                'activities'   => $activitiesByDate->get($key, collect()),
                'has_entry'    => $activitiesByDate->has($key),
                'is_future'    => $day->isFuture(),
                'holiday_name' => $holidayName,
                'is_holiday'   => $holidayName !== null,
            ];
        }

        return $calendar;
    }

    protected function withinRegistrationWindow(): bool
    {
        $now = now();

        if (! in_array($now->dayOfWeekIso, config('daily_activity.workdays'))) {
            return false;
        }

        if (\App\Models\PublicHoliday::nameForDate($now) !== null) {
            return false;
        }

        $start = $now->copy()->setTimeFromTimeString(config('daily_activity.start_time'));
        $end = $now->copy()->setTimeFromTimeString(config('daily_activity.end_time'));

        return $now->between($start, $end);
    }

    protected function windowNotice(): string
    {
        if ($this->withinRegistrationWindow()) {
            return '';
        }

        if (! in_array(now()->dayOfWeekIso, config('daily_activity.workdays'))) {
            return 'Ohin sábadu/domingu — rejistu atividade mesak loron servisu (segunda-sexta).';
        }

        if ($holidayName = \App\Models\PublicHoliday::nameForDate(now())) {
            return "Ohin feriadu nasionál ({$holidayName}) — la presiza rejistu atividade.";
        }

        return 'Ita liu husi oras servisu (' . config('daily_activity.start_time') . '–' .
            config('daily_activity.end_time') . ') — sistema taka ona ba rejistu atividade ohin.';
    }

    protected function guardRegistrationWindow(): void
    {
        if (! $this->withinRegistrationWindow()) {
            abort(422, $this->windowNotice() ?: 'Sistema taka ona ba rejistu atividade.');
        }
    }

    protected function guardEditWindow(DailyActivity $activity): void
    {
        if (! $activity->activity_date->isToday()) {
            abort(403, 'Ita só bele edita/hasai atividade husi loron OHIN deit — atividade husi loron kotuk "tranka" ona (ba integridade rejistu).');
        }

        $graceMinutes = config('daily_activity.edit_grace_minutes');
        if ($graceMinutes > 0 && $activity->created_at->diffInMinutes(now()) > $graceMinutes) {
            abort(403, "Oras edita liu ona ({$graceMinutes} minutu hafoin rejista).");
        }
    }
}
