<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 20px 30px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 9.5px; color: #1a1a1a; }

  .header-row { display: table; width: 100%; margin-bottom: 6px; }
  .header-logo-cell { display: table-cell; width: 56px; vertical-align: middle; }
  .header-logo-cell img { width: 60px; height: 60px; }
  .header-title-cell { display: table-cell; vertical-align: middle; text-align: center; }
  .header-title-cell h1 { font-size: 12px; margin: 0; letter-spacing: .3px; }
  .header-title-cell p { font-size: 9px; margin: 2px 0 0; color: #444; }

  .form-title-row { display: table; width: 100%; border: 1.4px solid #000; margin: 8px 0 10px; }
  .form-title-cell { display: table-cell; vertical-align: middle; padding: 6px 8px; }
  .form-title-cell.left { width: 55%; border-right: 1.4px solid #000; font-size: 9.5px; }
  .form-title-cell.right { width: 45%; background: #000; color: #fff; text-align: center; font-weight: bold; font-size: 10.5px; }

  .section-box { border: 1.2px solid #000; margin-bottom: 8px; padding: 6px 8px; }
  .section-title { font-weight: bold; font-size: 10px; margin-bottom: 4px; }

  table.info-table { width: 100%; border-collapse: collapse; }
  table.info-table td { padding: 1.5px 3px; vertical-align: bottom; }
  table.info-table td.label { white-space: nowrap; font-weight: normal; width: 1%; }
  table.info-table td.value { border-bottom: .8px dotted #555; padding-left: 4px; }

  table.scale-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
  table.scale-table th, table.scale-table td { border: 1px solid #000; text-align: center; padding: 3px; font-size: 9px; }
  table.scale-table th { background: #e8e8e8; }

  table.factors-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
  table.factors-table th { border: 1px solid #000; background: #e8e8e8; padding: 3px; font-size: 9px; text-align: left; }
  table.factors-table td { border: 1px solid #000; padding: 4px; font-size: 8.7px; vertical-align: top; }
  table.factors-table td.score-cell { text-align: center; font-weight: bold; font-size: 11px; width: 40px; vertical-align: middle; }
  .factor-name { font-weight: bold; }
  .factor-desc { color: #444; font-size: 8px; }

  .score-summary-row { display: table; width: 100%; margin-top: 6px; }
  .score-summary-cell { display: table-cell; width: 50%; }
  .score-summary-cell .label-bar { background: #000; color: #fff; font-weight: bold; padding: 4px 8px; font-size: 9px; }
  .score-summary-cell .value-bar { border: 1px solid #000; border-top: none; padding: 6px 8px; text-align: center; font-weight: bold; font-size: 12px; }

  .apreciacao-box { border: 1px solid #000; min-height: 55px; padding: 6px 8px; font-size: 9px; }
  .blank-lines-box { border: 1px solid #000; padding: 6px 8px; }
  .blank-lines-box .line { border-bottom: .8px solid #999; height: 12px; margin-bottom: 3px; }

  .sig-section { display: table; width: 100%; margin-top: 8px; }
  .sig-block { display: table-cell; width: 50%; vertical-align: top; padding-right: 10px; }
  .sig-img-wrap { height: 45px; display: flex; align-items: flex-end; margin-bottom: 2px; }
  .sig-img { max-height: 40px; max-width: 130px; }
  .sig-line { border-top: 1px solid #000; padding-top: 3px; font-size: 8.5px; }
  .sig-name { font-weight: bold; font-size: 9px; }
  .sig-missing { color: #b45309; font-size: 8px; font-style: italic; }

  .blank-appreciation-section { border: 1px solid #000; padding: 6px 8px; margin-bottom: 8px; min-height: 60px; }
  .blank-appreciation-section .section-title { font-size: 9px; }

  .footer-note { margin-top: 10px; padding-top: 5px; border-top: .8px solid #999; font-size: 7.5px; color: #777; text-align: center; }

  .page-break { page-break-before: always; }

  .factor-name { font-weight: bold; }
.factor-desc { color: #333; font-size: 8.6px; }
 
/* Konfirma mós .score-cell iha vertical-align:middle, atu numeru
   pontuasaun sai iha meiu (la'ós leten) kompara ho naran+dezkrisaun
   ne'ebé agora ki'ik liña barak: */
table.factors-table td.score-cell {
  text-align: center;
  font-weight: bold;
  font-size: 12px;
  vertical-align: middle;
}
 
</style>
</head>
<body>

  <div class="header-row">
    <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
    <div class="header-title-cell">
      <h1>REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h1>
      <p>Conselho de Imprensa de Timor-Leste</p>
    </div>
    <div class="header-logo-cell"><img src="{{ public_path('images/logo_cfp.png') }}"></div>
  </div>

  <div class="form-title-row">
    <div class="form-title-cell left">
      <strong>MINISTÉRIO / SECRETARIA DE ESTADO / AGÊNCIAS:</strong><br>
      Conselho de Imprensa de Timor-Leste
    </div>
    <div class="form-title-cell right">
      FICHA DE AVALIAÇÃO DE DESEMPENHO<br>{{ $evaluation->typeLabel() === 'Ordinária' ? 'ORDINÁRIA' : 'EXTRAORDINÁRIA' }}
      @if($evaluation->type === 'ordinaria')
        <br><span style="font-weight:normal;font-size:9px;">Ano: {{ $evaluation->year }}</span>
      @endif
    </div>
  </div>

  @if($evaluation->type === 'extraordinaria')
    <div class="section-box">
      <table class="info-table">
        <tr>
          <td class="label">Período da Avaliação:</td>
          <td class="value">{{ optional($evaluation->period_start)->format('d/m/Y') ?? '—' }} até {{ optional($evaluation->period_end)->format('d/m/Y') ?? '—' }}</td>
          <td class="label">Motivo:</td>
          <td class="value">{{ $evaluation->extraordinaria_reason ?: '—' }}</td>
        </tr>
      </table>
    </div>
  @endif

  <div class="section-box">
    <div class="section-title">01. IDENTIFICAÇÃO DO AVALIADO</div>
    <table class="info-table">
      <tr>
        <td class="label">Nome Completo:</td><td class="value" colspan="3">{{ $employee->full_name }}</td>
      </tr>
      <tr>
        <td class="label">Sexo:</td><td class="value">{{ $employee->gender === 'M' ? 'Masculino' : 'Feminino' }}</td>
        <td class="label">Data Nascimento:</td><td class="value">{{ optional($employee->birth_date)->format('d/m/Y') ?? '—' }}</td>
      </tr>
      <tr>
        <td class="label">No BI:</td><td class="value">{{ $employee->nu_bi ?: '—' }}</td>
        <td class="label">No Cartão Eleitor:</td><td class="value">{{ $employee->nu_eleitoral ?: '—' }}</td>
      </tr>
      <tr>
        <td class="label">No Funcionário/ID:</td><td class="value">{{ $employee->employee_code }}</td>
        <td class="label">Categoria:</td><td class="value">{{ $employee->grade_category ?: '—' }} &nbsp; Grau: {{ $employee->grade_code ?: '—' }} &nbsp; Escalão: {{ $employee->escalao ?: '—' }}</td>
      </tr>
      <tr>
        <td class="label">Cargo:</td><td class="value" colspan="3">{{ $employee->position }}</td>
      </tr>
      <tr>
        <td class="label">Colocação (Direcção):</td><td class="value" colspan="3">{{ $employee->direcao->name ?? $employee->department->name ?? '—' }}</td>
      </tr>
    </table>
  </div>

  <div class="section-box">
    <div class="section-title">02. PONTUAÇÃO PARA OS FACTORES</div>
    <table class="scale-table">
      <tr><th>Insuficiente</th><th>Suficiente</th><th>Bom</th><th>Muito Bom</th></tr>
      <tr><td>1 Ponto</td><td>2 Pontos</td><td>3 Pontos</td><td>4 Pontos</td></tr>
    </table>
    <table class="scale-table" style="margin-top:6px;">
      <tr>
        <th>Pontuação</th>
        <td>De {{ $config->muito_bom_min }} até 36</td>
        <td>De {{ $config->bom_min }} até {{ $config->muito_bom_min - 1 }}</td>
        <td>De {{ $config->suficiente_min }} até {{ $config->bom_min - 1 }}</td>
        <td>De 0 até {{ $config->suficiente_min - 1 }}</td>
      </tr>
      <tr>
        <th>Classificação</th>
        <td><strong>MUITO BOM</strong></td><td><strong>BOM</strong></td><td><strong>SUFICIENTE</strong></td><td><strong>INSUFICIENTE</strong></td>
      </tr>
    </table>
  </div>

  <div class="section-box">
    <div class="section-title">
      03. RESUMO DAS CLASSIFICAÇÕES —
      {{ $evaluation->factor_set === 'direcao_chefia' ? 'Cargo de Direcção e Chefia' : 'Não Exercem Cargos' }}
    </div>
    
<table class="factors-table">
  <tr>
    <th style="width:78%;">Factores Avaliados</th>
    <th style="width:22%;">Pontuação</th>
  </tr>
  @foreach($evaluation->scores as $s)
    <tr>
      <td>
        <span class="factor-name">&quot;{{ $s->factor_name }}&quot;</span><br>
        <span class="factor-desc">{{ $s->factor_description }}</span>
      </td>
      <td class="score-cell">{{ $s->score }}</td>
    </tr>
  @endforeach
</table>
 

    <div class="score-summary-row">
      <div class="score-summary-cell">
        <div class="label-bar">PONTUAÇÃO OBTIDA</div>
        <div class="value-bar">{{ $evaluation->total_score }} / 36</div>
      </div>
      <div class="score-summary-cell">
        <div class="label-bar">CLASSIFICAÇÃO DE SERVIÇO</div>
        <div class="value-bar">{{ mb_strtoupper($evaluation->classificationLabel()) }}</div>
      </div>
    </div>
  </div>

  <div class="section-box">
    <div class="section-title">04. APRECIAÇÃO</div>
    <div class="apreciacao-box">{{ $evaluation->appreciation ?: '—' }}</div>
  </div>

  <div class="section-box">
    <div class="section-title">05. RECOMENDAÇÕES</div>
    <div class="apreciacao-box" style="min-height:30px;">{{ $evaluation->recommendations ?: '—' }}</div>
  </div>

  @if($evaluation->triggered_progression)
    <div class="section-box" style="background:#f0e9fb;">
      <div class="section-title">🎉 PROGRESSÃO DE ESCALÃO AUTOMÁTICA</div>
      Escalão {{ $evaluation->escalao_before }} → Escalão {{ $evaluation->escalao_after }}
      (baseado em classificações "{{ $evaluation->classificationLabel() }}" consecutivas, conforme regulamento interno).
    </div>
  @endif

  <div class="sig-section">
    <div class="sig-block">
      <div class="section-title" style="font-size:9px;">06. IDENTIFICAÇÃO DO AVALIADOR</div>
      <div class="sig-img-wrap">
        @if($evaluator && $evaluator->hasSignature())
          <img src="{{ $evaluator->signatureDataUri() }}" class="sig-img">
        @else
          <span class="sig-missing">(asinatura seidauk rejistadu iha sistema)</span>
        @endif
      </div>
      <div class="sig-line">
        <div class="sig-name">{{ $evaluator->full_name ?? '—' }}</div>
        <div>{{ $evaluator->position ?? '' }}</div>
        <div>Data: {{ optional($evaluation->evaluated_at)->format('d/m/Y') ?? '—' }}</div>
      </div>
    </div>
    <div class="sig-block">
      <div class="section-title" style="font-size:9px;">07. CONHECIMENTO DA AVALIAÇÃO</div>
      <div class="sig-img-wrap">
        @if($employee->hasSignature())
          <img src="{{ $employee->signatureDataUri() }}" class="sig-img">
        @else
          <span class="sig-missing">(asinatura seidauk rejistadu iha sistema)</span>
        @endif
      </div>
      <div class="sig-line">
        <div class="sig-name">{{ $employee->full_name }}</div>
        <div>Tomei conhecimento — Data: {{ now()->format('d/m/Y') }}</div>
      </div>
    </div>
  </div>

  <div class="page-break"></div>

  <div class="header-row">
    <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
    <div class="header-title-cell">
      <h1 style="font-size:10px;">FICHA DE AVALIAÇÃO DE DESEMPENHO — {{ $employee->full_name }}</h1>
    </div>
    <div class="header-logo-cell"><img src="{{ public_path('images/logo_cfp.png') }}"></div>
  </div>

  <p style="font-size:8.5px;color:#777;margin-bottom:10px;">
    Secções tuir mai bazeia formuláriu ofisiál CFP — favor kompleta manuál (asinatura papél) se
    prosesu hierárquiku adisionál presiza (revizaun Diretor Nacional / Homologação Dirigente Máximo).
  </p>

  <div class="blank-appreciation-section">
    <div class="section-title">08. DIRETOR NACIONAL COMO SUPERIOR HIERÁRQUICO</div>
    <div class="blank-lines-box">
      <div class="line"></div><div class="line"></div><div class="line"></div><div class="line"></div>
    </div>
  </div>

  <div class="blank-appreciation-section">
    <div class="section-title">09. DIRIGENTE MÁXIMO DO SERVIÇO OU A QUEM RECEBE A DELEGAÇÃO</div>
    <div class="blank-lines-box">
      <div class="line"></div><div class="line"></div><div class="line"></div><div class="line"></div>
    </div>
  </div>

  <div class="sig-section">
    <div class="sig-block">
      <div class="section-title" style="font-size:9px;">10. HOMOLOGAÇÃO DO DIRIGENTE MÁXIMO</div>
      <div style="height:45px;"></div>
      <div class="sig-line">Nome: _______________________ &nbsp; Cargo: _______________________<br>Data: ___/___/______</div>
    </div>
    <div class="sig-block">
      <div class="section-title" style="font-size:9px;">11. REGISTADO NA BASE DE DADOS DO PMIS POR</div>
      <div style="height:45px;"></div>
      <div class="sig-line">Assinatura: _______________________ &nbsp; Data: ___/___/______</div>
    </div>
  </div>

  <div class="footer-note">
    Dokumentu ida-ne'e jeradu automátikamente husi Sistema RH Conselho de Imprensa de Timor-Leste —
    {{ now()->format('d/m/Y H:i') }}. Asinatura Avaliador/Avaliado (se aparese) rejistadu dijitál iha sistema.
  </div>

</body>
</html>
