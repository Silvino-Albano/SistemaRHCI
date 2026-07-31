<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { margin:0; padding:0; background:#eef3f2; font-family:'Segoe UI',Arial,sans-serif; color:#122446; }
  .wrap { max-width:520px; margin:0 auto; padding:24px 16px; }
  .card { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.06); }
  .header { background:#122446; padding:20px 24px; }
  .header h1 { color:#fff; font-size:16px; margin:0; }
  .header p { color:#D8A727; font-size:11px; margin:4px 0 0; text-transform:uppercase; letter-spacing:.05em; }
  .body { padding:24px; }
  .title { font-size:16px; font-weight:700; margin:0 0 10px; }
  .message { font-size:14px; line-height:1.6; color:#33475b; margin:0 0 20px; }
  .btn { display:inline-block; background:#1D5CA6; color:#fff !important; text-decoration:none; padding:10px 20px; border-radius:8px; font-size:13px; font-weight:600; }
  .footer { padding:16px 24px; font-size:11px; color:#8a97a0; border-top:1px solid #eef0f3; }
</style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="header">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Sistema RH — Notifikasaun</p>
      </div>
      <div class="body">
        <p style="font-size:13px;color:#5b6b74;">Ola {{ $employee->full_name }},</p>
        <p class="title">{{ $notification->title }}</p>
        <p class="message">{{ $notification->message }}</p>
        <a href="{{ $actionUrl }}" class="btn">Haree iha Sistema</a>
      </div>
      <div class="footer">
        Email ida-ne'e jera automátikamente husi Sistema RH Conselho de Imprensa.
        Se ita hetan email ida-ne'e sein espera, favor kontaktu Administradór Sistema.
      </div>
    </div>
  </div>
</body>
</html>
