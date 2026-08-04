@extends('layouts.app')
@section('title', 'Relatóriu Ezekutivu')
@section('page-title', 'Relatóriu Ezekutivu')
@section('page-subtitle', 'Rezumu kompletu organizasaun — asesu Prezidente/Konsellu/Fiskal Único/Admin deit')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-bar-chart-line-fill" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu Ezekutivu</h1>
        <p class="text-muted mb-0">Rezumu kompletu — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
      </div>
    </div>
    <div class="heading-actions d-flex gap-2">
      <a href="{{ route('reports.export-pdf', ['month' => $month]) }}" target="_blank" class="btn btn-outline-danger btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> Export PDF
      </a>
      <a href="{{ route('reports.export-excel', ['month' => $month]) }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
      </a>
    </div>
  </div>

  <section class="panel mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
      <div class="col-md-3">
        <label class="form-label small">Períodu (fulan)</label>
        <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" onchange="this.form.submit()">
      </div>
      <div class="col-md-9 text-muted small d-flex align-items-end">
        <i class="bi bi-info-circle me-1"></i> Rezumu funsionáriu iha "snapshot" atuál; Lisensa/Prezensa/Atividade/Disiplinár iha eskopu fulan selecionadu.
      </div>
    </form>
  </section>

  <h3 class="h5 mb-3"><i class="bi bi-people-fill text-primary"></i> 1. Rezumu Funsionáriu</h3>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-success"><div class="metric-label">Ativu</div><div class="metric-value">{{ $overview['total_ativu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-warning"><div class="metric-label">Iha Lisensa</div><div class="metric-value">{{ $overview['total_lisensa'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-info" style="background:#eef2ff;"><div class="metric-label">Iha Folga</div><div class="metric-value">{{ $overview['total_folga'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-secondary" style="background:#f3f4f6;"><div class="metric-label">Inativu</div><div class="metric-value">{{ $overview['total_inativu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-danger"><div class="metric-label">Terminadu</div><div class="metric-value">{{ $overview['total_terminadu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-primary"><div class="metric-label">Admissaun {{ $year }}</div><div class="metric-value">{{ $hiredThisYear }}</div></div>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-lg-3">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Tuir Diresaun</h2></div>
        <div class="table-responsive"><table class="table table-sm mb-0">
          <tbody>
            @forelse($byDirecao as $row)
              <tr><td>{{ $row->direcao->name ?? '—' }}</td><td class="text-end fw-semibold">{{ $row->total }}</td></tr>
            @empty
              <tr><td class="text-center text-muted py-3">Seidauk iha dadus</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>
    </div>
    <div class="col-lg-3">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Tuir Grau</h2></div>
        <div class="table-responsive"><table class="table table-sm mb-0">
          <tbody>
            @forelse($byGrade as $row)
              <tr><td>Grau {{ $row->grade_code }}</td><td class="text-end fw-semibold">{{ $row->total }}</td></tr>
            @empty
              <tr><td class="text-center text-muted py-3">Seidauk iha dadus</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>
    </div>
    <div class="col-lg-3">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Tuir Tipu Kontratu</h2></div>
        <div class="table-responsive"><table class="table table-sm mb-0">
          @php $empLabels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.']; @endphp
          <tbody>
            @forelse($byEmploymentType as $type => $total)
              <tr><td>{{ $empLabels[$type] ?? $type }}</td><td class="text-end fw-semibold">{{ $total }}</td></tr>
            @empty
              <tr><td class="text-center text-muted py-3">Seidauk iha dadus</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>
    </div>
    <div class="col-lg-3">
      <section class="panel h-100">
        <div class="panel-header"><h2 class="h6 mb-0">Tuir Jéneru</h2></div>
        <div class="table-responsive"><table class="table table-sm mb-0">
          <tbody>
            @forelse($byGender as $g => $total)
              <tr><td>{{ $g === 'M' ? 'Mane' : 'Feto' }}</td><td class="text-end fw-semibold">{{ $total }}</td></tr>
            @empty
              <tr><td class="text-center text-muted py-3">Seidauk iha dadus</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>
    </div>
  </div>

  <h3 class="h5 mb-3"><i class="bi bi-calendar2-check-fill text-success"></i> 2. Lisensa (períodu selecionadu)</h3>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary"><div class="metric-label">Submetidu</div><div class="metric-value">{{ $leaveStats['total_submetidu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success"><div class="metric-label">Aprovadu</div><div class="metric-value">{{ $leaveStats['total_aprovadu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-danger"><div class="metric-label">Rejeitadu</div><div class="metric-value">{{ $leaveStats['total_rejeitadu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning"><div class="metric-label">Hein Aprovasaun</div><div class="metric-value">{{ $leaveStats['total_pendente'] }}</div></div>
    </div>
  </div>
  <section class="panel mb-4">
    <div class="panel-header"><h2 class="h6 mb-0">Tuir Tipu Lisensa</h2></div>
    <div class="table-responsive"><table class="table table-sm mb-0">
      <thead><tr><th>Tipu</th><th class="text-end">Total</th></tr></thead>
      <tbody>
        @forelse($byLeaveType as $row)
          <tr><td>{{ $row->name }}</td><td class="text-end fw-semibold">{{ $row->total }}</td></tr>
        @empty
          <tr><td colspan="2" class="text-center text-muted py-3">Seidauk iha pedidu iha períodu ida-ne'e</td></tr>
        @endforelse
      </tbody>
    </table></div>
  </section>

  <h3 class="h5 mb-3"><i class="bi bi-fingerprint text-warning"></i> 3. Prezensa & Atividade Diária</h3>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-primary"><div class="metric-label">Total Scan</div><div class="metric-value">{{ $attendanceStats['total_scan'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-warning"><div class="metric-label">Atrasadu</div><div class="metric-value">{{ $attendanceStats['total_atrasadu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-warning"><div class="metric-label">Sai Sedu</div><div class="metric-value">{{ $attendanceStats['total_sai_sedu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card" style="background:#f3f0fb;"><div class="metric-label">Scan Oras Extra</div><div class="metric-value">{{ $attendanceStats['total_oras_extra'] }}</div></div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="metric-card metric-success"><div class="metric-label">Taxa Atividade</div><div class="metric-value">{{ $activityRate['rate'] }}%</div></div>
    </div>
  </div>

  <h3 class="h5 mb-3"><i class="bi bi-exclamation-octagon-fill text-danger"></i> 4. Prosesu Disiplinár</h3>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-primary"><div class="metric-label">Kazu Loke</div><div class="metric-value">{{ $discStats['total_kazu'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success"><div class="metric-label">Decidida</div><div class="metric-value">{{ $discStats['total_decidida'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card" style="background:#f3f4f6;"><div class="metric-label">Arquivada</div><div class="metric-value">{{ $discStats['total_arquivada'] }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-warning"><div class="metric-label">Hein Prosesu</div><div class="metric-value">{{ $discStats['total_aberta'] }}</div></div>
    </div>
  </div>
  @if($bySanction->isNotEmpty())
    @php $sancLabels = ['sem_sancao'=>'Sein Sansaun','advertencia_verbal'=>'Advertênsia Verbál','advertencia_escrita'=>'Advertênsia Eskrita','multa'=>'Multa','suspensao'=>'Suspensaun','demissao'=>'Demissaun']; @endphp
    <section class="panel mb-4">
      <div class="panel-header"><h2 class="h6 mb-0">Tuir Sansaun</h2></div>
      <div class="table-responsive"><table class="table table-sm mb-0">
        <thead><tr><th>Sansaun</th><th class="text-end">Total</th></tr></thead>
        <tbody>
          @foreach($bySanction as $row)
            <tr><td>{{ $sancLabels[$row->final_sanction] ?? $row->final_sanction }}</td><td class="text-end fw-semibold">{{ $row->total }}</td></tr>
          @endforeach
        </tbody>
      </table></div>
    </section>
  @endif

  <h3 class="h5 mb-3"><i class="bi bi-graph-up-arrow text-primary"></i> 5. Kresimentu Organizasaun (Tinan {{ $year }})</h3>
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-success"><div class="metric-label">Admissaun Foun</div><div class="metric-value">{{ $hiredThisYear }}</div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="metric-card metric-danger"><div class="metric-label">Terminadu</div><div class="metric-value">{{ $terminatedThisYear }}</div></div>
    </div>
  </div>

  <p class="text-muted small text-center mt-4">
    <i class="bi bi-shield-check"></i> Relatóriu ida-ne'e la inklui informasaun saláriu/finanseiru.
  </p>

</div>
@endsection
