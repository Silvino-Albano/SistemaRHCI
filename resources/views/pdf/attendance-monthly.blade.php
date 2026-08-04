<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 20px 30px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1a1a1a; }
  .header { text-align: center; margin-bottom: 10px; }
  .header-row { display: table; width: 100%; }
  .header-logo-cell { display: table-cell; width: 45px; vertical-align: middle; }
  .header-logo-cell img { width: 38px; height: 38px; }
  .header-title-cell { display: table-cell; vertical-align: middle; text-align: center; }
  .header h1 { font-size: 14px; margin: 0; }
  .header p { font-size: 9px; color: #555; margin: 2px 0 0; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th, td { border: 1px solid #ccc; padding: 5px 6px; font-size: 9px; }
  th { background: #1D5CA6; color: #fff; text-transform: uppercase; }
  tr.missing td { background: #fdecec; color: #b33; font-style: italic; }
  tr.holiday td { background: #f0f0f0; color: #666; font-style: italic; }
  tr.weekend td { background: #f3f0fb; }
  .badge-late { color: #b45309; font-weight: bold; }
  .badge-early { color: #b45309; font-weight: bold; }
  .info { margin-bottom: 8px; }
  .info td { border: none; padding: 1px 6px; }
  .footer { margin-top: 16px; font-size: 8px; color: #666; text-align: center; }
  .summary { display: table; width: 100%; margin: 10px 0; }
  .summary-cell { display: table-cell; text-align: center; padding: 6px; border: 1px solid #ccc; }
  .summary-cell strong { display: block; font-size: 13px; }
</style>
</head>
<body>

  <div class="header">
    <div class="header-row">
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
      <div class="header-title-cell">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Relatóriu Prezensa Mensál</p>
      </div>
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
    </div>
  </div>

  <table class="info">
    <tr>
      <td><strong>Naran:</strong> {{ $targetEmployee->full_name }}</td>
      <td><strong>Kódigu:</strong> {{ $targetEmployee->employee_code }}</td>
    </tr>
    <tr>
      <td><strong>Kargu:</strong> {{ $targetEmployee->position }}</td>
      <td><strong>Fulan:</strong> {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</td>
    </tr>
    <tr>
      <td><strong>Diresaun:</strong> {{ $targetEmployee->direcao->name ?? '—' }}</td>
      <td><strong>Departamentu:</strong> {{ $targetEmployee->department->name ?? '—' }}</td>
    </tr>
  </table>

  @php
    $totalLate = collect($calendar)->where('is_late', true)->count();
    $totalEarly = collect($calendar)->where('is_early_leave', true)->count();
    $totalAbsent = collect($calendar)->filter(fn($d) => !$d['is_weekend'] && !$d['is_holiday'] && !($d['is_future'] ?? false) && !$d['has_entry'])->count();
    $totalHours = round(collect($calendar)->where('is_weekend', false)->sum('hours_worked'), 2);
    $totalOvertime = round(collect($calendar)->where('is_weekend', true)->sum('hours_worked'), 2);
  @endphp

  <div class="summary">
    <div class="summary-cell"><strong>{{ $totalHours }}</strong>Total Oras</div>
    <div class="summary-cell"><strong>{{ $totalOvertime }}</strong>Oras Extra</div>
    <div class="summary-cell"><strong>{{ $totalLate }}</strong>Loron Atrasadu</div>
    <div class="summary-cell"><strong>{{ $totalEarly }}</strong>Loron Sai Sedu</div>
    <div class="summary-cell"><strong>{{ $totalAbsent }}</strong>Loron Falta</div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:75px;">Data</th>
        <th style="width:65px;">Loron</th>
        <th>Sesaun / Ora Scan</th>
        <th style="width:60px;">Oras Servisu</th>
        <th style="width:110px;">Nota</th>
      </tr>
    </thead>
    <tbody>
      @foreach($calendar as $day)
        @if($day['is_holiday'])
          <tr class="holiday">
            <td>{{ $day['date']->format('d/m/Y') }}</td>
            <td>{{ $day['date']->translatedFormat('l') }}</td>
            <td colspan="3">Feriadu Nasionál — {{ $day['holiday_name'] }}</td>
          </tr>
        @elseif(!$day['has_entry'])
          <tr class="{{ $day['is_future'] ? '' : 'missing' }}">
            <td>{{ $day['date']->format('d/m/Y') }}</td>
            <td>{{ $day['date']->translatedFormat('l') }}</td>
            <td colspan="3">{{ $day['is_future'] ? '—' : 'LAIHA REJISTU (Falta)' }}</td>
          </tr>
        @else
          <tr class="{{ $day['is_weekend'] ? 'weekend' : '' }}">
            <td>{{ $day['date']->format('d/m/Y') }}</td>
            <td>{{ $day['date']->translatedFormat('l') }}</td>
            <td>
              @foreach($day['logs'] as $log)
                {{ $log->sessionLabelText() }} ({{ $log->scanned_at->format('H:i') }}){{ !$loop->last ? ', ' : '' }}
              @endforeach
            </td>
            <td>{{ $day['hours_worked'] }}h</td>
            <td>
              @if($day['is_weekend']) <span>Oras Extra</span> @endif
              @if($day['is_late']) <span class="badge-late">Atrasadu</span> @endif
              @if($day['is_early_leave']) <span class="badge-early">Sai Sedu</span> @endif
            </td>
          </tr>
        @endif
      @endforeach
    </tbody>
  </table>

  <div class="footer">
    Jeradu automátikamente husi Sistema RH — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
