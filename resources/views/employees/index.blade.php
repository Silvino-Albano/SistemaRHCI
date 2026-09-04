@extends('layouts.app')
@section('title', 'Funsionáriu')
@section('page-title', 'Funsionáriu')
@section('page-subtitle', 'Lista funsionáriu')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Tabela Funsionáriu</h1>
        <p class="text-muted mb-0">Lista funsionáriu Conselho de Imprensa — buka, filtru, ordena, no export.</p>
      </div>
    </div>
    @if(auth()->user()->hasPermission('employee.manage') || auth()->user()->isManagement())
    <div class="heading-actions">
      <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus" aria-hidden="true"></i> Aumenta Funsionáriu
      </a>
    </div>
    @endif
  </div>

  <!-- ===================== STAT CARDS ===================== -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-primary">
        <div class="stat-card-icon"><i class="bi bi-people-fill"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['total'] }}</div>
          <div class="stat-card-label">Total</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-success">
        <div class="stat-card-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['ativu'] }}</div>
          <div class="stat-card-label">Ativu</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-warning">
        <div class="stat-card-icon"><i class="bi bi-calendar-x-fill"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['ausente'] }}</div>
          <div class="stat-card-label">Lisensa/Folga</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-info">
        <div class="stat-card-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['naoPermanente'] }}</div>
          <div class="stat-card-label">Kontratadu/Kazuál</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-slate">
        <div class="stat-card-icon"><i class="bi bi-gender-male"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['mane'] }}</div>
          <div class="stat-card-label">Mane</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-lg-2">
      <div class="stat-card sc-danger">
        <div class="stat-card-icon"><i class="bi bi-gender-female"></i></div>
        <div>
          <div class="stat-card-value">{{ $stats['feto'] }}</div>
          <div class="stat-card-label">Feto</div>
        </div>
      </div>
    </div>
  </div>

  <section class="panel employee-table-panel">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-people" aria-hidden="true"></i><span>Lista Funsionáriu</span></h2>
        <p class="text-muted mb-0">Filtru + export tuir dadus ne'ebé hatudu ohin.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="#" id="exportPdfBtn" class="btn btn-outline-danger btn-sm" target="_blank">
          <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> Export PDF
        </a>
        <button type="button" class="btn btn-outline-success btn-sm" id="exportExcelBtn">
          <i class="bi bi-file-earmark-excel" aria-hidden="true"></i> Export Excel
        </button>
      </div>
    </div>

    <!-- ===================== FILTRU (organizadu tuir grupu) ===================== -->
    <div class="filter-toolbar px-3 pt-3 pb-3">
      <div class="filter-group-title"><i class="bi bi-diagram-3"></i> Organizasaun</div>
      <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Diresaun</label>
          <select id="filterDirecao" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($direcoes as $d)<option value="{{ $d->name }}">{{ $d->name }}</option>@endforeach
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Departamentu</label>
          <select id="filterDepartamento" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($departamentos as $d)<option value="{{ $d->name }}">{{ $d->name }}</option>@endforeach
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Kargu</label>
          <select id="filterPosition" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($positions as $position)<option value="{{ $position }}">{{ $position }}</option>@endforeach
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Grau</label>
          <select id="filterGrade" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($grades as $g)<option value="{{ $g->code }}">Grau {{ $g->code }}</option>@endforeach
          </select>
        </div>
      </div>

      <div class="filter-group-title"><i class="bi bi-person-badge"></i> Kontratu &amp; Status</div>
      <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Tipu Kontratu</label>
          <select id="filterEmploymentType" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($employmentTypes as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Status</label>
          <select id="filterStatus" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            <option value="ativu">Ativu</option>
            <option value="lisensa">Iha Lisensa</option>
            <option value="folga">Folga</option>
            <option value="inativu">Inativu</option>
            <option value="terminadu">Terminadu</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Sexo</label>
          <select id="filterGender" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            <option value="M">Mane</option>
            <option value="F">Feto</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Role Sistema</label>
          <select id="filterRole" class="form-select form-select-sm">
            <option value="">-- Hotu-hotu --</option>
            @foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach
          </select>
        </div>
      </div>

      <div class="filter-group-title"><i class="bi bi-calendar-range"></i> Períodu Admissaun</div>
      <div class="row g-2 align-items-end">
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">Husi</label>
          <input type="date" id="filterHiredFrom" class="form-control form-control-sm">
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label small text-muted mb-1">To'o</label>
          <input type="date" id="filterHiredTo" class="form-control form-control-sm">
        </div>
        <div class="col-md-3">
          <button type="button" class="btn btn-outline-secondary btn-sm w-100" id="clearFiltersBtn">
            <i class="bi bi-x-circle"></i> Limpa Hotu-hotu Filtru
          </button>
        </div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle mb-0" id="employeesTable" style="width:100%">
        <thead>
          <tr>
            <th></th>
            <th>Nu.ID</th>
            <th>Nome Funcionário</th>
            <th>Sexo</th>
            <th>Grau/Escalão</th>
            <th>Direção</th>
            <th>Departamento</th>
            <th>Supervisor</th>
            <th>Tipo Contrato</th>
            <th>Data Admissaun</th>
            <th>Antiguidade</th>
            <th>Status</th>
            <th class="text-end">Aksaun</th>
          </tr>
        </thead>
      </table>
    </div>
  </section>
</div>
@endsection

@section('extra-styles')
<style>
  /* ===================== STAT CARDS — redezeñu furak ===================== */
  .stat-card {
    display: flex; align-items: center; gap: .9rem; background: #fff;
    border: 1px solid #eef0f3; border-radius: 14px; padding: .9rem 1.1rem; height: 100%;
    box-shadow: 0 2px 8px rgba(18,36,70,.04); transition: transform .15s ease, box-shadow .15s ease;
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(18,36,70,.09); }
  .stat-card-icon {
    width: 42px; height: 42px; border-radius: 11px; display: flex; align-items: center;
    justify-content: center; font-size: 1.15rem; flex-shrink: 0; color: #fff;
  }
  .stat-card-value { font-size: 1.35rem; font-weight: 800; line-height: 1.1; color: #122446; }
  .stat-card-label { font-size: .72rem; color: #8a93a3; text-transform: uppercase; letter-spacing: .03em; font-weight: 600; }

  .sc-primary .stat-card-icon { background: linear-gradient(135deg,#1D5CA6,#154480); }
  .sc-success .stat-card-icon { background: linear-gradient(135deg,#2F6F5E,#1f5245); }
  .sc-warning .stat-card-icon { background: linear-gradient(135deg,#D8A727,#B8891E); }
  .sc-info    .stat-card-icon { background: linear-gradient(135deg,#0E8388,#0a5f63); }
  .sc-slate   .stat-card-icon { background: linear-gradient(135deg,#5B6B74,#3f4a52); }
  .sc-danger  .stat-card-icon { background: linear-gradient(135deg,#C0392B,#992e23); }

  /* ===================== PANEL/TABELA ===================== */
  .employee-table-panel { border-radius: 16px; overflow: hidden; box-shadow: 0 2px 12px rgba(18,36,70,.06); }

  .filter-toolbar { background: #f7f9fc; border-bottom: 1px solid #eef0f3; }
  .filter-group-title {
    font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
    color: #1D5CA6; margin: 4px 0 8px; display: flex; align-items: center; gap: 6px;
  }
  .filter-toolbar .form-select, .filter-toolbar .form-control { border-radius: 8px; border-color: #dfe3ea; }
  .filter-toolbar .form-select:focus, .filter-toolbar .form-control:focus {
    border-color: #1D5CA6; box-shadow: 0 0 0 .18rem rgba(29,92,166,.12);
  }

  /* Tabela — header/rows/avatar/badges furak */
  #employeesTable thead th {
    background: #122446; color: #fff; font-size: .74rem; text-transform: uppercase;
    letter-spacing: .04em; font-weight: 700; padding: 12px 10px; border: none; white-space: nowrap;
  }
  #employeesTable tbody td { padding: 10px; font-size: .86rem; border-color: #f0f2f5; }
  #employeesTable tbody tr { transition: background .1s ease; }
  #employeesTable tbody tr:hover { background: #f7fafd; }

  .avatar-thumb { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #eef2f7; }
  .avatar-initials {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(135deg,#1D5CA6,#173b6c); color: #fff;
    display: inline-flex; align-items: center; justify-content: center; font-size: .74rem; font-weight: 700;
    box-shadow: 0 2px 6px rgba(29,92,166,.25);
  }

  #employeesTable .badge { font-weight: 600; letter-spacing: .02em; padding: .4em .65em; border-radius: 6px; }

  /* DataTables controls */
  #employeesTable_wrapper .dataTables_filter input {
    border-radius: 8px; border: 1px solid #dee2e6; padding: 6px 12px; min-width: 220px;
  }
  #employeesTable_wrapper .dataTables_filter input:focus {
    border-color: #1D5CA6; box-shadow: 0 0 0 .15rem rgba(29,92,166,.12); outline: none;
  }
  #employeesTable_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #dee2e6; padding: 4px 10px; }
  #employeesTable_wrapper .dataTables_info, #employeesTable_wrapper .dataTables_paginate { font-size: .82rem; color: #556; }
  .dataTables_wrapper .page-link { border-radius: 7px !important; margin: 0 2px; border-color: #e5e9ee; color: #1D5CA6; }
  .dataTables_wrapper .page-item.active .page-link { background-color: #1D5CA6; border-color: #1D5CA6; }
  .dt-buttons .btn { border-radius: 7px !important; font-size: .8rem; }

  .action-btns .btn { border-radius: 7px; }
</style>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('assets/js/buttons.bootstrap5.min.js') }}"></script>
<script src="{{ asset('assets/js/buttons.colVis.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const table = $('#employeesTable').DataTable({
    processing: true,
    serverSide: true,
    scrollX: true,
    ajax: {
      url: '{{ route("employees.data") }}',
      data: function (d) {
        d.direcao_name    = $('#filterDirecao').val();
        d.department_name = $('#filterDepartamento').val();
        d.position         = $('#filterPosition').val();
        d.grade_code        = $('#filterGrade').val();
        d.employment_type   = $('#filterEmploymentType').val();
        d.status            = $('#filterStatus').val();
        d.gender            = $('#filterGender').val();
        d.role_id           = $('#filterRole').val();
        d.hired_from         = $('#filterHiredFrom').val();
        d.hired_to           = $('#filterHiredTo').val();
      },
      error: function (xhr) {
        const msg = xhr.responseJSON?.message || xhr.statusText || 'Erru la hatene';
        const file = xhr.responseJSON?.file || '';
        console.error('DataTable erru:', xhr.responseJSON || xhr);
        $('#employeesTable_wrapper').prepend(
          '<div class="alert alert-danger mb-3"><strong>Erru DataTable:</strong> ' + msg +
          (file ? ' <span class="text-muted small">(' + file + ')</span>' : '') + '</div>'
        );
      }
    },
    columns: [
      { data: 'avatar', name: 'avatar', orderable: false, searchable: false },
      { data: 'employee_code', name: 'employee_code' },
      { data: 'full_name', name: 'full_name' },
      { data: 'gender_display', name: 'gender', orderable: false },
      { data: 'grade_display', name: 'grade_code' },
      { data: 'direcao_name', name: 'direcao_name' },
      { data: 'department_name', name: 'department_name' },
      { data: 'manager_name', name: 'manager_name', visible: false },
      { data: 'tipo_display', name: 'employment_type' },
      { data: 'hired_display', name: 'hired_at' },
      { data: 'tenure_display', name: 'hired_at', orderable: false, searchable: false, visible: false },
      { data: 'status_badge', name: 'status', orderable: false, searchable: false },
      { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end action-btns' },
    ],
    order: [[2, 'asc']],
    pageLength: 10,
    dom: "<'d-flex justify-content-between align-items-center px-3 pt-3'Bf>rt<'d-flex justify-content-between align-items-center px-3 pb-3'ip>",
    buttons: [
      { extend: 'colvis', text: '<i class="bi bi-eye-slash"></i> Kolona', className: 'btn btn-outline-secondary btn-sm', columns: ':not(:first-child):not(:last-child)' },
    ],
    language: {
      search: "Buka:",
      lengthMenu: "Hatudu _MENU_ rejistu",
      info: "Hatudu _START_ to '_END_' husi _TOTAL_ rejistu",
      infoEmpty: "Laiha rejistu",
      infoFiltered: "(filtradu husi _MAX_ rejistu tomak)",
      zeroRecords: "Laiha rejistu hetan",
      paginate: { previous: "Kotuk", next: "Oin" },
      processing: "Hein lai..."
    }
  });

  $('#filterDirecao, #filterDepartamento, #filterPosition, #filterGrade, #filterEmploymentType, #filterStatus, #filterGender, #filterRole, #filterHiredFrom, #filterHiredTo')
    .on('change', function () { table.page(0).ajax.reload(); });

  $('#clearFiltersBtn').on('click', function () {
    $('#filterDirecao, #filterDepartamento, #filterPosition, #filterGrade, #filterEmploymentType, #filterStatus, #filterGender, #filterRole').val('');
    $('#filterHiredFrom, #filterHiredTo').val('');
    table.search('').page(0).ajax.reload();
  });

  function buildExportParams() {
    return new URLSearchParams({
      direcao_name:    $('#filterDirecao').val() || '',
      department_name: $('#filterDepartamento').val() || '',
      position:        $('#filterPosition').val() || '',
      grade_code:      $('#filterGrade').val() || '',
      employment_type: $('#filterEmploymentType').val() || '',
      status:          $('#filterStatus').val() || '',
      gender:          $('#filterGender').val() || '',
      role_id:         $('#filterRole').val() || '',
      hired_from:      $('#filterHiredFrom').val() || '',
      hired_to:        $('#filterHiredTo').val() || '',
      search:          table.search() || '',
    });
  }

  $('#exportExcelBtn').on('click', function () {
    window.location.href = '{{ route("employees.export") }}?' + buildExportParams().toString();
  });

  $('#exportPdfBtn').on('click', function (e) {
    e.preventDefault();
    window.open('{{ route("employees.export-pdf") }}?' + buildExportParams().toString(), '_blank');
  });
});
</script>
@endsection
