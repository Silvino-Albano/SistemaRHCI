@extends('layouts.app')

@section('title', 'Konfigurasaun Seguransa')
@section('page-title', 'Konfigurasaun')
@section('page-subtitle', 'Jere seguransa konta ita-nia')

@section('content')
<div class="panel" style="max-width:560px;">
  <div class="panel-title mb-1">Autentikasaun Dois-Fator (2FA)</div>
  <div class="panel-sub mb-3">Aumenta kama seguransa ba konta ho app autentikasaun (Google Authenticator, Authy, etc).</div>

  <div id="tfa-disabled-state" class="d-none">
    <p class="mb-3" style="font-size:.9rem;color:var(--text-muted);">2FA seidauk ativu ba konta ida-ne'e.</p>
    <button class="btn-emerald" id="enable-btn">Ativa 2FA</button>
  </div>

  <div id="tfa-setup-state" class="d-none">
    <p style="font-size:.9rem;">1. Skan QR code ne'e ho app autentikasaun ita-nia:</p>
    <div id="qr-code" class="mb-3"></div>
    <p style="font-size:.9rem;">2. Hakerek kódigu 6-dijitu atu konfirma:</p>
    <div class="mb-3" style="max-width:200px;">
      <input type="text" id="confirm-code" class="form-control" placeholder="000000" inputmode="numeric">
    </div>
    <button class="btn-emerald" id="confirm-btn" style="width:auto;padding:9px 20px;">Konfirma</button>
    <div id="confirm-error" class="text-danger mt-2" style="font-size:.82rem;"></div>
  </div>

  <div id="tfa-enabled-state" class="d-none">
    <p class="mb-3" style="font-size:.9rem;color:var(--emerald-dark);"><i class="bi bi-shield-check"></i> 2FA ativu ona ba konta ida-ne'e.</p>

    <div class="mb-3">
      <button class="btn-emerald" id="show-codes-btn" style="width:auto;padding:9px 16px;background:transparent;color:var(--emerald);border:1px solid var(--emerald);">
        Haree Kódigu Rekuperasaun
      </button>
      <div id="recovery-codes" class="mono mt-3 d-none" style="font-size:.85rem;background:var(--canvas);padding:14px;border-radius:10px;"></div>
    </div>

    <button class="btn-emerald" id="disable-btn" style="width:auto;padding:9px 16px;background:var(--coral);">
      Dizativa 2FA
    </button>
  </div>
</div>
@endsection

@section('scripts')
<script>
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

  async function apiCall(url, method = 'GET', body = null) {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
      },
      body: body ? JSON.stringify(body) : null,
    });
    return res;
  }

  function show(id) {
    ['tfa-disabled-state','tfa-setup-state','tfa-enabled-state'].forEach(el => {
      document.getElementById(el).classList.toggle('d-none', el !== id);
    });
  }

  async function refreshStatus() {
    // Fortify doesn't expose a direct "status" endpoint by default;
    // Check via your User model's two_factor_confirmed_at column, passed from controller,
    // or call /user with your normal auth/me endpoint. Simplify by checking a blade variable:
    const enabled = @json(auth()->user()->two_factor_confirmed_at !== null);
    show(enabled ? 'tfa-enabled-state' : 'tfa-disabled-state');
  }

  document.getElementById('enable-btn').addEventListener('click', async () => {
    await apiCall('/user/two-factor-authentication', 'POST');
    const qrRes = await apiCall('/user/two-factor-qr-code');
    const qrData = await qrRes.json();
    document.getElementById('qr-code').innerHTML = qrData.svg;
    show('tfa-setup-state');
  });

  document.getElementById('confirm-btn').addEventListener('click', async () => {
    const code = document.getElementById('confirm-code').value;
    const res = await apiCall('/user/confirmed-two-factor-authentication', 'POST', { code });
    if (res.ok) {
      refreshStatus();
    } else {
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
    if (!confirm('Ita-boot loos katak hakarak dizativa 2FA?')) return;
    await apiCall('/user/two-factor-authentication', 'DELETE');
    show('tfa-disabled-state');
  });

  refreshStatus();
</script>
@endsection
