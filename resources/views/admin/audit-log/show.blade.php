@extends('layouts.app')
@section('title', 'Detallu Auditoria')
@section('page-title', 'Detallu Rejistu Auditoria')
@section('page-subtitle', $auditLog->table_name . ' #' . $auditLog->record_id)

@section('content')
<div class="panel mb-3">
  <p><strong>Data/Ora:</strong> {{ $auditLog->changed_at->format('d/m/Y H:i:s') }}</p>
  <p><strong>Tabela:</strong> {{ $auditLog->table_name }}</p>
  <p><strong>Rekordu ID:</strong> {{ $auditLog->record_id }}</p>
  <p><strong>Asaun:</strong> {{ $auditLog->action }}</p>
  <p><strong>Muda husi:</strong> {{ $auditLog->changedBy->employee->full_name ?? 'Sistema' }}</p>
  <p><strong>IP:</strong> {{ $auditLog->client_ip }}</p>
</div>

<div class="row g-3">
  @if($auditLog->old_data)
    <div class="col-md-6">
      <div class="panel">
        <div class="panel-title mb-2">Dadus Antigu</div>
        <pre class="mono" style="font-size:.78rem;white-space:pre-wrap;background:var(--canvas);padding:12px;border-radius:8px;">{{ json_encode($auditLog->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
      </div>
    </div>
  @endif
  @if($auditLog->new_data)
    <div class="col-md-6">
      <div class="panel">
        <div class="panel-title mb-2">Dadus Foun</div>
        <pre class="mono" style="font-size:.78rem;white-space:pre-wrap;background:var(--canvas);padding:12px;border-radius:8px;">{{ json_encode($auditLog->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
      </div>
    </div>
  @endif
</div>

<a href="{{ route('admin.audit-log.index') }}" class="btn btn-outline-secondary mt-3">← Fila Bá Lista</a>
@endsection
