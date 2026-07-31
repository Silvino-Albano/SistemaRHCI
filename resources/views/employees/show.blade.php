@extends('layouts.app')
@section('title', 'Perfil Funsionáriu')

@section('content')

<!-- HEADER PERFIL -->
<section class="panel mb-3">
  <div class="d-flex flex-wrap align-items-center gap-3">
    <span class="avatar-img d-flex align-items-center justify-content-center fw-semibold text-white flex-shrink-0"
          style="width:84px;height:84px;border-radius:14px;background:#1D5CA6;font-size:1.8rem;overflow:hidden;">
      @if($employee->hasPhoto())
        <img src="{{ $employee->photoDataUri() }}" style="width:100%;height:100%;object-fit:cover;">
      @else
        {{ collect(explode(' ', $employee->full_name))->map(fn($p) => mb_substr($p,0,1))->take(2)->join('') }}
      @endif
    </span>
    <div class="flex-grow-1">
      <h1 class="h4 mb-1">{{ $employee->full_name }}</h1>
      <p class="text-muted mb-2">{{ $employee->email }}</p>
      <div class="d-flex flex-wrap gap-2">
        <span class="badge text-bg-primary">{{ $employee->position }}</span>
        @if($employee->grade_code)
          <span class="badge text-bg-secondary">Grau {{ $employee->grade_code }} — Escalão {{ $employee->escalao }}</span>
        @endif
        <span class="badge text-bg-{{ $employee->status === 'ativu' ? 'success' : 'secondary' }}">{{ ucfirst($employee->status) }}</span>
      </div>
    </div>
    <div class="d-flex flex-column gap-2">
      <a href="{{ route('employees.id-card.pdf', $employee) }}" target="_blank" class="btn btn-primary btn-sm">
        <i class="bi bi-credit-card-2-front"></i> Jera ID Card
      </a>
      <form method="POST" action="{{ route('employees.id-card.regenerate', $employee) }}" class="js-confirm-delete" data-confirm-title="Jera QR Foun?" data-confirm-message="QR code antigu sei invalida — se kartaun fíziku ita ona imprime, tenke imprime foun." data-confirm-button="Sin, jera foun">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100"><i class="bi bi-arrow-repeat"></i> Jera QR Foun</button>
      </form>
    </div>
  </div>
</section>

<!-- TAB (karega dinámiku liu AJAX, URL "?tab=xxx" mantein estadu) -->
<ul class="nav nav-tabs mb-3" id="profileTabs" role="tablist">
  <li class="nav-item">
    <a href="?tab=identificacao" class="nav-link" data-tab="identificacao">
      <i class="bi bi-person-vcard me-1"></i> Identifikasaun Pessoal
    </a>
  </li>
  <li class="nav-item">
    <a href="?tab=grau" class="nav-link" data-tab="grau">
      <i class="bi bi-award me-1"></i> Grau/Nível
    </a>
  </li>
  <li class="nav-item">
    <a href="?tab=posicao" class="nav-link" data-tab="posicao">
      <i class="bi bi-diagram-3 me-1"></i> Pozisaun
    </a>
  </li>
  <li class="nav-item">
    <a href="?tab=habilitasaun" class="nav-link" data-tab="habilitasaun">
      <i class="bi bi-mortarboard me-1"></i> Habilitasaun Akadémika
    </a>
  </li>
  <li class="nav-item">
    <a href="?tab=foto-asinatura" class="nav-link" data-tab="foto-asinatura">
      <i class="bi bi-camera me-1"></i> Foto & Asinatura
    </a>
  </li>
  <li class="nav-item">
    <a href="?tab=documentos" class="nav-link" data-tab="documentos">
      <i class="bi bi-file-earmark-pdf me-1"></i> Dokumentu
    </a>
  </li>
</ul>

<div id="tabContentContainer" style="min-height:200px;">
  <div class="text-center text-muted py-5"><i class="bi bi-hourglass-split"></i> A karega...</div>
</div>

