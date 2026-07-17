<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasaun 2FA — RH Painel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  body{background:#F4F6FA;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;}
  .auth-card{background:#fff;border:1px solid #E1E5EE;border-radius:14px;padding:36px 34px;width:100%;max-width:400px;}
  .brand{display:flex;align-items:center;gap:10px;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:1.2rem;color:#122446;margin-bottom:8px;}
  .brand .tab-mark{width:26px;height:26px;background:#D8A727;border-radius:6px 6px 6px 2px;display:flex;align-items:center;justify-content:center;color:#122446;font-size:13px;font-weight:700;}
  p.sub{color:#66707F;font-size:.85rem;margin-bottom:20px;}
  label{font-size:.85rem;font-weight:600;color:#1A2333;}
  .form-control{border-radius:10px;border:1px solid #E1E5EE;padding:10px 12px;letter-spacing:2px;font-size:1.1rem;text-align:center;}
  .btn-emerald{background:#1D5CA6;border:none;color:#fff;font-weight:600;padding:10px 16px;border-radius:10px;width:100%;}
  .btn-emerald:hover{background:#154480;color:#fff;}
  .toggle-link{font-size:.8rem;color:#1D5CA6;text-decoration:none;cursor:pointer;}
  .alert-danger{font-size:.82rem;border-radius:10px;}
</style>
</head>
<body>
  <div class="auth-card">
    <div class="brand"><img src="/images/logo-conselho.png" alt="Conselho de Imprensa" style="width:30px;height:30px;object-fit:contain;"> Conselho de Imprensa</div>
    <p class="sub" id="modeText">Hakerek kódigu 6-dijitu husi app autentikasaun ita-nia.</p>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('two-factor.login') }}">
      @csrf

      <div class="mb-3" id="codeField">
        <label>Kódigu</label>
        <input type="text" inputmode="numeric" name="code" class="form-control" autofocus autocomplete="one-time-code">
      </div>

      <div class="mb-3 d-none" id="recoveryField">
        <label>Kódigu Rekuperasaun</label>
        <input type="text" name="recovery_code" class="form-control" style="letter-spacing:normal;font-size:.95rem;">
      </div>

      <button type="submit" class="btn-emerald mb-3">Verifika</button>

      <a class="toggle-link" id="toggleMode">Uza kódigu rekuperasaun</a>
    </form>
  </div>

  <script>
    const toggle = document.getElementById('toggleMode');
    const codeField = document.getElementById('codeField');
    const recoveryField = document.getElementById('recoveryField');
    const modeText = document.getElementById('modeText');
    let usingRecovery = false;

    toggle.addEventListener('click', () => {
      usingRecovery = !usingRecovery;
      codeField.classList.toggle('d-none', usingRecovery);
      recoveryField.classList.toggle('d-none', !usingRecovery);
      toggle.textContent = usingRecovery ? 'Uza kódigu autentikasaun' : 'Uza kódigu rekuperasaun';
      modeText.textContent = usingRecovery
        ? 'Hakerek ida husi kódigu rekuperasaun ita-nia sira.'
        : 'Hakerek kódigu 6-dijitu husi app autentikasaun ita-nia.';
    });
  </script>
</body>
</html>
