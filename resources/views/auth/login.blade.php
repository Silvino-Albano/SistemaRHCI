<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tama — RH Painel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  body{background:#F4F6FA;font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;}
  .auth-card{background:#fff;border:1px solid #E1E5EE;border-radius:14px;padding:36px 34px;width:100%;max-width:400px;}
  .brand{display:flex;align-items:center;gap:10px;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:1.2rem;color:#122446;margin-bottom:22px;}
  .brand .tab-mark{width:26px;height:26px;background:#D8A727;border-radius:6px 6px 6px 2px;display:flex;align-items:center;justify-content:center;color:#122446;font-size:13px;font-weight:700;}
  label{font-size:.85rem;font-weight:600;color:#1A2333;}
  .form-control{border-radius:10px;border:1px solid #E1E5EE;padding:10px 12px;}
  .form-control:focus{border-color:#1D5CA6;box-shadow:0 0 0 3px rgba(47,111,94,.12);}
  .btn-emerald{background:#1D5CA6;border:none;color:#fff;font-weight:600;padding:10px 16px;border-radius:10px;width:100%;}
  .btn-emerald:hover{background:#154480;color:#fff;}
  .alert-danger{font-size:.82rem;border-radius:10px;}
</style>
</head>
<body>
  <div class="auth-card">
    <div class="brand"><img src="/images/logo-conselho.png" alt="Conselho de Imprensa" style="width:30px;height:30px;object-fit:contain;"> Conselho de Imprensa</div>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required autofocus autocomplete="username">
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required autocomplete="current-password">
      </div>
      <div class="mb-3 form-check">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label class="form-check-label" for="remember" style="font-weight:400;">Hein hau</label>
      </div>
      <button type="submit" class="btn-emerald">Tama</button>
    </form>
  </div>
</body>
</html>
