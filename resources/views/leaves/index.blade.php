@extends('layouts.app')
@section('title', 'Pedidu Lisensa')
@section('page-title', 'Pedidu Lisensa')
@section('page-subtitle', 'Husu no aprova pedidu lisensa funsionáriu')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-envelope-open" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Pedidu Lisensa</h1>
        <p class="text-muted mb-0">Husu, monitora, no aprova pedidu lisensa funsionáriu.</p>
      </div>
    </div>
  </div>

  @if($leaveBalances && $leaveBalances->count())
  <!-- BALANSU LISENSA -->
  <div class="row g-3 mb-3">
    @foreach($leaveBalances as $bal)
      <div class="col-6 col-lg-3">
        <div class="metric-card {{ $bal->balance <= 3 ? 'metric-danger' : 'metric-primary' }}">
          <div class="metric-label">{{ $bal->leave_type_name }}</div>
          <div class="metric-value" style="font-size:1.6rem;">{{ $bal->balance }} <small class="text-muted" style="font-size:.8rem;">/ {{ $bal->max_days_per_year }}</small></div>
          <div class="metric-meta">loron hela</div>
        </div>
      </div>
    @endforeach
  </div>
  @endif

  <div class="row g-3">
    <!-- FORMA AUMENTA PEDIDU -->
    <div class="col-lg-4">
      <section class="panel h-100">
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle" aria-hidden="true"></i><span>Aumenta Pedidu</span></h2>
            <p class="text-muted mb-0">Submete pedidu lisensa foun.</p>
          </div>
        </div>

        @if(!$hasSignature)
          <div class="alert alert-warning mx-3 mt-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Ita seidauk iha <strong>asinatura digital</strong> rejistadu — presiza uluk antes bele submete pedidu.
            <a href="{{ route('employees.show', auth()->user()->employee_id) }}#tab-photo" class="alert-link">Bá tab "Foto & Asinatura"</a> atu dese/upload.
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger mx-3 mt-3">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('leaves.store') }}" class="p-3">
          @csrf
          <fieldset {{ $hasSignature ? '' : 'disabled' }}>
          <div class="mb-3">
            <label class="form-label">Tipu Lisensa <span class="text-danger">*</span></label>
            <select name="leave_type_id" class="form-select" required>
              <option value="">-- Hili --</option>
              @foreach($leaveTypes ?? [] as $lt)
                <option value="{{ $lt->id }}">{{ $lt->name }} (max {{ $lt->max_days_per_year }} loron/tinan)</option>
              @endforeach
            </select>
          </div>
          <div class="row g-2">
            <div class="col-6 mb-3">
              <label class="form-label">Data Hahú <span class="text-danger">*</span></label>
              <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="col-6 mb-3">
              <label class="form-label">Data Remata <span class="text-danger">*</span></label>
              <input type="date" name="end_date" class="form-control" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Motivu <span class="text-danger">*</span></label>
            <textarea name="reason" class="form-control" rows="3" required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-send" aria-hidden="true"></i> {{ $hasSignature ? 'Haruka Pedidu' : 'Asinatura Presiza Uluk' }}
          </button>
          </fieldset>
        </form>
      </section>
    </div>

    <!-- LISTA PEDIDU -->
    <div class="col-lg-8">
      <section class="panel">
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-list-check" aria-hidden="true"></i><span>Lista Pedidu</span></h2>
            <p class="text-muted mb-0">Status atuál pedidu lisensa.</p>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Funsionáriu</th>
                <th>Tipu</th>
                <th>Data</th>
                <th>Loron</th>
                <th>Status</th>
                <th class="text-end">Aksaun</th>
              </tr>
            </thead>
            <tbody>
              @forelse($leaves as $leave)
                @php
                  $currentEmployee = auth()->user()->employee;
                  $currentUser = auth()->user();
                  $canDecide = false;
                  if ($leave->status === 'pendente_diretor') {
                      $canDecide = $leave->employee->manager_id === $currentEmployee?->id || $currentUser->isAdmin();
                  } elseif ($leave->status === 'pendente_drh') {
                      $canDecide = $currentUser->isDiretorRH() || $currentUser->isAdmin();
                  }
                @endphp
                <tr>
                  <td class="fw-semibold">{{ $leave->employee->full_name ?? '—' }}</td>
                  <td>{{ $leave->leaveType->name ?? '—' }}</td>
                  <td class="text-nowrap">{{ $leave->start_date }} — {{ $leave->end_date }}</td>
                  <td class="text-center">{{ $leave->days_requested }}</td>
                  <td>
                    @php
                      $statusMap = [
                        'pendente_diretor' => ['warning', 'Hein Manager (1/2)'],
                        'pendente_drh'     => ['warning', 'Hein DRH (2/2)'],
                        'aprovadu'         => ['success', 'Aprovadu'],
                        'rejeitadu'        => ['danger',  'Rejeitadu'],
                        'kanseladu'        => ['secondary', 'Kanseladu'],
                      ];
                      [$cls, $label] = $statusMap[$leave->status] ?? ['secondary', $leave->status];
                    @endphp
                    <span class="badge text-bg-{{ $cls }}">{{ $label }}</span>
                    @if($leave->status === 'pendente_diretor')
                      <div class="text-muted small">hein {{ $leave->employee->manager->full_name ?? '—' }}</div>
                    @elseif($leave->status === 'pendente_drh')
                      <div class="text-muted small">hein Diretor Recursu Umanu</div>
                    @endif
                  </td>
                  <td class="text-end">
                    <a href="{{ route('leaves.pdf', $leave) }}" target="_blank" class="btn btn-light btn-sm" title="PDF"><i class="bi bi-file-earmark-pdf"></i></a>
                    @if($canDecide)
                      <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm" title="Aprova"><i class="bi bi-check-lg"></i></button>
                      </form>
                      <form method="POST" action="{{ route('leaves.reject', $leave) }}" class="d-inline js-confirm-delete"
                            data-confirm-title="Rejeita Pedidu Lisensa?"
                            data-confirm-message="Pedidu lisensa {{ $leave->employee->full_name }} sei marka REJEITADU. Aksaun ida-ne'e la bele fila fali."
                            data-confirm-button="Sin, rejeita">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Rejeita"><i class="bi bi-x-lg"></i></button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">Seidauk iha pedidu lisensa.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="p-3">
          {{ $leaves->links() }}
        </div>
      </section>
    </div>
  </div>
</div>
@endsection
