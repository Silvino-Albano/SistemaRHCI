@extends('layouts.app')
@section('title', 'Relatóriu Prezensa & Lisensa')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-calendar2-week" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Relatóriu Prezensa & Lisensa Mensál</h1>
      <p class="text-muted mb-0">Kompara prezensa, uza lisensa, no balansu kada funsionáriu.</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('reports.presenca-lisensa.export-pdf', request()->query()) }}" target="_blank" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="{{ route('reports.presenca-lisensa.export-excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
      <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
  </div>
</div>

<section class="panel mb-3">
  <form method="GET" class="row g-2 align-items-end p-3">
    <div class="col-md-3">
      <label class="form-label small">Fulan</label>
      <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm">
    </div>
    @if(auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
      <div class="col-md-3">
        <label class="form-label small">Diresaun</label>
        <select name="direcao_id" class="form-select form-select-sm">
          <option value="">-- Hotu-hotu --</option>
          @foreach($direcoes as $d)
            <option value="{{ $d->id }}" @selected(request('direcao_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Departamentu</label>
        <select name="department_id" class="form-select form-select-sm">
          <option value="">-- Hotu-hotu --</option>
          @foreach($departamentos as $d)
            <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
    @endif
    <div class="col-md-2">
      <button class="btn btn-primary btn-sm">Filtru</button>
    </div>
  </form>
</section>

@php
  $totalPresent = collect($report)->sum('present_days');
  $totalLeave = collect($report)->sum('leave_days');
  $totalAbsent = collect($report)->sum('absent_days');
  $lowBalanceCount = collect($report)->filter(fn($r) => $r['balance_total'] <= 3)->count();
@endphp

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-primary">
      <div class="metric-label">Total Loron Prezensa</div>
      <div class="metric-value">{{ $totalPresent }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-warning">
      <div class="metric-label">Total Loron Lisensa</div>
      <div class="metric-value">{{ $totalLeave }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-danger">
      <div class="metric-label">Total Loron Falta</div>
      <div class="metric-value">{{ $totalAbsent }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-danger">
      <div class="metric-label">Balansu Lisensa Baixu (≤3)</div>
      <div class="metric-value">{{ $lowBalanceCount }}</div>
    </div>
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
          <th class="text-center">Prezensa</th>
          <th class="text-center">Lisensa</th>
          <th class="text-center">Falta</th>
          <th class="text-center">Balansu Lisensa</th>
        </tr>
      </thead>
      <tbody>
        @forelse($report as $row)
          @php $emp = $row['employee']; @endphp
          <tr class="{{ $row['balance_total'] <= 3 ? 'table-danger' : '' }}">
            <td class="fw-semibold">{{ $emp->full_name }}</td>
            <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
            <td class="text-center">{{ $row['workdays'] }}</td>
            <td class="text-center">
              <span class="badge text-bg-{{ $row['present_days'] >= $row['workdays'] ? 'success' : 'warning' }}">{{ $row['present_days'] }}</span>
            </td>
            <td class="text-center">{{ $row['leave_days'] }}</td>
            <td class="text-center">
              @if($row['absent_days'] > 0)
                <span class="badge text-bg-danger">{{ $row['absent_days'] }}</span>
              @else
                <span class="badge text-bg-success">0</span>
              @endif
            </td>
            <td class="text-center">
              <span class="badge text-bg-{{ $row['balance_total'] <= 3 ? 'danger' : 'primary' }}">{{ $row['balance_total'] }}</span>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">Seidauk iha dadus.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
