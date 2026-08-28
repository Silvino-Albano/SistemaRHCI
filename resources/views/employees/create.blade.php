@extends('layouts.app')
@section('title', 'Aumenta Funsionáriu')
@section('page-title', 'Aumenta Funsionáriu')
@section('page-subtitle', 'Rejista funsionáriu foun ba sistema')

@section('content')
<style>
  .form-card { background:#fff; border:0; border-radius:14px; box-shadow:0 2px 12px rgba(18,36,70,.06); margin-bottom:22px; }
  .form-card .card-body { padding:28px; }
  .form-card-header { display:flex; align-items:center; gap:14px; margin-bottom:2px; }
  .form-card-icon {
    width:42px; height:42px; border-radius:11px; display:flex; align-items:center; justify-content:center;
    font-size:19px; flex-shrink:0;
  }
  .form-card-header h5 { color:#122446; font-weight:700; margin-bottom:2px; }
  .form-card-header p { color:#8a97a0; font-size:.84rem; margin-bottom:0; }
  .form-card hr.divider { border-top:2px solid #f0cd6a; opacity:1; margin:18px 0 22px; }

  .form-card .form-label { color:#33475b; font-weight:600; font-size:.85rem; margin-bottom:6px; }
  .form-card .form-control, .form-card .form-select, .form-card textarea {
    border-radius:8px; border-color:#dfe3ea; padding:10px 13px; font-size:.92rem;
  }
  .form-card .form-control:focus, .form-card .form-select:focus {
    border-color:#1D5CA6; box-shadow:0 0 0 .2rem rgba(29,92,166,.12);
  }
  .form-card .form-text { font-size:.78rem; color:#8a97a0; }
  .required-dot { color:#C0392B; font-weight:700; }

  .submit-bar {
    background:#fff; border-radius:14px; padding:18px 24px; box-shadow:0 2px 12px rgba(18,36,70,.06);
    display:flex; justify-content:flex-end; gap:10px; align-items:center;
  }
  .submit-bar .btn-primary { padding:10px 26px; border-radius:9px; font-weight:600; }
  .submit-bar .btn-light { padding:10px 22px; border-radius:9px; }
</style>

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
      <strong><i class="bi bi-exclamation-triangle-fill"></i> Favor korrije erru sira-ne'e:</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('employees.store') }}">
    @csrf

    <!-- ================= DADUS PESOÁL ================= -->
    <div class="card form-card">
      <div class="card-body">
        <div class="form-card-header">
          <span class="form-card-icon" style="background:#eef2ff;color:#1D5CA6;"><i class="bi bi-person-vcard-fill"></i></span>
          <div>
            <h5 class="mb-0">Dadus Pesoál</h5>
            <p>Naran, kontaktu no dadus báziku funsionáriu nian.</p>
          </div>
        </div>
        <hr class="divider">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Naran Kompletu <span class="required-dot">*</span></label>
            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Email <span class="required-dot">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Telefone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="ex: 77123456">
          </div>

          <div class="col-md-3">
            <label class="form-label">Data Moris <span class="required-dot">*</span></label>
            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Sexu</label>
            <select name="gender" class="form-select">
              <option value="">-- Hili --</option>
              <option value="M" @selected(old('gender') === 'M')>Mane</option>
              <option value="F" @selected(old('gender') === 'F')>Feto</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Data Tama Servisu <span class="required-dot">*</span></label>
            <input type="date" name="hired_at" class="form-control" value="{{ old('hired_at') }}" required>
            <div class="form-text"><i class="bi bi-magic"></i> Uzadu ba jerasaun Kódigu Funsionáriu automátiku.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label">No. Eleitorál <span class="required-dot">*</span></label>
            <input type="text" name="nu_eleitoral" class="form-control" value="{{ old('nu_eleitoral') }}" inputmode="numeric" required>
            <div class="form-text"><i class="bi bi-magic"></i> Uzadu ba jerasaun Kódigu Funsionáriu automátiku.</div>
          </div>

          <div class="col-12">
            <label class="form-label">Enderesu</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
          </div>

          <div class="col-md-4">
            <label class="form-label">No. BI</label>
            <input type="text" name="nu_bi" class="form-control" value="{{ old('nu_bi') }}">
          </div>

          <div class="col-md-4">
            <label class="form-label">ID Fingerprint</label>
            <input type="text" name="fingerprint_id" class="form-control" value="{{ old('fingerprint_id') }}" placeholder="ID enrollment iha dispositivu">
          </div>

          <div class="col-md-4">
            <label class="form-label">No. Sigapnet</label>
            <input type="text" name="sigapnet_number" class="form-control" value="{{ old('sigapnet_number') }}">
          </div>

          <div class="col-md-6">
            <label class="form-label">No. Pasaporte</label>
            <input type="text" name="passport_number" class="form-control" value="{{ old('passport_number') }}">
          </div>
        </div>

        <div class="alert mt-3 mb-0 py-2 px-3 small" style="background:#eef6fd;border:1px solid #cfe6f7;color:#154480;border-radius:8px;">
          <i class="bi bi-magic"></i> <strong>Kódigu Funsionáriu</strong> sei jera <strong>automátiku</strong> husi sistema (formatu <code>CI-XXXXXX</code>) hafoin ita submete — la presiza hakerek manuál.
        </div>
      </div>
    </div>

    <!-- ================= POZISAUN ORGANIZASIONÁL ================= -->
    <div class="card form-card">
      <div class="card-body">
        <div class="form-card-header">
          <span class="form-card-icon" style="background:#e9f6f2;color:#0E8388;"><i class="bi bi-diagram-3-fill"></i></span>
          <div>
            <h5 class="mb-0">Pozisaun Organizasionál</h5>
            <p>Kargu, role, no estrutura organizasaun.</p>
          </div>
        </div>
        <hr class="divider">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Kargu/Pozisaun <span class="required-dot">*</span></label>
            <input name="position" class="form-control" value="{{ old('position') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Role <span class="required-dot">*</span></label>
            <select name="role_id" class="form-select" required>
              <option value="">-- Hili Role --</option>
              @foreach($roles as $role)
                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tipu Emprégu <span class="required-dot">*</span></label>
            <select name="employment_type" class="form-select" required>
              <option value="permanente" @selected(old('employment_type', 'permanente') === 'permanente')>Permanente</option>
              <option value="contratado" @selected(old('employment_type') === 'contratado')>Kontratadu</option>
              <option value="casual" @selected(old('employment_type') === 'casual')>Kazuál</option>
              <option value="agente_admin_publica" @selected(old('employment_type') === 'agente_admin_publica')>Ajente Administrasaun Públika</option>
            </select>
            <div class="form-text">Mesak "Permanente" bele muda Escalão (1-7); tipu seluk hela Escalão 1.</div>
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
      </div>
    </div>

    <!-- ================= DADUS ADMINISTRATIVU ================= -->
    <div class="card form-card">
      <div class="card-body">
        <div class="form-card-header">
          <span class="form-card-icon" style="background:#fdf3e2;color:#B8891E;"><i class="bi bi-file-earmark-text-fill"></i></span>
          <div>
            <h5 class="mb-0">Dadus Administrativu</h5>
            <p>Numeru referénsia no saláriu (opsionál).</p>
          </div>
        </div>
        <hr class="divider">

        <div class="row g-3">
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
      </div>
    </div>

    <div class="submit-bar">
      <a href="{{ route('employees.index') }}" class="btn btn-light">Kansela</a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle" aria-hidden="true"></i> Rai Funsionáriu
      </button>
    </div>
  </form>
</div>
@endsection
