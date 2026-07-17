@extends('layouts.app')
@section('title', 'Relatóriu')
@section('page-title', 'Relatóriu')
@section('page-subtitle', 'Relatóriu jerál — asesu Prezidente/Konsellu/Admin deit')
@section('content')
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="card-kpi" style="--tab-color:#1D5CA6;">
      <div class="kpi-label">Total Funsionáriu</div>
      <div class="kpi-value">{{ $summary['total_employees'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card-kpi" style="--tab-color:#122446;">
      <div class="kpi-label">Total Saláriu</div>
      <div class="kpi-value">${{ number_format($summary['total_salary'], 2) }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card-kpi" style="--tab-color:#D8A727;">
      <div class="kpi-label">Lisensa Pendente</div>
      <div class="kpi-value">{{ $summary['pending_leaves'] }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card-kpi" style="--tab-color:#C0392B;">
      <div class="kpi-label">Lisensa Aprovadu</div>
      <div class="kpi-value">{{ $summary['approved_leaves'] }}</div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-title mb-3">Funsionáriu tuir Diresaun</div>
  <table class="table hr-table mb-0">
    <thead><tr><th>Diresaun</th><th>Total Funsionáriu</th></tr></thead>
    <tbody>
      @forelse($byDirecao as $row)
        <tr><td>{{ $row->direcao->name ?? '—' }}</td><td>{{ $row->total }}</td></tr>
      @empty
        <tr><td colspan="2" class="text-center text-muted py-4">Seidauk iha dadus.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
