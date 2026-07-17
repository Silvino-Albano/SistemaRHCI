@extends('layouts.app')
@section('title', 'Registu Uzuáriu')
@section('page-title', 'Registu Uzuáriu')
@section('page-subtitle', 'Jere konta login funsionáriu hotu-hotu')

@section('topbar-actions')
  <a href="{{ route('admin.users.create') }}" class="btn-emerald">
    <i class="bi bi-plus-lg me-1"></i><span>Kria Uzuáriu</span>
  </a>
@endsection

@section('content')
<div class="panel">
  <form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width:300px;" placeholder="Buka naran funsionáriu...">
  </form>

  <div class="table-responsive">
    <table class="table hr-table mb-0">
      <thead>
        <tr><th>Naran</th><th>Username</th><th>Role</th><th>Departamentu/Diresaun</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
        @forelse($users as $user)
          <tr>
            <td>{{ $user->employee->full_name ?? '—' }}</td>
            <td class="mono">{{ $user->username }}</td>
            <td>{{ $user->employee->role->name ?? '—' }}</td>
            <td>{{ $user->employee->department->name ?? $user->employee->direcao->name ?? '—' }}</td>
            <td>
              @if($user->is_active)
                <span class="status-pill status-active">Ativu</span>
              @else
                <span class="status-pill status-off">Dizativu</span>
              @endif
            </td>
            <td class="d-flex gap-2">
              <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
              @if($user->is_active)
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Dizativa konta ida-ne\'e?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger"><i class="bi bi-slash-circle"></i></button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">Seidauk iha uzuáriu.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
