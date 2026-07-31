@extends('layouts.app')
@section('title', 'Jeradór ID Card')

@section('extra-styles')
<style>
:root{
  --ink:#0a1f38; --ink-soft:#33475b;
  --gold:#D8A727; --gold-lt:#f0cd6a;
  --cream:#f7f9fc; --cream-dk:#e2e6ee;
  --border:#e2e6ee; --shadow:0 4px 18px rgba(0,0,0,.08);
  --radius:12px; --header-h:0px; --topbar-h:64px;
}

.card-page{display:grid;grid-template-columns:1fr 390px;gap:20px;align-items:start}
.card-controls-panel{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border)}
.card-controls-header{background:var(--ink);color:#fff;padding:14px 18px;border-radius:var(--radius) var(--radius) 0 0;display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid var(--gold)}
.card-controls-header h3{font-size:15px;margin:0;}
.count-badge{background:var(--gold);color:var(--ink);font-size:11px;font-weight:700;padding:2px 10px;border-radius:20px;}
.card-search-bar{padding:12px 16px;border-bottom:1px solid var(--cream-dk);display:flex;gap:8px}
.card-search-bar input,.card-search-bar select{flex:1;border:1.5px solid var(--cream-dk);border-radius:7px;padding:7px 10px;font-size:12.5px;outline:none}
.card-search-bar input:focus,.card-search-bar select:focus{border-color:var(--gold)}
.batch-list{max-height:440px;overflow-y:auto}
.batch-item{display:flex;align-items:center;gap:10px;padding:10px 16px;border-bottom:1px solid var(--cream-dk);cursor:pointer;transition:.15s;border-left:3px solid transparent}
.batch-item:hover{background:rgba(216,167,39,.06)}
.batch-item.active{background:rgba(216,167,39,.12);border-left-color:var(--gold)}
.bi-num{font-family:monospace;font-size:10.5px;color:var(--ink-soft);min-width:90px;flex-shrink:0}
.bi-name{font-size:12.5px;font-weight:600;flex:1}
.batch-actions{padding:14px 16px;display:flex;gap:8px;flex-wrap:wrap;border-top:1px solid var(--cream-dk)}
.badge{font-size:10px;padding:3px 9px;border-radius:20px;font-weight:600;}
.badge-ativu{background:#dcfce7;color:#16a34a;}
.badge-suspensu{background:#fee2e2;color:#dc2626;}
.badge-pending{background:#fef3c7;color:#b45309;}
.badge-expired{background:#e5e7eb;color:#4b5563;}

.card-preview-panel{position:sticky;top:76px}
.card-preview-title{font-size:16px;margin-bottom:14px;font-weight:700;color:var(--ink);}
.card-dl-actions{display:flex;flex-direction:column;gap:8px;margin-top:16px}
.btn-loading{opacity:.7;pointer-events:none}
.btn-gold{background:var(--gold);border:none;color:var(--ink);font-weight:700;padding:10px;border-radius:8px;width:100%;cursor:pointer;}
.btn-ghost{background:#fff;border:1px solid var(--cream-dk);color:var(--ink);padding:10px;border-radius:8px;width:100%;cursor:pointer;text-align:center;text-decoration:none;display:block;}

.id-card{width:100%;border-radius:12px;overflow:hidden;box-shadow:0 8px 36px rgba(0,0,0,.22);margin-bottom:16px}
.cf-header{background:linear-gradient(135deg,#0f2a52 0%,#173b6c 100%);padding:9pt 10px;display:flex;align-items:center;gap:8px;border-bottom:2px solid var(--gold)}
.cf-logo-img{width:26px;height:26px;border-radius:50%;background:#fff;flex-shrink:0;object-fit:contain;padding:1.5px;box-shadow:0 0 0 1px rgba(255,255,255,.5)}
.cf-org-label{flex:1;text-align:center;font-size:8.5px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:.07em;line-height:1.45;}
.cf-org-label .cf-org-sub{display:block;font-size:6.8px;font-weight:500;color:var(--gold-lt);letter-spacing:.06em;margin-top:1px}
.cf-body{background:#fff;padding:14px}
.cf-row{display:flex;gap:12px;align-items:flex-start}
.cf-photo{width:76px;height:90px;border-radius:8px;border:2.5px solid var(--gold);background:#eef1f6;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#aab;font-size:22px;flex-shrink:0}
.cf-photo img{width:100%;height:100%;object-fit:cover}
.cf-info{flex:1;min-width:0}
.cf-name{font-weight:700;font-size:13px;color:var(--ink);line-height:1.2;margin-bottom:3px}
.cf-role{font-size:9px;color:#B8891E;font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px}
.cf-field{font-size:9px;color:#667;margin-bottom:2px}
.cf-field span{color:var(--ink);font-weight:600}
.cf-card-num{font-family:monospace;font-size:8px;color:var(--gold);letter-spacing:.1em;margin-top:5px}
.cf-footer{background:var(--ink);border-top:1px solid rgba(255,255,255,.08);padding:8px 14px;display:flex;align-items:center;justify-content:space-between}
.cf-validity{font-size:8px;color:rgba(255,255,255,.55);line-height:1.7}
.cf-validity span{color:var(--gold-lt);font-weight:600}
.cf-qr-box{background:#fff;padding:3px;border-radius:4px;flex-shrink:0}
.cf-qr-box canvas,.cf-qr-box img{display:block}

.id-card-back{width:100%;border-radius:12px;overflow:hidden;box-shadow:0 8px 36px rgba(0,0,0,.22);margin-bottom:16px}
.cb-header{background:linear-gradient(135deg,#0a3a64,#0078c8);padding:8px 10px;display:flex;align-items:center;gap:8px;border-bottom:2px solid var(--gold)}
.cb-header-logo{width:18px;height:18px;border-radius:50%;background:#fff;flex-shrink:0;object-fit:contain;padding:1px;box-shadow:0 0 0 1px rgba(255,255,255,.5)}
.cb-header-title{font-size:9px;font-weight:700;color:var(--gold-lt);text-transform:uppercase;letter-spacing:.1em}
.cb-header-sub{font-size:7px;color:rgba(255,255,255,.45);margin-top:2px}
.cb-body{background:var(--cream);padding:12px 14px;display:flex;gap:12px;align-items:flex-start}
.cb-fields{flex:1;min-width:0}
.cb-field{margin-bottom:6px}
.cb-field label{font-size:7.5px;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-soft);display:block;margin-bottom:1px}
.cb-field p{font-size:10px;color:var(--ink);font-weight:500;margin:0;}
.cb-sig-line{border-top:1px solid var(--ink-soft);width:100px;margin-top:4px}
.cb-sig-label{font-size:7px;color:var(--ink-soft);margin-top:2px;text-transform:uppercase;letter-spacing:.06em}
.cb-qr-block{display:flex;flex-direction:column;align-items:center;gap:6px;flex-shrink:0}
.cb-qr-box{background:#fff;padding:5px;border-radius:6px;border:1.5px solid var(--gold)}
.cb-qr-box canvas,.cb-qr-box img{display:block}
.cb-qr-label{font-size:7px;color:var(--ink-soft);text-align:center;text-transform:uppercase;letter-spacing:.06em;line-height:1.4}
.cb-footer{background:var(--ink);padding:8px 14px;display:flex;align-items:center;gap:10px}
.cb-footer-url{font-family:monospace;font-size:6.5px;color:rgba(255,255,255,.45);word-break:break-all;flex:1}
.cb-footer-badge{font-size:7px;color:var(--gold-lt);text-transform:uppercase;letter-spacing:.06em;white-space:nowrap}

.auth-helper{background:#eef2ff;border-radius:8px;padding:10px 12px;font-size:11px;color:#444;display:flex;gap:8px;}

#toast{position:fixed;bottom:20px;right:20px;background:#16223b;color:#fff;padding:12px 20px;border-radius:8px;font-size:13px;opacity:0;transform:translateY(10px);transition:.3s;z-index:9999;max-width:320px;}
#toast.show{opacity:1;transform:translateY(0);}

@media(max-width:1100px){.card-page{grid-template-columns:1fr}.card-preview-panel{position:static}}

@media print{
  .admin-sidebar,.admin-navbar,.sidebar-backdrop,.card-controls-panel,.card-preview-title,.card-dl-actions,.auth-helper{display:none!important}
  .admin-main{margin-left:0!important;}
  .card-page{display:block!important}
  body *{visibility:hidden}
  #cardFront,#cardFront *,#cardBack,#cardBack *{visibility:visible}
  #cardFront{position:absolute;top:0;left:0;width:170pt}
  #cardBack{position:absolute;top:290pt;left:0;width:170pt}
}
</style>
@endsection

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-credit-card-2-front" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Jeradór ID Card</h1>
      <p class="text-muted mb-0">Buka funsionáriu, haree preview live, download ka imprimi.</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('id-cards.index') }}" class="btn btn-light btn-sm"><i class="bi bi-list"></i> Lista/Relatóriu</a>
  </div>
</div>

<div class="card-page">

  <!-- ESQUERDA: Lista Funsionáriu -->
  <div class="card-controls-panel">
    <div class="card-controls-header">
      <h3>🪪 Lista Funsionáriu</h3>
      <span class="count-badge" id="cardCount">…</span>
    </div>

    <div class="card-search-bar">
      <input type="text" id="cardSearch" placeholder="🔍 Buka naran ka ID…">
      <select id="cardFilterStatus">
        <option value="">Hotu-hotu</option>
        <option value="Active">Active</option>
        <option value="Pending">Pending</option>
        <option value="Suspended">Suspended</option>
      </select>
    </div>

    <div class="batch-list" id="batchList">
      <div style="padding:30px;text-align:center;color:var(--ink-soft)">⏳ A karrega…</div>
    </div>

    <div class="batch-actions">
      <button class="btn btn-primary btn-sm" onclick="printCard()">🖨️ Imprimi</button>
      <button class="btn btn-gold btn-sm" id="btnDownloadPdf" onclick="downloadPdf()">⬇️ Download PDF</button>
      <a id="btnOpenVerify" href="#" target="_blank" class="btn btn-ghost btn-sm" style="display:none">🔗 Verifikasaun</a>
    </div>
  </div>

  <!-- DIREITA: Preview Kartaun -->
  <div class="card-preview-panel">
    <p class="card-preview-title">Preview Kartaun</p>

    <div class="id-card" id="cardFront">
      <div class="cf-header">
        <img src="{{ asset('images/logo-rdtl.png') }}" alt="RDTL" class="cf-logo-img">
        <div class="cf-org-label">
          Conselho de Imprensa
          <span class="cf-org-sub">República Democrática de Timor-Leste</span>
        </div>
        <img src="{{ asset('images/logo-conselho.png') }}" alt="CI" class="cf-logo-img">
      </div>

      <div class="cf-body">
        <div class="cf-row">
          <div class="cf-photo" id="cfPhoto">👤</div>
          <div class="cf-info">
            <div class="cf-name" id="cfName">— Hili Funsionáriu —</div>
            <div class="cf-role" id="cfRole">—</div>
            <div class="cf-field">Departamentu: <span id="cfMuni">—</span></div>
            <div class="cf-field">Jéneru: <span id="cfGender">—</span></div>
            <div class="cf-field">Data Moris: <span id="cfDob">—</span></div>
            <div class="cf-card-num" id="cfCardNum">—</div>
          </div>
        </div>
      </div>

      <div class="cf-footer">
        <div class="cf-validity">
          Emisaun: <span id="cfIssue">—</span><br>
          Hotu:&nbsp;&nbsp;<span id="cfExpiry">—</span>
        </div>
        <div class="cf-qr-box" id="qrFront"></div>
      </div>
    </div>

    <div class="id-card-back" id="cardBack">
      <div class="cb-header">
        <img src="{{ asset('images/logo-rdtl.png') }}" alt="RDTL" class="cb-header-logo">
        <div style="flex:1;text-align:center">
          <div class="cb-header-title">Kartaun Identifikasaun Ofisiál</div>
          <div class="cb-header-sub">Dokumentu ne'e propriedade Conselho de Imprensa. La bele transfere ba ema seluk.</div>
        </div>
        <img src="{{ asset('images/logo-conselho.png') }}" alt="CI" class="cb-header-logo">
      </div>

      <div class="cb-body">
        <div class="cb-fields">
          <div class="cb-field"><label>Naran Kompletu</label><p id="cbName">—</p></div>
          <div class="cb-field"><label>Funsaun / Kargu</label><p id="cbRole">—</p></div>
          <div class="cb-field"><label>Organizasaun</label><p id="cbOrg">—</p></div>
          <div class="cb-field"><label>Status</label><p id="cbStatus">—</p></div>
          <div class="cb-field" style="margin-top:8px">
            <label>Asinatura Autorizada</label>
            <div class="cb-sig-line"></div>
            <div class="cb-sig-label">Prezidente Konsellu</div>
          </div>
        </div>
        <div class="cb-qr-block">
          <div class="cb-qr-box" id="qrBack"></div>
          <div class="cb-qr-label">Skan ba<br>Verifikasaun</div>
        </div>
      </div>

      <div class="cb-footer">
        <div class="cb-footer-badge">✅ Verifikadu</div>
        <div class="cb-footer-url" id="cbVerifyUrl">—</div>
      </div>
    </div>

    <div class="card-dl-actions">
      <button class="btn btn-gold" id="btnDownloadPdf2" onclick="downloadPdf()">⬇️ Download PDF</button>
      <button class="btn btn-ghost" onclick="printCard()">🖨️ Imprimi Kartaun</button>
      <a id="btnOpenVerify2" href="#" target="_blank" class="btn btn-ghost" style="display:none">🔗 Abri Pájina Verifikasaun</a>
    </div>

    <div class="auth-helper" style="margin-top:12px">
      <span>ℹ️</span>
      <span>PDF jera iha servidor — inklui QR Code verifikasaun, logo sira, no dadus hotu-hotu hanesan preview ne'ebé ita haree iha leten.</span>
    </div>
  </div>

</div>

<div id="toast"></div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
const CSRF = '{{ csrf_token() }}';
let activeId = null;
let currentData = null;

function loadList() {
  $.ajax({
    url: '{{ route("id-cards.list-data") }}',
    method: 'GET',
    data: { search: $('#cardSearch').val(), status: $('#cardFilterStatus').val() },
    headers: { 'X-CSRF-TOKEN': CSRF },
    success: function (res) {
      const rows = res.data ?? [];
      $('#cardCount').text(rows.length + ' funsionáriu');

      if (!rows.length) {
        $('#batchList').html('<div style="padding:30px;text-align:center;color:var(--ink-soft)">Laiha rezultadu.</div>');
        return;
      }

      let html = '';
      rows.forEach(function (j) {
        const cls = { Active:'badge-ativu', Suspended:'badge-suspensu', Pending:'badge-pending', Expired:'badge-expired' }[j.status] ?? '';
        html += `<div class="batch-item" data-id="${j.id}" onclick="loadPreview(${j.id})">
                   <div class="bi-num">${j.press_card_number}</div>
                   <div class="bi-name">${j.full_name}</div>
                   <span class="badge ${cls}">${j.status}</span>
                 </div>`;
      });
      $('#batchList').html(html);

      if (!activeId) loadPreview(rows[0].id);
    },
    error: function (xhr) { showToast('Erru karrega lista: ' + (xhr.responseJSON?.message ?? xhr.status)); }
  });
}

function loadPreview(id) {
  if (!id) return;
  activeId = id;

  $('.batch-item').removeClass('active');
  $(`.batch-item[data-id="${id}"]`).addClass('active');

  $.ajax({
    url: '/id-cards/' + id + '/preview',
    method: 'GET',
    headers: { 'X-CSRF-TOKEN': CSRF },
    success: function (j) {
      currentData = j;
      renderCard(j);
    },
    error: function (xhr) {
      showToast('Erru preview: ' + (xhr.responseJSON?.message ?? xhr.status));
    }
  });
}

function renderCard(j) {
  $('#cfPhoto').html(j.photo_url ? `<img src="${j.photo_url}" alt="foto">` : '👤');
  $('#cfName').text(j.full_name);
  $('#cfRole').text(j.job_title ?? '—');
  $('#cfMuni').text(j.municipality);
  $('#cfGender').text(j.gender ?? '—');
  $('#cfDob').text(j.date_of_birth ?? '—');
  $('#cfCardNum').text(j.press_card_number);
  $('#cfIssue').text(j.card_issue_date);
  $('#cfExpiry').text(j.card_expiry_date);
  buildQR('qrFront', j.verify_url, 44);

  $('#cbName').text(j.full_name);
  $('#cbRole').text(j.job_title ?? '—');
  $('#cbOrg').text(j.organization);
  $('#cbStatus').text(j.status);
  $('#cbVerifyUrl').text(j.verify_url);
  buildQR('qrBack', j.verify_url, 90);

  $('#btnOpenVerify,#btnOpenVerify2').attr('href', j.verify_url).show();
}

function buildQR(containerId, url, size) {
  const el = document.getElementById(containerId);
  el.innerHTML = '';
  if (!url) return;
  try {
    new QRCode(el, { text: url, width: size, height: size, colorDark: '#0a1f38', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
  } catch (e) { console.error('QRCode error:', e); }
}

function downloadPdf() {
  if (!currentData || !activeId) {
    showToast('⚠️ Favor hili funsionáriu dahuluk husi lista karuk.');
    return;
  }
  const btns = ['#btnDownloadPdf', '#btnDownloadPdf2'];
  btns.forEach(b => $(b).addClass('btn-loading').text('⏳ A prepara PDF…'));

  const pdfUrl = '/employees/' + activeId + '/id-card';
  const link = document.createElement('a');
  link.href = pdfUrl; link.target = '_blank'; link.rel = 'noopener';
  document.body.appendChild(link); link.click(); document.body.removeChild(link);

  setTimeout(() => {
    $('#btnDownloadPdf').removeClass('btn-loading').text('⬇️ Download PDF');
    $('#btnDownloadPdf2').removeClass('btn-loading').text('⬇️ Download PDF');
  }, 2000);

  showToast('✅ PDF a download… favor verifika iha pasta Downloads.');
}

function printCard() {
  if (!currentData) { showToast('⚠️ Favor hili funsionáriu dahuluk.'); return; }
  window.print();
}

let searchTimer;
$('#cardSearch').on('input', function () { clearTimeout(searchTimer); searchTimer = setTimeout(loadList, 350); });
$('#cardFilterStatus').on('change', loadList);

function showToast(msg) {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 4000);
}

$(document).ready(function () { loadList(); });
</script>
@endsection
