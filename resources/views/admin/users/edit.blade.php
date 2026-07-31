@extends('layouts.app')
@section('title', 'Edita Uzuáriu')
@section('page-title', 'Edita Uzuáriu')
@section('page-subtitle', $user->employee->full_name ?? '')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Edita Uzuáriu</h1></div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i> Fila</a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <section class="panel">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="p-3">
      @csrf @method('PUT')
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Naran Kompletu</label>
          <input name="full_name" class="form-control" value="{{ old('full_name', $user->employee->full_name) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $user->employee->email) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Kargu/Pozisaun</label>
          <input name="position" class="form-control" value="{{ old('position', $user->employee->position) }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select name="role_id" class="form-select" required>
            @foreach($roles as $role)
              <option value="{{ $role->id }}" @selected(old('role_id', $user->employee->role_id) == $role->id)>{{ $role->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Diresaun</label>
          <select name="direcao_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($direcoes as $d)<option value="{{ $d->id }}" @selected(old('direcao_id', $user->employee->direcao_id) == $d->id)>{{ $d->name }}</option>@endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Departamentu</label>
          <select name="department_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($departamentos as $d)<option value="{{ $d->id }}" @selected(old('department_id', $user->employee->department_id) == $d->id)>{{ $d->name }}</option>@endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Status Funsionáriu</label>
          <select name="status" class="form-select" required>
            @foreach(['ativu','lisensa','folga','inativu','terminadu'] as $s)
              <option value="{{ $s }}" @selected(old('status', $user->employee->status) == $s)>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $user->is_active))>
            <label class="form-check-label" for="is_active">Konta Ativu (bele login)</label>
          </div>
        </div>

        <div class="col-12"><hr></div>

        <div class="col-md-6"><label class="form-label">Username (login)</label><input name="username" class="form-control" value="{{ old('username', $user->username) }}" required></div>
        <div class="col-md-6"></div>
        <div class="col-md-6"><label class="form-label">Password Foun (deixa mamuk se la troka)</label><input type="password" name="password" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Konfirma Password Foun</label><input type="password" name="password_confirmation" class="form-control"></div>
      </div>

      <button class="btn btn-primary mt-4"><i class="bi bi-check-circle"></i> Update Uzuáriu</button>
    </form>
  </section>
</div>
@endsection
