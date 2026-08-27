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
              <td>
                {{ $r->title ?: '—' }}
                @if($r->isContentBased())
                  <span class="badge text-bg-light border ms-1" title="Testu copy-paste"><i class="bi bi-clipboard-check"></i></span>
                @else
                  <span class="badge text-bg-light border ms-1" title="File upload"><i class="bi bi-file-earmark"></i></span>
                @endif
              </td>
              <td>{{ $r->submittedBy->full_name ?? '—' }}</td>
              <td>{{ $r->submitted_at->format('d/m/Y H:i') }}</td>
              <td>
                <span class="badge text-bg-{{ $r->statusColor() }}">{{ $r->statusLabel() }}</span>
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

<!-- MODAL UPLOAD (fatin loos, FORA husi <table>) — dezeñu foun: luan (xl) + furak -->
<div class="modal fade" id="modalUpload" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <form method="POST" action="{{ route('institutional-reports.store', $type) }}" enctype="multipart/form-data" class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
      @csrf

      <div class="modal-header text-white border-0" style="background:linear-gradient(120deg,#0d1b30,#122446 60%,#173b6c);padding:20px 28px;">
        <div>
          <h5 class="modal-title mb-1 fw-bold">
            <i class="bi bi-cloud-upload-fill me-1"></i> Submete Relatóriu {{ match($type){'mensal'=>'Mensál','trimestral'=>'Trimestral','anual'=>'Anuál'} }}
          </h5>
          <p class="mb-0 small" style="color:rgba(255,255,255,.7);">Hatama informasaun períodu + konteúdu relatóriu iha okos.</p>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body p-4" style="background:#f7f9fc;max-height:75vh;overflow-y:auto;">

        <!-- SEKSAUN 1: IDENTIFIKASAUN -->
        <div class="upload-section mb-3">
          <div class="upload-section-title"><i class="bi bi-1-circle-fill"></i> Identifikasaun Relatóriu</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Diresaun</label>
              <select name="direcao_id" class="form-select" required>
                <option value="">-- Hili Diresaun --</option>
                @foreach($direcoes as $d)
                  <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-{{ $type === 'anual' ? '6' : '3' }}">
              <label class="form-label fw-semibold small">Tinan</label>
              <input type="number" name="year" class="form-control" value="{{ now()->year }}" required>
            </div>
            @if($type === 'mensal')
              <div class="col-md-3">
                <label class="form-label fw-semibold small">Fulan</label>
                <select name="month" class="form-select" required>
                  @foreach(['Janeiru','Fevereiru','Marsu','Abríl','Maiu','Junhu','Jullu','Agustu','Setembru','Outubru','Novembru','Dezembru'] as $i => $m)
                    <option value="{{ $i+1 }}" @selected(now()->month == $i+1)>{{ $m }}</option>
                  @endforeach
                </select>
              </div>
            @endif
            @if($type === 'trimestral')
              <div class="col-md-3">
                <label class="form-label fw-semibold small">Trimestre</label>
                <select name="quarter" class="form-select" required>
                  <option value="1">T1 (Jan-Mar)</option>
                  <option value="2">T2 (Abr-Jun)</option>
                  <option value="3">T3 (Jul-Set)</option>
                  <option value="4">T4 (Out-Dez)</option>
                </select>
              </div>
            @endif
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Títulu <span class="text-muted fw-normal">(opsionál)</span></label>
              <input type="text" name="title" class="form-control" placeholder="ez: Relatóriu Progresu Q1">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Deskrisaun <span class="text-muted fw-normal">(opsionál)</span></label>
              <input type="text" name="description" class="form-control" placeholder="Rezumu badak...">
            </div>
          </div>
        </div>

        <!-- SEKSAUN 2: KONTEÚDU -->
        <div class="upload-section">
          <div class="upload-section-title"><i class="bi bi-2-circle-fill"></i> Konteúdu Relatóriu</div>

          <div class="mode-switch mb-3">
            <button type="button" class="mode-btn active" data-mode="content" onclick="switchSubmitMode('content')">
              <i class="bi bi-clipboard-check"></i> Copy-Paste Testu
              <span class="badge text-bg-success ms-1">Rekomendadu</span>
            </button>
            <button type="button" class="mode-btn" data-mode="file" onclick="switchSubmitMode('file')">
              <i class="bi bi-file-earmark-arrow-up"></i> Upload File
            </button>
          </div>
          <input type="hidden" name="submit_mode" id="submitModeInput" value="content">

          <div id="modePaneContent">
            <div class="editor-hint mb-2">
              <i class="bi bi-lightbulb-fill"></i> Copy testu husi Microsoft Word (<kbd>Ctrl+C</kbd>) depois paste iha editor okos (<kbd>Ctrl+V</kbd>) — bold/lista/parágrafu mantein.
            </div>
            <div id="quillEditor" style="height:280px;background:#fff;border-radius:0 0 8px 8px;"></div>
            <textarea name="content" id="contentHidden" style="display:none;"></textarea>
          </div>

          <div id="modePaneFile" style="display:none;">
            <label class="form-label fw-semibold small">File (PDF/Word/Excel, máx 15MB)</label>
            <input type="file" name="file" id="fileInput" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
            <div class="alert alert-warning small mt-2 mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Modu ida-ne'e presiza LibreOffice (convert PDF) iha servidor — se seidauk konfigura, prefere "Copy-Paste Testu".</div>
          </div>
        </div>

      </div>

      <div class="modal-footer border-0 bg-white px-4 py-3">
        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Kansela</button>
        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-cloud-upload"></i> Submete Relatóriu</button>
      </div>
    </form>
  </div>
