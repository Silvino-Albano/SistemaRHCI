<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('changedBy.employee')
            ->when($request->table, fn ($q) => $q->where('table_name', $request->table))
            ->when($request->action, fn ($q) => $q->where('action', $request->action))
            ->when($request->from, fn ($q) => $q->whereDate('changed_at', '>=', $request->from))
            ->when($request->to, fn ($q) => $q->whereDate('changed_at', '<=', $request->to))
            ->orderByDesc('changed_at')
            ->paginate(25)
            ->withQueryString();

        // Lista distinta ba dropdown filtru "table_name"
        $tables = DB::table('audit_log')->distinct()->orderBy('table_name')->pluck('table_name');

        return view('admin.audit-log.index', compact('logs', 'tables'));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('changedBy.employee');

        return view('admin.audit-log.show', compact('auditLog'));
    }
}
