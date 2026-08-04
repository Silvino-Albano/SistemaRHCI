@extends('layouts.app')
@section('title', 'Jeradór ID Card')

@section('extra-styles')
<style>
:root{
  --ink:#0a1f38; --ink-soft:#33475b;
  --gold:#D8A727; --gold-lt:#f0cd6a; --gold-dk:#B8891E;
  --cream:#f7f9fc; --cream-dk:#e2e6ee;
  --border:#e2e6ee; --shadow:0 4px 18px rgba(0,0,0,.08); --shadow-lg:0 8px 36px rgba(0,0,0,.22);
  --radius:14px; --radius-sm:9px;
}

/* ---------- Layout ---------- */
.card-page{display:grid;grid-template-columns:1fr 400px;gap:22px;align-items:start}

/* ---------- Left: employee list ---------- */
.card-controls-panel{background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden}
.card-controls-header{background:linear-gradient(135deg,var(--ink) 0%,#173b6c 100%);color:#fff;padding:16px 18px;display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid var(--gold)}
.card-controls-header h3{font-size:15px;margin:0;display:flex;align-items:center;gap:8px;font-weight:600}
.card-controls-header h3 i{color:var(--gold-lt)}
.count-badge{background:var(--gold);color:var(--ink);font-size:11px;font-weight:700;padding:3px 12px;border-radius:20px;letter-spacing:.02em}

.card-search-bar{padding:14px 16px;border-bottom:1px solid var(--cream-dk);display:flex;gap:8px;background:var(--cream)}
.card-search-bar .input-wrap{flex:1;position:relative}
.card-search-bar .input-wrap i{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#9aa7b8;font-size:12px}
.card-search-bar input{width:100%;border:1.5px solid var(--cream-dk);border-radius:8px;padding:8px 10px 8px 30px;font-size:12.5px;outline:none;transition:.15s;background:#fff}
.card-search-bar select{border:1.5px solid var(--cream-dk);border-radius:8px;padding:8px 10px;font-size:12.5px;outline:none;transition:.15s;background:#fff}
.card-search-bar input:focus,.card-search-bar select:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(216,167,39,.15)}

.batch-list{max-height:480px;overflow-y:auto}
.batch-list::-webkit-scrollbar{width:6px}
.batch-list::-webkit-scrollbar-thumb{background:var(--cream-dk);border-radius:6px}
.batch-list::-webkit-scrollbar-thumb:hover{background:#c7ceda}

.batch-item{display:flex;align-items:center;gap:10px;padding:11px 16px;border-bottom:1px solid var(--cream-dk);cursor:pointer;transition:.15s ease;border-left:3px solid transparent}
.batch-item:hover{background:rgba(216,167,39,.07)}
.batch-item.active{background:rgba(216,167,39,.13);border-left-color:var(--gold)}
.batch-item:focus-visible{outline:2px solid var(--gold);outline-offset:-2px}
.bi-num{font-family:'SFMono-Regular',Consolas,monospace;font-size:10.5px;color:var(--ink-soft);min-width:88px;flex-shrink:0}
.bi-name{font-size:12.5px;font-weight:600;flex:1;color:var(--ink);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.badge{font-size:10px;padding:3px 10px;border-radius:20px;font-weight:700;letter-spacing:.02em;flex-shrink:0}
.bi-detail-btn{flex-shrink:0;width:26px;height:26px;border-radius:7px;border:1.5px solid var(--cream-dk);background:#fff;color:var(--ink-soft);display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:12px;transition:.15s}
.bi-detail-btn:hover{border-color:var(--gold);color:var(--gold-dk);background:rgba(216,167,39,.08)}
.badge-ativu{background:#dcfce7;color:#16a34a}
.badge-suspensu{background:#fee2e2;color:#dc2626}
.badge-pending{background:#fef3c7;color:#b45309}
.badge-expired{background:#e5e7eb;color:#4b5563}

.list-empty-state{padding:44px 20px;text-align:center;color:var(--ink-soft)}
.list-empty-state i{font-size:26px;color:var(--cream-dk);display:block;margin-bottom:10px}

.batch-pagination{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 16px;border-top:1px solid var(--cream-dk);background:var(--cream)}
.page-nav-btn{border:1.5px solid var(--cream-dk);background:#fff;color:var(--ink);font-size:11.5px;font-weight:600;padding:6px 12px;border-radius:7px;cursor:pointer;transition:.15s;display:flex;align-items:center;gap:4px}
.page-nav-btn:hover:not(:disabled){border-color:var(--gold);color:var(--gold-dk)}
.page-nav-btn:disabled{opacity:.4;cursor:not-allowed}
.page-info{font-size:11px;color:var(--ink-soft);font-weight:600}

.checkup-warning{display:flex;gap:10px;background:#fff7e6;border:1.5px solid #f0cd6a;border-radius:9px;padding:12px 14px;margin-bottom:14px;font-size:12px;color:#6b4c05;line-height:1.5}
.checkup-warning i{font-size:16px;color:#b8891e;margin-top:1px;flex-shrink:0}
.checkup-warning-link{display:inline-flex;align-items:center;gap:5px;margin-top:7px;font-size:11.5px;font-weight:700;color:#b8891e;text-decoration:none}
.checkup-warning-link:hover{text-decoration:underline}
.btn-action.btn-disabled{opacity:.45;cursor:not-allowed;pointer-events:none}

/* ---------- Right: card preview ---------- */
.card-preview-panel{position:sticky;top:76px}
.card-preview-title{font-size:16px;margin-bottom:14px;font-weight:700;color:var(--ink);display:flex;align-items:center;gap:8px}
.card-preview-title i{color:var(--gold-dk)}

.card-dl-actions{display:flex;flex-direction:column;gap:9px;margin-top:16px}
.btn-action{display:flex;align-items:center;justify-content:center;gap:8px;border-radius:9px;padding:11px;font-size:13.5px;font-weight:700;width:100%;cursor:pointer;transition:.15s ease;border:none}
.btn-action i{font-size:14px}
.btn-gold{background:linear-gradient(135deg,var(--gold-lt),var(--gold));color:var(--ink);box-shadow:0 3px 10px rgba(216,167,39,.35)}
.btn-gold:hover{transform:translateY(-1px);box-shadow:0 5px 14px rgba(216,167,39,.45)}
.btn-ghost{background:#fff;border:1.5px solid var(--cream-dk);color:var(--ink);text-decoration:none}
.btn-ghost:hover{border-color:var(--gold);color:var(--gold-dk);transform:translateY(-1px)}
.btn-loading{opacity:.65;pointer-events:none}

.id-card{width:100%;border-radius:12px;overflow:hidden;box-shadow:var(--shadow-lg);margin-bottom:16px;transition:.2s}
.cf-header{background:linear-gradient(135deg,#0f2a52 0%,#173b6c 100%);padding:9pt 10px;display:flex;align-items:center;gap:8px;border-bottom:2px solid var(--gold)}
.cf-logo-img{width:26px;height:26px;border-radius:50%;background:#fff;flex-shrink:0;object-fit:contain;padding:1.5px;box-shadow:0 0 0 1px rgba(255,255,255,.5)}
.cf-org-label{flex:1;text-align:center;font-size:8.5px;font-weight:700;color:#fff;text-transform:uppercase;letter-spacing:.07em;line-height:1.45}
.cf-org-label .cf-org-sub{display:block;font-size:6.8px;font-weight:500;color:var(--gold-lt);letter-spacing:.06em;margin-top:1px}
.cf-body{background:#fff;padding:14px}
.cf-row{display:flex;gap:12px;align-items:flex-start}
.cf-photo{width:76px;height:90px;border-radius:8px;border:2.5px solid var(--gold);background:#eef1f6;overflow:hidden;display:flex;align-items:center;justify-content:center;color:#aab;font-size:22px;flex-shrink:0}
.cf-photo img{width:100%;height:100%;object-fit:cover}
.cf-photo i{font-size:26px;color:#c3cbd8}
.cf-info{flex:1;min-width:0}
.cf-name{font-weight:700;font-size:13px;color:var(--ink);line-height:1.2;margin-bottom:3px}
.cf-role{font-size:9px;color:var(--gold-dk);font-weight:700;text-transform:uppercase;letter-spacing:.06em;margin-bottom:7px}
.cf-field{font-size:9px;color:#667;margin-bottom:2px}
.cf-field span{color:var(--ink);font-weight:600}
.cf-card-num{font-family:'SFMono-Regular',Consolas,monospace;font-size:8px;color:var(--gold-dk);letter-spacing:.1em;margin-top:5px}
.cf-footer{background:var(--ink);border-top:1px solid rgba(255,255,255,.08);padding:8px 14px;display:flex;align-items:center;justify-content:space-between}
.cf-validity{font-size:8px;color:rgba(255,255,255,.55);line-height:1.7}
.cf-validity span{color:var(--gold-lt);font-weight:600}
.cf-qr-box{background:#fff;padding:3px;border-radius:4px;flex-shrink:0}
.cf-qr-box canvas,.cf-qr-box img{display:block}

.id-card-back{width:100%;border-radius:12px;overflow:hidden;box-shadow:var(--shadow-lg);margin-bottom:16px}
.cb-header{background:linear-gradient(135deg,#0a3a64,#0078c8);padding:8px 10px;display:flex;align-items:center;gap:8px;border-bottom:2px solid var(--gold)}
.cb-header-logo{width:18px;height:18px;border-radius:50%;background:#fff;flex-shrink:0;object-fit:contain;padding:1px;box-shadow:0 0 0 1px rgba(255,255,255,.5)}
.cb-header-title{font-size:9px;font-weight:700;color:var(--gold-lt);text-transform:uppercase;letter-spacing:.1em}
.cb-header-sub{font-size:7px;color:rgba(255,255,255,.45);margin-top:2px}
.cb-body{background:var(--cream);padding:12px 14px;display:flex;gap:12px;align-items:flex-start}
.cb-fields{flex:1;min-width:0}
.cb-field{margin-bottom:6px}
.cb-field label{font-size:7.5px;text-transform:uppercase;letter-spacing:.08em;color:var(--ink-soft);display:block;margin-bottom:1px}
.cb-field p{font-size:10px;color:var(--ink);font-weight:500;margin:0}
.cb-sig-line{border-top:1px solid var(--ink-soft);width:100px;margin-top:4px}
.cb-sig-label{font-size:7px;color:var(--ink-soft);margin-top:2px;text-transform:uppercase;letter-spacing:.06em}
.cb-qr-block{display:flex;flex-direction:column;align-items:center;gap:6px;flex-shrink:0}
.cb-qr-box{background:#fff;padding:5px;border-radius:6px;border:1.5px solid var(--gold)}
.cb-qr-box canvas,.cb-qr-box img{display:block}
.cb-qr-label{font-size:7px;color:var(--ink-soft);text-align:center;text-transform:uppercase;letter-spacing:.06em;line-height:1.4}
.cb-footer{background:var(--ink);padding:8px 14px;display:flex;align-items:center;gap:10px}
.cb-footer-url{font-family:'SFMono-Regular',Consolas,monospace;font-size:6.5px;color:rgba(255,255,255,.45);word-break:break-all;flex:1}
.cb-footer-badge{font-size:7px;color:var(--gold-lt);text-transform:uppercase;letter-spacing:.06em;white-space:nowrap;display:flex;align-items:center;gap:4px}

.auth-helper{background:#eef2ff;border-radius:9px;padding:11px 13px;font-size:11.5px;color:#444;display:flex;gap:9px;line-height:1.5}
.auth-helper i{color:#5b6bd6;font-size:14px;margin-top:1px}

#toast{position:fixed;bottom:20px;right:20px;background:#16223b;color:#fff;padding:12px 20px;border-radius:8px;font-size:13px;opacity:0;transform:translateY(10px);transition:.3s;z-index:9999;max-width:320px;display:flex;align-items:center;gap:8px}
#toast.show{opacity:1;transform:translateY(0)}

@media(max-width:1100px){.card-page{grid-template-columns:1fr}.card-preview-panel{position:static}}

@media print{
  .admin-sidebar,.admin-navbar,.sidebar-backdrop,.card-controls-panel,.card-preview-title,.card-dl-actions,.auth-helper{display:none!important}
  .admin-main{margin-left:0!important}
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
      <h1 class="h3 mb-1">ID Card</h1>
      <p class="text-muted mb-0">Buka funsionáriu, haree preview live, download, imprimi, no kontrola emisaun.</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('id-cards.export-excel') }}" class="btn btn-outline-success btn-sm">
      <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
  </div>
</div>

<!-- KPI -->
<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-primary">
      <div class="metric-label">Total Funsionáriu</div>
      <div class="metric-value">{{ $totalEmployees }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-success">
      <div class="metric-label">Iha ID Card</div>
      <div class="metric-value">{{ $totalWithCard }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-danger">
      <div class="metric-label">Seidauk Iha ID Card</div>
      <div class="metric-value">{{ $totalWithoutCard }}</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="metric-card metric-warning">
      <div class="metric-label">Total Scan Prezensa</div>
      <div class="metric-value">{{ $totalScans }}</div>
    </div>
  </div>
</div>

<div class="card-page">

  <!-- ESQUERDA: Lista Funsionáriu -->
  <div class="card-controls-panel">
    <div class="card-controls-header">
      <h3><i class="bi bi-person-vcard"></i> Lista Funsionáriu</h3>
      <span class="count-badge" id="cardCount">…</span>
    </div>

    <div class="card-search-bar">
      <div class="input-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="cardSearch" placeholder="Buka naran ka ID…">
      </div>
      <select id="cardFilterStatus">
        <option value="">Hotu-hotu</option>
        <option value="Active">Active</option>
        <option value="Pending">Pending</option>
        <option value="Suspended">Suspended</option>
      </select>
    </div>

    <div class="batch-list" id="batchList">
      <div class="list-empty-state"><i class="bi bi-hourglass-split"></i>A karrega…</div>
    </div>

    <div class="batch-pagination" id="batchPagination">
      <button type="button" class="page-nav-btn" id="btnPrevPage" onclick="goToPage(currentPage - 1)" disabled>
        <i class="bi bi-chevron-left"></i> Kotuk
      </button>
      <span class="page-info" id="pageInfo">—</span>
      <button type="button" class="page-nav-btn" id="btnNextPage" onclick="goToPage(currentPage + 1)" disabled>
        Oin <i class="bi bi-chevron-right"></i>
      </button>
    </div>
  </div>

  <!-- DIREITA: Preview Kartaun (aksaun hotu-hotu hela iha ne'e deit) -->
  <div class="card-preview-panel">
    <p class="card-preview-title"><i class="bi bi-eye"></i> Preview Kartaun</p>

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
          <div class="cf-photo" id="cfPhoto"><i class="bi bi-person-fill"></i></div>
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

      <div class="cb-body fs-2">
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
        <div class="cb-footer-badge"><i class="bi bi-patch-check-fill"></i> Verifikadu</div>
        <div class="cb-footer-url" id="cbVerifyUrl">—</div>
      </div>
    </div>

    <div id="docCheckupWarning" class="checkup-warning" style="display:none">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <div>
        <strong id="checkupMsg">Funsionáriu ida-ne'e seidauk kompleta dokumentu.</strong>
        <p class="mb-0">Download no Imprimi sei bloka to'o kompleta. Favor bá tab "Foto &amp; Asinatura" iha perfil funsionáriu.</p>
        <a href="#" id="btnGoCompleteProfile" target="_blank" class="checkup-warning-link">
          <i class="bi bi-arrow-right-circle"></i> Bá Kompleta Foto/Asinatura
        </a>
      </div>
    </div>

    <div class="card-dl-actions">
      <button class="btn-action btn-gold" id="btnDownloadPdf" onclick="downloadPdf()">
        <i class="bi bi-download"></i> Download PDF
      </button>
      <button class="btn-action btn-ghost" onclick="printCard()">
        <i class="bi bi-printer"></i> Imprimi Kartaun
      </button>
      <a id="btnOpenVerify" href="#" target="_blank" class="btn-action btn-ghost" style="display:none">
        <i class="bi bi-box-arrow-up-right"></i> Abri Pájina Verifikasaun
      </a>
    </div>

    <div class="auth-helper" style="margin-top:12px">
      <i class="bi bi-info-circle-fill"></i>
      <span>PDF jera iha servidor — inklui QR Code verifikasaun, logo sira, no dadus hotu-hotu hanesan preview ne'ebé ita haree iha leten.</span>
    </div>
  </div>

</div>

<div id="toast"></div>
@endsection

@section('scripts')
<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
<!-- <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script> -->
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script> -->

<script>
const CSRF = '{{ csrf_token() }}';
let activeId = null;
let currentData = null;
let currentPage = 1;
let currentSearchTerm = '';

function loadList(page) {
  currentPage = page || 1;

  $.ajax({
    url: '{{ route("id-cards.list-data") }}',
    method: 'GET',
    data: { search: $('#cardSearch').val(), status: $('#cardFilterStatus').val(), page: currentPage, per_page: 15 },
    headers: { 'X-CSRF-TOKEN': CSRF },
    success: function (res) {
      const rows = res.data ?? [];
      $('#cardCount').text(res.total + ' funsionáriu');
      renderPagination(res);

      if (!rows.length) {
        $('#batchList').html('<div class="list-empty-state"><i class="bi bi-inbox"></i>Laiha rezultadu.</div>');
        return;
      }

      let html = '';
      rows.forEach(function (j) {
        const cls = { Active:'badge-ativu', Suspended:'badge-suspensu', Pending:'badge-pending', Expired:'badge-expired' }[j.status] ?? '';
        const incomplete = !j.has_photo || !j.has_signature;
        const warnIcon = incomplete ? '<i class="bi bi-exclamation-triangle-fill" style="color:#b8891e;font-size:11px" title="Seidauk kompleta foto/asinatura"></i>' : '';
        html += `<div class="batch-item" data-id="${j.id}" tabindex="0" onclick="loadPreview(${j.id})">
                   <div class="bi-num">${j.press_card_number}</div>
                   <div class="bi-name">${j.full_name}</div>
                   ${warnIcon}
                   <span class="badge ${cls}">${j.status}</span>
                   <a href="/employees/${j.id}" class="bi-detail-btn" title="Haree detallu funsionáriu" onclick="event.stopPropagation()">
                     <i class="bi bi-eye"></i>
                   </a>
                 </div>`;
      });
      $('#batchList').html(html);

      if (!activeId) loadPreview(rows[0].id);
      else $(`.batch-item[data-id="${activeId}"]`).addClass('active');
    },
    error: function (xhr) { showToast('Erru karrega lista: ' + (xhr.responseJSON?.message ?? xhr.status)); }
  });
}

function renderPagination(res) {
  const info = res.total ? `Pájina ${res.current_page} husi ${res.last_page} (${res.from}–${res.to} husi ${res.total})` : '—';
  $('#pageInfo').text(info);
  $('#btnPrevPage').prop('disabled', res.current_page <= 1);
  $('#btnNextPage').prop('disabled', res.current_page >= res.last_page);
}

function goToPage(page) {
  if (page < 1) return;
  loadList(page);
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
      renderDocCheckup(j);
    },
    error: function (xhr) {
      showToast('Erru preview: ' + (xhr.responseJSON?.message ?? xhr.status));
    }
  });
}

/**
 * Check-up dokumentu — bainhira funsionáriu hili, verifika ho'o se nia
 * ona iha FOTO no ASINATURA rejistadu. Se lae, hatudu banner avizu no
 * bloka butaun Download/Imprimi (gray-out + la bele click).
 */
function renderDocCheckup(j) {
  const missingPhoto = !j.has_photo;
  const missingSig = !j.has_signature;
  const incomplete = missingPhoto || missingSig;

  const $warning = $('#docCheckupWarning');
  const $downloadBtn = $('#btnDownloadPdf');
  const $printBtn = $('.btn-action.btn-ghost').filter(function () { return $(this).attr('onclick') === 'printCard()'; });

  if (incomplete) {
    const missingLabel = (missingPhoto && missingSig) ? 'foto no asinatura' : (missingPhoto ? 'foto' : 'asinatura');
    $('#checkupMsg').text(`"${j.full_name}" seidauk iha ${missingLabel}.`);
    $('#btnGoCompleteProfile').attr('href', j.complete_profile_url);
    $warning.show();
    $downloadBtn.addClass('btn-disabled');
    $printBtn.addClass('btn-disabled');
  } else {
    $warning.hide();
    $downloadBtn.removeClass('btn-disabled');
    $printBtn.removeClass('btn-disabled');
  }
}

function renderCard(j) {
  $('#cfPhoto').html(j.photo_url ? `<img src="${j.photo_url}" alt="foto">` : '<i class="bi bi-person-fill"></i>');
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

  $('#btnOpenVerify').attr('href', j.verify_url).show();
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

  // Check-up dokumentu — bloka download se foto/asinatura seidauk kompletu
  if (!currentData.has_photo || !currentData.has_signature) {
    const missingLabel = (!currentData.has_photo && !currentData.has_signature) ? 'foto no asinatura' : (!currentData.has_photo ? 'foto' : 'asinatura');
    showToast(`⚠️ La bele download: "${currentData.full_name}" seidauk iha ${missingLabel}. Bá tab Foto & Asinatura uluk.`);
    return;
  }

  const $btn = $('#btnDownloadPdf');
  $btn.addClass('btn-loading').html('<i class="bi bi-hourglass-split"></i> A prepara PDF…');

  const pdfUrl = '/employees/' + activeId + '/id-card';
  const link = document.createElement('a');
  link.href = pdfUrl; link.target = '_blank'; link.rel = 'noopener';
  document.body.appendChild(link); link.click(); document.body.removeChild(link);

  setTimeout(() => {
    $btn.removeClass('btn-loading').html('<i class="bi bi-download"></i> Download PDF');
  }, 2000);

  showToast('✅ PDF a download… favor verifika iha pasta Downloads.');
}

function printCard() {
  if (!currentData) { showToast('⚠️ Favor hili funsionáriu dahuluk.'); return; }

  if (!currentData.has_photo || !currentData.has_signature) {
    const missingLabel = (!currentData.has_photo && !currentData.has_signature) ? 'foto no asinatura' : (!currentData.has_photo ? 'foto' : 'asinatura');
    showToast(`⚠️ La bele imprimi: "${currentData.full_name}" seidauk iha ${missingLabel}. Bá tab Foto & Asinatura uluk.`);
    return;
  }

  window.print();
}

let searchTimer;
$('#cardSearch').on('input', function () { clearTimeout(searchTimer); searchTimer = setTimeout(() => loadList(1), 350); });
$('#cardFilterStatus').on('change', function () { loadList(1); });

function showToast(msg) {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 4000);
}

$(document).ready(function () { loadList(1); });
</script>
@endsection