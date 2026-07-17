@extends('layouts.app')
@section('title', 'Departamentu')
@section('page-title', 'Departamentu')
@section('page-subtitle', 'Estrutura organizasaun')

@section('topbar-actions')
  @if(auth()->user()->isManagement())
  <button class="btn-emerald" data-bs-toggle="modal" data-bs-target="#addDeptModal">
    <i class="bi bi-plus-lg me-1"></i><span>Aumenta Departamentu</span>
  </button>
  @endif
@endsection

@section('content')
<div class="panel">
  <div class="panel-title mb-3">Departamentu Sira</div>
  <table class="table hr-table mb-0">
    <thead><tr><th>Naran</th><th>Kódigu</th><th>Diresaun</th><th>Xefe</th><th>Total Funsionáriu</th></tr></thead>
    <tbody>
      @forelse($departamentos as $dept)
        <tr>
          <td>{{ $dept->name }}</td>
          <td class="mono">{{ $dept->code }}</td>
          <td>{{ $dept->direcao->name ?? '—' }}</td>
          <td>{{ $dept->head->full_name ?? '—' }}</td>
          <td>{{ $dept->employees_count }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha departamentu.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if(auth()->user()->isManagement())
<div class="modal fade" id="addDeptModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('departments.store') }}">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Aumenta Departamentu</h5></div>
        <div class="modal-body">
          <div class="mb-3"><label>Naran</label><input name="name" class="form-control" required></div>
          <div class="mb-3"><label>Kódigu</label><input name="code" class="form-control" required></div>
          <div class="mb-3">
            <label>Diresaun</label>
            <select name="direcao_id" class="form-control" required>
              <option value="">-- Hili --</option>
              @foreach($direcoes as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer"><button class="btn-emerald" style="width:auto;">Rai</button></div>
      </form>
    </div>
  </div>
</div>
@endif
@endsection
