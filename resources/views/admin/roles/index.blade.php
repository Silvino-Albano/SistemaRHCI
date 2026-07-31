@extends('layouts.app')
@section('title', 'Role & Permissaun')
@section('page-title', 'Role & Permissaun')
@section('page-subtitle', 'Jere role no permissaun sistema')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Role & Permissaun</h1></div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-primary btn-sm">Jere Permissaun</a>
    </div>
  </div>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Role</th><th>Kódigu</th><th>Nível</th><th>Total Funsionáriu</th><th>Total Permissaun</th><th class="text-end">Aksaun</th></tr></thead>
        <tbody>
          @foreach($roles as $role)
            <tr>
              <td class="fw-semibold">{{ $role->name }}</td>
              <td>{{ $role->code }}</td>
              <td>{{ $role->hierarchy_level }}</td>
              <td>{{ $role->employees_count }}</td>
              <td>{{ $role->permissions_count }}</td>
              <td class="text-end"><a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i> Edita</a></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection
