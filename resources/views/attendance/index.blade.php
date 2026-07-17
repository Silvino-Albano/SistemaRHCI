@extends('layouts.app')
@section('title', 'Prezensa')
@section('page-title', 'Prezensa')
@section('page-subtitle', 'Rekordu scan tama/sai — ' . $date)

@section('content')
<div class="panel">
  <div class="d-flex gap-2 mb-3">
    <form method="POST" action="{{ route('attendance.check-in') }}">
      @csrf
      <button class="btn-emerald" style="width:auto;padding:9px 18px;"><i class="bi bi-box-arrow-in-right me-1"></i>Check-in</button>
    </form>
    <form method="POST" action="{{ route('attendance.check-out') }}">
      @csrf
      <button class="btn-emerald" style="width:auto;padding:9px 18px;background:var(--coral);"><i class="bi bi-box-arrow-right me-1"></i>Check-out</button>
    </form>
  </div>

  <form method="GET" class="mb-3">
    <input type="date" name="date" value="{{ $date }}" class="form-control" style="max-width:200px;" onchange="this.form.submit()">
  </form>

  <table class="table hr-table mb-0">
    <thead><tr><th>Naran</th><th>Tipu</th><th>Ora</th></tr></thead>
    <tbody>
      @forelse($attendances as $a)
        <tr>
          <td>{{ $a->employee->full_name ?? '—' }}</td>
          <td>
            <span class="status-pill status-{{ $a->scan_type === 'tama' ? 'active' : 'off' }}">
              {{ $a->scan_type === 'tama' ? 'Tama' : 'Sai' }}
            </span>
          </td>
          <td class="mono">{{ $a->scanned_at->format('H:i:s') }}</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center text-muted py-4">Seidauk iha rekordu ba data ne'e.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="mt-3">{{ $attendances->links() }}</div>
</div>
@endsection
