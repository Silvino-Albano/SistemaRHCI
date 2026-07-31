@extends('layouts.app')
@section('title', 'Relatóriu Mensál Atividade')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-calendar-month" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Relatóriu Mensál Atividade</h1>
      <p class="text-muted mb-0">{{ $targetEmployee->full_name }} — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('activities.export-pdf', ['employee_id' => $targetEmployee->id, 'month' => $month]) }}" target="_blank" class="btn btn-outline-danger btn-sm">
      <i class="bi bi-file-earmark-pdf"></i> PDF
    </a>
    <a href="{{ route('activities.export-excel', ['employee_id' => $targetEmployee->id, 'month' => $month]) }}" class="btn btn-outline-success btn-sm">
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

@php
  $totalDays = count($calendar);
  $holidayDays = collect($calendar)->filter(fn($d) => $d['is_holiday'])->count();
  $filledDays = collect($calendar)->filter(fn($d) => $d['has_entry'])->count();
  $missingDays = collect($calendar)->filter(fn($d) => ! $d['has_entry'] && ! $d['is_future'] && ! $d['is_holiday'])->count();
@endphp

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-primary">
      <div class="metric-label">Total Loron Servisu</div>
      <div class="metric-value">{{ $totalDays }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-success">
      <div class="metric-label">Loron Rejistadu</div>
      <div class="metric-value">{{ $filledDays }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-warning">
      <div class="metric-label">Feriadu Nasionál</div>
      <div class="metric-value">{{ $holidayDays }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-danger">
      <div class="metric-label">Loron LAIHA Rejistu</div>
      <div class="metric-value">{{ $missingDays }}</div>
    </div>
  </div>
</div>

<section class="panel">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th style="width:110px;">Data</th><th style="width:90px;">Loron</th><th>Atividade</th><th style="width:120px;">Ora</th><th style="width:100px;">Status</th></tr></thead>
      <tbody>
        @foreach($calendar as $day)
          @if($day['is_holiday'])
            <tr class="table-secondary">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td colspan="3"><i class="bi bi-flag-fill text-muted"></i> Feriadu Nasionál — {{ $day['holiday_name'] }}</td>
            </tr>
          @elseif($day['activities']->isEmpty())
            <tr class="{{ $day['is_future'] ? '' : 'table-danger' }}">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td colspan="3" class="{{ $day['is_future'] ? 'text-muted' : 'text-danger fw-semibold' }}">
                {{ $day['is_future'] ? '—' : 'LAIHA REJISTU' }}
              </td>
            </tr>
          @else
            @foreach($day['activities'] as $i => $act)
              <tr>
                @if($i === 0)
                  <td rowspan="{{ $day['activities']->count() }}">{{ $day['date']->format('d/m/Y') }}</td>
                  <td rowspan="{{ $day['activities']->count() }}">{{ $day['date']->translatedFormat('l') }}</td>
                @endif
                <td>{{ $act->title }}</td>
                <td>{{ $act->start_time }} - {{ $act->end_time }}</td>
                <td>
                  @php $cls = match($act->status){'remata'=>'success','atrasadu'=>'danger',default=>'warning'}; @endphp
                  <span class="badge text-bg-{{ $cls }}">{{ ucfirst($act->status) }}</span>
                </td>
              </tr>
            @endforeach
          @endif
        @endforeach
      </tbody>
    </table>
  </div>
</section>
@endsection
