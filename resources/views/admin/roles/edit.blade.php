@extends('layouts.app')
@section('title', 'Edita Role')
@section('page-title', 'Edita Role: ' . $role->name)
@section('page-subtitle', 'Konfigura permissaun ba role ida-ne\'e')

@section('content')
<div class="panel" style="max-width:720px;">
  <form method="POST" action="{{ route('admin.roles.update', $role) }}">
    @csrf @method('PUT')

    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <label>Naran Role</label>
        <input name="name" class="form-control" value="{{ old('name', $role->name) }}" required>
      </div>
      <div class="col-md-6">
        <label>Nível Hierarkia</label>
        <input type="number" name="hierarchy_level" class="form-control" value="{{ old('hierarchy_level', $role->hierarchy_level) }}" required>
      </div>
      <div class="col-12">
        <label>Deskrisaun</label>
        <textarea name="description" class="form-control">{{ old('description', $role->description) }}</textarea>
      </div>
    </div>

    <div class="panel-title mb-3">Permissaun</div>

    @foreach($permissions as $module => $items)
      <div class="mb-3">
        <div style="font-weight:600;font-size:.85rem;color:var(--emerald);text-transform:uppercase;letter-spacing:.5px;">{{ $module }}</div>
        <div class="row">
          @foreach($items as $perm)
            <div class="col-md-6">
              <div class="form-check">
                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="form-check-input" id="perm{{ $perm->id }}"
                       @checked(in_array($perm->id, old('permissions', $assignedIds)))>
                <label class="form-check-label" for="perm{{ $perm->id }}" style="font-size:.85rem;">
                  {{ $perm->code }} <span class="text-muted">— {{ $perm->description }}</span>
                </label>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach

    <button class="btn-emerald mt-3" style="width:auto;padding:10px 24px;">Rai Mudansa</button>
  </form>
</div>
@endsection
