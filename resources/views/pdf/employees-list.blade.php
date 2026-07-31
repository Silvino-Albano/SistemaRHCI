<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 20px 25px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1a1a1a; }
  .header { text-align: center; margin-bottom: 10px; }
  .header-row { display: table; width: 100%; }
  .header-logo-cell { display: table-cell; width: 45px; vertical-align: middle; }
  .header-logo-cell img { width: 36px; height: 36px; }
  .header-title-cell { display: table-cell; vertical-align: middle; text-align: center; }
  .header h1 { font-size: 13px; margin: 0; }
  .header p { font-size: 8px; color: #555; margin: 2px 0 0; }
  table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
  table.data th, table.data td { border: 1px solid #ccc; padding: 4px 5px; font-size: 8px; }
  table.data th { background: #1D5CA6; color: #fff; text-transform: uppercase; }
  .footer { margin-top: 14px; font-size: 7.5px; color: #666; text-align: center; }
  .meta { font-size: 8px; color: #555; margin-bottom: 6px; }
</style>
</head>
<body>

  <div class="header">
    <div class="header-row">
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
      <div class="header-title-cell">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Relatóriu Lista Funsionáriu</p>
      </div>
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
    </div>
  </div>

  <div class="meta">
    Data jerasaun: {{ now()->format('d/m/Y H:i') }} · Total rejistu: {{ $employees->count() }}
  </div>

  <table class="data">
    <thead>
      <tr>
        <th>Nu.ID</th>
        <th>Nome Funcionário</th>
        <th>Sexo</th>
        <th>Grau/Esc.</th>
        <th>Direção</th>
        <th>Departamento</th>
        <th>Supervisor</th>
        <th>No Payroll</th>
        <th>Tipo Contrato</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @php
        $tipoLabels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.'];
      @endphp
      @forelse($employees as $emp)
        <tr>
          <td>{{ $emp->employee_code }}</td>
          <td>{{ $emp->full_name }}</td>
          <td>{{ $emp->gender === 'M' ? 'Mane' : ($emp->gender === 'F' ? 'Feto' : '—') }}</td>
          <td>{{ $emp->grade_code ? $emp->grade_code . ($emp->escalao ? '/' . $emp->escalao : '') : '—' }}</td>
          <td>{{ $emp->direcao_name ?? '—' }}</td>
          <td>{{ $emp->department_name ?? '—' }}</td>
          <td>{{ $emp->manager_name ?? '—' }}</td>
          <td>{{ $emp->no_payroll ?? '—' }}</td>
          <td>{{ $tipoLabels[$emp->employment_type] ?? '—' }}</td>
          <td>{{ ucfirst($emp->status) }}</td>
        </tr>
      @empty
        <tr><td colspan="10" style="text-align:center;">Seidauk iha dadus.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Jeradu automátikamente husi Sistema RH Conselho de Imprensa — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
