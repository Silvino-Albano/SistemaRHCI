@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Bem-vindu fila, ' . (auth()->user()->name ?? ''))

@section('topbar-actions')
  <button class="btn-emerald" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
    <i class="bi bi-plus-lg me-1"></i><span>Aumenta Funsionáriu</span>
  </button>
@endsection

@section('content')
<style>
  :root{
  --ink:#1B2430;
  --ink-soft:#242E3D;
  --ink-line:#33414F;
  --canvas:#F7F5F1;
  --paper:#FFFFFF;
  --emerald:#2F6F5E;
  --emerald-dark:#255A4C;
  --gold:#C9A227;
  --coral:#D65A4A;
  --text-main:#1E2530;
  --text-muted:#6B7280;
  --card-line:#E7E3DA;
  --radius:14px;
}
*{box-sizing:border-box;}
html,body{
  max-width:100%;
  overflow-x:hidden;
}
body{
  background:var(--canvas);
  color:var(--text-main);
  font-family:'Inter',sans-serif;
  font-size:14.5px;
}
h1,h2,h3,h4,.brand,.nav-section-label,.card-kpi .kpi-value{
  font-family:'Space Grotesk',sans-serif;
}
.mono{font-family:'IBM Plex Mono',monospace;}

/* ===== Sidebar ===== */
.sidebar{
  width:264px;
  min-height:100vh;
  background:var(--ink);
  position:fixed;
  top:0;left:0;bottom:0;
  display:flex;
  flex-direction:column;
  padding:22px 16px;
  z-index:1030;
  transition:transform .25s ease;
}
.brand{
  color:#fff;
  font-weight:700;
  font-size:1.25rem;
  display:flex;
  align-items:center;
  gap:10px;
  padding:0 8px 22px 8px;
  letter-spacing:.2px;
}
.brand .tab-mark{
  width:26px;height:26px;background:var(--gold);border-radius:6px 6px 6px 2px;
  display:flex;align-items:center;justify-content:center;color:var(--ink);font-size:13px;font-weight:700;
}
.nav-section-label{
  color:#7C8898;
  text-transform:uppercase;
  font-size:.68rem;
  letter-spacing:1.4px;
  font-weight:600;
  padding:16px 12px 8px;
}
.nav-tab{
  position:relative;
  display:flex;
  align-items:center;
  gap:12px;
  color:#B7C0CC;
  text-decoration:none;
  padding:10px 12px;
  border-radius:8px;
  font-size:.9rem;
  font-weight:500;
  margin-bottom:2px;
}
.nav-tab i{font-size:1.05rem;width:18px;text-align:center;}
.nav-tab:hover{background:var(--ink-soft);color:#fff;}
.nav-tab.active{
  background:var(--ink-soft);
  color:#fff;
}
.nav-tab.active::before{
  content:"";
  position:absolute;
  left:-16px;top:8px;bottom:8px;
  width:4px;
  background:var(--gold);
  border-radius:0 4px 4px 0;
}
.nav-tab .badge-count{
  margin-left:auto;
  background:var(--coral);
  color:#fff;
  font-size:.65rem;
  padding:2px 7px;
  border-radius:20px;
  font-weight:600;
}
.sidebar-footer{
  margin-top:auto;
  border-top:1px solid var(--ink-line);
  padding-top:14px;
  display:flex;
  align-items:center;
  gap:10px;
  color:#B7C0CC;
  font-size:.82rem;
}
.sidebar-footer .avatar-sm{
  width:34px;height:34px;border-radius:8px;
  background:var(--emerald);
  color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:.8rem;
}

/* ===== Main area ===== */
.main{
  margin-left:264px;
  padding:24px 30px 60px;
}
.topbar{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  justify-content:space-between;
  gap:14px;
  margin-bottom:26px;
}
.topbar-actions{
  display:flex;
  align-items:center;
  gap:10px;
  margin-left:auto;
}
.search-box{
  background:var(--paper);
  border:1px solid var(--card-line);
  border-radius:10px;
  padding:9px 14px;
  display:flex;
  align-items:center;
  gap:8px;
  color:var(--text-muted);
  max-width:340px;
  width:100%;
}
@media (max-width: 767px){
  .topbar-actions{margin-left:0;width:100%;justify-content:space-between;}
  .search-box{order:3;max-width:100%;margin-top:2px;}
  .btn-emerald span{display:none;}
  .btn-emerald{padding:9px 12px;}
}
.search-box input{
  border:none;outline:none;background:transparent;width:100%;font-size:.88rem;
}
.icon-btn{
  width:40px;height:40px;
  border-radius:10px;
  background:var(--paper);
  border:1px solid var(--card-line);
  display:flex;align-items:center;justify-content:center;
  color:var(--text-main);
  position:relative;
}
.icon-btn .dot{
  position:absolute;top:8px;right:9px;
  width:7px;height:7px;border-radius:50%;
  background:var(--coral);
  border:1.5px solid var(--paper);
}
.btn-emerald{
  background:var(--emerald);
  border:none;
  color:#fff;
  font-weight:600;
  font-size:.85rem;
  padding:9px 16px;
  border-radius:10px;
}
.btn-emerald:hover{background:var(--emerald-dark);color:#fff;}

.page-title{font-weight:700;font-size:1.55rem;color:var(--ink);margin-bottom:2px;}
.page-sub{color:var(--text-muted);font-size:.88rem;}

/* ===== KPI Cards — folder-tab signature ===== */
.card-kpi{
  background:var(--paper);
  border:1px solid var(--card-line);
  border-radius:var(--radius);
  padding:18px 20px 16px;
  position:relative;
  overflow:visible;
  height:100%;
}
.card-kpi::before{
  content:"";
  position:absolute;
  top:-9px;left:18px;
  width:46px;height:9px;
  background:var(--tab-color, var(--emerald));
  border-radius:6px 6px 0 0;
}
.card-kpi .kpi-icon{
  width:38px;height:38px;border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  color:#fff;font-size:1rem;margin-bottom:12px;
  background:var(--tab-color, var(--emerald));
}
.card-kpi .kpi-label{
  color:var(--text-muted);
  font-size:.78rem;
  font-weight:500;
  text-transform:uppercase;
  letter-spacing:.5px;
}
.card-kpi .kpi-value{
  font-size:1.7rem;
  font-weight:700;
  color:var(--ink);
  margin:2px 0 6px;
}
.kpi-trend{font-size:.78rem;font-weight:600;}
.kpi-trend.up{color:var(--emerald);}
.kpi-trend.down{color:var(--coral);}

/* ===== Panels ===== */
.panel{
  background:var(--paper);
  border:1px solid var(--card-line);
  border-radius:var(--radius);
  padding:20px 22px;
}
.panel-title{
  font-weight:700;
  font-size:1.02rem;
  color:var(--ink);
}
.panel-sub{color:var(--text-muted);font-size:.8rem;}

.legend-dot{width:9px;height:9px;border-radius:50%;display:inline-block;margin-right:6px;}

/* ===== Employee index cards ===== */
.emp-card{
  background:var(--paper);
  border:1px solid var(--card-line);
  border-radius:12px;
  padding:14px 16px;
  position:relative;
  display:flex;
  align-items:center;
  gap:12px;
}
.emp-card::after{
  content:"";
  position:absolute;
  right:16px;top:0;
  width:26px;height:8px;
  background:var(--canvas);
  border:1px solid var(--card-line);
  border-top:none;
  border-radius:0 0 6px 6px;
}
.emp-avatar{
  width:44px;height:44px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  color:#fff;font-weight:700;font-size:.85rem;
  flex-shrink:0;
}
.emp-name{font-weight:600;font-size:.88rem;color:var(--ink);}
.emp-role{font-size:.76rem;color:var(--text-muted);}
.status-pill{
  font-size:.68rem;
  font-weight:600;
  padding:3px 10px;
  border-radius:20px;
}
.status-active{background:#E5F1EC;color:var(--emerald-dark);}
.status-leave{background:#FBEFE0;color:#9A7415;}
.status-off{background:#F3E7E5;color:var(--coral);}

table.hr-table{font-size:.85rem;}
table.hr-table th{
  color:var(--text-muted);
  font-weight:600;
  font-size:.72rem;
  text-transform:uppercase;
  letter-spacing:.5px;
  border-bottom:1px solid var(--card-line);
  padding-bottom:10px;
}
table.hr-table td{
  padding:12px 8px;
  border-bottom:1px solid var(--card-line);
  vertical-align:middle;
}
table.hr-table tr:last-child td{border-bottom:none;}

.activity-item{display:flex;gap:12px;padding:11px 0;border-bottom:1px solid var(--card-line);}
.activity-item:last-child{border-bottom:none;padding-bottom:0;}
.activity-dot{
  width:8px;height:8px;border-radius:50%;margin-top:6px;flex-shrink:0;
}
.activity-text{font-size:.83rem;color:var(--text-main);}
.activity-time{font-size:.72rem;color:var(--text-muted);}

.sidebar-backdrop{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(15,20,28,.45);
  z-index:1020;
}
.sidebar-backdrop.show{display:block;}

@media (max-width: 991px){
  .sidebar{transform:translateX(-100%);}
  .sidebar.show{transform:translateX(0);}
  .main{margin-left:0;padding:18px 16px 40px;}
}

@media (max-width: 575px){
  .main{padding:14px 12px 32px;}
  .page-title{font-size:1.25rem;}
  .card-kpi .kpi-value{font-size:1.4rem;}
  table.hr-table{font-size:.78rem;}
}

/* ============================================================
   MODAL — Aumenta Funsionáriu (paleta institusionál Conselho Imprensa)
   Azul-marinhu #122446 / Azul #1D5CA6 / Dourado #D8A727 / Vermelhu #C0392B
   ============================================================ */
.ci-modal{
  border:none;
  border-radius:16px;
  overflow:hidden;
}
.ci-modal-header{
  background:linear-gradient(135deg, #122446 0%, #1D5CA6 100%);
  color:#fff;
  border-bottom:none;
  padding:18px 22px;
  position:relative;
}
.ci-modal-tab{
  width:10px;height:10px;
  border-radius:50%;
  background:#D8A727;
  display:inline-block;
  box-shadow:0 0 0 4px rgba(216,167,39,.25);
}
.ci-modal-header .modal-title{
  font-family:'Space Grotesk',sans-serif;
  font-weight:700;
  font-size:1.1rem;
  color:#fff;
}
.ci-modal-header::after{
  content:"";
  position:absolute;
  left:22px;bottom:0;
  width:52px;height:3px;
  background:#D8A727;
  border-radius:3px 3px 0 0;
}
.ci-modal-body{
  padding:24px 22px;
  background:var(--paper);
}
.ci-label{
  font-size:.78rem;
  font-weight:600;
  color:var(--text-main);
  margin-bottom:4px;
  display:block;
}
.ci-input{
  border:1px solid var(--card-line);
  border-radius:9px;
  font-size:.87rem;
  padding:9px 12px;
}
.ci-input:focus{
  border-color:#1D5CA6;
  box-shadow:0 0 0 .2rem rgba(29,92,166,.15);
}
.ci-input-addon{
  background:var(--canvas);
  border:1px solid var(--card-line);
  border-right:none;
  color:var(--text-muted);
  font-weight:600;
}
.ci-divider{
  border:none;
  border-top:1px dashed var(--card-line);
  margin:4px 0 2px;
}
.ci-photo-upload{
  width:110px;height:110px;
  border-radius:14px;
  border:2px dashed var(--card-line);
  background-color:var(--canvas);
  background-size:cover;
  background-position:center;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:6px;
  color:var(--text-muted);
  font-size:.7rem;
  font-weight:600;
  cursor:pointer;
  margin:0 auto;
  transition:border-color .15s ease;
}
.ci-photo-upload i{font-size:1.3rem;color:#1D5CA6;}
.ci-photo-upload:hover{border-color:#1D5CA6;}
.ci-photo-upload.has-photo{
  border-style:solid;
  color:transparent;
}
.ci-photo-upload.has-photo i,
.ci-photo-upload.has-photo span{display:none;}
.ci-modal-footer{
  border-top:1px solid var(--card-line);
  padding:16px 22px;
  background:var(--paper);
}
.ci-btn-cancel{
  background:transparent;
  border:1px solid var(--card-line);
  color:var(--text-muted);
  font-weight:600;
  font-size:.85rem;
  padding:9px 18px;
  border-radius:9px;
}
.ci-btn-cancel:hover{background:var(--canvas);color:var(--text-main);}
.ci-btn-submit{
  background:#1D5CA6;
  border:none;
  color:#fff;
  font-weight:600;
  font-size:.85rem;
  padding:9px 20px;
  border-radius:9px;
}
.ci-btn-submit:hover{background:#164a89;color:#fff;}
.ci-alert-error{
  background:#FBEAE8;
  border:1px solid #F1C4BE;
  color:#8A2C22;
  border-radius:9px;
  padding:10px 14px;
  font-size:.83rem;
}
.ci-field-error{
  color:#C0392B;
  font-size:.72rem;
  margin-top:4px;
}
</style>
  <!-- KPI ROW -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card-kpi" style="--tab-color:#1D5CA6;">
        <div class="kpi-icon"><i class="bi bi-people-fill"></i></div>
        <div class="kpi-label">Total Funsionáriu</div>
        <div class="kpi-value">{{ $totalEmployees ?? 0 }}</div>
        <div class="kpi-trend up"><i class="bi bi-arrow-up-short"></i>{{ $employeeGrowth ?? '0%' }} kompara fulan kotuk</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card-kpi" style="--tab-color:#D8A727;">
        <div class="kpi-icon"><i class="bi bi-calendar-check-fill"></i></div>
        <div class="kpi-label">Prezensa Ohin</div>
        <div class="kpi-value">{{ $presentToday ?? 0 }}</div>
        <div class="kpi-trend up"><i class="bi bi-arrow-up-short"></i>{{ $attendanceRate ?? '0%' }} husi total</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card-kpi" style="--tab-color:#C0392B;">
        <div class="kpi-icon"><i class="bi bi-envelope-open-fill"></i></div>
        <div class="kpi-label">Pedidu Lisensa Pendente</div>
        <div class="kpi-value">{{ $pendingLeaveCount ?? 0 }}</div>
        <div class="kpi-trend down"><i class="bi bi-arrow-down-short"></i>presiza revisa</div>
      </div>
    </div>
    @if($canViewPayroll ?? false)
    <div class="col-6 col-lg-3">
      <div class="card-kpi" style="--tab-color:#122446;">
        <div class="kpi-icon"><i class="bi bi-cash-coin"></i></div>
        <div class="kpi-label">Saláriu Tenke Selu</div>
        <div class="kpi-value">${{ $payrollDue ?? '0' }}</div>
        <div class="kpi-trend up">prosesu iha loron {{ $payrollDay ?? 28 }}</div>
      </div>
    </div>
    @endif
  </div>

  <!-- CHART + ACTIVITY -->
  <div class="row g-3 mb-4">
    <div class="col-lg-8">
      <div class="panel h-100">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="panel-title">Funsionáriu tuir Departamentu</div>
            <div class="panel-sub">Distribuisaun total {{ $totalEmployees ?? 0 }} funsionáriu</div>
          </div>
          <div class="d-flex gap-3 flex-wrap" style="font-size:.75rem;color:var(--text-muted);">
            <span><span class="legend-dot" style="background:#1D5CA6;"></span>Operasaun</span>
            <span><span class="legend-dot" style="background:#D8A727;"></span>Admin</span>
            <span><span class="legend-dot" style="background:#C0392B;"></span>Finansa</span>
            <span><span class="legend-dot" style="background:#122446;"></span>Seguransa</span>
          </div>
        </div>
        <canvas id="deptChart" height="150"></canvas>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="panel h-100">
        <div class="panel-title mb-1">Atividade Rejente</div>
        <div class="panel-sub mb-2">Update husi ekipa RH</div>

        @forelse($activities ?? [] as $activity)
          <div class="activity-item">
            <div class="activity-dot" style="background:{{ $activity->color }};"></div>
            <div>
              <div class="activity-text">{!! $activity->text !!}</div>
              <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
            </div>
          </div>
        @empty
          <p class="panel-sub">Seidauk iha atividade.</p>
        @endforelse
      </div>
    </div>
  </div>

  <!-- EMPLOYEE CARDS -->
  <div class="panel-title mb-3">Funsionáriu Sira — Vista Rápida</div>
  <div class="row g-3 mb-4">
    @foreach(($recentEmployees ?? []) as $emp)
      <div class="col-md-6 col-xl-3">
        <div class="emp-card">
          <div class="emp-avatar" style="background:{{ $emp->color }};">{{ $emp->initials }}</div>
          <div>
            <div class="emp-name">{{ $emp->name }}</div>
            <div class="emp-role">{{ $emp->position }} · Sr. {{ $emp->staff_number }}</div>
            <span class="status-pill status-{{ $emp->status_class }} mt-1 d-inline-block">{{ $emp->status_label }}</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- TABLE -->
  <div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <div class="panel-title">Lista Funsionáriu</div>
        <div class="panel-sub">{{ $totalEmployees ?? 0 }} total · hatudu {{ ($employees ?? collect())->count() }} primeiru</div>
      </div>
      <a href="{{ route('employees.index') }}" class="btn-emerald" style="background:transparent;color:var(--emerald);border:1px solid var(--emerald);">Haree Hotu</a>
    </div>
    <div class="table-responsive">
      <table class="table hr-table mb-0">
        <thead>
          <tr>
            <th>Naran</th><th>Departamentu</th><th>Kargu</th><th>Data Tama</th><th>Status</th><th></th>
          </tr>
        </thead>
        <tbody>
          @foreach(($employees ?? []) as $emp)
            <tr>
              <td class="d-flex align-items-center gap-2">
                <span class="emp-avatar" style="width:32px;height:32px;font-size:.7rem;background:{{ $emp->color }};">{{ $emp->initials }}</span>
                {{ $emp->name }}
              </td>
              <td>{{ $emp->department }}</td>
              <td>{{ $emp->position }}</td>
              <td class="mono">{{ $emp->hired_at->format('d/m/Y') }}</td>
              <td><span class="status-pill status-{{ $emp->status_class }}">{{ $emp->status_label }}</span></td>
              <td><a href="{{ route('employees.show', $emp) }}"><i class="bi bi-three-dots"></i></a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

@endsection

{{-- Modal Aumenta Funsionáriu — presiza $roles, $departments, $direcoes, $managers husi DashboardController --}}
@push('modals')
  @include('partials.modals.add-employee')
@endpush

@push('scripts')
<script>
  @php
    $chartLabels = $chartLabels ?? ['Jan','Fev','Mar','Abr','Mai','Jun','Jul'];

    $chartDatasets = $chartDatasets ?? [
        ['label'=>'Operasaun', 'data'=>[62,64,63,66,68,70,71], 'backgroundColor'=>'#1D5CA6', 'borderRadius'=>6, 'maxBarThickness'=>16],
        ['label'=>'Admin',     'data'=>[40,41,42,42,43,44,45], 'backgroundColor'=>'#D8A727', 'borderRadius'=>6, 'maxBarThickness'=>16],
        ['label'=>'Finansa',   'data'=>[28,28,29,30,31,31,32], 'backgroundColor'=>'#C0392B', 'borderRadius'=>6, 'maxBarThickness'=>16],
        ['label'=>'Seguransa', 'data'=>[18,19,19,20,20,21,21], 'backgroundColor'=>'#122446', 'borderRadius'=>6, 'maxBarThickness'=>16],
    ];
  @endphp

  const deptChartEl = document.getElementById('deptChart');

  if (deptChartEl && typeof Chart !== 'undefined') {
      new Chart(deptChartEl.getContext('2d'), {
          type: 'bar',
          data: {
              labels: @js($chartLabels),
              datasets: @js($chartDatasets)
          },
          options: {
              responsive: true,
              plugins: { legend: { display: false } },
              scales: {
                  x: { stacked: true, grid: { display: false } },
                  y: { stacked: true, grid: { color: '#EFEBE3' } }
              }
          }
      });
  }
</script>
@endpush

{{--
    Modal: Aumenta Funsionáriu Foun
    Kór: paleta institusionál Conselho de Imprensa
    - Azul-marinhu: #122446   (header)
    - Azul institusionál: #1D5CA6  (botaun primáriu, foco)
    - Dourado: #D8A727       (tab/accent linha)
    - Vermelhu: #C0392B      (validasaun/erru)
--}}
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content ci-modal">

      <div class="modal-header ci-modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="ci-modal-tab"></span>
          <h5 class="modal-title" id="addEmployeeModalLabel">Aumenta Funsionáriu Foun</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Taka"></button>
      </div>

      <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="modal-body ci-modal-body">

          @if ($errors->any())
            <div class="ci-alert-error mb-3">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              Favor korije eru sira iha formuláriu kraik.
            </div>
          @endif

          <div class="row g-3">

            <div class="col-md-4 text-center">
              <label for="photo_url" class="ci-photo-upload" id="photoUploadLabel">
                <i class="bi bi-camera-fill"></i>
                <span>Aumenta Foto</span>
              </label>
              <input type="file" name="photo_url" id="photo_url" accept="image/*" class="d-none" onchange="ciPreviewPhoto(this)">
              @error('photo_url')
                <div class="ci-field-error">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-8">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="ci-label">Naran Kompletu <span class="text-danger">*</span></label>
                  <input type="text" name="full_name" value="{{ old('full_name') }}"
                         class="form-control ci-input @error('full_name') is-invalid @enderror"
                         placeholder="ex: Ana Freitas" required>
                  @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                  <label class="ci-label">Kódigu Funsionáriu <span class="text-danger">*</span></label>
                  <input type="text" name="employee_code" value="{{ old('employee_code') }}"
                         class="form-control ci-input mono @error('employee_code') is-invalid @enderror"
                         placeholder="ex: CIP-2026-014" required>
                  @error('employee_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="ci-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" value="{{ old('email') }}"
                     class="form-control ci-input @error('email') is-invalid @enderror"
                     placeholder="naran@conselhoimprensa.tl" required>
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Telefone</label>
              <input type="text" name="phone" value="{{ old('phone') }}"
                     class="form-control ci-input @error('phone') is-invalid @enderror"
                     placeholder="+670 7xxxxxxx">
              @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Data Moris</label>
              <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                     class="form-control ci-input @error('birth_date') is-invalid @enderror">
              @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Sexu</label>
              <select name="gender" class="form-select ci-input @error('gender') is-invalid @enderror">
                <option value="">Hili...</option>
                <option value="M" {{ old('gender') === 'M' ? 'selected' : '' }}>Mane</option>
                <option value="F" {{ old('gender') === 'F' ? 'selected' : '' }}>Feto</option>
              </select>
              @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Data Tama Servisu <span class="text-danger">*</span></label>
              <input type="date" name="hired_at" value="{{ old('hired_at', date('Y-m-d')) }}"
                     class="form-control ci-input @error('hired_at') is-invalid @enderror" required>
              @error('hired_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
              <label class="ci-label">Enderesu</label>
              <textarea name="address" rows="2" class="form-control ci-input @error('address') is-invalid @enderror"
                        placeholder="Aldeia, Suku, Postu Administrativu, Munisípiu">{{ old('address') }}</textarea>
              @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12"><hr class="ci-divider"></div>

            <div class="col-md-6">
              <label class="ci-label">Kargu / Posisaun <span class="text-danger">*</span></label>
              <input type="text" name="position" value="{{ old('position') }}"
                     class="form-control ci-input @error('position') is-invalid @enderror"
                     placeholder="ex: Ofisiál RH" required>
              @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Role <span class="text-danger">*</span></label>
              <select name="role_id" class="form-select ci-input @error('role_id') is-invalid @enderror" required>
                <option value="">Hili role...</option>
                @foreach(($roles ?? []) as $role)
                  <option value="{{ $role->id }}" {{ (string) old('role_id') === (string) $role->id ? 'selected' : '' }}>
                    {{ $role->name ?? $role->slug }}
                  </option>
                @endforeach
              </select>
              @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Diresaun</label>
              <select name="direcao_id" id="direcao_id" class="form-select ci-input @error('direcao_id') is-invalid @enderror">
                <option value="">Hili diresaun...</option>
                @foreach(($direcoes ?? []) as $direcao)
                  <option value="{{ $direcao->id }}" {{ (string) old('direcao_id') === (string) $direcao->id ? 'selected' : '' }}>
                    {{ $direcao->naran ?? $direcao->name }}
                  </option>
                @endforeach
              </select>
              @error('direcao_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Departamentu</label>
              <select name="department_id" id="department_id" class="form-select ci-input @error('department_id') is-invalid @enderror">
                <option value="">Hili departamentu...</option>
                @foreach(($departments ?? []) as $department)
                  <option value="{{ $department->id }}"
                          data-direcao="{{ $department->diresaun_id ?? $department->direcao_id }}"
                          {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>
                    {{ $department->naran ?? $department->name }}
                  </option>
                @endforeach
              </select>
              @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Xefe Diretu (Manager)</label>
              <select name="manager_id" class="form-select ci-input @error('manager_id') is-invalid @enderror">
                <option value="">La iha / Hili...</option>
                @foreach(($managers ?? []) as $manager)
                  <option value="{{ $manager->id }}" {{ (string) old('manager_id') === (string) $manager->id ? 'selected' : '' }}>
                    {{ $manager->full_name ?? $manager->naran }}
                  </option>
                @endforeach
              </select>
              @error('manager_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Saláriu Mensál (USD)</label>
              <div class="input-group">
                <span class="input-group-text ci-input-addon">$</span>
                <input type="number" step="0.01" min="0" name="monthly_salary" value="{{ old('monthly_salary') }}"
                       class="form-control ci-input @error('monthly_salary') is-invalid @enderror" placeholder="0.00">
              </div>
              @error('monthly_salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

          </div>
        </div>

        <div class="modal-footer ci-modal-footer">
          <button type="button" class="btn ci-btn-cancel" data-bs-dismiss="modal">Kansela</button>
          <button type="submit" class="btn ci-btn-submit">
            <i class="bi bi-check-lg me-1"></i>Rejista Funsionáriu
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
  function ciPreviewPhoto(input) {
    const label = document.getElementById('photoUploadLabel');
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = e => {
        label.style.backgroundImage = `url('${e.target.result}')`;
        label.classList.add('has-photo');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Filtra departamentu tuir diresaun ne'ebé hili (opsional, la obrigatóriu)
  document.addEventListener('DOMContentLoaded', function () {
    const direcaoSelect = document.getElementById('direcao_id');
    const departmentSelect = document.getElementById('department_id');
    if (!direcaoSelect || !departmentSelect) return;

    const allOptions = Array.from(departmentSelect.options);

    direcaoSelect.addEventListener('change', function () {
      const selectedDirecao = this.value;
      departmentSelect.innerHTML = '';
      allOptions.forEach(opt => {
        if (!opt.value || !selectedDirecao || opt.dataset.direcao === selectedDirecao) {
          departmentSelect.appendChild(opt.cloneNode(true));
        }
      });
    });
  });

  @if ($errors->any())
    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addEmployeeModal');
      if (modalEl) new bootstrap.Modal(modalEl).show();
    });
  @endif
</script>