</div>

<style>
  .upload-section { background:#fff; border-radius:12px; padding:20px 22px; box-shadow:0 2px 8px rgba(0,0,0,.05); }
  .upload-section-title {
    font-weight:700; color:#122446; font-size:.95rem; margin-bottom:16px;
    display:flex; align-items:center; gap:8px; padding-bottom:10px; border-bottom:2px solid #f0cd6a;
  }
  .upload-section-title i { color:#D8A727; }

  .mode-switch { display:flex; gap:10px; background:#eef1f5; padding:6px; border-radius:10px; }
  .mode-btn {
    flex:1; border:none; background:transparent; padding:10px 14px; border-radius:8px;
    font-size:.85rem; font-weight:600; color:#5b6b74; cursor:pointer; transition:all .15s ease;
  }
  .mode-btn.active { background:#fff; color:#122446; box-shadow:0 2px 6px rgba(0,0,0,.1); }
  .mode-btn:hover:not(.active) { background:rgba(255,255,255,.5); }

  .editor-hint {
    background:#eef6fd; border:1px solid #cfe6f7; border-radius:8px 8px 0 0;
    padding:8px 12px; font-size:.8rem; color:#154480;
  }
  .editor-hint kbd { background:#122446; color:#fff; border-radius:3px; padding:1px 5px; font-size:.72rem; }

  #modalUpload .ql-toolbar { border-radius:8px 8px 0 0; border-color:#ddd; }
  #modalUpload .ql-container { border-radius:0 0 8px 8px; border-color:#ddd; font-size:.95rem; }
</style>

<script>
function switchSubmitMode(mode) {
  document.getElementById('submitModeInput').value = mode;
  document.getElementById('modePaneContent').style.display = mode === 'content' ? 'block' : 'none';
  document.getElementById('modePaneFile').style.display = mode === 'file' ? 'block' : 'none';
  document.querySelectorAll('.mode-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.mode === mode);
  });
}
</script>

<!-- Quill.js — editor testu simples (copy-paste husi Word mantein formatasaun báziku) -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<!-- SweetAlert2 (uza CDN mesmu versaun ne'ebé sistema ona uza) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ═══ Quill editor (modu "Copy-Paste Testu") ═══
  const quill = new Quill('#quillEditor', {
    theme: 'snow',
    placeholder: "Copy testu husi Word (Ctrl+C), depois paste ne'e (Ctrl+V)...",
    modules: {
      toolbar: [
        ['bold', 'italic', 'underline'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        [{ header: [1, 2, 3, false] }],
        ['blockquote'],
        ['clean'],
      ],
    },
  });

  const uploadForm = document.querySelector('#modalUpload form');
  const contentHidden = document.getElementById('contentHidden');
  const submitModeInput = document.getElementById('submitModeInput');
  const fileInput = document.getElementById('fileInput');

  // Sinkroniza konteúdu Quill → textarea vazíu (submete via form POST normál)
  uploadForm.addEventListener('submit', function (e) {
    if (submitModeInput.value === 'content') {
      const html = quill.root.innerHTML;
      const textOnly = quill.getText().trim();
      if (textOnly.length < 10) {
        e.preventDefault();
        Swal.fire({ icon: 'warning', title: 'Konteúdu badak liu', text: 'Favor hakerek/paste konteúdu relatóriu (pelumenus 10 caracter).' });
        return;
      }
      contentHidden.value = html;
      fileInput.removeAttribute('required');
    } else {
      if (! fileInput.files.length) {
        e.preventDefault();
        Swal.fire({ icon: 'warning', title: 'File la iha', text: 'Favor hili file atu upload.' });
        return;
      }
    }
  });

  // ═══ APROVA / REJEITA / HAREE ASINATURA (SweetAlert) ═══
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
