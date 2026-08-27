<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 40px 50px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #000; line-height: 1.5; }

  .header-row { display: table; width: 100%; margin-bottom: 12px; }
  .header-logo-cell { display: table-cell; width: 50px; vertical-align: middle; }
  .header-logo-cell img { width: 44px; height: 44px; }
  .header-title-cell { display: table-cell; text-align: center; vertical-align: middle; }
  .header-title-cell h1 { font-size: 12px; margin: 0; }
  .header-title-cell p { font-size: 9px; margin: 2px 0 0; color: #333; }
  hr.gold { border: none; border-top: 2px solid #D8A727; margin-bottom: 16px; }

  .doc-title { text-align: center; margin-bottom: 18px; }
  .doc-title h2 { font-size: 15px; margin: 0; color: #122446; }
  .doc-title p { font-size: 10px; color: #666; margin: 3px 0 0; text-transform: uppercase; letter-spacing: .5px; }

  .content-body { margin-bottom: 30px; }
  .content-body p { margin: 0 0 10px; text-align: justify; }
  .content-body h1, .content-body h2, .content-body h3 { color: #122446; margin: 14px 0 8px; }
  .content-body ul, .content-body ol { margin: 0 0 10px 20px; padding: 0; }
  .content-body table { width: 100%; border-collapse: collapse; margin: 10px 0; }
  .content-body table td, .content-body table th { border: 1px solid #999; padding: 4px 6px; }

  .place-date { font-weight: bold; margin: 20px 0 14px; }

  table.sig-table { width: 100%; border-collapse: collapse; border: 1.2px solid #000; }
  table.sig-table th { border: 1.2px solid #000; padding: 8px; text-align: center; font-weight: bold; font-size: 11px; }
  table.sig-table td { border: 1.2px solid #000; padding: 18px 14px; text-align: center; vertical-align: bottom; height: 100px; width: 50%; }
  .sig-img { max-height: 50px; max-width: 150px; margin-bottom: 4px; }
  .sig-name { font-weight: bold; text-decoration: underline; font-size: 11.5px; }
  .sig-title { font-weight: bold; font-size: 10.5px; margin-top: 2px; }
  .sig-pending { color: #999; font-style: italic; font-size: 9.5px; }

  .status-badge { text-align: center; margin-top: 14px; font-size: 10px; }
  .status-aprovadu { color: #2F6F5E; font-weight: bold; }
  .status-pendente { color: #B8891E; font-weight: bold; }

  .footer-note { margin-top: 24px; font-size: 7.5px; color: #999; text-align: center; }
</style>
</head>
<body>

  <div class="header-row">
    <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
    <div class="header-title-cell">
      <h1>REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h1>
      <p>Conselho de Imprensa de Timor-Leste</p>
    </div>
    <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
  </div>
  <hr class="gold">

  <div class="doc-title">
    <h2>Relatóriu {{ $report->typeLabel() }} — {{ $report->direcao->name ?? '' }}</h2>
    <p>{{ $report->periodLabel() }} @if($report->title) — {{ $report->title }} @endif</p>
  </div>

  <div class="content-body">
    {!! $sanitizedContent !!}
  </div>

  <div class="place-date">Dili, {{ $report->submitted_at->day }} {{ $monthName }} {{ $report->submitted_at->year }}</div>

  <table class="sig-table">
    <tr>
      <th>Submete husi</th>
      <th>Aprova husi</th>
    </tr>
    <tr>
      <td>
        @if($report->submittedBy && $report->submittedBy->hasSignature())
          <img src="{{ $report->submittedBy->signatureDataUri() }}" class="sig-img"><br>
        @endif
        <span class="sig-name">{{ $report->submittedBy->full_name ?? '—' }}</span><br>
        <span class="sig-title">Diretór {{ $report->direcao->name ?? '' }}</span>
      </td>
      <td>
        @if($report->status === 'aprovadu' && $report->reviewedBy)
          @if($report->reviewedBy->hasSignature())
            <img src="{{ $report->reviewedBy->signatureDataUri() }}" class="sig-img"><br>
          @endif
          <span class="sig-name">{{ $report->reviewedBy->full_name }}</span><br>
          <span class="sig-title">Diretor Ezekutivu</span>
        @else
          <span class="sig-pending">(hein aprovasaun Diretor Ezekutivu)</span>
        @endif
      </td>
    </tr>
  </table>

  <div class="status-badge">
    @if($report->status === 'aprovadu')
      <span class="status-aprovadu">✔ APROVADU — {{ optional($report->reviewed_at)->format('d/m/Y H:i') }}</span>
    @elseif($report->status === 'rejeitadu')
      <span style="color:#C0392B;font-weight:bold;">✘ REJEITADU — {{ $report->review_comment }}</span>
    @else
      <span class="status-pendente">⏳ HEIN APROVASAUN</span>
    @endif
  </div>

  <div class="footer-note">
    Dokumentu jeradu automátikamente husi Sistema RH — Conselho de Imprensa de Timor-Leste — {{ now()->format('d/m/Y H:i') }}
  </div>

</body>
</html>
