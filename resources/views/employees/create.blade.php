@extends('layouts.app')
@section('title', 'Aumenta Funsionáriu')
@section('page-title', 'Aumenta Funsionáriu')
@section('content')
<div class="panel" style="max-width:480px;">
  <form method="POST" action="{{ route('employees.store') }}">
    @csrf
    <div class="mb-3"><label>Kódigu</label><input name="employee_code" class="form-control" placeholder="ex: CIP-0012" required></div>
    <div class="mb-3"><label>Naran</label><input name="full_name" class="form-control" required></div>
    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
    <div class="mb-3"><label>Kargu</label><input name="position" class="form-control" required></div>
    <div class="mb-3">
      <label>Role</label>
      <select name="role_id" class="form-control" required>
        <option value="">-- Hili --</option>
        @foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Diresaun</label>
      <select name="direcao_id" class="form-control">
        <option value="">-- Laiha --</option>
        @foreach($direcoes as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Departamentu</label>
      <select name="department_id" class="form-control">
        <option value="">-- Laiha --</option>
        @foreach($departamentos as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-3"><label>Data Tama</label><input type="date" name="hired_at" class="form-control" required></div>
    <button class="btn-emerald">Rai</button>
  </form>
</div>
@endsection
