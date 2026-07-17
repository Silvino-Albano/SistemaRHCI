@extends('layouts.app')
@section('title', 'Role & Permissaun')
@section('page-title', 'Role & Permissaun')
@section('page-subtitle', 'Jere role no permissaun sistema')

@section('topbar-actions')
  <a href="{{ route('admin.permissions.index') }}" class="btn-emerald" style="background:transparent;color:var(--emerald);border:1px solid var(--emerald);">
    Jere Permissaun
  </a>
@endsection

@section('content')
<div class="panel">
  <table class="table hr-table mb-0">
    <thead><tr><th>Role</th><th>Kódigu</th><th>Nível Hierarkia</th><th>Total Funsionáriu</th><th>Total Permissaun</th><th></th></tr></thead>
    <tbody>
      @foreach($roles as $role)
        <tr>
          <td>{{ $role->name }}</td>
          <td class="mono">{{ $role->code }}</td>
          <td>{{ $role->hierarchy_level }}</td>
          <td>{{ $role->employees_count }}</td>
          <td>{{ $role->permissions_count }}</td>
          <td><a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-secondary">Edita Permissaun</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
