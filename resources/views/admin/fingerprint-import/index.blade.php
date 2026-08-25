@extends('layouts.app')
@section('title', 'Import Prezensa Fingerprint')
@section('page-title', 'Import Prezensa Fingerprint')
@section('page-subtitle', 'Import export Excel husi software fingerprint (ZKTeco/ZKTime)')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-upload" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Import Prezensa Fingerprint</h1>
        <p class="text-muted mb-0">Upload file Excel (.xls/.xlsx) export husi software fingerprint.</p>
      </div>
    </div>
  </div>

  @if (session('importError'))
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('importError') }}</div>
  @endif

  @if (session('importStats'))
    @php $s = session('importStats'); @endphp
    <section class="panel mb-3">
      <div class="panel-header"><h2 class="h5 mb-0"><i class="bi bi-clipboard-check"></i> Rezultadu Import</h2></div>
      <div class="p-3">
        <div class="row g-3 mb-3">
          <div class="col-6 col-lg-3">
            <div class="metric-card metric-primary"><div class="metric-label">Total Liña</div><div class="metric-value">{{ $s['total_rows'] }}</div></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="metric-card metric-success"><div class="metric-label">Importadu</div><div class="metric-value">{{ $s['imported'] }}</div></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="metric-card" style="background:#f3f4f6;"><div class="metric-label">Falta (Absent)</div><div class="metric-value">{{ $s['skipped_absent'] }}</div></div>
          </div>
          <div class="col-6 col-lg-3">
            <div class="metric-card metric-warning"><div class="metric-label">Atrasadu / Sai Sedu</div><div class="metric-value">{{ $s['total_late'] }} / {{ $s['total_early_leave'] }}</div></div>
          </div>
        </div>

        <div class="mb-3">
          <a href="{{ route('reports.prezensa-import') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart-line"></i> Haree Relatóriu Prezensa (Import)
          </a>
        </div>

        @if(!empty($s['skipped_bad_date']) && $s['skipped_bad_date'] > 0)
          <div class="alert alert-warning small">
            <i class="bi bi-exclamation-triangle"></i> {{ $s['skipped_bad_date'] }} liña skip tanba formatu data la rekoñese.
          </div>
        @endif

        @if(!empty($s['matched_employees']))
          <div class="mb-3">
            <strong class="small">Funsionáriu matched ({{ count($s['matched_employees']) }}):</strong>
            <div class="text-muted small">{{ implode(', ', $s['matched_employees']) }}</div>
          </div>
        @endif

        @if(!empty($s['unmatched_emp_no']))
          <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-octagon-fill"></i> "Emp No." la hetan mapeamentu ({{ count($s['unmatched_emp_no']) }}):</strong>
            <div>{{ implode(', ', $s['unmatched_emp_no']) }}</div>
            <div class="small mt-2">Favor bá perfil funsionáriu ne'ebé korrespondente → tab "Identifikasaun" → hatama valór "Emp No." ida-ne'e ba kampu <code>Fingerprint ID</code>, depois import fila-fali.</div>
          </div>
        @endif
      </div>
    </section>
  @endif

  <section class="panel mb-3">
    <div class="panel-header"><h2 class="h5 mb-0"><i class="bi bi-cloud-upload"></i> Upload File</h2></div>
    <form method="POST" action="{{ route('admin.fingerprint-import.store') }}" enctype="multipart/form-data" class="p-3">
      @csrf
      <div class="mb-3">
        <label class="form-label">File Excel (.xls ka .xlsx)</label>
        <input type="file" name="file" class="form-control" accept=".xls,.xlsx" required>
        @error('file')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>
      <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Import</button>
    </form>
  </section>

  <section class="panel">
    <div class="panel-header"><h2 class="h5 mb-0"><i class="bi bi-info-circle"></i> Instrusaun</h2></div>
    <div class="p-3 small text-muted">
      <ol class="mb-0">
        <li>Export dadus prezensa husi software fingerprint (formatu ZKTeco/ZKTime — kolona "Emp No.", "Date", "Timetable", "Clock In", "Clock Out", etc).</li>
        <li>Konfirma hotu-hotu funsionáriu ne'ebé aparese iha file ona iha kampu <strong>Fingerprint ID</strong> hatama (perfil funsionáriu → Edita → tab Identifikasaun) — kampu ida-ne'e tenke hanesan husi "Emp No." iha file.</li>
        <li>Upload file iha leten, click "Import".</li>
        <li>Sistema rai <strong>hotu-hotu liña</strong> (inklui "Absent") iha tabela `fingerprint_raw_records` — dadus ida-ne'e mak fonte úniku ba Relatóriu Prezensa (Import).</li>
        <li>Kada import kria "batch" foun (rejistu istória) — se ita import file HANESAN dala rua, liña sei dobra (favor kuidadu la import file hanesan dala barak).</li>
        <li>Atrasu/sai sedu kalkula uza <strong>horáriu ofisiál fixu sistema</strong> (07:30-12:00/13:30-17:30) — la'ós kolona "On duty"/"Off duty" husi file.</li>
        <li>Atrasu/sai sedu kalkula uza <strong>horáriu ofisiál fixu sistema</strong> (07:30-12:00 / 13:30-17:30, `config/attendance.php`) — la'ós kolona "On duty"/"Off duty" husi file (konfirmadu dala balu sala/la sinkronizadu ho horáriu ofisiál real).</li>
      </ol>
    </div>
  </section>
</div>
@endsection
