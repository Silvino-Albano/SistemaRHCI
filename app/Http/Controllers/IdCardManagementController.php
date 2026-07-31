<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use App\Models\Direcao;
use App\Models\Employee;
use App\Models\IdCard;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class IdCardManagementController extends Controller
{
    protected function scopedQuery(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $query = Employee::where('status', 'ativu')->with(['department', 'direcao', 'idCards' => fn ($q) => $q->where('status', 'ativu')->latest('issued_at')]);

        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $employee->headedDepartmentId());
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $employee->headedDirecaoId());
        }
        // diretor_rh/presidente/conselheiro/fiskal_unico/admin/funcionario_experiente → hotu-hotu

        $query->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id));
        $query->when($request->filled('direcao_id'), fn ($q) => $q->where('direcao_id', $request->direcao_id));
        $query->when($request->filled('status'), function ($q) use ($request) {
            if ($request->status === 'iha_card') {
                $q->whereHas('idCards', fn ($q2) => $q2->where('status', 'ativu'));
            } elseif ($request->status === 'seidauk_iha') {
                $q->whereDoesntHave('idCards', fn ($q2) => $q2->where('status', 'ativu'));
            }
        });

        return $query->orderBy('full_name')->get();
    }

    /** Pájina ID Card ÚNIKA — KPI + lista/search + preview live + download, hotu-hotu iha ida deit */
    public function index(Request $request)
    {
        $employees = $this->scopedQuery($request);

        $totalEmployees = $employees->count();
        $totalWithCard = $employees->filter(fn ($e) => $e->idCards->isNotEmpty())->count();
        $totalWithoutCard = $totalEmployees - $totalWithCard;

        $totalScans = \App\Models\AttendanceLog::whereIn('employee_id', $employees->pluck('id'))->count();

        return view('id-cards.index', compact(
            'totalEmployees', 'totalWithCard', 'totalWithoutCard', 'totalScans'
        ));
    }

    public function exportExcel(Request $request)
    {
        $employees = $this->scopedQuery($request);

        return Excel::download(new \App\Exports\IdCardStatusExport($employees), 'status_id_card_' . now()->format('Y-m-d') . '.xlsx');
    }

    /** AJAX — lista funsionáriu (search/filtru status) ba painel karuk — uza PAGINASAUN Laravel real */
    public function listData(Request $request)
    {
        $user = $request->user();
        $employee = $user->employee;

        $query = Employee::with(['role'])->where('status', '!=', 'terminadu');

        if ($user->isXefeDepartamento()) {
            $query->where('department_id', $employee->headedDepartmentId());
        } elseif ($user->isDiretor()) {
            $query->where('direcao_id', $employee->headedDirecaoId());
        }

        if ($request->filled('search')) {
            $query->where(fn ($q) => $q->where('full_name', 'ilike', '%' . $request->search . '%')
                ->orWhere('employee_code', 'ilike', '%' . $request->search . '%'));
        }

        if ($request->filled('status')) {
            $statusMap = ['Active' => 'ativu', 'Pending' => 'lisensa', 'Suspended' => 'inativu', 'Expired' => 'terminadu'];
            $query->where('status', $statusMap[$request->status] ?? $request->status);
        }

        $perPage = (int) $request->input('per_page', 15);
        $page = (int) $request->input('page', 1);

        $paginator = $query->orderBy('full_name')->paginate($perPage, ['*'], 'page', $page);

        $paginator->getCollection()->transform(fn ($e) => [
            'id'                 => $e->id,
            'press_card_number'  => $e->employee_code,
            'full_name'          => $e->full_name,
            'status'             => $this->mapStatusToLabel($e->status),
            'has_photo'          => $e->hasPhoto(),
            'has_signature'      => $e->hasSignature(),
        ]);

        return response()->json([
            'data'         => $paginator->items(),
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'from'         => $paginator->firstItem(),
            'to'           => $paginator->lastItem(),
        ]);
    }

    /** AJAX — dadus kompletu ba preview live (frente+kotuk kartaun) */
    public function preview(Request $request, Employee $employee)
    {
        $card = \App\Models\IdCard::ensureForEmployee($employee);

        return response()->json([
            'full_name'         => $employee->full_name,
            'job_title'         => $employee->position,
            'organization'      => 'Conselho de Imprensa de Timor-Leste',
            'municipality'      => $employee->department->name ?? $employee->direcao->name ?? '—',
            'gender'            => $employee->gender === 'M' ? 'Mane' : ($employee->gender === 'F' ? 'Feto' : '—'),
            'date_of_birth'     => $employee->birth_date?->format('d/m/Y') ?? '—',
            'press_card_number' => $card->card_number,
            'card_issue_date'   => $card->issued_at?->format('d/m/Y') ?? '—',
            'card_expiry_date'  => $card->expires_at?->format('d/m/Y') ?? '—',
            'photo_url'         => $employee->hasPhoto() ? $employee->photoDataUri() : null,
            'verify_url'        => route('id-cards.verify', $card->qr_code),
            'status'            => $this->mapStatusToLabel($employee->status),
            // Check-up dokumentu — uza atu husik download/print bloka iha frontend
            // se funsionáriu SEIDAUK iha foto/asinatura kompletu.
            'has_photo'         => $employee->hasPhoto(),
            'has_signature'     => $employee->hasSignature(),
            'complete_profile_url' => route('employees.show', $employee) . '?tab=foto-asinatura',
        ]);
    }

    protected function mapStatusToLabel(string $status): string
    {
        return match ($status) {
            'ativu'   => 'Active',
            'lisensa', 'folga' => 'Pending',
            'inativu' => 'Suspended',
            'terminadu' => 'Expired',
            default   => 'Pending',
        };
    }
}
