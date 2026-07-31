@extends('layouts.app')
@section('title', 'Konfigurasaun Seguransa')
@section('page-title', 'Konfigurasaun')
@section('page-subtitle', 'Jere seguransa konta ita-nian')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Konfigurasaun</h1></div>
    </div>
  </div>

  <section class="panel" style="max-width:560px;">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-shield-check" aria-hidden="true"></i><span>Autentikasaun Dois-Fator (2FA)</span></h2>
        <p class="text-muted mb-0">Aumenta kama seguransa ba konta ho app autentikasaun.</p>
      </div>
    </div>

    <div class="p-3">
      <div id="tfa-disabled-state" class="d-none">
        <p class="mb-3 text-muted">2FA seidauk ativu ba konta ida-ne'e.</p>
        <button class="btn btn-primary" id="enable-btn">Ativa 2FA</button>
      </div>

      <div id="tfa-setup-state" class="d-none">
        <p>1. Skan QR code ne'e ho app autentikasaun ita-nian:</p>
        <div id="qr-code" class="mb-3"></div>
        <p>2. Hakerek kódigu 6-dijitu atu konfirma:</p>
        <div class="mb-3" style="max-width:200px;">
          <input type="text" id="confirm-code" class="form-control" placeholder="000000" inputmode="numeric">
        </div>
        <button class="btn btn-primary" id="confirm-btn">Konfirma</button>
        <div id="confirm-error" class="text-danger mt-2 small"></div>
      </div>

      <div id="tfa-enabled-state" class="d-none">
        <p class="mb-3 text-success"><i class="bi bi-shield-check"></i> 2FA ativu ona ba konta ida-ne'e.</p>
        <div class="mb-3">
          <button class="btn btn-outline-primary btn-sm" id="show-codes-btn">Haree Kódigu Rekuperasaun</button>
          <div id="recovery-codes" class="mt-3 d-none small" style="background:#f8f9fa;padding:14px;border-radius:8px;"></div>
        </div>
        <button class="btn btn-outline-danger" id="disable-btn">Dizativa 2FA</button>
      </div>
    </div>
  </section>
</div>
@endsection

@section('scripts')
<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  async function apiCall(url, method = 'GET', body = null) {
    return fetch(url, {
      method,
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
      body: body ? JSON.stringify(body) : null,
    });
  }

  function show(id) {
    ['tfa-disabled-state','tfa-setup-state','tfa-enabled-state'].forEach(el => {
      document.getElementById(el).classList.toggle('d-none', el !== id);
    });
  }

  async function refreshStatus() {
    const enabled = @json(auth()->user()->two_factor_confirmed_at !== null);
    show(enabled ? 'tfa-enabled-state' : 'tfa-disabled-state');
  }

  document.getElementById('enable-btn').addEventListener('click', async () => {
    const enableRes = await apiCall('/user/two-factor-authentication', 'POST');

    if (!enableRes.ok) {
      const errData = await enableRes.json().catch(() => ({}));
      Swal.fire({
        icon: 'error',
        title: 'La konsege ativa 2FA',
        html: `Status: ${enableRes.status}<br>${errData.message || 'Erru la hatene.'}<br><br><small class="text-muted">Se status 423, presiza konfirma password uluk — favor cheka config/fortify.php "confirmPassword".</small>`,
      });
      return;
    }

    const qrRes = await apiCall('/user/two-factor-qr-code');

    if (!qrRes.ok) {
      Swal.fire({ icon: 'error', title: 'La konsege buka QR code', text: 'Status: ' + qrRes.status + ' — konfirma pakote bacon/bacon-qr-code instaladu.' });
      return;
    }

    const qrData = await qrRes.json();

    if (!qrData.svg) {
      Swal.fire({ icon: 'error', title: 'QR code mamuk', text: 'Resposta server la iha SVG — konfirma bacon/bacon-qr-code instaladu no config:clear ona halo.' });
      return;
    }

    document.getElementById('qr-code').innerHTML = qrData.svg;
    show('tfa-setup-state');
  });

  document.getElementById('confirm-btn').addEventListener('click', async () => {
    const code = document.getElementById('confirm-code').value;
    const res = await apiCall('/user/confirmed-two-factor-authentication', 'POST', { code });
    if (res.ok) { refreshStatus(); }
    else {
      const data = await res.json();
      document.getElementById('confirm-error').textContent = data.message || 'Kódigu la valida.';
    }
  });

  document.getElementById('show-codes-btn').addEventListener('click', async () => {
    const res = await apiCall('/user/two-factor-recovery-codes');
    const codes = await res.json();
    const box = document.getElementById('recovery-codes');
    box.innerHTML = codes.map(c => `<div>${c}</div>`).join('');
    box.classList.remove('d-none');
  });

  document.getElementById('disable-btn').addEventListener('click', async () => {
    const result = await Swal.fire({
      title: 'Dizativa 2FA?',
      text: 'Konta ita-nian sei uza login password deit, sein verifikasaun adisionál.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#6b7280',
      confirmButtonText: 'Sin, dizativa',
      cancelButtonText: 'Kansela',
    });
    if (!result.isConfirmed) return;

    await apiCall('/user/two-factor-authentication', 'DELETE');
    show('tfa-disabled-state');
    Swal.fire({ icon: 'success', title: 'Susesu!', text: '2FA dizativa ona.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
  });

  refreshStatus();
</script>
@endsection
