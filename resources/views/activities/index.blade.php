@extends('layouts.app')
@section('title', 'Atividade Diária')
@section('page-title', 'Atividade Servisu Diária')
@section('page-subtitle', $date)

@section('content')
<div class="row g-3">
  <div class="col-lg-5">
    <div class="panel">
      <div class="panel-title mb-3">Rejista Atividade Foun</div>
      <form method="POST" action="{{ route('activities.store') }}">
        @csrf
        <div class="mb-3"><label>Títulu</label><input name="title" class="form-control" required></div>
        <div class="mb-3"><label>Deskrisaun</label><textarea name="description" class="form-control"></textarea></div>
        <div class="row">
          <div class="col-6 mb-3"><label>Ora Hahú</label><input type="time" name="start_time" class="form-control"></div>
          <div class="col-6 mb-3"><label>Ora Remata</label><input type="time" name="end_time" class="form-control"></div>
        </div>
        <div class="mb-3">
          <label>Status</label>
          <select name="status" class="form-control" required>
            <option value="planu">Planu</option>
            <option value="hala'o">Hala'o</option>
            <option value="remata">Remata</option>
            <option value="atrasadu">Atrasadu</option>
          </select>
        </div>
        <button class="btn-emerald">Rai</button>
      </form>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="panel">
      <form method="GET" class="mb-3">
        <input type="date" name="date" value="{{ $date }}" class="form-control" style="max-width:200px;" onchange="this.form.submit()">
      </form>
      <table class="table hr-table mb-0">
        <thead><tr><th>Funsionáriu</th><th>Títulu</th><th>Ora</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($activities as $a)
            <tr>
              <td>{{ $a->employee->full_name ?? '—' }}</td>
              <td>{{ $a->title }}</td>
              <td class="mono">{{ $a->start_time }} - {{ $a->end_time }}</td>
              <td>
                @php
                  $cls = match($a->status){'remata'=>'active','atrasadu'=>'off',default=>'leave'};
                @endphp
                <span class="status-pill status-{{ $cls }}">{{ ucfirst($a->status) }}</span>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Seidauk iha atividade ba data ne'e.</td></tr>
          @endforelse
        </tbody>
      </table>
      <div class="mt-3">{{ $activities->links() }}</div>
    </div>
  </div>
</div>
@endsection
