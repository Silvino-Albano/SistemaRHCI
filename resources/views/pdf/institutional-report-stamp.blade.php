<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 40px 50px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #000; }

  .place-date { font-weight: bold; margin-bottom: 30px; }

  table.sig-table { width: 100%; border-collapse: collapse; border: 1.2px solid #000; }
  table.sig-table th {
    border: 1.2px solid #000; padding: 8px; text-align: center; font-weight: bold; font-size: 11px;
  }
  table.sig-table td {
    border: 1.2px solid #000; padding: 20px 14px; text-align: center; vertical-align: bottom; height: 110px; width: 50%;
  }
  .sig-img { max-height: 55px; max-width: 160px; margin-bottom: 4px; }
  .sig-name { font-weight: bold; text-decoration: underline; font-size: 11.5px; }
  .sig-title { font-weight: bold; font-size: 10.5px; margin-top: 2px; }
  .sig-missing { color: #999; font-style: italic; font-size: 9px; }

  .footer-note { margin-top: 30px; font-size: 8px; color: #888; text-align: center; }
</style>
</head>
<body>

  <div class="place-date">Dili, {{ $day }} {{ $monthName }} {{ $year }}</div>

  <table class="sig-table">
    <tr>
      <th>Submete husi</th>
      <th>Aprova husi</th>
    </tr>
    <tr>
      <td>
        @if($submitter && $submitter->hasSignature())
          <img src="{{ $submitter->signatureDataUri() }}" class="sig-img"><br>
        @endif
        <span class="sig-name">{{ $submitter->full_name ?? '—' }}</span><br>
        <span class="sig-title">Diretór {{ $direcaoName }}</span>
      </td>
      <td>
        @if($approver && $approver->hasSignature())
          <img src="{{ $approver->signatureDataUri() }}" class="sig-img"><br>
        @else
          <span class="sig-missing">(asinatura seidauk rejistadu)</span><br>
        @endif
        <span class="sig-name">{{ $approver->full_name ?? '—' }}</span><br>
        <span class="sig-title">Diretor Ezekutivu</span>
      </td>
    </tr>
  </table>

  <div class="footer-note">
    Certificadu aprovasaun jeradu automátikamente husi Sistema RH — Conselho de Imprensa de Timor-Leste — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
