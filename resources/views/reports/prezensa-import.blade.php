@extends('layouts.app')
@section('title', 'Relatóriu Prezensa (Import Fingerprint)')
@section('page-title', 'Relatóriu Prezensa (Import Fingerprint)')
@section('page-subtitle', 'Bazeia deit iha dadus import Excel fingerprint')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-fingerprint" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu Prezensa (Import Fingerprint)</h1>
        <p class="text-muted mb-0">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }} — mesak funsionáriu ho Fingerprint ID rejistadu</p>
      </div>
    </div>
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
            <option value="{{ $d->id }}" @selected($direcaoId == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Departamentu</label>
        <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          @foreach($departamentos as $d)
            <option value="{{ $d->id }}" @selected($departmentId == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
    </form>
  </section>

  @php
    $totalPresent = collect($report)->sum('present_days');
    $totalAbsent = collect($report)->sum('absent_days');
    $totalLate = collect($report)->sum('late_days');
    $totalEarly = collect($report)->sum('early_days');
  @endphp

  <div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success"><div class="metric-label">Total Loron Prezensa</div><div class="metric-value">{{ $totalPresent }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-danger"><div class="metric-label">Total Loron Falta</div><div class="metric-value">{{ $totalAbsent }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning"><div class="metric-label">Total Atrasadu</div><div class="metric-value">{{ $totalLate }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning"><div class="metric-label">Total Sai Sedu</div><div class="metric-value">{{ $totalEarly }}</div></div>
    </div>
  </div>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Funsionáriu</th>
            <th>Departamentu/Diresaun</th>
            <th class="text-center">Loron Servisu</th>
            <th class="text-center">Iha Dadus</th>
            <th class="text-center">Prezensa</th>
            <th class="text-center">Falta</th>
            <th class="text-center">Atrasadu</th>
            <th class="text-center">Sai Sedu</th>
            <th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @forelse($report as $row)
            @php $emp = $row['employee']; @endphp
            <tr>
              <td class="fw-semibold">{{ $emp->full_name }}</td>
              <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
              <td class="text-center">{{ $row['workdays'] }}</td>
              <td class="text-center">{{ $row['days_with_data'] }}</td>
              <td class="text-center"><span class="badge text-bg-success">{{ $row['present_days'] }}</span></td>
              <td class="text-center">
                @if($row['absent_days'] > 0)
                  <span class="badge text-bg-danger">{{ $row['absent_days'] }}</span>
                @else
                  <span class="badge text-bg-success">0</span>
                @endif
              </td>
              <td class="text-center">
                @if($row['late_days'] > 0)<span class="badge text-bg-warning">{{ $row['late_days'] }}</span>@else <span class="text-muted">0</span>@endif
              </td>
              <td class="text-center">
                @if($row['early_days'] > 0)<span class="badge text-bg-warning">{{ $row['early_days'] }}</span>@else <span class="text-muted">0</span>@endif
              </td>
              <td class="text-end">
                <a href="{{ route('reports.prezensa-import.detail', ['employee' => $emp->id, 'month' => $month]) }}" class="btn btn-light btn-sm"><i class="bi bi-eye"></i> Detallu</a>
              </td>
            </tr>
          @empty
            <tr><td colspan="9" class="text-center text-muted py-4">Seidauk iha funsionáriu ho Fingerprint ID rejistadu, ka seidauk iha dadus import.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

</div>
@endsection
