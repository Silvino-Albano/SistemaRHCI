@extends('layouts.app')
@section('title', 'Prosesu Disiplinár')
@section('page-title', 'Prosesu Disiplinár')
@section('page-subtitle', 'Rejista no monitora prosesu disiplinár funsionáriu')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-exclamation-octagon" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Prosesu Disiplinár</h1>
        <p class="text-muted mb-0">Rejista, investiga, no decide kazu disiplinár funsionáriu.</p>
      </div>
    </div>

    @unless(auth()->user()->isFuncionario())
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNewCase">
        <i class="bi bi-plus-circle"></i> Loke Kazu Foun
      </button>
    @endunless
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-list-check" aria-hidden="true"></i><span>Lista Kazu</span></h2>
        <p class="text-muted mb-0">Kazu ne'ebé ita bele haree tuir nível asesu ita-nian.</p>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Nu. Kazu</th>
            <th>Funsionáriu</th>
            <th>Tipu Infrasaun</th>
            <th>Data Loke</th>
            <th>Status</th>
            <th>Sansaun</th>
            <th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @forelse($cases as $case)
            @php
              $statusMap = [
                'aberta'             => ['secondary', 'Aberta'],
                'em_investigacao'    => ['warning', 'Em Investigasaun'],
                'defesa_apresentada' => ['warning', 'Defeza Apresentadu'],
                'parecer_drh'        => ['warning', 'Hein Parecer DRH'],
                'decidida'           => ['success', 'Decidida'],
                'recurso'            => ['info', 'Recursu'],
                'arquivada'          => ['secondary', 'Arquivadu'],
              ];
              [$cls, $label] = $statusMap[$case->status] ?? ['secondary', $case->status];
            @endphp
            <tr>
              <td class="fw-semibold">{{ $case->case_number }}</td>
              <td>{{ $case->employee->full_name ?? '—' }}</td>
              <td>{{ $case->infractionType->name ?? '—' }}</td>
              <td>{{ optional($case->opened_date)->format('d/m/Y') }}</td>
              <td><span class="badge text-bg-{{ $cls }}">{{ $label }}</span></td>
              <td>{{ $case->sanctionLabel() ?? '—' }}</td>
              <td class="text-end">
                <a href="{{ route('disciplinary.show', $case) }}" class="btn btn-light btn-sm" title="Detallu"><i class="bi bi-eye"></i></a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Seidauk iha prosesu disiplinár rejistadu.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-3">
      {{ $cases->links() }}
    </div>
  </section>
</div>

@unless(auth()->user()->isFuncionario())
<!-- MODAL: LOKE KAZU FOUN -->
<div class="modal fade" id="modalNewCase" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="{{ route('disciplinary.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Loke Prosesu Disiplinár Foun</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Funsionáriu <span class="text-danger">*</span></label>
          <select name="employee_id" class="form-select" required>
            <option value="">-- Hili Funsionáriu --</option>
            @foreach($employeesForSelect as $emp)
              <option value="{{ $emp->id }}">{{ $emp->full_name }} — {{ $emp->position }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Tipu Infrasaun <span class="text-danger">*</span></label>
          <select name="infraction_type_id" class="form-select" required>
            <option value="">-- Hili Tipu --</option>
            @foreach($infractionTypes as $type)
              <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->severityLabel() }})</option>
            @endforeach
          </select>
        </div>
        <div class="row g-2">
          <div class="col-md-4 mb-3">
            <label class="form-label">Data Loke</label>
            <input type="date" name="opened_date" class="form-control" value="{{ date('Y-m-d') }}">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Deskrisaun Fatu <span class="text-danger">*</span></label>
          <textarea name="description" class="form-control" rows="4" required placeholder="Deskreve fatu ne'ebé aontese, data, fatin, no testemuña se iha."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
        <button type="submit" class="btn btn-primary">Rejista Kazu</button>
      </div>
    </form>
  </div>
</div>
@endunless
@endsection
