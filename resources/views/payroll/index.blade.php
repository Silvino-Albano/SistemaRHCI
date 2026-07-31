@extends('layouts.app')
@section('title', 'Saláriu')
@section('page-title', 'Saláriu')
@section('page-subtitle', 'Saláriu mensál funsionáriu ativu')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-cash-coin" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Saláriu</h1>
        <p class="text-muted mb-0">Saláriu mensál funsionáriu ativu.</p>
      </div>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <div class="metric-card metric-primary">
        <div class="metric-label">Total Saláriu Mensál</div>
        <div class="metric-value">${{ number_format($totalMonthly, 2) }}</div>
      </div>
    </div>
  </div>

  <section class="panel">
    <div class="panel-header">
      <div><h2 class="h5 mb-1 section-title"><i class="bi bi-table" aria-hidden="true"></i><span>Lista Saláriu</span></h2></div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Naran</th><th>Departamentu/Diresaun</th><th>Kargu</th><th>Saláriu Mensál</th></tr></thead>
        <tbody>
          @forelse($employees as $emp)
            <tr>
              <td>{{ $emp->full_name }}</td>
              <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
              <td>{{ $emp->position }}</td>
              <td>${{ number_format($emp->monthly_salary, 2) }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted py-4">Seidauk iha dadus.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">{{ $employees->links() }}</div>
  </section>
</div>
@endsection
