@extends('layouts.app')
@section('title', 'Edita Role')
@section('page-title', 'Edita Role: ' . $role->name)

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Edita Role: {{ $role->name }}</h1></div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('admin.roles.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Fila</a>
    </div>
  </div>

  <section class="panel">
    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="p-3">
      @csrf @method('PUT')

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Naran Role</label>
          <input name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Nível Hierarkia</label>
          <input type="number" name="hierarchy_level" class="form-control" value="{{ old('hierarchy_level', $role->hierarchy_level) }}" required>
        </div>
        <div class="col-12">
          <label class="form-label">Deskrisaun</label>
          <textarea name="description" class="form-control">{{ old('description', $role->description) }}</textarea>
        </div>
      </div>

      <h2 class="h6 text-uppercase text-muted mb-3">Permissaun</h2>

      @foreach($permissions as $module => $items)
        <div class="mb-3">
          <div class="fw-semibold text-primary text-uppercase small mb-1">{{ $module }}</div>
          <div class="row">
            @foreach($items as $perm)
              <div class="col-md-6">
                <div class="form-check">
                  <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="form-check-input" id="perm{{ $perm->id }}"
                         @checked(in_array($perm->id, old('permissions', $assignedIds)))>
                  <label class="form-check-label small" for="perm{{ $perm->id }}">
                    {{ $perm->code }} <span class="text-muted">— {{ $perm->description }}</span>
                  </label>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endforeach

      <button class="btn btn-primary mt-3"><i class="bi bi-check-circle"></i> Rai Mudansa</button>
    </form>
  </section>
</div>
@endsection
