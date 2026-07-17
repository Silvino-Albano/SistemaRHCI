@extends('layouts.app')
@section('title', 'Auditoria')
@section('page-title', 'Auditoria')
@section('page-subtitle', 'Rastru mudansa dadus sistema tomak')

@section('content')
<div class="panel mb-3">
  <form method="GET" class="row g-2 align-items-end">
    <div class="col-md-3">
      <label style="font-size:.78rem;">Tabela</label>
      <select name="table" class="form-control">
        <option value="">Hotu-hotu</option>
        @foreach($tables as $t)
          <option value="{{ $t }}" @selected(request('table') == $t)>{{ $t }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label style="font-size:.78rem;">Asaun</label>
      <select name="action" class="form-control">
        <option value="">Hotu-hotu</option>
        @foreach(['INSERT','UPDATE','DELETE'] as $a)
          <option value="{{ $a }}" @selected(request('action') == $a)>{{ $a }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-2">
      <label style="font-size:.78rem;">Husi Data</label>
      <input type="date" name="from" value="{{ request('from') }}" class="form-control">
    </div>
    <div class="col-md-2">
      <label style="font-size:.78rem;">To'o Data</label>
      <input type="date" name="to" value="{{ request('to') }}" class="form-control">
    </div>
    <div class="col-md-2">
      <button class="btn-emerald" style="width:auto;padding:9px 18px;">Filtru</button>
      <a href="{{ route('admin.audit-log.index') }}" class="btn btn-sm btn-outline-secondary">Limpa</a>
    </div>
  </form>
</div>

<div class="panel">
  <div class="table-responsive">
    <table class="table hr-table mb-0">
      <thead>
        <tr><th>Data/Ora</th><th>Tabela</th><th>Asaun</th><th>Muda husi</th><th>IP</th><th></th></tr>
      </thead>
      <tbody>
        @forelse($logs as $log)
          <tr>
            <td class="mono">{{ $log->changed_at->format('d/m/Y H:i:s') }}</td>
            <td class="mono">{{ $log->table_name }}</td>
            <td>
              <span class="status-pill status-{{ $log->action === 'DELETE' ? 'off' : ($log->action === 'INSERT' ? 'active' : 'leave') }}">
                {{ $log->action }}
              </span>
            </td>
            <td>{{ $log->changedBy->employee->full_name ?? 'Sistema' }}</td>
            <td class="mono">{{ $log->client_ip }}</td>
            <td><a href="{{ route('admin.audit-log.show', $log) }}"><i class="bi bi-eye"></i></a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha rejistu auditoria.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $logs->links() }}</div>
</div>
@endsection
