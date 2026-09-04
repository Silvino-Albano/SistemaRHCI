<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    /* =========================================================
       PAGE SIZE — CR80 PORTRAIT — 54mm x 85.6mm
       ========================================================= */
    @page { size: 54mm 85.6mm; margin: 0; }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; width: 54mm; font-family: 'DejaVu Sans', sans-serif; line-height: 1; }
    body { background: #ffffff; }

    .card-wrap {
        width: 54mm;
        height: 85.6mm;
        margin: 0; padding: 0;
        overflow: hidden;
        position: relative;
        page-break-after: always;
        page-break-inside: avoid;
    }
    .card-wrap.back-side {
        background-image: url('{{ $watermarkLogo }}');
        background-repeat: no-repeat;
        background-position: center 76pt;
        background-size: 74pt 74pt;
    }
    .card-wrap.last { page-break-after: avoid; }

    table.section { width: 54mm; margin: 0; padding: 0; border-collapse: collapse; border-spacing: 0; table-layout: fixed; page-break-inside: avoid; }
    table.section td { margin: 0; border: 0; line-height: 1; }

    .gold-bar td { height: 2.5px; line-height: 2.5px; padding: 0; background-color: #D8A727; font-size: 1px; }

    /* ══════════════════ FRENTE ══════════════════
       ⚠️ LAIHA "height" fixu iha <td> — mesak padding, natural size.
       Estimativa NATURAL: gold(2.5) + header(~22) + photo(~78) + info(~48)
       + footer(~11) ≈ 161pt — buffer ~81pt okos 242.65pt (seguru tebes)
       ============================================================= */
    .f-header td { padding: 5px 6px 4px; background-color: #0f2a52; text-align: center; vertical-align: middle; }

    .f-logo-row { width: 100%; border-collapse: collapse; margin: 0 auto 2px auto; }
    .f-logo-row td { padding: 0; vertical-align: middle; border: 0; }
    .f-logo-row td:first-child, .f-logo-row td:last-child { width: 16px; }
    .f-logo-img { width: 13px; height: 13px; display: block; border-radius: 50%; background: #ffffff; }

    .f-title { font-size: 4.2px; font-weight: bold; color: #ffffff; text-transform: uppercase; letter-spacing: .2px; line-height: 1.25; padding: 0 2px; }
    .f-title-sub { margin-top: 2px; font-size: 4.8px; font-weight: bold; color: #D8A727; letter-spacing: .4px; line-height: 1; }

    .f-photo-cell {
        padding: 6px 0 5px; text-align: center;
        background: linear-gradient(160deg, #0f2a52 0%, #173b6c 55%, #1D5CA6 100%);
    }
    .f-photo-box { width: 58pt; height: 66pt; margin: 0 auto; overflow: hidden; border: 1.6px solid #D8A727; border-radius: 5px; background-color: #eef1f6; line-height: 0; }
    .f-photo-box img { width: 58pt; height: 66pt; display: block; object-fit: cover; }
    .f-card-label { margin-top: 3px; font-size: 3.8px; color: #f0cd6a; text-transform: uppercase; letter-spacing: .4px; line-height: 1; }
    .f-card-num { margin-top: 1px; font-family: 'DejaVu Sans Mono', monospace; font-size: 5px; font-weight: bold; color: #ffffff; letter-spacing: .3px; line-height: 1; }

    .f-info-cell { padding: 5px 8px 4px; background-color: #ffffff; text-align: center; vertical-align: top; }
    .f-name { font-size: 7px; font-weight: bold; color: #0a1f38; line-height: 1.1; }
    .f-role { margin-top: 2px; font-size: 4px; font-weight: bold; color: #B8891E; text-transform: uppercase; letter-spacing: .15px; line-height: 1.15; }

    .f-field-table { width: 100%; margin-top: 4px; border-collapse: collapse; }
    .f-field-table td { padding: 1.6px 0; font-size: 3.8px; line-height: 1.2; vertical-align: middle; border-top: 0.5px solid #eef0f3; }
    .f-field-table tr:first-child td { border-top: none; }
    .f-field-table .k { width: 44%; color: #8a93a3; text-align: left; text-transform: uppercase; letter-spacing: .1px; }
    .f-field-table .v { color: #0a1f38; font-weight: 600; text-align: right; white-space: nowrap; }

    .f-footer td { padding: 5px 5px; background-color: #0f2a52; text-align: center; font-size: 3px; color: #cfd9ea; letter-spacing: .15px; line-height: 1.3; }
    .f-footer .valid-date { color: #6fb3f7; font-weight: 600; display: block; margin-top: 1px; font-size: 3.2px; }
    .footer-spacer td { height: 55pt; padding: 0; font-size: 1px; line-height: 1px; }
    .footer-spacer.back td { height: 48pt; }

    /* ══════════════════ KOTUK ══════════════════ */
    .b-header td { padding: 5px 8px 4px; background-color: #173b6c; text-align: center; vertical-align: middle; }
    .b-header-title { font-size: 4.8px; font-weight: bold; color: #f0cd6a; text-transform: uppercase; letter-spacing: .35px; line-height: 1; }
    .b-header-sub { margin-top: 2px; font-size: 3.2px; color: #cfd9ea; line-height: 1.25; }

    .b-qr-cell { padding: 6px 0 4px; text-align: center; vertical-align: top; }
    .b-qr-box { display: inline-block; padding: 3px; background-color: #ffffff; border: 1.4px solid #D8A727; border-radius: 5px; line-height: 0; }
    .b-qr-box img { width: 52pt; height: 52pt; display: block; }
    .b-qr-label { margin-top: 3px; font-size: 3.4px; color: #556; text-transform: uppercase; letter-spacing: .25px; line-height: 1; }

    .b-sig-cell { padding: 2px 9px 3px; vertical-align: top; }
    .b-sig-row { width: 100%; margin: 0 0 4px 0; border-collapse: collapse; }
    .b-sig-row:last-child { margin-bottom: 0; }
    .b-sig-row td { padding: 0; text-align: center; vertical-align: bottom; border: 0; }
    .b-sig-box { width: 100%; height: 15pt; text-align: center; line-height: 15pt; }
    .b-sig-box img { max-width: 70pt; max-height: 15pt; display: inline-block; object-fit: contain; vertical-align: bottom; }
    .b-sig-line { margin-top: 1px; padding-top: 2px; border-top: 0.6px solid #99a1ae; }
    .b-sig-name { font-size: 4px; font-weight: bold; color: #0a1f38; line-height: 1.15; }
    .b-sig-label { margin-top: 1px; font-size: 3.3px; color: #8a93a3; text-transform: uppercase; letter-spacing: .15px; line-height: 1.1; }

    .b-footer td { padding: 5px 5px; background-color: #0f2a52; text-align: center; font-size: 2.9px; color: #cfd9ea; line-height: 1.25; }
    .b-footer-badge { display: block; margin-bottom: 1px; color: #D8A727; font-weight: bold; text-transform: uppercase; letter-spacing: .25px; line-height: 1.2; }
</style>
</head>
<body>

<!-- PÁJINA 1 — FRENTE -->
<div class="card-wrap">
    <table class="section gold-bar"><tr><td>&nbsp;</td></tr></table>

    <table class="section f-header">
        <tr><td>
            <table class="f-logo-row"><tr>
                <td><img class="f-logo-img" src="{{ public_path('images/logo-rdtl.png') }}"></td>
                <td style="width:auto;text-align:center;"><div class="f-title">REPÚBLICA DEMOCRÁTICA<br>DE TIMOR-LESTE</div></td>
                <td><img class="f-logo-img" src="{{ public_path('images/logo-conselho.png') }}"></td>
            </tr></table>
            <div class="f-title-sub">CONSELHO DE IMPRENSA</div>
        </td></tr>
    </table>

    <table class="section"><tr><td class="f-photo-cell">
        <div class="f-photo-box">@if($employee->hasPhoto())<img src="{{ $employee->photoDataUri() }}">@endif</div>
        <div class="f-card-label">KARTAUN IDENTIFIKASAUN</div>
        <div class="f-card-num">{{ $card->card_number }}</div>
    </td></tr></table>

    <table class="section"><tr><td class="f-info-cell">
        <div class="f-name">{{ $employee->full_name }}</div>
        <div class="f-role">{{ $employee->position }}</div>
        <table class="f-field-table">
            <tr><td class="k">ID Funsionáriu</td><td class="v">{{ $employee->employee_code }}</td></tr>
            <tr><td class="k">Data Moris</td><td class="v">{{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
            <tr><td class="k">Diresaun</td><td class="v">{{ $employee->direcao->name ?? '—' }}</td></tr>
            <tr><td class="k">Departamentu</td><td class="v">{{ $employee->department->name ?? '—' }}</td></tr>
        </table>
    </td></tr></table>

    <table class="section footer-spacer"><tr><td>&nbsp;</td></tr></table>

    <table class="section f-footer"><tr><td>
        www.conselhoimprensa.tl
        <span class="valid-date">Válidu to'o {{ $card->expires_at?->format('d/m/Y') }}</span>
    </td></tr></table>
</div>

<!-- PÁJINA 2 — KOTUK -->
<div class="card-wrap last back-side">
    <table class="section gold-bar"><tr><td>&nbsp;</td></tr></table>

    <table class="section b-header">
        <tr><td>
            <div class="b-header-title">KARTAUN IDENTIFIKASAUN OFISIÁL</div>
            <div class="b-header-sub">Kartaun ne'e propriedade Conselho de Imprensa.<br>La bele transfere ba ema seluk.</div>
        </td></tr>
    </table>

    <table class="section"><tr><td class="b-qr-cell">
        <div class="b-qr-box"><img src="{{ $qrDataUri }}"></div>
        <div class="b-qr-label">SKAN BA VERIFIKASAUN</div>
    </td></tr></table>

    <table class="section"><tr><td class="b-sig-cell">
        <table class="b-sig-row"><tr><td>
            <div class="b-sig-box">@if($employee->hasSignature())<img src="{{ $employee->signatureDataUri() }}">@endif</div>
            <div class="b-sig-line">
                <div class="b-sig-name">{{ $employee->full_name }}</div>
                <div class="b-sig-label">Funsionáriu</div>
            </div>
        </td></tr></table>
        <table class="b-sig-row"><tr><td>
            <div class="b-sig-box">@if($presidente && $presidente->hasSignature())<img src="{{ $presidente->signatureDataUri() }}">@endif</div>
            <div class="b-sig-line">
                <div class="b-sig-name">{{ $presidente->full_name ?? '—' }}</div>
                <div class="b-sig-label">Prezidente</div>
            </div>
        </td></tr></table>
    </td></tr></table>

    <table class="section footer-spacer back"><tr><td>&nbsp;</td></tr></table>

    <table class="section b-footer"><tr><td><span class="b-footer-badge">&#10003; VERIFIKADU</span>{{ route('id-cards.verify', $card->qr_code) }}</td></tr></table>
</div>

</body>
</html>
