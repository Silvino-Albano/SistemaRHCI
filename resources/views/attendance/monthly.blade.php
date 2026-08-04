@extends('layouts.app')
@section('title', 'Relatóriu Mensál Prezensa')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-calendar-week" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Relatóriu Mensál Prezensa</h1>
      <p class="text-muted mb-0">{{ $targetEmployee->full_name }} — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('attendance.export-pdf', ['employee_id' => $targetEmployee->id, 'month' => $month]) }}" target="_blank" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="{{ route('attendance.export-excel', ['employee_id' => $targetEmployee->id, 'month' => $month]) }}" class="btn btn-outline-success btn-sm">
      <i class="bi bi-file-earmark-excel"></i> Excel
    </a>
  </div>
</div>

<section class="panel mb-3">
  <form method="GET" class="row g-2 align-items-end p-3">
    @if($subordinates->count() > 1)
      <div class="col-md-4">
        <label class="form-label small">Funsionáriu</label>
        <select name="employee_id" class="form-select form-select-sm" onchange="this.form.submit()">
          @foreach($subordinates as $s)
            <option value="{{ $s->id }}" @selected($s->id == $targetEmployee->id)>{{ $s->full_name }}</option>
          @endforeach
        </select>
      </div>
    @endif
    <div class="col-md-3">
      <label class="form-label small">Fulan</label>
      <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" onchange="this.form.submit()">
    </div>
  </form>
</section>

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-2">
    <div class="metric-card metric-primary">
      <div class="metric-label">Total Oras</div>
      <div class="metric-value">{{ $summary['total_hours'] }}h</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="metric-card metric-info" style="background:#f3f0fb;">
      <div class="metric-label">Oras Extra</div>
      <div class="metric-value">{{ $summary['total_overtime_hours'] }}h</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="metric-card metric-warning">
      <div class="metric-label">Loron Atrasadu</div>
      <div class="metric-value">{{ $summary['total_late'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="metric-card metric-warning">
      <div class="metric-label">Loron Sai Sedu</div>
      <div class="metric-value">{{ $summary['total_early_leave'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-2">
    <div class="metric-card metric-danger">
      <div class="metric-label">Loron Falta</div>
      <div class="metric-value">{{ $summary['total_absent'] }}</div>
    </div>
  </div>
</div>

<section class="panel">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead>
        <tr>
          <th style="width:110px;">Data</th>
          <th style="width:90px;">Loron</th>
          <th>Sesaun / Ora Scan</th>
          <th style="width:100px;">Oras Servisu</th>
          <th style="width:180px;">Nota</th>
        </tr>
      </thead>
      <tbody>
        @foreach($calendar as $day)
          @if($day['is_holiday'])
            <tr class="table-secondary">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td colspan="3"><i class="bi bi-flag-fill text-muted"></i> Feriadu Nasionál — {{ $day['holiday_name'] }}</td>
            </tr>
          @elseif(! $day['has_entry'])
            <tr class="{{ $day['is_future'] ? '' : 'table-danger' }}">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td colspan="3">
                @if($day['is_future'])
                  <span class="text-muted">—</span>
                @else
                  <i class="bi bi-exclamation-triangle-fill"></i> LAIHA REJISTU (Falta)
                @endif
              </td>
            </tr>
          @else
            <tr class="{{ $day['is_weekend'] ? 'table-light' : '' }}">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td>
                @foreach($day['logs'] as $log)
                  <span class="badge text-bg-{{ $log->scan_type === 'tama' ? 'success' : 'secondary' }}">
                    {{ $log->sessionLabelText() }} {{ $log->scanned_at->format('H:i') }}
                  </span>
                @endforeach
              </td>
              <td>{{ $day['hours_worked'] }}h</td>
              <td>
                @if($day['is_weekend'])<span class="badge text-bg-purple" style="background:#7E57C2;">Oras Extra</span>@endif
                @if($day['is_late'])<span class="badge text-bg-warning">Atrasadu</span>@endif
                @if($day['is_early_leave'])<span class="badge text-bg-warning">Sai Sedu</span>@endif
              </td>
            </tr>
          @endif
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection
