@extends('layouts.app')
@section('title', 'Auditoria')
@section('page-title', 'Auditoria')
@section('page-subtitle', 'Rastru mudansa dadus sistema tomak')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Auditoria</h1></div>
    </div>
  </div>

  <section class="panel mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
      <div class="col-md-3">
        <label class="form-label small">Tabela</label>
        <select name="table" class="form-select form-select-sm">
          <option value="">Hotu-hotu</option>
          @foreach($tables as $t)<option value="{{ $t }}" @selected(request('table') == $t)>{{ $t }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small">Asaun</label>
        <select name="action" class="form-select form-select-sm">
          <option value="">Hotu-hotu</option>
          @foreach(['INSERT','UPDATE','DELETE'] as $a)<option value="{{ $a }}" @selected(request('action') == $a)>{{ $a }}</option>@endforeach
        </select>
      </div>
      <div class="col-md-2"><label class="form-label small">Husi Data</label><input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm"></div>
      <div class="col-md-2"><label class="form-label small">To'o Data</label><input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm"></div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary btn-sm">Filtru</button>
        <a href="{{ route('admin.audit-log.index') }}" class="btn btn-outline-secondary btn-sm">Limpa</a>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Data/Ora</th><th>Tabela</th><th>Asaun</th><th>Muda husi</th><th>IP</th><th></th></tr></thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td>{{ $log->changed_at->format('d/m/Y H:i:s') }}</td>
              <td>{{ $log->table_name }}</td>
              <td>
                <span class="badge text-bg-{{ $log->action === 'DELETE' ? 'danger' : ($log->action === 'INSERT' ? 'success' : 'warning') }}">{{ $log->action }}</span>
              </td>
              <td>{{ $log->changedBy->employee->full_name ?? 'Sistema' }}</td>
              <td>{{ $log->client_ip }}</td>
              <td class="text-end"><a href="{{ route('admin.audit-log.show', $log) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a></td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha rejistu auditoria.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">{{ $logs->links() }}</div>
  </section>
</div>
@endsection
