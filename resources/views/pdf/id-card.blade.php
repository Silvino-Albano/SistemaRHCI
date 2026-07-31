<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  /* CR80 LANDSCAPE — 85.6mm x 54mm (padrão internasionál, orientasaun horizontál) */
  @page { margin: 0; size: 85.6mm 54mm; }
  body { font-family: 'DejaVu Sans', sans-serif; margin: 0; padding: 0; }

  .card-wrap { width: 242.65pt; page-break-after: always; page-break-inside: avoid; }
  .card-wrap.last { page-break-after: avoid; }

  table.section { width: 242.65pt; border-collapse: collapse; table-layout: fixed; page-break-inside: avoid; }

  /* ══ FRENTE ══ */
  .f-header td { background-color: #0f2a52; padding: 4px 8px; }
  .f-logo-img { width: 15px; height: 15px; border-radius: 50%; background: #fff; }
  .f-title { font-size: 5.2px; font-weight: bold; color: #ffffff; text-transform: uppercase; letter-spacing: .4px; line-height: 1.5; }
  .f-title-sub { font-size: 4.2px; font-weight: 500; color: #D8A727; letter-spacing: .3px; }
  .gold-bar td { background-color: #D8A727; height: 2.5px; line-height: 2.5px; font-size: 1px; }

  .f-body td { vertical-align: top; }
  .f-photo-cell { width: 62pt; background: linear-gradient(160deg,#0f2a52 0%,#173b6c 60%,#1D5CA6 100%); padding: 7px; text-align: center; }
  .f-photo-box { width: 46pt; height: 56pt; border-radius: 4px; border: 1.5px solid #D8A727; background-color: #eef1f6; overflow: hidden; margin: 0 auto; }
  .f-photo-box img { width: 46pt; height: 56pt; }
  .f-card-label { font-size: 4px; color: #f0cd6a; text-transform: uppercase; letter-spacing: .5px; margin-top: 4px; }
  .f-card-num { font-family: 'DejaVu Sans Mono', monospace; font-size: 5px; color: #ffffff; font-weight: bold; letter-spacing: .3px; margin-top: 2px; }

  .f-info-cell { background-color: #ffffff; padding: 6px 8px; }
  .f-name { font-weight: bold; font-size: 8.2px; color: #0a1f38; line-height: 1.15; }
  .f-role { font-size: 4.8px; color: #B8891E; font-weight: bold; text-transform: uppercase; letter-spacing: .3px; margin-top: 1px; }
  .f-field-table { width: 100%; margin-top: 4px; border-collapse: collapse; }
  .f-field-table td { font-size: 4.4px; color: #556; padding: 1.1px 0; vertical-align: top; }
  .f-field-table .k { width: 52pt; color: #8a93a3; text-transform: uppercase; letter-spacing: .2px; }
  .f-field-table .v { color: #0a1f38; font-weight: 600; }

  .f-footer td { background-color: #0f2a52; padding: 18px 8px; text-align: center; font-size: 3.8px; color: #cfd9ea; letter-spacing: .5px; }

  /* ══ KOTUK ══ */
  .b-header td { background-color: #173b6c; padding: 4px 8px; text-align: center; }
  .b-header-title { font-size: 5.2px; font-weight: bold; color: #f0cd6a; text-transform: uppercase; letter-spacing: .6px; }
  .b-header-sub { font-size: 3.9px; color: #cfd9ea; margin-top: 1px; }

  .b-body td { background-color: #ffffff; padding: 7px 10px; vertical-align: top; }
  .b-sig-table { width: 100%; border-collapse: collapse; }
  .b-sig-table td { width: 50%; text-align: center; vertical-align: bottom; padding: 0 4px; }
  .b-sig-box { height: 20pt; }
  .b-sig-box img { max-height: 20pt; max-width: 60pt; }
  .b-sig-line { border-top: 0.6px solid #99a1ae; margin-top: 2px; padding-top: 2px; }
  .b-sig-label { font-size: 4.4px; color: #556; text-transform: uppercase; letter-spacing: .3px; }
  .b-sig-name { font-size: 4.6px; color: #0a1f38; font-weight: bold; margin-top: 1px; }

  .b-qr-cell { width: 68pt; text-align: center; vertical-align: middle; border-left: 0.8px dashed #d8dde5; }
  .b-qr-box { display: inline-block; background-color: #ffffff; padding: 3px; border-radius: 4px; border: 1px solid #D8A727; }
  .b-qr-box img { width: 46pt; height: 46pt; display: block; }
  .b-qr-label { font-size: 3.9px; color: #556; text-transform: uppercase; letter-spacing: .3px; margin-top: 3px; }

  .b-footer td { background-color: #0f2a52; padding: 18px 8px; font-size: 3.8px; color: #cfd9ea; }
  .b-footer-badge { color: #D8A727; font-weight: bold; text-transform: uppercase; letter-spacing: .4px; }
</style>
</head>
<body>

  <!-- PÁJINA 1 — FRENTE -->
  <div class="card-wrap">

    <table class="section f-header">
      <tr>
        <td style="width:22px;"><img class="f-logo-img" src="{{ public_path('images/logo-conselho.png') }}"></td>
        <td style="text-align:center;">
          <div class="f-title">República Democrática de Timor-Leste</div>
          <div class="f-title-sub">CONSELHO DE IMPRENSA</div>
        </td>
        <td style="width:22px;text-align:right;"><img class="f-logo-img" src="{{ public_path('images/logo-rdtl.png') }}"></td>
      </tr>
    </table>

    <table class="section gold-bar"><tr><td colspan="3">&nbsp;</td></tr></table>

    <table class="section f-body">
      <tr>
        <td class="f-photo-cell">
          <div class="f-photo-box">
            @if($employee->hasPhoto())<img src="{{ $employee->photoDataUri() }}">@endif
          </div>
          <div class="f-card-label">Kartaun Identifikasaun</div>
          <div class="f-card-num">{{ $card->card_number }}</div>
        </td>
        <td class="f-info-cell">
          <div class="f-name">{{ $employee->full_name }}</div>
          <div class="f-role">{{ $employee->position }}</div>
          <table class="f-field-table">
            <tr><td class="k">ID Funsionáriu</td><td class="v">{{ $employee->employee_code }}</td></tr>
            <tr><td class="k">Data Moris</td><td class="v">{{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
            <tr><td class="k">Diresaun</td><td class="v">{{ $employee->direcao->name ?? '—' }}</td></tr>
            <tr><td class="k">Departamentu</td><td class="v">{{ $employee->department->name ?? '—' }}</td></tr>
            <tr><td class="k">Pozisaun</td><td class="v">{{ $employee->position }}</td></tr>
          </table>
        </td>
      </tr>
    </table>

    <table class="section f-footer">
      <tr><td>Válidu to'o {{ $card->expires_at?->format('d/m/Y') }} · www.conselhoimprensa.tl</td></tr>
    </table>

  </div>

  <!-- PÁJINA 2 — KOTUK -->
  <div class="card-wrap last">

    <table class="section b-header">
      <tr>
        <td>
          <div class="b-header-title">Kartaun Identifikasaun Ofisiál</div>
          <div class="b-header-sub">Dokumentu ne'e propriedade Conselho de Imprensa. La bele transfere ba ema seluk.</div>
        </td>
      </tr>
    </table>

    <table class="section gold-bar"><tr><td>&nbsp;</td></tr></table>

    <table class="section b-body">
      <tr>
        <td style="background-image:url('{{ $watermarkLogo }}'); background-repeat:no-repeat; background-position:center 8pt; background-size:56pt 56pt;">
          <table class="b-sig-table">
            <tr>
              <td>
                <div class="b-sig-box">
                  @if($employee->hasSignature())<img src="{{ $employee->signatureDataUri() }}">@endif
                </div>
                <div class="b-sig-line">
                  <div class="b-sig-name">{{ $employee->full_name }}</div>
                  <div class="b-sig-label">Funsionáriu</div>
                </div>
              </td>
              <td>
                <div class="b-sig-box">
                  @if($presidente && $presidente->hasSignature())<img src="{{ $presidente->signatureDataUri() }}">@endif
                </div>
                <div class="b-sig-line">
                  <div class="b-sig-name">{{ $presidente->full_name ?? '—' }}</div>
                  <div class="b-sig-label">Prezidente Konsellu</div>
                </div>
              </td>
            </tr>
          </table>
        </td>
        <td class="b-qr-cell">
          <span class="b-qr-box"><img src="{{ $qrDataUri }}"></span>
          <div class="b-qr-label">Skan ba<br>Verifikasaun</div>
        </td>
      </tr>
    </table>

    <table class="section b-footer">
      <tr>
        <td><span class="b-footer-badge">✓ Verifikadu</span> — {{ route('id-cards.verify', $card->qr_code) }}</td>
      </tr>
    </table>

  </div>

</body>
</html>
