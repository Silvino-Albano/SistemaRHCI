@extends('layouts.app')
@section('title', 'Relatóriu ' . ucfirst($type))
@section('page-title', 'Relatóriu ' . match($type){'mensal'=>'Mensál','trimestral'=>'Trimestral','anual'=>'Anuál'})
@section('page-subtitle', 'Submisaun no aprovasaun relatóriu ' . match($type){'mensal'=>'mensál','trimestral'=>'trimestral','anual'=>'anuál'})
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu {{ match($type){'mensal'=>'Mensál','trimestral'=>'Trimestral','anual'=>'Anuál'} }}</h1>
        <p class="text-muted mb-0">{{ $reports->count() }} relatóriu</p>
      </div>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('institutional-reports.hub') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Folder</a>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUpload">
        <i class="bi bi-cloud-upload"></i> Submete Relatóriu
      </button>
    </div>
  </div>

  <section class="panel mb-3">
    <form method="GET" class="row g-2 align-items-end p-3">
      <div class="col-md-3">
        <label class="form-label small">Diresaun</label>
        <select name="direcao_id" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          @foreach($direcoes as $d)
            <option value="{{ $d->id }}" @selected(request('direcao_id') == $d->id)>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Tinan</label>
        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          @foreach($years as $y)
            <option value="{{ $y }}" @selected(request('year') == $y)>{{ $y }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small">Status</label>
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">-- Hotu-hotu --</option>
          <option value="pendente" @selected(request('status')=='pendente')>Hein Aprovasaun</option>
          <option value="aprovadu" @selected(request('status')=='aprovadu')>Aprovadu</option>
          <option value="rejeitadu" @selected(request('status')=='rejeitadu')>Rejeitadu</option>
        </select>
      </div>
    </form>
  </section>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Períodu</th><th>Diresaun</th><th>Títulu</th><th>Submete husi</th><th>Data</th><th>Status</th><th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reports as $r)
            <tr>
              <td class="fw-semibold">{{ $r->periodLabel() }}</td>
              <td>{{ $r->direcao->name ?? '—' }}</td>
              <td>{{ $r->title ?: '—' }}</td>
              <td>{{ $r->submittedBy->full_name ?? '—' }}</td>
              <td>{{ $r->submitted_at->format('d/m/Y H:i') }}</td>
              <td>
                <span class="badge text-bg-{{ $r->statusColor() }}">{{ $r->statusLabel() }}</span>
                @if($r->converted_to_pdf)
                  <span class="badge text-bg-light border" title="Orijinál: {{ $r->original_file_name }}"><i class="bi bi-arrow-repeat"></i> PDF</span>
                @endif
                @if($r->status !== 'pendente')
                  <div class="small text-muted mt-1">{{ $r->reviewedBy->full_name ?? '—' }} — {{ optional($r->reviewed_at)->format('d/m/Y') }}</div>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('institutional-reports.download', $r) }}" target="_blank" class="btn btn-light btn-sm" title="Haree/Download"><i class="bi bi-eye"></i></a>

                @if($canApprove && $r->status === 'pendente')
                  <button type="button" class="btn btn-outline-success btn-sm btn-approve"
                          data-url="{{ route('institutional-reports.approve', $r) }}"
                          data-period="{{ $r->periodLabel() }}" data-direcao="{{ $r->direcao->name ?? '' }}"
                          title="Aprova"><i class="bi bi-check-lg"></i></button>
                  <button type="button" class="btn btn-outline-danger btn-sm btn-reject"
                          data-url="{{ route('institutional-reports.reject', $r) }}"
                          data-period="{{ $r->periodLabel() }}" data-direcao="{{ $r->direcao->name ?? '' }}"
                          title="Rejeita"><i class="bi bi-x-lg"></i></button>
                @endif

                @if($r->status === 'aprovadu' && $r->reviewedBy)
                  <button type="button" class="btn btn-outline-primary btn-sm btn-view-sig"
                          data-name="{{ $r->reviewedBy->full_name }}"
                          data-date="{{ optional($r->reviewed_at)->format('d/m/Y H:i') }}"
                          data-comment="{{ $r->review_comment }}"
                          data-sig="{{ $r->reviewedBy->hasSignature() ? $r->reviewedBy->signatureDataUri() : '' }}"
                          title="Haree Asinatura"><i class="bi bi-pen"></i></button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Seidauk iha relatóriu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<!-- MODAL UPLOAD (fatin loos, FORA husi <table>) -->
