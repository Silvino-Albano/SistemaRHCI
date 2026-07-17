@extends('layouts.app')
@section('title', 'Kria Uzuáriu')
@section('page-title', 'Kria Uzuáriu Foun')
@section('page-subtitle', 'Rejista funsionáriu no konta login hamutuk')

@section('content')
<div class="panel" style="max-width:640px;">
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.users.store') }}">
    @csrf
    <div class="row g-3">
      <div class="col-md-6">
        <label>Kódigu Funsionáriu</label>
        <input name="employee_code" class="form-control" placeholder="ex: CIP-0012" value="{{ old('employee_code') }}" required>
      </div>
      <div class="col-md-6">
        <label>Naran Kompletu</label>
        <input name="full_name" class="form-control" value="{{ old('full_name') }}" required>
      </div>
      <div class="col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="col-md-6">
        <label>Kargu/Pozisaun</label>
        <input name="position" class="form-control" value="{{ old('position') }}" required>
      </div>
      <div class="col-md-6">
        <label>Role</label>
        <select name="role_id" class="form-control" required>
          <option value="">-- Hili Role --</option>
          @foreach($roles as $role)
            <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label>Data Tama</label>
        <input type="date" name="hired_at" class="form-control" value="{{ old('hired_at') }}" required>
      </div>
      <div class="col-md-6">
        <label>Diresaun</label>
        <select name="direcao_id" class="form-control">
          <option value="">-- Laiha --</option>
          @foreach($direcoes as $d)
            <option value="{{ $d->id }}" @selected(old('direcao_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-6">
        <label>Departamentu</label>
        <select name="department_id" class="form-control">
          <option value="">-- Laiha --</option>
          @foreach($departamentos as $d)
            <option value="{{ $d->id }}" @selected(old('department_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-12"><hr></div>

      <div class="col-md-6">
        <label>Username (login)</label>
        <input name="username" class="form-control" value="{{ old('username') }}" required>
      </div>
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label>Konfirma Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
    </div>

    <button class="btn-emerald mt-4" style="width:auto;padding:10px 24px;">Rai Uzuáriu</button>
  </form>
</div>
@endsection
