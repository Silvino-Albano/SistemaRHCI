<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 25px 35px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a1a1a; }
  .header { text-align: center; margin-bottom: 14px; }
  .header-row { display: table; width: 100%; }
  .header-logo-cell { display: table-cell; width: 50px; vertical-align: middle; }
  .header-logo-cell img { width: 42px; height: 42px; }
  .header-title-cell { display: table-cell; vertical-align: middle; text-align: center; }
  .header h1 { font-size: 15px; margin: 0; }
  .header p { font-size: 9px; font-style: italic; margin: 2px 0 0; color: #555; }
  .form-title { text-align: center; font-weight: bold; text-decoration: underline; margin: 10px 0 14px; font-size: 12px; }
  table.info { width: 100%; margin-bottom: 12px; }
  table.info td { padding: 2px 4px; vertical-align: top; }
  table.info td.label { width: 140px; color: #333; }
  table.leave-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
  table.leave-table th, table.leave-table td { border: 1px solid #333; padding: 6px; text-align: center; font-size: 10px; }
  table.leave-table th { background: #f0f0f0; }
  .reason-box { border: 1px solid #333; min-height: 40px; padding: 6px; margin-bottom: 14px; font-size: 10px; }
  .sig-row { width: 100%; margin-top: 20px; display: table; }
  .sig-block { display: table-cell; width: 33%; text-align: center; vertical-align: top; }
  .sig-status { font-size: 8px; margin-bottom: 2px; }
  .sig-status.done { color: #16a34a; font-weight: bold; }
  .sig-status.pending { color: #b45309; }
  .sig-line { border-top: 1px solid #333; margin-top: 40px; padding-top: 4px; font-size: 9px; }
  .sig-name { font-size: 9px; font-weight: bold; margin-top: 2px; }
  .sig-img { max-height: 40px; max-width: 100px; }
  .status-stamp {
    position: absolute; top: 90px; right: 60px; border: 3px solid #2F6F5E; color: #2F6F5E;
    font-weight: bold; font-size: 16px; padding: 6px 14px; transform: rotate(-12deg); opacity: .85;
  }
</style>
</head>
<body>

  @if($isFullyApproved)
    <div class="status-stamp">APROVADU</div>
  @endif

  <div class="header">
    <div class="header-row">
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
      <div class="header-title-cell">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Promove Liberdade Espresaun no Liberdade Imprensa</p>
      </div>
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
    </div>
  </div>

  <div class="form-title">Formuláriu Lisensa</div>

  <table class="info">
    <tr><td class="label">Naran</td><td>: {{ $employee->full_name }}</td></tr>
    <tr><td class="label">Pozisaun</td><td>: {{ $employee->position }}</td></tr>
    <tr><td class="label">{{ $managerLabel }}</td><td>: {{ $manager->full_name ?? '—' }}</td></tr>
    <tr><td class="label">Diresaun/Departamentu</td><td>: {{ $employee->direcao->name ?? $employee->department->name ?? '—' }}</td></tr>
  </table>

  <div style="font-weight:bold;margin-bottom:4px;">Aplikasaun ba Lisensa no Falta (Absence)</div>
  <table class="leave-table">
    <thead>
      <tr>
        <th>Tipu Lisensa</th>
        <th>Data Hahú Lisensa</th>
        <th>To'o Data</th>
        <th>Total Loron</th>
        <th>Balansu</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>{{ $leave->leaveType->name }}</td>
        <td>{{ $leave->start_date->format('d/m/Y') }}</td>
        <td>{{ $leave->end_date->format('d/m/Y') }}</td>
        <td>{{ $leave->days_requested }}</td>
        <td>{{ $balance->balance ?? '—' }}</td>
      </tr>
    </tbody>
  </table>

  <div style="font-weight:bold;margin-bottom:4px;">Razaun:</div>
  <div class="reason-box">{{ $leave->reason }}</div>

  <div style="font-weight:bold;margin-bottom:8px;">Asinatura:</div>

  <div class="sig-row">
    <div class="sig-block">
      @if($employee->hasSignature())
        <img class="sig-img" src="{{ $employee->signatureDataUri() }}"><br>
      @else
        <br><br>
      @endif
      <div class="sig-line">Asinatura Funsionáriu<br>{{ $leave->submitted_at->format('d/m/Y') }}</div>
      <div class="sig-name">{{ $employee->full_name }}</div>
    </div>

    <div class="sig-block">
      <div class="sig-status {{ $managerApproved ? 'done' : 'pending' }}">
        {{ $managerApproved ? '✓ Aprovadu' : '⏳ Hein Aprovasaun' }}
      </div>
      @if($managerApproved && $manager?->hasSignature())
        <img class="sig-img" src="{{ $manager->signatureDataUri() }}"><br>
      @else
        <br><br>
      @endif
      <div class="sig-line">{{ $managerLabel }}</div>
      <div class="sig-name">{{ $manager->full_name ?? '—' }}</div>
    </div>

    <div class="sig-block">
      <div class="sig-status {{ $drhApproved ? 'done' : 'pending' }}">
        {{ $drhApproved ? '✓ Aprovadu' : '⏳ Hein Aprovasaun' }}
      </div>
      @if($drhApproved && $drhApprover?->hasSignature())
        <img class="sig-img" src="{{ $drhApprover->signatureDataUri() }}"><br>
      @else
        <br><br>
      @endif
      <div class="sig-line">Diretor Recursu Umanu (DRH)</div>
      <div class="sig-name">{{ $drhApprover->full_name ?? '—' }}</div>
    </div>
  </div>

  <div style="margin-top:30px;font-size:9px;color:#555;border-top:1px solid #ccc;padding-top:8px;">
    Ami nia kna'ar mak: Promove liberdade imprensa no espresaun / Asegura asesu jornalista sira-nian hodi hala'o atividade jornalístika / Promove independénsia sosial no profisionál jornalistiku.
  </div>

</body>
</html>