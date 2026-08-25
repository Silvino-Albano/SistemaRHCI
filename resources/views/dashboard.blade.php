@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

  <div class="page-heading">
    <div class="page-heading-copy">
      <div>
        <p class="eyebrow mb-1">Dashboard</p>
        <h1 class="h3 mb-1">Bem-vindu Fali, {{ auth()->user()->name }}</h1>
        <p class="text-muted mb-0">{{ now()->translatedFormat('l, d \d\e F Y') }}</p>
      </div>
    </div>
    @if(auth()->user()->isManagement())
    <div class="heading-actions">
      <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus" aria-hidden="true"></i> Aumenta Funsionáriu
      </a>
    </div>
    @endif
  </div>

  <!-- KPI ROW -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary">
        <div class="metric-top">
          <span class="metric-icon"><i class="bi bi-people-fill"></i></span>
        </div>
        <div class="metric-label">Total Funsionáriu</div>
        <div class="metric-value">{{ $totalEmployees ?? 0 }}</div>
        <div class="metric-meta"><i class="bi bi-check-circle"></i> ativu</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning">
        <div class="metric-top">
          <span class="metric-icon"><i class="bi bi-calendar-check-fill"></i></span>
        </div>
        <div class="metric-label">Prezensa Ohin</div>
        <div class="metric-value">{{ $presentToday ?? 0 }}</div>
        <div class="metric-meta">{{ $attendanceRate ?? '0%' }} husi total</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-danger">
        <div class="metric-top">
          <span class="metric-icon"><i class="bi bi-envelope-open-fill"></i></span>
        </div>
        <div class="metric-label">Lisensa Pendente</div>
        <div class="metric-value">{{ $pendingLeaveCount ?? 0 }}</div>
        <div class="metric-meta">presiza revisa</div>
      </div>
    </div>
    @if($canViewPayroll ?? false)
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success">
        <div class="metric-top">
          <span class="metric-icon"><i class="bi bi-cash-coin"></i></span>
        </div>
        <div class="metric-label">Saláriu Mensál</div>
        <div class="metric-value">${{ $payrollDue ?? '0.00' }}</div>
        <div class="metric-meta">{{ $payrollDue ? 'saláriu ita-nian' : 'seidauk rejistadu' }}</div>
      </div>
    </div>
    @endif
  </div>

  <!-- CHART + ATIVIDADE -->
  <div class="row g-3 mb-4">
    <div class="col-lg-8">
      <section class="panel h-100">
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-bar-chart" aria-hidden="true"></i><span>Funsionáriu tuir Departamentu</span></h2>
            <p class="text-muted mb-0">Distribuisaun total {{ $totalEmployees ?? 0 }} funsionáriu ativu</p>
          </div>
        </div>
        @php $maxCount = collect($chartData ?? [1])->max() ?: 1; @endphp
        <div class="chart-bars" style="grid-template-columns: repeat({{ max(count($chartLabels ?? []), 1) }}, minmax(38px, 1fr));">
          @forelse(($chartLabels ?? []) as $i => $label)
            <div class="chart-column">
              <span style="--bar-size: {{ max((($chartData[$i] ?? 0) / $maxCount) * 100, 6) }}%;"></span>
              <small>{{ $label }} ({{ $chartData[$i] ?? 0 }})</small>
            </div>
          @empty
            <p class="text-muted">Seidauk iha dadus departamentu.</p>
          @endforelse
        </div>
      </section>
    </div>
    <div class="col-lg-4">
      <section class="panel h-100">
        <div class="panel-header">
          <div><h2 class="h5 mb-1 section-title"><i class="bi bi-activity" aria-hidden="true"></i><span>Atividade Rejente</span></h2></div>
        </div>
        <div class="activity-list">
          @forelse($activities ?? [] as $activity)
            <div class="activity-item">
              <span class="activity-dot" style="background:{{ $activity->color ?? '#1D5CA6' }};"></span>
              <div>
                <p class="mb-0 small">{!! $activity->text !!}</p>
                <p class="mb-0 text-muted" style="font-size:.75rem;">{{ $activity->created_at->diffForHumans() }}</p>
              </div>
            </div>
          @empty
            <p class="text-muted small mb-0">Seidauk iha atividade.</p>
          @endforelse
        </div>
      </section>
    </div>
  </div>

  @if(auth()->user()->isManagement())
  <div class="row g-3 mb-4">
    <div class="col-12">
      <section class="panel">
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up" aria-hidden="true"></i><span>Rating Atividade Diária — Organizasaun Tomak</span></h2>
            <p class="text-muted mb-0">Média porsentu funsionáriu ativu ho rejistu atividade, 6 fulan ikus liu.</p>
          </div>
        </div>
        <div class="chart-bars" style="grid-template-columns: repeat({{ count($activityRating) }}, minmax(60px, 1fr)); height:200px;">
          @foreach($activityRating as $m)
            <div class="chart-column">
              <span style="--bar-size: {{ max($m['rate'], 4) }}%; background: linear-gradient(180deg, {{ $m['rate'] >= 80 ? '#1D5CA6, #0f766e' : ($m['rate'] >= 50 ? '#D8A727, #b8860b' : '#dc2626, #991b1b') }});"></span>
              <small>{{ $m['label'] }}<br>{{ $m['rate'] }}%</small>
            </div>
          @endforeach
        </div>
      </section>
    </div>
  </div>
  @endif

  <!-- EMPLOYEE CARDS -->
  <h2 class="h6 text-uppercase text-muted mb-3">Funsionáriu Sira — Vista Rápida</h2>
  <div class="row g-3 mb-4">
    @foreach(($recentEmployees ?? []) as $emp)
      <div class="col-md-6 col-xl-4">
        <div class="panel p-3 d-flex align-items-center gap-2">
          <span class="avatar-img avatar-md d-flex align-items-center justify-content-center fw-semibold text-white"
                style="background:{{ $emp->color }};flex-shrink:0;">{{ $emp->initials }}</span>
          <div class="flex-grow-1">
            <p class="fw-semibold mb-0">{{ $emp->full_name }}</p>
            <p class="text-muted small mb-1">{{ $emp->position }} · {{ $emp->employee_code }}</p>
            <span class="badge text-bg-{{ $emp->status_class }}">{{ $emp->status_label }}</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- TABLE -->
  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Lista Funsionáriu</span></h2>
        <p class="text-muted mb-0">{{ $totalEmployees ?? 0 }} total · hatudu {{ ($employees ?? collect())->count() }} foun liu</p>
      </div>
      <a href="{{ route('employees.index') }}" class="btn btn-outline-primary btn-sm">Haree Hotu</a>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Naran</th><th>Departamentu</th><th>Kargu</th><th>Data Tama</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          @foreach(($employees ?? []) as $emp)
            <tr>
              <td class="d-flex align-items-center gap-2">
                <span class="avatar-img avatar-sm d-flex align-items-center justify-content-center fw-semibold text-white"
                      style="background:{{ $emp->color }};font-size:.7rem;">{{ $emp->initials }}</span>
                {{ $emp->full_name }}
              </td>
              <td>{{ $emp->unit_name }}</td>
              <td>{{ $emp->position }}</td>
              <td>{{ $emp->hired_at?->format('d/m/Y') }}</td>
              <td><span class="badge text-bg-{{ $emp->status_class }}">{{ $emp->status_label }}</span></td>
              <td class="text-end"><a href="{{ route('employees.show', $emp) }}" class="btn btn-light btn-sm"><i class="bi bi-three-dots"></i></a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

@endsection
