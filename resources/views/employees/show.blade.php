@extends('layouts.app')
@section('title', 'Perfil Funsionáriu')
@section('page-title', $employee->full_name)
@section('page-subtitle', $employee->position)
@section('content')
<div class="panel" style="max-width:560px;">
  <p><strong>Kódigu:</strong> {{ $employee->employee_code }}</p>
  <p><strong>Naran:</strong> {{ $employee->full_name }}</p>
  <p><strong>Email:</strong> {{ $employee->email }}</p>
  <p><strong>Role:</strong> {{ $employee->role->name ?? '—' }}</p>
  <p><strong>Departamentu:</strong> {{ $employee->department->name ?? '—' }}</p>
  <p><strong>Diresaun:</strong> {{ $employee->direcao->name ?? '—' }}</p>
  <p><strong>Kargu:</strong> {{ $employee->position }}</p>
  <p><strong>Data Tama:</strong> {{ $employee->hired_at?->format('d/m/Y') }}</p>
  <p><strong>Status:</strong> {{ ucfirst($employee->status) }}</p>
</div>
@endsection
