@extends('layouts.app')
@section('title', 'Aumenta Funsionáriu')
@section('page-title', 'Aumenta Funsionáriu')
@section('page-subtitle', 'Rejista funsionáriu foun ba sistema')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Aumenta Funsionáriu</h1>
        <p class="text-muted mb-0">Hakerek dadus funsionáriu foun ba Conselho de Imprensa.</p>
      </div>
    </div>
    <div class="heading-actions">
      <a href="{{ route('employees.index') }}" class="btn btn-light btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Fila bá Lista
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <strong>Favor korrije erru sira-ne'e:</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('employees.store') }}">
    @csrf

    <!-- DADUS PESOAL -->
    <section class="panel mb-3">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-person-vcard" aria-hidden="true"></i><span>Dadus Pesoál</span></h2>
          <p class="text-muted mb-0">Naran, kontaktu no dadus báziku funsionáriu nian.</p>
        </div>
      </div>
      <div class="row g-3 p-3">
        <div class="col-md-4">
          <label class="form-label">Kódigu Funsionáriu <span class="text-danger">*</span></label>
          <input name="employee_code" class="form-control" placeholder="ex: CIP-0012" value="{{ old('employee_code') }}" required>
        </div>
        <div class="col-md-8">
          <label class="form-label">Naran Kompletu <span class="text-danger">*</span></label>
          <input name="full_name" class="form-control" value="{{ old('full_name') }}" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Telefone</label>
          <input name="phone" class="form-control" placeholder="ex: 77123456" value="{{ old('phone') }}">
        </div>

        <div class="col-md-4">
          <label class="form-label">Data Moris</label>
          <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Sexu</label>
          <select name="gender" class="form-select">
            <option value="">-- Hili --</option>
            <option value="M" @selected(old('gender') == 'M')>Mane</option>
            <option value="F" @selected(old('gender') == 'F')>Feto</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Data Tama Servisu <span class="text-danger">*</span></label>
          <input type="date" name="hired_at" class="form-control" value="{{ old('hired_at') }}" required>
        </div>

        <div class="col-12">
          <label class="form-label">Enderesu</label>
          <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
        </div>

        <div class="col-md-4">
          <label class="form-label">No. BI</label>
          <input name="nu_bi" class="form-control" value="{{ old('nu_bi') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">No. Eleitorál</label>
          <input name="nu_eleitoral" class="form-control" value="{{ old('nu_eleitoral') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">ID Fingerprint</label>
          <input name="fingerprint_id" class="form-control" placeholder="ID enrollment iha dispositivu" value="{{ old('fingerprint_id') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">No. Sigapnet</label>
          <input name="sigapnet_number" class="form-control" value="{{ old('sigapnet_number') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">No. Pasaporte</label>
          <input name="passport_number" class="form-control" value="{{ old('passport_number') }}">
        </div>
      </div>
    </section>

    <!-- POZISAUN ORGANIZASIONÁL -->
    <section class="panel mb-3">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-diagram-3" aria-hidden="true"></i><span>Pozisaun Organizasionál</span></h2>
          <p class="text-muted mb-0">Kargu, role, no estrutura organizasaun.</p>
        </div>
      </div>
      <div class="row g-3 p-3">
        <div class="col-md-6">
          <label class="form-label">Kargu/Pozisaun <span class="text-danger">*</span></label>
          <input name="position" class="form-control" value="{{ old('position') }}" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Role <span class="text-danger">*</span></label>
          <select name="role_id" class="form-select" required>
            <option value="">-- Hili Role --</option>
            @foreach($roles as $role)
              <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Tipu Emprégu <span class="text-danger">*</span></label>
          <select name="employment_type" class="form-select" required>
            <option value="permanente" @selected(old('employment_type', 'permanente') === 'permanente')>Permanente</option>
            <option value="contratado" @selected(old('employment_type') === 'contratado')>Kontratadu</option>
            <option value="casual" @selected(old('employment_type') === 'casual')>Kazuál</option>
            <option value="agente_admin_publica" @selected(old('employment_type') === 'agente_admin_publica')>Ajente Administrasaun Públika</option>
          </select>
          <p class="text-muted small mb-0 mt-1">So "Permanente" bele muda Escalão (1-7); tipu seluk hela Escalão 1.</p>
        </div>

        <div class="col-md-4">
          <label class="form-label">Diresaun</label>
          <select name="direcao_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($direcoes as $d)
              <option value="{{ $d->id }}" @selected(old('direcao_id') == $d->id)>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Departamentu</label>
          <select name="department_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($departamentos as $d)
              <option value="{{ $d->id }}" @selected(old('department_id') == $d->id)>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Manager / Supervisór</label>
          <select name="manager_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($managers as $m)
              <option value="{{ $m->id }}" @selected(old('manager_id') == $m->id)>{{ $m->full_name }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </section>

    <!-- DADUS ADMINISTRATIVU -->
    <section class="panel mb-4">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><span>Dadus Administrativu</span></h2>
          <p class="text-muted mb-0">Numeru referénsia no saláriu (opsionál).</p>
        </div>
      </div>
      <div class="row g-3 p-3">
        <div class="col-md-4">
          <label class="form-label">No. PMIS</label>
          <input type="number" name="no_pmis" class="form-control" value="{{ old('no_pmis') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">No. Payroll</label>
          <input type="number" name="no_payroll" class="form-control" value="{{ old('no_payroll') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Saláriu Mensál ($)</label>
          <input type="number" step="0.01" name="monthly_salary" class="form-control" value="{{ old('monthly_salary', 0) }}">
        </div>
      </div>
    </section>

    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle" aria-hidden="true"></i> Rai Funsionáriu
      </button>
      <a href="{{ route('employees.index') }}" class="btn btn-light">Kansela</a>
    </div>
  </form>
</div>
@endsection
