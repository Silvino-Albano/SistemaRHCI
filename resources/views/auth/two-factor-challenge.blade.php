<!DOCTYPE html>
<html lang="tet">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasaun 2FA | Conselho de Imprensa</title>

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <style>
    :root { --admin-primary: #1D5CA6; --admin-primary-dark: #154480; }
    .brand-icon { background: none !important; }
    .brand-icon img { width: 100%; height: 100%; object-fit: contain; }
    .otp-input { letter-spacing: .4em; text-align: center; font-size: 1.2rem; }
  </style>
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>
  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="{{ route('dashboard') }}">
        <span class="brand-icon"><img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa"></span>
        <span><strong>Conselho de Imprensa</strong><small>Verifikasaun 2FA</small></span>
      </a>

      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('two-factor.login') }}">
        @csrf
        <div class="mb-4">
          <p class="eyebrow mb-1">Seguransa Adisionál</p>
          <h1 class="h3 mb-1">Verifikasaun 2FA</h1>
          <p class="text-muted mb-0" id="modeText">Hakerek kódigu 6-dijitu husi app autentikasaun ita-nian.</p>
        </div>

        <div class="mb-3" id="codeField">
          <label class="form-label">Kódigu</label>
          <input type="text" inputmode="numeric" name="code" class="form-control otp-input" autofocus autocomplete="one-time-code">
        </div>

        <div class="mb-3 d-none" id="recoveryField">
          <label class="form-label">Kódigu Rekuperasaun</label>
          <input type="text" name="recovery_code" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
          <i class="bi bi-shield-check" aria-hidden="true"></i> Verifika
        </button>

        <div class="text-center">
          <a class="small fw-semibold" id="toggleMode" href="#" style="cursor:pointer;">Uza kódigu rekuperasaun</a>
        </div>
      </form>

      <div class="auth-footer">Conselho de Imprensa de Timor-Leste — Sistema RH</div>
    </section>
  </main>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
  <script>
    const toggle = document.getElementById('toggleMode');
    const codeField = document.getElementById('codeField');
    const recoveryField = document.getElementById('recoveryField');
    const modeText = document.getElementById('modeText');
    let usingRecovery = false;

    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      usingRecovery = !usingRecovery;
      codeField.classList.toggle('d-none', usingRecovery);
      recoveryField.classList.toggle('d-none', !usingRecovery);
      toggle.textContent = usingRecovery ? 'Uza kódigu autentikasaun' : 'Uza kódigu rekuperasaun';
      modeText.textContent = usingRecovery
        ? 'Hakerek ida husi kódigu rekuperasaun ita-nian sira.'
        : 'Hakerek kódigu 6-dijitu husi app autentikasaun ita-nian.';
    });
  </script>
</body>
</html>