<!-- BALANSU LISENSA -->
<div class="row g-3 mb-3 mt-1">
  <div class="col-12">
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-calendar2-check" aria-hidden="true"></i><span>Balansu Lisensa {{ date('Y') }}</span></h2>
          <p class="text-muted mb-0">Loron lisensa ne'ebé hela tuir tipu.</p>
        </div>
      </div>
      <div class="row g-3">
        @forelse($employee->allLeaveBalances() as $bal)
          <div class="col-md-3 col-6">
            <div class="metric-card {{ $bal->balance <= 3 ? 'metric-danger' : 'metric-primary' }}">
              <div class="metric-label">{{ $bal->leave_type_name }}</div>
              <div class="metric-value" style="font-size:1.6rem;">{{ $bal->balance }} <small class="text-muted" style="font-size:.8rem;">/ {{ $bal->max_days_per_year }}</small></div>
              <div class="metric-meta">uza {{ $bal->days_used }} loron</div>
            </div>
          </div>
        @empty
          <p class="text-muted">Seidauk iha dadus balansu.</p>
        @endforelse
      </div>
    </section>
  </div>
</div>

<!-- RATING ATIVIDADE -->
<div class="row g-3">
  <div class="col-12">
    <section class="panel">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-graph-up" aria-hidden="true"></i><span>Rating Atividade Diária</span></h2>
          <p class="text-muted mb-0">Porsentu loron servisu ho rejistu atividade, 6 fulan ikus liu.</p>
        </div>
      </div>
      <div class="chart-bars" style="grid-template-columns: repeat({{ count($activityRating) }}, minmax(60px, 1fr)); height:220px;">
        @foreach($activityRating as $m)
          <div class="chart-column">
            <span style="--bar-size: {{ max($m['rate'], 4) }}%; background: linear-gradient(180deg, {{ $m['rate'] >= 80 ? '#1D5CA6, #0f766e' : ($m['rate'] >= 50 ? '#D8A727, #b8860b' : '#dc2626, #991b1b') }});"></span>
            <small>{{ $m['label'] }}<br>{{ $m['rate'] }}%</small>
          </div>
        @endforeach
      </div>
    </section>
  </div>
</div>

@endsection

