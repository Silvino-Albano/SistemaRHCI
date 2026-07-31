@extends('layouts.app')
@section('title', 'Grau & Escalão')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-diagram-2" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Parâmetru Grau & Escalão</h1>
      <p class="text-muted mb-0">Estatutu Funsaun Públika — kategoria Grau A-G, Escalão 1-7.</p>
    </div>
  </div>
</div>

<div class="alert alert-info">
  <i class="bi bi-info-circle"></i> Grau <strong>A-B</strong> = Técniku Superiór · Grau <strong>C-D</strong> = Técniku Profisionál · Grau <strong>E-G</strong> = Técniku Administrativu.
  Escalão (1-7) mesak muda ba funsionáriu tipu <strong>Permanente</strong> — Kontratadu/Kazuál/Ajente Administrasaun Públika hela iha Escalão 1.
</div>

<section class="panel">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Grau</th><th>Kategoria</th><th>Ordem</th><th>Deskrisaun</th><th>Total Funsionáriu</th><th class="text-end">Aksaun</th></tr></thead>
      <tbody>
        @foreach($grades as $grade)
          <tr>
            <td><span class="badge text-bg-primary" style="font-size:.9rem;">{{ $grade->code }}</span></td>
            <td>
              <select name="category" form="gradeForm{{ $grade->code }}" class="form-select form-select-sm" style="width:auto;">
                @foreach(['Técniku Superiór','Técniku Profisionál','Técniku Administrativu'] as $cat)
                  <option value="{{ $cat }}" @selected($grade->category === $cat)>{{ $cat }}</option>
                @endforeach
              </select>
            </td>
            <td>{{ $grade->sort_order }}</td>
            <td>
              <input type="text" name="description" form="gradeForm{{ $grade->code }}" class="form-control form-control-sm" value="{{ $grade->description }}" style="min-width:220px;">
            </td>
            <td>{{ $grade->employees_count }}</td>
            <td class="text-end">
              <button type="submit" form="gradeForm{{ $grade->code }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-check-lg"></i> Rai</button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>

{{-- Form invisível ida-ida ba kada Grau — konektadu ba input/button iha table liu husi atributu form="..." --}}
@foreach($grades as $grade)
  <form id="gradeForm{{ $grade->code }}" method="POST" action="{{ route('admin.grades.update', $grade->code) }}" class="d-none">
    @csrf @method('PUT')
    <input type="hidden" name="sort_order" value="{{ $grade->sort_order }}">
  </form>
@endforeach
@endsection
