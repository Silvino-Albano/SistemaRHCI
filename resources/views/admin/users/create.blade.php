@extends('layouts.app')
@section('title', 'Kria Uzuáriu')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Kria Uzuáriu</h1>
      <p class="text-muted mb-0">Buka funsionáriu ne'ebé rejista ona, fó role/permisaun, no kria login.</p>
    </div>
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

<section class="panel" style="max-width:640px;">
  <form method="POST" action="{{ route('admin.users.store') }}" class="p-3">
    @csrf
    <input type="hidden" name="employee_id" id="employeeIdInput" value="{{ old('employee_id') }}">

    <!-- BUKA FUNSIONÁRIU -->
    <div class="mb-3 position-relative">
      <label class="form-label">Buka Funsionáriu <span class="text-danger">*</span></label>
      <input type="text" id="employeeSearchInput" class="form-control" placeholder="Hakerek naran ka kódigu funsionáriu..." autocomplete="off">
      <div id="employeeSearchResults" class="list-group position-absolute w-100 shadow-sm d-none" style="z-index:1050;max-height:260px;overflow-y:auto;"></div>
    </div>

    <!-- KAAD FUNSIONÁRIU HILI (mamuk to'o hili) -->
    <div id="selectedEmployeeCard" class="alert alert-light border d-none mb-3">
      <div class="d-flex align-items-center gap-2">
        <span class="avatar-img d-flex align-items-center justify-content-center fw-semibold text-white flex-shrink-0"
              style="width:42px;height:42px;border-radius:10px;background:#1D5CA6;" id="selectedInitials"></span>
        <div class="flex-grow-1">
          <p class="fw-semibold mb-0" id="selectedName"></p>
          <p class="text-muted small mb-0" id="selectedDetails"></p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="clearSelectionBtn">
          <i class="bi bi-x-lg"></i> Troka
        </button>
      </div>
    </div>

    <div id="formFieldsAfterSelect" class="d-none">
      <div class="mb-3">
        <label class="form-label">Role/Permisaun ba Uzuáriu Ne'e <span class="text-danger">*</span></label>
        <select name="role_id" id="roleSelect" class="form-select" required>
          <option value="">-- Hili Role --</option>
          @foreach($roles as $role)
            <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>
          @endforeach
        </select>
        <p class="text-muted small mt-1 mb-0">
          Role determina permisaun/asesu sistema — bele diferente husi role organizasaun atuál funsionáriu ne'e.
        </p>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Username (login) <span class="text-danger">*</span></label>
          <input name="username" id="usernameInput" class="form-control" value="{{ old('username') }}" required>
        </div>
        <div class="col-md-6"></div>
        <div class="col-md-6">
          <label class="form-label">Password <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Konfirma Password <span class="text-danger">*</span></label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>
      </div>

      <button class="btn btn-primary mt-4"><i class="bi bi-check-circle"></i> Kria Uzuáriu</button>
    </div>
  </form>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('employeeSearchInput');
  const resultsBox = document.getElementById('employeeSearchResults');
  const employeeIdInput = document.getElementById('employeeIdInput');
  const selectedCard = document.getElementById('selectedEmployeeCard');
  const selectedName = document.getElementById('selectedName');
  const selectedDetails = document.getElementById('selectedDetails');
  const selectedInitials = document.getElementById('selectedInitials');
  const formFields = document.getElementById('formFieldsAfterSelect');
  const roleSelect = document.getElementById('roleSelect');
  const usernameInput = document.getElementById('usernameInput');

  let debounceTimer = null;

  searchInput.addEventListener('keyup', function () {
    clearTimeout(debounceTimer);
    const q = searchInput.value.trim();

    if (q.length < 2) {
      resultsBox.classList.add('d-none');
      return;
    }

    debounceTimer = setTimeout(async () => {
      const res = await fetch('{{ route("admin.users.search-employees") }}?q=' + encodeURIComponent(q));
      const employees = await res.json();

      if (employees.length === 0) {
        resultsBox.innerHTML = '<div class="list-group-item text-muted small">Laiha funsionáriu hetan (karik hotu-hotu iha ona konta login).</div>';
      } else {
        resultsBox.innerHTML = employees.map(emp => `
          <button type="button" class="list-group-item list-group-item-action employee-result"
                  data-id="${emp.id}" data-name="${emp.full_name}" data-code="${emp.employee_code}"
                  data-position="${emp.position}" data-role="${emp.role_name}" data-role-id="${emp.role_id}">
            <strong>${emp.full_name}</strong>
            <div class="small text-muted">${emp.employee_code} · ${emp.position} · ${emp.role_name}</div>
          </button>
        `).join('');
      }

      resultsBox.classList.remove('d-none');
    }, 300);
  });

  resultsBox.addEventListener('click', function (e) {
    const btn = e.target.closest('.employee-result');
    if (!btn) return;

    employeeIdInput.value = btn.dataset.id;
    selectedName.textContent = btn.dataset.name;
    selectedDetails.textContent = btn.dataset.code + ' · ' + btn.dataset.position + ' · Role atuál: ' + btn.dataset.role;
    selectedInitials.textContent = btn.dataset.name.split(' ').map(p => p[0]).slice(0, 2).join('').toUpperCase();
    roleSelect.value = btn.dataset.roleId;
    usernameInput.value = btn.dataset.name.split(' ')[0].toLowerCase();

    selectedCard.classList.remove('d-none');
    formFields.classList.remove('d-none');
    resultsBox.classList.add('d-none');
    searchInput.value = btn.dataset.name;
  });

  document.getElementById('clearSelectionBtn').addEventListener('click', function () {
    employeeIdInput.value = '';
    searchInput.value = '';
    selectedCard.classList.add('d-none');
    formFields.classList.add('d-none');
    searchInput.focus();
  });

  // Taka dropdown se klik iha fatin seluk
  document.addEventListener('click', function (e) {
    if (!e.target.closest('#employeeSearchInput') && !e.target.closest('#employeeSearchResults')) {
      resultsBox.classList.add('d-none');
    }
  });
});
</script>
@endsection
