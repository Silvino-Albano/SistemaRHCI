@extends('layouts.app')
@section('title', 'Funsionáriu')
@section('page-title', 'Funsionáriu')
@section('page-subtitle', 'Lista funsionáriu')
@section('content')
<div class="panel">
  <form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width:300px;" placeholder="Buka naran...">
  
    <a href="{{route('employees.create')}}" class="btn btn-danger">+aumenta</a>
  </form>
  <div class="table-responsive">
    <table class="table hr-table mb-0">
      <thead><tr><th>Naran</th><th>Role</th><th>Departamentu</th><th>Kargu</th><th>Data Tama</th><th></th></tr></thead>
      <tbody>
        @forelse($employees as $emp)
          <tr>
            <td>{{ $emp->full_name }}</td>
            <td>{{ $emp->role->name ?? '—' }}</td>
            <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
            <td>{{ $emp->position }}</td>
            <td class="mono">{{ $emp->hired_at?->format('d/m/Y') }}</td>
            <td><a href="{{ route('employees.show', $emp) }}"><i class="bi bi-three-dots"></i></a></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha funsionáriu.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $employees->links() }}</div>
</div>
@endsection
