<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 20px 30px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1a1a1a; }
  .header { text-align: center; margin-bottom: 12px; }
  .header h1 { font-size: 14px; margin: 0; }
  .header p { font-size: 9px; color: #555; margin: 2px 0 0; }
  table { width: 100%; border-collapse: collapse; margin-top: 10px; }
  th, td { border: 1px solid #ccc; padding: 6px; font-size: 9px; text-align: center; }
  th { background: #1D5CA6; color: #fff; text-transform: uppercase; }
  td.name { text-align: left; }
  tr.low-balance { background: #fdecec; }
  .footer { margin-top: 16px; font-size: 8px; color: #666; text-align: center; }
</style>
</head>
<body>

  <div class="header">
    <h1>Conselho de Imprensa de Timor-Leste</h1>
    <p>Relatóriu Prezensa & Lisensa Mensál — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Kódigu</th>
        <th style="text-align:left;">Naran</th>
        <th>Departamentu/Diresaun</th>
        <th>Loron Servisu</th>
        <th>Prezensa</th>
        <th>Lisensa</th>
        <th>Falta (la explika)</th>
        <th>Atrasadu</th>
        <th>Sai Sedu</th>
        <th>Balansu Lisensa</th>
      </tr>
    </thead>
    <tbody>
      @forelse($report as $row)
        @php $emp = $row['employee']; @endphp
        <tr class="{{ $row['balance_total'] <= 3 ? 'low-balance' : '' }}">
          <td>{{ $emp->employee_code }}</td>
          <td class="name">{{ $emp->full_name }}</td>
          <td>{{ $emp->department->name ?? $emp->direcao->name ?? '—' }}</td>
          <td>{{ $row['workdays'] }}</td>
          <td>{{ $row['present_days'] }}</td>
          <td>{{ $row['leave_days'] }}</td>
          <td>{{ $row['absent_days'] }}</td>
          <td>{{ $row['late_days'] ?? 0 }}</td>
          <td>{{ $row['early_days'] ?? 0 }}</td>
          <td>{{ $row['balance_total'] }}</td>
        </tr>
      @empty
        <tr><td colspan="10">Seidauk iha dadus.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Jeradu automátikamente husi Sistema RH Conselho de Imprensa — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
