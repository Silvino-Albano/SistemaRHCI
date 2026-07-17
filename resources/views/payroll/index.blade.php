@extends('layouts.app')
@section('title', 'Saláriu')
@section('page-title', 'Saláriu')
@section('page-subtitle', 'Saláriu mensál funsionáriu ativu')

@section('content')
<div class="row g-3 mb-3">
  <div class="col-md-4">
    <div class="card-kpi" style="--tab-color:#122446;">
      <div class="kpi-label">Total Saláriu Mensál</div>
      <div class="kpi-value">${{ number_format($totalMonthly, 2) }}</div>
    </div>
  </div>
</div>

<div class="panel">
  <table class="table hr-table mb-0">
    <thead><tr><th>Naran</th><th>Departamentu/Diresaun</th><th>Kargu</th><th>Saláriu Mensál</th></tr></thead>
    <tbody>
      @forelse($employees as $emp)
        <tr>
          <td>{{ $emp->full_name }}</td>
          <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
          <td>{{ $emp->position }}</td>
          <td class="mono">${{ number_format($emp->monthly_salary, 2) }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Seidauk iha dadus.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="mt-3">{{ $employees->links() }}</div>
</div>
@endsection
