@extends('layouts.app')
@section('title', 'Departamentu')
@section('page-title', 'Departamentu')
@section('page-subtitle', 'Estrutura organizasaun')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Departamentu</h1>
        <p class="text-muted mb-0">Estrutura organizasaun Conselho de Imprensa.</p>
      </div>
    </div>
    @if(auth()->user()->isManagement())
    <div class="heading-actions">
      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDeptModal">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Aumenta Departamentu
      </button>
    </div>
    @endif
  </div>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-building" aria-hidden="true"></i><span>Departamentu Sira</span></h2>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Naran</th><th>Kódigu</th><th>Diresaun</th><th>Xefe</th><th>Total Funsionáriu</th>
          @if(auth()->user()->isManagement())<th class="text-end">Aksaun</th>@endif
        </tr></thead>
        <tbody>
          @forelse($departamentos as $dept)
            <tr>
              <td class="fw-semibold">{{ $dept->name }}</td>
              <td>{{ $dept->code }}</td>
              <td>{{ $dept->direcao->name ?? '—' }}</td>
              <td>{{ $dept->head->full_name ?? '—' }}</td>
              <td><span class="badge text-bg-light text-dark">{{ $dept->employees_count }}</span></td>
              @if(auth()->user()->isManagement())
                <td class="text-end">
                  <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editDeptModal{{ $dept->id }}" title="Edita">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <form method="POST" action="{{ route('departments.destroy', $dept) }}" class="d-inline js-confirm-delete"
                        data-confirm-title="Hasai Departamentu?"
                        data-confirm-message="Departamentu '{{ $dept->name }}' sei hasai. {{ $dept->employees_count }} funsionáriu liga ba sei lakon atribuisaun departamentu (presiza atribui fila-fali)."
                        data-confirm-button="Sin, hasai">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hasai"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha departamentu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

@if(auth()->user()->isManagement())
<!-- MODAL AUMENTA -->
<div class="modal fade" id="addDeptModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('departments.store') }}">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Aumenta Departamentu</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Naran</label><input name="name" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Kódigu</label><input name="code" class="form-control" required></div>
          <div class="mb-3">
            <label class="form-label">Diresaun</label>
            <select name="direcao_id" class="form-select" required>
              <option value="">-- Hili --</option>
              @foreach($direcoes as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
          <button type="submit" class="btn btn-primary">Rai</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- MODAL EDITA (ida kada departamentu) -->
@foreach($departamentos as $dept)
<div class="modal fade" id="editDeptModal{{ $dept->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('departments.update', $dept) }}">
        @csrf @method('PUT')
        <div class="modal-header"><h5 class="modal-title">Edita Departamentu</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Naran</label><input name="name" class="form-control" value="{{ $dept->name }}" required></div>
          <div class="mb-3"><label class="form-label">Kódigu</label><input name="code" class="form-control" value="{{ $dept->code }}" required></div>
          <div class="mb-3">
            <label class="form-label">Diresaun</label>
            <select name="direcao_id" class="form-select" required>
              @foreach($direcoes as $d)<option value="{{ $d->id }}" @selected($dept->direcao_id === $d->id)>{{ $d->name }}</option>@endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Xefe Departamentu</label>
            <select name="head_employee_id" class="form-select">
              <option value="">-- Laiha --</option>
              @foreach($employees as $emp)
                <option value="{{ $emp->id }}" @selected($dept->head_employee_id === $emp->id)>{{ $emp->full_name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
@endif
@endsection
