@extends('layouts.app')
@section('title', 'Pedidu Lisensa')
@section('page-title', 'Pedidu Lisensa')
@section('content')
<div class="row g-3">
  <div class="col-lg-5">
    <div class="panel">
      <div class="panel-title mb-3">Aumenta Pedidu</div>
      <form method="POST" action="{{ route('leaves.store') }}">
        @csrf
        <div class="mb-3">
          <label>Tipu Lisensa</label>
          <select name="leave_type_id" class="form-control" required>
            <option value="">-- Hili --</option>
            @foreach($leaveTypes ?? [] as $lt)
              <option value="{{ $lt->id }}">{{ $lt->name }} (max {{ $lt->max_days_per_year }} loron/tinan)</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3"><label>Data Hahú</label><input type="date" name="start_date" class="form-control" required></div>
        <div class="mb-3"><label>Data Remata</label><input type="date" name="end_date" class="form-control" required></div>
        <div class="mb-3"><label>Motivu</label><textarea name="reason" class="form-control" required></textarea></div>
        <button class="btn-emerald">Haruka Pedidu</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="panel">
      <div class="panel-title mb-3">Lista Pedidu</div>
      <table class="table hr-table mb-0">
        <thead>
          <tr>
            <th>Funsionáriu</th><th>Tipu</th><th>Data</th><th>Status</th>
            @if(auth()->user()->isDiretor() || auth()->user()->isPresidente())<th></th>@endif
          </tr>
        </thead>
        <tbody>
          @forelse($leaves as $leave)
            <tr>
              <td>{{ $leave->employee->full_name ?? '—' }}</td>
              <td>{{ $leave->leaveType->name ?? '—' }}</td>
              <td class="mono">{{ $leave->start_date }} — {{ $leave->end_date }}</td>
              <td>
                @php
                  $statusMap = [
                    'pendente_diretor'    => ['leave', 'Hein Diretór'],
                    'pendente_prezidente' => ['leave', 'Hein Prezidente'],
                    'aprovadu'            => ['active', 'Aprovadu'],
                    'rejeitadu'           => ['off', 'Rejeitadu'],
                    'kanseladu'           => ['off', 'Kanseladu'],
                  ];
                  [$cls, $label] = $statusMap[$leave->status] ?? ['off', $leave->status];
                @endphp
                <span class="status-pill status-{{ $cls }}">{{ $label }}</span>
              </td>
              @if(auth()->user()->isDiretor() || auth()->user()->isPresidente())
              <td>
                @if(($leave->status === 'pendente_diretor' && auth()->user()->isDiretor()) || ($leave->status === 'pendente_prezidente' && auth()->user()->isPresidente()))
                  <form method="POST" action="{{ route('leaves.approve', $leave) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-success">✓</button></form>
                  <form method="POST" action="{{ route('leaves.reject', $leave) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger">✕</button></form>
                @endif
              </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha pedidu.</td></tr>
          @endforelse
        </tbody>
      </table>
      <div class="mt-3">{{ $leaves->links() }}</div>
    </div>
  </div>
</div>
@endsection
