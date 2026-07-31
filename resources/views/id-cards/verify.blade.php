<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verifikasaun ID Card — Conselho de Imprensa</title>
<style>
  body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
    background:linear-gradient(135deg,#0a1f38,#0a4f8c); font-family:'Segoe UI',sans-serif; padding:20px; }
  .box { background:#fff; border-radius:16px; padding:30px; max-width:360px; width:100%; text-align:center;
    box-shadow:0 12px 40px rgba(0,0,0,.25); }
  .status-icon { font-size:3rem; margin-bottom:10px; }
  .valid { color:#16a34a; }
  .invalid { color:#dc2626; }
  .photo { width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid #D8A727; margin:12px auto; display:block; }
  h1 { font-size:1.2rem; color:#0a1f38; margin:6px 0 2px; }
  p.position { color:#B8891E; font-weight:600; font-size:.85rem; margin-bottom:14px; }
  .field { text-align:left; font-size:.8rem; margin-bottom:6px; color:#333; }
  .field strong { color:#0a1f38; }
  .badge { display:inline-block; padding:5px 14px; border-radius:20px; font-size:.8rem; font-weight:700; margin-top:10px; }
  .badge.valid { background:#dcfce7; color:#16a34a; }
  .badge.invalid { background:#fee2e2; color:#dc2626; }
  .footer { margin-top:18px; font-size:.7rem; color:#999; }
</style>
</head>
<body>
  <div class="box">
    @if(!$found)
      <div class="status-icon invalid">❌</div>
      <h1>Kartaun La Reconhesidu</h1>
      <p style="color:#666;font-size:.85rem;">QR code ida-ne'e la valida ka la existe iha sistema Conselho de Imprensa.</p>
    @else
      <div class="status-icon {{ $valid ? 'valid' : 'invalid' }}">{{ $valid ? '✅' : '⚠️' }}</div>

      @if($employee->hasPhoto())
        <img class="photo" src="{{ $employee->photoDataUri() }}">
      @endif

      <h1>{{ $employee->full_name }}</h1>
      <p class="position">{{ $employee->position }}</p>

      <div class="field"><strong>Kódigu:</strong> {{ $employee->employee_code }}</div>
      <div class="field"><strong>Data Moris:</strong> {{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</div>
      <div class="field"><strong>Diresaun:</strong> {{ $employee->direcao->name ?? '—' }}</div>
      <div class="field"><strong>Departamentu:</strong> {{ $employee->department->name ?? '—' }}</div>
      <div class="field"><strong>Pozisaun:</strong> {{ $employee->position }}</div>
      <div class="field"><strong>Kartaun Válidu To'o:</strong> {{ $card->expires_at?->format('d/m/Y') ?? '—' }}</div>

      <span class="badge {{ $valid ? 'valid' : 'invalid' }}">
        {{ $valid ? 'KARTAUN VÁLIDU' : 'KARTAUN LA VÁLIDU' }}
      </span>
    @endif

    <div class="footer">Conselho de Imprensa de Timor-Leste — Sistema Verifikasaun ID</div>
  </div>
</body>
</html>
