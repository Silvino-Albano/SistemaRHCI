@extends('layouts.app')
@section('title', 'Detallu Auditoria')
@section('page-title', 'Detallu Rejistu Auditoria')
@section('page-subtitle', $auditLog->table_name . ' #' . $auditLog->record_id)

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Detallu Auditoria</h1></div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('admin.audit-log.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Fila</a>
    </div>
  </div>

  <section class="panel mb-3">
    <div class="p-3">
      <p class="mb-1"><strong>Data/Ora:</strong> {{ $auditLog->changed_at->format('d/m/Y H:i:s') }}</p>
      <p class="mb-1"><strong>Tabela:</strong> {{ $auditLog->table_name }}</p>
      <p class="mb-1"><strong>Rekordu ID:</strong> {{ $auditLog->record_id }}</p>
      <p class="mb-1"><strong>Asaun:</strong> {{ $auditLog->action }}</p>
      <p class="mb-1"><strong>Muda husi:</strong> {{ $auditLog->changedBy->employee->full_name ?? 'Sistema' }}</p>
      <p class="mb-0"><strong>IP:</strong> {{ $auditLog->client_ip }}</p>
    </div>
  </section>

  <div class="row g-3">
    @if($auditLog->old_data)
      <div class="col-md-6">
        <section class="panel">
          <div class="panel-header"><div><h2 class="h6 mb-0">Dadus Antigu</h2></div></div>
          <pre class="p-3 mb-0 small" style="white-space:pre-wrap;background:#f8f9fa;">{{ json_encode($auditLog->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </section>
      </div>
    @endif
    @if($auditLog->new_data)
      <div class="col-md-6">
        <section class="panel">
          <div class="panel-header"><div><h2 class="h6 mb-0">Dadus Foun</h2></div></div>
          <pre class="p-3 mb-0 small" style="white-space:pre-wrap;background:#f8f9fa;">{{ json_encode($auditLog->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
        </section>
      </div>
    @endif
  </div>
</div>
@endsection
