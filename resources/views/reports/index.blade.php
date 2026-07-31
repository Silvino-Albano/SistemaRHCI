@extends('layouts.app')
@section('title', 'Relatóriu')
@section('page-title', 'Relatóriu')
@section('page-subtitle', 'Relatóriu jerál — asesu Prezidente/Konsellu/Fiskal Único/Admin deit')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-bar-chart" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu</h1>
        <p class="text-muted mb-0">Rezumu jerál organizasaun.</p>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary">
        <div class="metric-label">Total Funsionáriu</div>
        <div class="metric-value">{{ $summary['total_employees'] }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary">
        <div class="metric-label">Total Saláriu</div>
        <div class="metric-value">${{ number_format($summary['total_salary'], 2) }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning">
        <div class="metric-label">Lisensa Pendente</div>
        <div class="metric-value">{{ $summary['pending_leaves'] }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success">
        <div class="metric-label">Lisensa Aprovadu</div>
        <div class="metric-value">{{ $summary['approved_leaves'] }}</div>
      </div>
    </div>
  </div>

  <section class="panel">
    <div class="panel-header">
      <div><h2 class="h5 mb-1 section-title"><i class="bi bi-diagram-3" aria-hidden="true"></i><span>Funsionáriu tuir Diresaun</span></h2></div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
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
  </section>
</div>
@endsection
