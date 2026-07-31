@extends('layouts.app')
@section('title', 'Registu Uzuáriu')
@section('page-title', 'Registu Uzuáriu')
@section('page-subtitle', 'Jere konta login funsionáriu hotu-hotu')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Registu Uzuáriu</h1>
        <p class="text-muted mb-0">Jere konta login funsionáriu hotu-hotu.</p>
      </div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Kria Uzuáriu
      </a>
    </div>
  </div>

  <section class="panel">
    <div class="panel-header">
      <div><h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Lista Uzuáriu</span></h2></div>
      <form method="GET">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Buka naran...">
      </form>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Naran</th><th>Username</th><th>Role</th><th>Departamentu/Diresaun</th><th>Status</th><th class="text-end">Aksaun</th></tr>
        </thead>
        <tbody>
          @forelse($users as $user)
            <tr>
              <td class="fw-semibold">{{ $user->employee->full_name ?? '—' }}</td>
              <td>{{ $user->username }}</td>
              <td>{{ $user->employee->role->name ?? '—' }}</td>
              <td>{{ $user->employee->department->name ?? $user->employee->direcao->name ?? '—' }}</td>
              <td>
                @if($user->is_active)
                  <span class="badge text-bg-success">Ativu</span>
                @else
                  <span class="badge text-bg-secondary">Dizativu</span>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                @if($user->is_active)
                  <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline js-confirm-delete" data-confirm-title="Dizativa Konta?" data-confirm-message="Konta login '{{ $user->username }}' sei la bele tama tan to'o ativa fila fali." data-confirm-button="Sin, dizativa">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-slash-circle"></i></button>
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
    <div class="p-3">{{ $users->links() }}</div>
  </section>
</div>
@endsection
