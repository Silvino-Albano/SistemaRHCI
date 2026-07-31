<section class="panel">
  <div class="panel-header">
    <div><h2 class="h5 mb-1 section-title"><i class="bi bi-person-vcard" aria-hidden="true"></i><span>Identifikasaun Pessoal</span></h2></div>
  </div>
  <div class="row g-3">
    <div class="col-md-6"><strong>Kódigu:</strong> {{ $employee->employee_code }}</div>
    <div class="col-md-6"><strong>Naran Kompletu:</strong> {{ $employee->full_name }}</div>
    <div class="col-md-6"><strong>Email:</strong> {{ $employee->email }}</div>
    <div class="col-md-6"><strong>Telefone:</strong> {{ $employee->phone ?? '—' }}</div>
    <div class="col-md-6"><strong>Data Moris:</strong> {{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</div>
    <div class="col-md-6"><strong>Sexu:</strong> {{ $employee->gender === 'M' ? 'Mane' : ($employee->gender === 'F' ? 'Feto' : '—') }}</div>
    <div class="col-md-4"><strong>No. BI:</strong> {{ $employee->nu_bi ?? '—' }}</div>
    <div class="col-md-4"><strong>No. Eleitorál:</strong> {{ $employee->nu_eleitoral ?? '—' }}</div>
    <div class="col-md-4"><strong>No. Pasaporte:</strong> {{ $employee->passport_number ?? '—' }}</div>
    <div class="col-md-4"><strong>No. Sigapnet:</strong> {{ $employee->sigapnet_number ?? '—' }}</div>
    <div class="col-12"><strong>Enderesu:</strong> {{ $employee->address ?? '—' }}</div>
  </div>
</section>
