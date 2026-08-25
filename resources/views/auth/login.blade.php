<!DOCTYPE html>
<html lang="tet">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Sistema RH Conselho de Imprensa — Login">
  <title>Login | Conselho de Imprensa</title>

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <style>
    :root { --admin-primary: #1D5CA6; --admin-primary-dark: #154480; }
    .brand-icon { background: none !important; }
    .brand-icon img { width: 100%; height: 100%; object-fit: contain; }

    /* ===== Lockout UX (foun) ===== */
    #loginLockoutBanner {
      display: none;
      background: #fff3cd; border: 1px solid #ffe08a; color: #7a5b00;
      border-radius: 8px; padding: 10px 14px; margin-bottom: 14px;
      font-size: .9rem; align-items: center; gap: 8px;
    }
    #loginLockoutBanner.show { display: flex; }
    #loginLockoutBanner .countdown-num { font-weight: 700; font-variant-numeric: tabular-nums; }
    #attemptsHint { font-size: .82rem; color: #b45309; margin-top: 6px; display: none; }
    #attemptsHint.show { display: block; }
    button[type="submit"]:disabled { opacity: .6; cursor: not-allowed; }

    .auth-brand {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    text-align: center;
    text-decoration: none;
}

.auth-brand span {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.auth-brand strong {
    display: block;
}

.auth-brand small {
    display: block;
    margin-top: 3px;
}
  </style>
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>
  <main class="auth-page">
    <section class="auth-card">
     <a class="auth-brand" href="{{ route('dashboard') }}">
        <span>
            <strong>Conselho de Imprensa</strong>
            <small>Sistema Jestaun Rekursu Humanu</small>
        </span>
    </a>

      <div class="auth-visual"><img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa" style="object-fit:contain;background:#f8fafc;"></div>

      <div id="loginLockoutBanner">
        <i class="bi bi-lock-fill"></i>
        <span>Tentativa liu limite — favor hein <span class="countdown-num" id="lockoutCountdown">30</span> segundu molok tenta fila-fali.</span>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger" id="loginErrorAlert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="needs-validation" id="loginForm" novalidate>
        @csrf
        <div class="mb-4">
          <p class="eyebrow mb-1">Asesu Seguru</p>
          <h1 class="h3 mb-1">Login</h1>
          <p class="text-muted mb-0">Tama ba sistema RH Conselho de Imprensa.</p>
        </div>

        <div class="mb-3">
          <label class="form-label" for="loginUsername">Username</label>
          <input class="form-control" id="loginUsername" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username">
          <div class="invalid-feedback">Hakerek username ita-nian.</div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <label class="form-label" for="loginPassword">Password</label>
          </div>
          <input class="form-control" id="loginPassword" name="password" type="password" minlength="6" required autocomplete="current-password">
          <div class="invalid-feedback">Password tenke pelumenus 6 caracter.</div>
        </div>

        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
          <label class="form-check-label" for="rememberMe">Hein hau</label>
        </div>

        <button class="btn btn-primary w-100" type="submit" id="loginSubmitBtn">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> <span id="loginBtnText">Tama</span>
        </button>
        <div id="attemptsHint"></div>
      </form>

      <div class="auth-footer">
        Conselho de Imprensa de Timor-Leste — Sistema RH<br>
        <a href="{{ route('public.dashboard') }}">Haree Estatística Públika</a>
      </div>
    </section>
  </main>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <script>
  (function () {
    // ============================================================
    // LOGIN LOCKOUT UX — 5 tentativa sala → "hamate" butaun 30 segundu
    // ============================================================
    const MAX_ATTEMPTS = 5;
    const LOCKOUT_SECONDS = 30;
    const STORAGE_KEY = 'cirh_login_fail_count';
    const LOCKOUT_KEY = 'cirh_login_lockout_until';

    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const btnText = document.getElementById('loginBtnText');
    const banner = document.getElementById('loginLockoutBanner');
    const countdownEl = document.getElementById('lockoutCountdown');
    const attemptsHint = document.getElementById('attemptsHint');
    const usernameInput = document.getElementById('loginUsername');
    const passwordInput = document.getElementById('loginPassword');

    function getFailCount() {
      return parseInt(localStorage.getItem(STORAGE_KEY) || '0', 10);
    }
    function setFailCount(n) {
      localStorage.setItem(STORAGE_KEY, String(n));
    }
    function getLockoutUntil() {
      return parseInt(localStorage.getItem(LOCKOUT_KEY) || '0', 10);
    }
    function setLockoutUntil(ts) {
      localStorage.setItem(LOCKOUT_KEY, String(ts));
    }
    function clearLockout() {
      localStorage.removeItem(LOCKOUT_KEY);
    }

    function lockForm(seconds) {
      submitBtn.disabled = true;
      usernameInput.disabled = true;
      passwordInput.disabled = true;
      banner.classList.add('show');
      attemptsHint.classList.remove('show');

      let remaining = seconds;
      countdownEl.textContent = remaining;
      btnText.textContent = `Hein ${remaining}s...`;

      const interval = setInterval(function () {
        remaining--;
        if (remaining <= 0) {
          clearInterval(interval);
          unlockForm();
          return;
        }
        countdownEl.textContent = remaining;
        btnText.textContent = `Hein ${remaining}s...`;
      }, 1000);
    }

    function unlockForm() {
      submitBtn.disabled = false;
      usernameInput.disabled = false;
      passwordInput.disabled = false;
      banner.classList.remove('show');
      btnText.textContent = 'Tama';
      clearLockout();
      setFailCount(0);
    }

    function checkLockoutOnLoad() {
      const lockoutUntil = getLockoutUntil();
      const now = Date.now();
      if (lockoutUntil > now) {
        const remainingSeconds = Math.ceil((lockoutUntil - now) / 1000);
        lockForm(remainingSeconds);
      } else if (lockoutUntil !== 0) {
        // lockout ona remata — limpa
        clearLockout();
        setFailCount(0);
      }
    }

    // Se pájina ida-ne'e karega HAFOIN erru login (Laravel validation error
    // aparese), signifika tentativa ida-ne'e SALA — konta tentativa.
    @if ($errors->any())
      (function () {
        const current = getFailCount() + 1;
        setFailCount(current);

        if (current >= MAX_ATTEMPTS) {
          const until = Date.now() + (LOCKOUT_SECONDS * 1000);
          setLockoutUntil(until);
          lockForm(LOCKOUT_SECONDS);
        } else {
          const remaining = MAX_ATTEMPTS - current;
          attemptsHint.textContent = `⚠ Username/password sala — ${remaining} tentativa hela molok sistema hamate butaun durante ${LOCKOUT_SECONDS} segundu.`;
          attemptsHint.classList.add('show');
        }
      })();
    @endif

    checkLockoutOnLoad();
  })();
  </script>
</body>
</html>
