@extends('layouts.app')
@section('title', 'Kalkulasaun Oras Servisu')
@section('page-title', 'Kalkulasaun Oras Servisu (Mensál)')
@section('page-subtitle', 'Automátiku — hanesan template DRH, bazeia import fingerprint')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Lista Kalkulasaun Oras Servisu</h1>
        <p class="text-muted mb-0">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }} — automátiku, mesmu formatu relatóriu DRH</p>
      </div>
    </div>
    <a href="{{ route('reports.monthly-hours.export-excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
      <i class="bi bi-file-earmark-excel"></i> Export Excel (Template Kompletu)
    </a>
  </div>

  <section class="panel mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
      <div class="col-md-3">
        <label class="form-label small">Fulan</label>
        <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" onchange="this.form.submit()">
      </div>
      <div class="col-md-3">
        <label class="form-label small">Diresaun</label>
        <select name="direcao_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          @foreach($direcoes as $d)
            <option value="{{ $d->id }}" @selected(request('direcao_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Departamentu</label>
        <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          @foreach($departamentos as $d)
            <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Nu.</th><th>Naran</th><th>Pozisaun</th><th>Diresaun/Departamentu</th><th class="text-end">Aksaun</th></tr></thead>
        <tbody>
          @forelse($employees as $emp)
            <tr>
              <td>{{ $emp->employee_code }}</td>
              <td class="fw-semibold">{{ $emp->full_name }}</td>
              <td>{{ $emp->position }}</td>
              <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
              <td class="text-end">
                <a href="{{ route('reports.monthly-hours.show', ['employee' => $emp->id, 'month' => $month]) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i> Haree</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha funsionáriu ho Fingerprint ID rejistadu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

</div>
@endsection