<div class="modal fade" id="modalUpload" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('institutional-reports.store', $type) }}" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header"><h5 class="modal-title">Submete Relatóriu {{ match($type){'mensal'=>'Mensál','trimestral'=>'Trimestral','anual'=>'Anuál'} }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label small">Diresaun</label>
          <select name="direcao_id" class="form-select form-select-sm" required>
            <option value="">-- Hili --</option>
            @foreach($direcoes as $d)
              <option value="{{ $d->id }}">{{ $d->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-{{ $type === 'anual' ? '12' : '6' }}">
            <label class="form-label small">Tinan</label>
            <input type="number" name="year" class="form-control form-control-sm" value="{{ now()->year }}" required>
          </div>
          @if($type === 'mensal')
            <div class="col-6">
              <label class="form-label small">Fulan</label>
              <select name="month" class="form-select form-select-sm" required>
                @foreach(['Janeiru','Fevereiru','Marsu','Abríl','Maiu','Junhu','Jullu','Agustu','Setembru','Outubru','Novembru','Dezembru'] as $i => $m)
                  <option value="{{ $i+1 }}" @selected(now()->month == $i+1)>{{ $m }}</option>
                @endforeach
              </select>
            </div>
          @endif
          @if($type === 'trimestral')
            <div class="col-6">
              <label class="form-label small">Trimestre</label>
              <select name="quarter" class="form-select form-select-sm" required>
                <option value="1">Trimestre 1 (Jan-Mar)</option>
                <option value="2">Trimestre 2 (Abr-Jun)</option>
                <option value="3">Trimestre 3 (Jul-Set)</option>
                <option value="4">Trimestre 4 (Out-Dez)</option>
              </select>
            </div>
          @endif
        </div>

        <div class="mb-3">
          <label class="form-label small">Títulu (opsionál)</label>
          <input type="text" name="title" class="form-control form-control-sm">
        </div>
        <div class="mb-3">
          <label class="form-label small">Deskrisaun (opsionál)</label>
          <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label small">File (PDF/Word/Excel, máx 15MB)</label>
          <input type="file" name="file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
        <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-upload"></i> Submete</button>
      </div>
    </form>
  </div>
</div>

<!-- SweetAlert2 (uza CDN mesmu versaun ne'ebé sistema ona uza) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  const CSRF = @json(csrf_token());

  function submitForm(url, fields) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;
    form.style.display = 'none';

    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden'; csrfInput.name = '_token'; csrfInput.value = CSRF;
    form.appendChild(csrfInput);

    Object.entries(fields || {}).forEach(([key, val]) => {
      const input = document.createElement('input');
      input.type = 'hidden'; input.name = key; input.value = val ?? '';
      form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
  }

  // ═══ APROVA ═══
  document.querySelectorAll('.btn-approve').forEach(btn => {
    btn.addEventListener('click', function () {
      Swal.fire({
        title: 'Aprova Relatóriu?',
        html: `<div class="text-start small text-muted mb-2">${this.dataset.direcao} — ${this.dataset.period}</div>`,
        input: 'textarea',
        inputLabel: 'Nota (opsionál)',
        inputPlaceholder: 'Hakerek nota se presiza...',
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-check-lg"></i> Aprova (asina dijitál)',
        cancelButtonText: 'Kansela',
        confirmButtonColor: '#2F6F5E',
        cancelButtonColor: '#6c757d',
      }).then(result => {
        if (result.isConfirmed) {
          submitForm(this.dataset.url, { comment: result.value });
        }
      });
    });
  });

  // ═══ REJEITA ═══
  document.querySelectorAll('.btn-reject').forEach(btn => {
    btn.addEventListener('click', function () {
      Swal.fire({
        title: 'Rejeita Relatóriu?',
        html: `<div class="text-start small text-muted mb-2">${this.dataset.direcao} — ${this.dataset.period}</div>`,
        input: 'textarea',
        inputLabel: 'Motivu (obrigatóriu)',
        inputPlaceholder: 'Hakerek razaun rejeitasaun...',
        inputValidator: (value) => !value ? 'Favor hakerek motivu rejeitasaun.' : undefined,
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-x-lg"></i> Rejeita',
        cancelButtonText: 'Kansela',
        confirmButtonColor: '#C0392B',
        cancelButtonColor: '#6c757d',
      }).then(result => {
        if (result.isConfirmed) {
          submitForm(this.dataset.url, { comment: result.value });
        }
      });
    });
  });

  // ═══ HAREE ASINATURA ═══
  document.querySelectorAll('.btn-view-sig').forEach(btn => {
    btn.addEventListener('click', function () {
      const sigHtml = this.dataset.sig
        ? `<img src="${this.dataset.sig}" style="max-height:80px;max-width:220px;" class="mb-2">`
        : `<p class="text-muted fst-italic">(asinatura seidauk rejistadu)</p>`;
      const commentHtml = this.dataset.comment
        ? `<div class="alert alert-light border mt-3 text-start small">${this.dataset.comment}</div>`
        : '';

      Swal.fire({
        title: 'Aprovasaun',
        html: `
          ${sigHtml}<br>
          <div class="fw-bold">${this.dataset.name}</div>
          <div class="text-muted small">Diretor Ezekutivu — ${this.dataset.date}</div>
          ${commentHtml}
        `,
        confirmButtonText: 'Taka',
        confirmButtonColor: '#1D5CA6',
      });
    });
  });

  // ═══ Flash message (session status) → SweetAlert toast ═══
  @if (session('status'))
    Swal.fire({
      icon: 'success',
      text: @json(session('status')),
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3500,
      timerProgressBar: true,
    });
  @endif

  @if ($errors->any())
    Swal.fire({
      icon: 'error',
      title: 'Erru',
      html: `{!! implode('<br>', $errors->all()) !!}`,
    });
  @endif

});
</script>
@endsection
