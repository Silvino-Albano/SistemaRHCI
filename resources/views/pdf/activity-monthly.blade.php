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
  tr.weekend { display: none; }
  .info { margin-bottom: 8px; }
  .info td { border: none; padding: 1px 6px; }
  .footer { margin-top: 16px; font-size: 8px; color: #666; text-align: center; }
</style>
</head>
<body>

  <div class="header">
    <div class="header-row">
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
      <div class="header-title-cell">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Relatóriu Atividade Servisu Diária — Compilasaun Mensál</p>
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

  <table>
    <thead>
      <tr>
        <th style="width:80px;">Data</th>
        <th style="width:70px;">Loron</th>
        <th>Títulu Atividade</th>
        <th>Deskrisaun</th>
        <th style="width:55px;">Hahú</th>
        <th style="width:55px;">Remata</th>
        <th style="width:60px;">Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($calendar as $day)
        @if($day['is_holiday'])
          <tr style="background:#f0f0f0;">
            <td>{{ $day['date']->format('d/m/Y') }}</td>
            <td>{{ $day['date']->translatedFormat('l') }}</td>
            <td colspan="5">Feriadu Nasionál — {{ $day['holiday_name'] }}</td>
          </tr>
        @elseif($day['activities']->isEmpty())
          <tr class="missing">
            <td>{{ $day['date']->format('d/m/Y') }}</td>
            <td>{{ $day['date']->translatedFormat('l') }}</td>
            <td colspan="5">{{ $day['is_future'] ? '—' : 'LAIHA REJISTU' }}</td>
          </tr>
        @else
          @foreach($day['activities'] as $i => $act)
            <tr>
              @if($i === 0)
                <td rowspan="{{ $day['activities']->count() }}">{{ $day['date']->format('d/m/Y') }}</td>
                <td rowspan="{{ $day['activities']->count() }}">{{ $day['date']->translatedFormat('l') }}</td>
              @endif
              <td>{{ $act->title }}</td>
              <td>{{ $act->description }}</td>
              <td>{{ $act->start_time }}</td>
              <td>{{ $act->end_time }}</td>
              <td>{{ ucfirst($act->status) }}</td>
            </tr>
          @endforeach
        @endif
      @endforeach
    </tbody>
  </table>

  <div class="footer">
    Jeradu automátikamente husi Sistema RH Conselho de Imprensa — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