@section('extra-styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Great+Vibes&family=Sacramento&display=swap" rel="stylesheet">
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4/dist/signature_pad.umd.min.js"></script>
<script>
const EMPLOYEE_ID = {{ $employee->id }};
const TAB_BASE_URL = '{{ url('/employees/'.$employee->id) }}';
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const ALLOWED_TABS = ['identificacao', 'grau', 'posicao', 'habilitasaun', 'foto-asinatura', 'documentos'];

async function loadTab(tabName, pushState = true) {
  if (!ALLOWED_TABS.includes(tabName)) tabName = 'identificacao';

  document.querySelectorAll('#profileTabs .nav-link').forEach(a => a.classList.toggle('active', a.dataset.tab === tabName));

  const container = document.getElementById('tabContentContainer');
  container.innerHTML = '<div class="text-center text-muted py-5"><i class="bi bi-hourglass-split"></i> A karega...</div>';

  try {
    const res = await fetch(`${TAB_BASE_URL}/tab/${tabName}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    container.innerHTML = await res.text();

    if (pushState) {
      const url = new URL(window.location);
      url.searchParams.set('tab', tabName);
      window.history.pushState({ tab: tabName }, '', url);
    }

    // Re-inicializa JS espesífiku tab (webcam/asinatura mesak iha tab "foto-asinatura")
    if (tabName === 'foto-asinatura') {
      initFotoAsinaturaTab();
    }
  } catch (err) {
    container.innerHTML = '<div class="alert alert-danger m-3">Erru karega tab: ' + err.message + '</div>';
  }
}

document.querySelectorAll('#profileTabs .nav-link').forEach(a => {
  a.addEventListener('click', function (e) {
    e.preventDefault();
    loadTab(this.dataset.tab);
  });
});

window.addEventListener('popstate', function (e) {
  const tab = e.state?.tab || new URLSearchParams(window.location.search).get('tab') || 'identificacao';
  loadTab(tab, false);
});

// Karega tab inisiál tuir URL "?tab=xxx" (default: identificacao)
document.addEventListener('DOMContentLoaded', function () {
  const initialTab = new URLSearchParams(window.location.search).get('tab') || 'identificacao';
  loadTab(initialTab, false);
});

/* =========================================================
 * JS espesífiku tab "Foto & Asinatura" — chama fila-fali
 * KADA DALA tab ida-ne'e karega (AJAX), tanba elementu DOM
 * sira foun kada dala, la iha listener "hela" husi karga uluk.
 * ========================================================= */
function initFotoAsinaturaTab() {
  /* ===== SCAN DIRETA (dokumentu) — la aplika iha tab ida-ne'e, mesak documentos ===== */

  /* ===== WEBCAM — FOTO ===== */
  const video = document.getElementById('webcamVideo');
  const canvas = document.getElementById('photoCanvas');
  const preview = document.getElementById('photoPreview');
  const startBtn = document.getElementById('startCameraBtn');
  const captureBtn = document.getElementById('captureBtn');
  const retakeBtn = document.getElementById('retakeBtn');
  const saveBtn = document.getElementById('savePhotoBtn');
  let stream = null;
  let capturedDataUrl = null;

  startBtn.addEventListener('click', async () => {
    try {
      stream = await navigator.mediaDevices.getUserMedia({ video: { width: 320, height: 240 } });
      video.srcObject = stream;
      video.style.display = 'block';
      preview.style.display = 'none';
      captureBtn.disabled = false;
      startBtn.classList.add('d-none');
    } catch (err) {
      Swal.fire({ icon: 'error', title: 'La bele asesu camera', text: 'Konfirma browser iha permisaun asesu camera, no camera konektadu loos.' });
    }
  });

  captureBtn.addEventListener('click', () => {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    capturedDataUrl = canvas.toDataURL('image/png');

    preview.src = capturedDataUrl;
    preview.style.display = 'block';
    video.style.display = 'none';
    captureBtn.classList.add('d-none');
    retakeBtn.classList.remove('d-none');
    saveBtn.classList.remove('d-none');

    if (stream) { stream.getTracks().forEach(t => t.stop()); }
  });

  retakeBtn.addEventListener('click', () => {
    retakeBtn.classList.add('d-none');
    saveBtn.classList.add('d-none');
    startBtn.classList.remove('d-none');
    captureBtn.disabled = true;
    preview.style.display = 'none';
  });

  saveBtn.addEventListener('click', async () => {
    if (!capturedDataUrl) return;

    const res = await fetch(`${TAB_BASE_URL}/photo`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({ photo_data: capturedDataUrl }),
    });

    if (res.ok) {
      Swal.fire({ icon: 'success', title: 'Susesu!', text: 'Foto update ona.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
        .then(() => loadTab('foto-asinatura'));
    } else {
      Swal.fire({ icon: 'error', title: 'Erru', text: 'La konsege rai foto.' });
    }
  });

  /* ===== TOGGLE MODE: DESE vs HAKEREK ===== */
  window.toggleSignatureMode = function (mode) {
    document.getElementById('modeDrawBtn').classList.toggle('active', mode === 'draw');
    document.getElementById('modeTypeBtn').classList.toggle('active', mode === 'type');
    document.getElementById('drawModePanel').classList.toggle('d-none', mode !== 'draw');
    document.getElementById('typeModePanel').classList.toggle('d-none', mode !== 'type');
    if (mode === 'type') renderTypedSignature();
  };

  /* ===== MODE "HAKEREK NARAN" — font cursive ===== */
  const typedCanvas = document.getElementById('typedCanvas');
  const typedCtx = typedCanvas.getContext('2d');
  const typedNameInput = document.getElementById('typedNameInput');
  const fontStyleSelect = document.getElementById('fontStyleSelect');

  function renderTypedSignature() {
    const ratio = window.devicePixelRatio || 1;
    typedCanvas.width = typedCanvas.offsetWidth * ratio;
    typedCanvas.height = typedCanvas.offsetHeight * ratio;
    typedCtx.scale(ratio, ratio);

    typedCtx.clearRect(0, 0, typedCanvas.offsetWidth, typedCanvas.offsetHeight);
    typedCtx.fillStyle = '#ffffff';
    typedCtx.fillRect(0, 0, typedCanvas.offsetWidth, typedCanvas.offsetHeight);

    const font = fontStyleSelect.value;
    typedCtx.font = '48px ' + font;
    typedCtx.fillStyle = '#111827';
    typedCtx.textBaseline = 'middle';
    typedCtx.textAlign = 'center';
    typedCtx.fillText(typedNameInput.value || 'Naran', typedCanvas.offsetWidth / 2, typedCanvas.offsetHeight / 2);
  }

  if (document.fonts) {
    document.fonts.ready.then(renderTypedSignature);
  }

  typedNameInput.addEventListener('input', renderTypedSignature);
  fontStyleSelect.addEventListener('change', renderTypedSignature);

  document.getElementById('saveTypedSignatureBtn').addEventListener('click', async () => {
    renderTypedSignature();
    const dataUrl = typedCanvas.toDataURL('image/png');

    const res = await fetch(`${TAB_BASE_URL}/signature`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({ signature_data: dataUrl }),
    });

    if (res.ok) {
      Swal.fire({ icon: 'success', title: 'Susesu!', text: 'Asinatura update ona.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
        .then(() => loadTab('foto-asinatura'));
    } else {
      Swal.fire({ icon: 'error', title: 'Erru', text: 'La konsege rai asinatura.' });
    }
  });

  /* ===== SIGNATURE PAD — ASINATURA DIGITAL ===== */
  const sigCanvas = document.getElementById('signatureCanvas');
  function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    sigCanvas.width = sigCanvas.offsetWidth * ratio;
    sigCanvas.height = sigCanvas.offsetHeight * ratio;
    sigCanvas.getContext('2d').scale(ratio, ratio);
  }
  resizeCanvas();

  const signaturePad = new SignaturePad(sigCanvas, {
    backgroundColor: 'rgba(255,255,255,1)',
    minWidth: 1.2,
    maxWidth: 2.8,
    velocityFilterWeight: 0.85,
    throttle: 8,
  });

  document.getElementById('clearSignatureBtn').addEventListener('click', () => signaturePad.clear());

  document.getElementById('saveSignatureBtn').addEventListener('click', async () => {
    if (signaturePad.isEmpty()) {
      Swal.fire({ icon: 'warning', title: 'Asinatura mamuk', text: 'Favor dese asinatura uluk.' });
      return;
    }

    const dataUrl = signaturePad.toDataURL('image/png');

    const res = await fetch(`${TAB_BASE_URL}/signature`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
      body: JSON.stringify({ signature_data: dataUrl }),
    });

    if (res.ok) {
      Swal.fire({ icon: 'success', title: 'Susesu!', text: 'Asinatura update ona.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 })
        .then(() => loadTab('foto-asinatura'));
    } else {
      Swal.fire({ icon: 'error', title: 'Erru', text: 'La konsege rai asinatura.' });
    }
  });
}

/* ===== SCAN DIRETA — chama ponte lokál (scan_bridge.py) — delegasaun evento
   tanba botaun ne'e karega dinámiku iha tab "documentos" ===== */
document.addEventListener('click', async function (e) {
  const btn = e.target.closest('.scan-direct-btn');
  if (!btn) return;

  const type = btn.dataset.type;
  const label = btn.dataset.label;
  const originalHtml = btn.innerHTML;

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Hein scanner...';

  try {
    const scanRes = await fetch('http://localhost:5051/scan');
    if (!scanRes.ok) {
      const err = await scanRes.json().catch(() => ({}));
      throw new Error(err.error || 'Scan falha.');
    }

    const pdfBlob = await scanRes.blob();
    const formData = new FormData();
    formData.append('_token', csrfToken);
    formData.append('document_type', type);
    formData.append('file', pdfBlob, label.replace(/\s+/g, '_') + '.pdf');

    const uploadRes = await fetch(`${TAB_BASE_URL}/documents`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken },
      body: formData,
    });

    if (uploadRes.ok || uploadRes.redirected) {
      Swal.fire({ icon: 'success', title: 'Susesu!', text: label + ' scan no upload ona.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3500 })
        .then(() => loadTab('documentos'));
    } else {
      throw new Error('Upload falha.');
    }
  } catch (err) {
    Swal.fire({
      icon: 'error',
      title: 'Scan Direta la konsege',
      html: `${err.message}<br><br><small class="text-muted">Konfirma ponte lokál (scan_bridge.py) hala'o. Se seidauk instala, uza upload manuál.</small>`,
    });
  } finally {
    btn.disabled = false;
    btn.innerHTML = originalHtml;
  }
});
</script>
@endsection
