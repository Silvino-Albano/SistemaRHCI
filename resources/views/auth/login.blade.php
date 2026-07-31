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
  </style>
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>
  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="{{ route('dashboard') }}">
        <span class="brand-icon"><img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa"></span>
        <span><strong>Conselho de Imprensa</strong><small>Sistema Jestaun Rekursu Humanu</small></span>
      </a>

      <div class="auth-visual"><img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa" style="object-fit:contain;background:#f8fafc;"></div>

      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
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

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
          <label class="form-check-label" for="rememberMe">Hein hau</label>
        </div>

        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Tama
        </button>
      </form>

      <div class="auth-footer">
        Conselho de Imprensa de Timor-Leste — Sistema RH<br>
        <a href="{{ route('public.dashboard') }}">Haree Estatística Públika</a>
      </div>
    </section>
  </main>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
