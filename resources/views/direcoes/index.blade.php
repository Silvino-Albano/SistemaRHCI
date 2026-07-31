@extends('layouts.app')
@section('title', 'Diresaun')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Diresaun</h1>
      <p class="text-muted mb-0">Estrutura organizasaun nível liu boot — jere Diretor no kria Diresaun foun.</p>
    </div>
  </div>
  @if(auth()->user()->isAdmin() || auth()->user()->isDiretorExecutivo() || auth()->user()->isTopLevel())
  <div class="heading-actions">
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDirecaoModal">
      <i class="bi bi-plus-lg" aria-hidden="true"></i> Aumenta Diresaun
    </button>
  </div>
  @endif
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<section class="panel">
  <div class="panel-header">
    <div><h2 class="h5 mb-1 section-title"><i class="bi bi-building" aria-hidden="true"></i><span>Diresaun Sira</span></h2></div>
  </div>
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th>Naran</th><th>Kódigu</th><th>Diretor</th><th>Total Departamentu</th><th>Total Funsionáriu</th>
          @if(auth()->user()->isAdmin() || auth()->user()->isDiretorExecutivo() || auth()->user()->isTopLevel())<th class="text-end">Aksaun</th>@endif
        </tr>
      </thead>
      <tbody>
        @forelse($direcoes as $d)
          <tr>
            <td class="fw-semibold">{{ $d->name }}</td>
            <td>{{ $d->code }}</td>
            <td>
              @if($d->head)
                {{ $d->head->full_name }}
              @else
                <span class="badge text-bg-warning">Seidauk atribui</span>
              @endif
            </td>
            <td><span class="badge text-bg-light text-dark">{{ $d->departamentos_count }}</span></td>
            <td><span class="badge text-bg-light text-dark">{{ $d->employees_count }}</span></td>
            @if(auth()->user()->isAdmin() || auth()->user()->isDiretorExecutivo() || auth()->user()->isTopLevel())
              <td class="text-end">
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#editDirecaoModal{{ $d->id }}" title="Edita/Troka Diretor">
                  <i class="bi bi-pencil"></i>
                </button>
                <form method="POST" action="{{ route('direcoes.destroy', $d) }}" class="d-inline js-confirm-delete"
                      data-confirm-title="Hasai Diresaun?"
                      data-confirm-message="Diresaun '{{ $d->name }}' sei hasai. {{ $d->employees_count }} funsionáriu liga ba sei lakon atribuisaun diresaun."
                      data-confirm-button="Sin, hasai">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-outline-danger btn-sm" title="Hasai"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            @endif
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha diresaun.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

@if(auth()->user()->isAdmin() || auth()->user()->isDiretorExecutivo() || auth()->user()->isTopLevel())
<!-- MODAL AUMENTA -->
<div class="modal fade" id="addDirecaoModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('direcoes.store') }}">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Aumenta Diresaun Foun</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Naran Diresaun</label><input name="name" class="form-control" placeholder="ex: Direção de..." required></div>
          <div class="mb-3"><label class="form-label">Kódigu</label><input name="code" class="form-control" placeholder="ex: DXX" required></div>
          <div class="mb-3">
            <label class="form-label">Diretor</label>
            <select name="head_employee_id" class="form-select">
              <option value="">-- Laiha (atribui tuir mai) --</option>
              @foreach($employees as $emp)
                <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
              @endforeach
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

<!-- MODAL EDITA (ida kada diresaun) -->
@foreach($direcoes as $d)
<div class="modal fade" id="editDirecaoModal{{ $d->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="{{ route('direcoes.update', $d) }}">
        @csrf @method('PUT')
        <div class="modal-header"><h5 class="modal-title">Edita Diresaun — {{ $d->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-3"><label class="form-label">Naran</label><input name="name" class="form-control" value="{{ $d->name }}" required></div>
          <div class="mb-3"><label class="form-label">Kódigu</label><input name="code" class="form-control" value="{{ $d->code }}" required></div>
          <div class="mb-3">
            <label class="form-label">Diretor</label>
            <select name="head_employee_id" class="form-select">
              <option value="">-- Laiha --</option>
              @foreach($employees as $emp)
                <option value="{{ $emp->id }}" @selected($d->head_employee_id === $emp->id)>{{ $emp->full_name }}</option>
              @endforeach
            </select>
            <p class="text-muted small mt-1 mb-0">Troka Diretor iha ne'e — istória mudansa la rai automátiku iha nível diresaun (mesak "atuál"), maibé istória pozisaun funsionáriu rasik kontinua rai iha tab "Pozisaun" nia perfil.</p>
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
