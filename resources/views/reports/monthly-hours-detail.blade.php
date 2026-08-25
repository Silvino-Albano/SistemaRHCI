@extends('layouts.app')
@section('title', 'Kalkulasaun Oras — ' . $employee->full_name)
@section('page-title', 'Kalkulasaun Oras Servisu')
@section('page-subtitle', $employee->full_name . ' — ' . \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y'))
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">{{ $employee->full_name }}</h1>
        <p class="text-muted mb-0">{{ $employee->position }} — {{ $employee->department->name ?? $employee->direcao->name ?? '—' }}</p>
      </div>
    </div>
    <a href="{{ route('reports.monthly-hours', ['month' => $month]) }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Fila</a>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-primary"><div class="metric-label">Total Oras</div><div class="metric-value">{{ sprintf('%d:%02d', intdiv($total_minutes,60), $total_minutes%60) }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card" style="background:#f3f4f6;"><div class="metric-label">Target Oras</div><div class="metric-value">{{ sprintf('%d:%02d', intdiv($target_minutes,60), $target_minutes%60) }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card {{ $balance_minutes >= 0 ? 'metric-success' : 'metric-danger' }}">
        <div class="metric-label">Balansu</div>
        <div class="metric-value">{{ $balance_minutes >= 0 ? '+' : '-' }}{{ sprintf('%d:%02d', intdiv(abs($balance_minutes),60), abs($balance_minutes)%60) }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-warning"><div class="metric-label">Lisensa</div><div class="metric-value">{{ $leave_days }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-warning"><div class="metric-label">Atrasadu</div><div class="metric-value">{{ $atrasadu_days }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-danger"><div class="metric-label">Falta (OTL)</div><div class="metric-value">{{ $falta_days }}</div></div>
    </div>
  </div>

  @foreach($weeks as $wi => $weekDates)
    <section class="panel mb-3">
      <div class="panel-header"><h2 class="h6 mb-0">Semana {{ ['I','II','III','IV','V'][$wi] ?? ($wi+1) }} — Total: {{ sprintf('%d:%02d', intdiv($week_totals[$wi],60), $week_totals[$wi]%60) }}</h2></div>
      <div class="table-responsive">
        <table class="table table-sm mb-0">
          <thead><tr><th>Loron</th><th>Data</th><th>Rejistu (Dader / Tarde / Total)</th><th>Status</th></tr></thead>
          <tbody>
            @foreach($weekDates as $date)
              @php $key = $date->format('Y-m-d'); $day = $days[$key] ?? null; @endphp
              <tr class="{{ ($day['status'] ?? '') === 'falta' ? 'table-danger' : (($day['status'] ?? '') === 'atrasadu' ? 'table-warning' : '') }}">
                <td>{{ $date->translatedFormat('l') }}</td>
                <td>{{ $date->format('d/m/Y') }}</td>
                <td>{{ $day['cell'] ?? '—' }}</td>
                <td>
                  @if(($day['status'] ?? '') === 'falta')<span class="badge text-bg-danger">Falta (OTL)</span>
                  @elseif(($day['status'] ?? '') === 'atrasadu')<span class="badge text-bg-warning">Atrasadu</span>
                  @elseif(($day['status'] ?? '') === 'lisensa')<span class="badge text-bg-info">Lisensa</span>
                  @else<span class="badge text-bg-success">Presente</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @endforeach

  <section class="panel">
    <div class="panel-header"><h2 class="h6 mb-0">Justifikasaun (auto-jeradu)</h2></div>
    <div class="p-3">{{ $justification }}</div>
  </section>

</div>
@endsection
