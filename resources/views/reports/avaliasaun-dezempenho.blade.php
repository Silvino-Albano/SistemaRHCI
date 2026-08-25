@extends('layouts.app')
@section('title', 'Relatóriu Avaliasaun Dezempeñu')
@section('page-title', 'Relatóriu Avaliasaun Dezempeñu')
@section('page-subtitle', 'Gráfiku no lista kompletu AD organizasaun tomak')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-star-fill" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu Avaliasaun Dezempeñu</h1>
        <p class="text-muted mb-0">Tinan {{ $year }} — {{ $evaluations->count() }} avaliasaun</p>
      </div>
    </div>
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <section class="panel mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
      <div class="col-md-3">
        <label class="form-label small">Tinan</label>
        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
          @foreach($years as $y)
            <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
          @endforeach
          <option value="{{ now()->year }}" @selected($year == now()->year)>{{ now()->year }} (atuál)</option>
        </select>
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
        <label class="form-label small">Tipu</label>
        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="ordinaria" @selected($type == 'ordinaria')>Ordinária</option>
          <option value="extraordinaria" @selected($type == 'extraordinaria')>Extraordinária</option>
        </select>
      </div>
    </form>
  </section>

  <div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary"><div class="metric-label">Total Avaliasaun</div><div class="metric-value">{{ $evaluations->count() }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success"><div class="metric-label">Muito Bom</div><div class="metric-value">{{ $byClassification['muito_bom'] ?? 0 }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-danger"><div class="metric-label">Insuficiente</div><div class="metric-value">{{ $byClassification['insuficiente'] ?? 0 }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card" style="background:#f3f0fb;"><div class="metric-label">Progresaun Escalão</div><div class="metric-value">{{ $progressionCount }}</div></div>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-lg-4">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Distribuisaun tuir Klasifikasaun</h2></div>
        <div class="p-3"><canvas id="chartClassification" height="220"></canvas></div>
      </section>
    </div>
    <div class="col-lg-4">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Tendénsia Média Pontuasaun (tuir Tinan)</h2></div>
        <div class="p-3"><canvas id="chartTrend" height="220"></canvas></div>
      </section>
    </div>
    <div class="col-lg-4">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Distribuisaun tuir Diresaun</h2></div>
        <div class="p-3"><canvas id="chartDirecao" height="220"></canvas></div>
      </section>
    </div>
  </div>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Funsionáriu</th><th>Diresaun/Dep.</th><th class="text-center">Total</th><th class="text-center">Klasifikasaun</th><th>Avaliador</th><th class="text-center">Progresaun</th><th class="text-end">Aksaun</th></tr>
        </thead>
        <tbody>
          @forelse($evaluations as $ev)
            <tr>
              <td class="fw-semibold">{{ $ev->employee->full_name }}</td>
              <td>{{ $ev->employee->direcao->name ?? $ev->employee->department->name ?? '—' }}</td>
              <td class="text-center">{{ $ev->total_score }}/36</td>
              <td class="text-center"><span class="badge text-bg-{{ $ev->classificationColor() }}">{{ $ev->classificationLabel() }}</span></td>
              <td>{{ $ev->evaluator->full_name ?? '—' }}</td>
              <td class="text-center">
                @if($ev->triggered_progression)
                  <span class="badge" style="background:#7E57C2;color:#fff;">{{ $ev->escalao_before }}→{{ $ev->escalao_after }}</span>
                @else — @endif
              </td>
              <td class="text-end">
                <a href="{{ route('employees.show', $ev->employee_id) }}?tab=avaliasaun-dezempenho" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
                <a href="{{ route('employees.avaliasaun.pdf', [$ev->employee_id, $ev->id]) }}" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i></a>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Seidauk iha avaliasaun ba filtru ne'e.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartClassification'), {
  type: 'doughnut',
  data: {
    labels: ['Muito Bom', 'Bom', 'Suficiente', 'Insuficiente'],
    datasets: [{
      data: [{{ $byClassification['muito_bom'] ?? 0 }}, {{ $byClassification['bom'] ?? 0 }}, {{ $byClassification['suficiente'] ?? 0 }}, {{ $byClassification['insuficiente'] ?? 0 }}],
      backgroundColor: ['#2F6F5E', '#1D5CA6', '#D8A727', '#C0392B']
    }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('chartTrend'), {
  type: 'line',
  data: {
    labels: {!! json_encode($trend->pluck('year')) !!},
    datasets: [{
      label: 'Média Pontuasaun',
      data: {!! json_encode($trend->pluck('avg_score')) !!},
      borderColor: '#1D5CA6', backgroundColor: 'rgba(29,92,166,.1)', fill: true, tension: .3
    }]
  },
  options: { plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 36 } } }
});

new Chart(document.getElementById('chartDirecao'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($byDirecao->keys()) !!},
    datasets: [{ data: {!! json_encode($byDirecao->values()) !!}, backgroundColor: '#D8A727', borderRadius: 5 }]
  },
  options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { ticks: { precision: 0 } } } }
});
</script>
@endsection
