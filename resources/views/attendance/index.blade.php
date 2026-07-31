@extends('layouts.app')
@section('title', 'Prezensa')
@section('page-title', 'Prezensa')
@section('page-subtitle', 'Rekordu scan tama/sai')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-calendar-check" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Prezensa</h1>
        <p class="text-muted mb-0">Rekordu scan tama/sai — {{ $date }}</p>
      </div>
    </div>
    <div class="heading-actions d-flex gap-2">
      <form method="POST" action="{{ route('attendance.check-in') }}">
        @csrf
        <button class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Check-in</button>
      </form>
      <form method="POST" action="{{ route('attendance.check-out') }}">
        @csrf
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Check-out</button>
      </form>
    </div>
  </div>

  <section class="panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-clock-history" aria-hidden="true"></i><span>Rekordu Prezensa</span></h2>
      </div>
      <form method="GET">
        <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" onchange="this.form.submit()">
      </form>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Naran</th><th>Sesaun</th><th>Ora</th></tr></thead>
        <tbody>
          @forelse($attendances as $a)
            @php
              $hour = (int) $a->scanned_at->format('H');
              $sessionLabel = match(true) {
                  $a->scan_type === 'tama' && $hour < 10 => 'Tama Dader',
                  $a->scan_type === 'sai'  && $hour < 15 => 'Sai Meiodia',
                  $a->scan_type === 'tama' && $hour >= 10 => 'Tama Tarde',
                  default => 'Sai Loron',
              };
            @endphp
            <tr>
              <td>{{ $a->employee->full_name ?? '—' }}</td>
              <td>
                <span class="badge text-bg-{{ $a->scan_type === 'tama' ? 'success' : 'secondary' }}">
                  {{ $sessionLabel }}
                </span>
              </td>
              <td>{{ $a->scanned_at->format('H:i:s') }}</td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-muted py-4">Seidauk iha rekordu ba data ne'e.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">{{ $attendances->links() }}</div>
  </section>
</div>
@endsection
