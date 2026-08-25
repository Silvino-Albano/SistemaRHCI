<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Auto-refresh — dashboard públiku (kiosk/reception ka pájina website).
     Meta refresh la depende JS, entaun funciona mesmu se Chart.js CDN falha
     karrega ka koneksaun lenta. Muda "content" ba segundu seluk se presiza
     (300 = 5 minutu, hanesan cache 10 minutu iha Controller — refresh liu
     dala ida antes cache expira, entaun user sempre haree dadus foun liu). -->
<meta http-equiv="refresh" content="300">

<!-- Meta tags públiku — importante bainhira pájina ida-ne'e kompartilha/link
     husi fora (imprensa, sítiu governu seluk, Facebook/WhatsApp). -->
<meta name="description" content="Dashboard públiku ho estatístika jerál kona-ba funsionáriu Conselho de Imprensa de Timor-Leste — total funsionáriu, distribuisaun tuir diresaun, jéneru, grau, habilitasaun akadémika, no kresimentu organizasaun.">
<meta property="og:type" content="website">
<meta property="og:title" content="Dashboard Públiku — Conselho de Imprensa de Timor-Leste">
<meta property="og:description" content="Estatístika jerál kona-ba funsionáriu Conselho de Imprensa de Timor-Leste — transparénsia dadus públiku husi sistema RH.">
<meta property="og:image" content="{{ asset('images/logo-conselho.png') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary">

<title>Dashboard Público — Conselho de Imprensa Timor-Leste</title>
<style>
  :root {
    --brand-blue: #0093DD;
    --brand-blue-dark: #005E91;
    --brand-blue-deep: #003A5C;
    --brand-gold: #F8C300;
    --brand-gold-dark: #C99A00;
    --brand-dark: #1F1A17;
    --ink: #1F1A17;
    --ink-soft: #4a4540;
    --bg-tint-blue: #EAF6FD;
    --bg-tint-gold: #FFF8E1;
    --card-shadow: 0 6px 22px rgba(0,58,92,.09);
  }
  * { box-sizing: border-box; }
  body {
    margin:0; font-family:'Segoe UI',Arial,sans-serif; color:var(--ink);
    background:
      radial-gradient(circle at 15% 0%, rgba(0,147,221,.08), transparent 45%),
      radial-gradient(circle at 100% 10%, rgba(248,195,0,.10), transparent 40%),
      #f4f8fb;
  }

  .top-banner {
    background: linear-gradient(120deg, var(--brand-blue-deep) 0%, var(--brand-blue) 65%, #00A8E8 100%);
    padding: 30px 40px; display:flex; align-items:center; justify-content:space-between;
    box-shadow: 0 4px 18px rgba(0,58,92,.25);
    position: relative;
    border-bottom: 5px solid var(--brand-gold);
  }
  .top-banner h1 {
    font-size:1.85rem; font-weight:800; margin:0; letter-spacing:.4px; color:#fff;
    text-shadow: 0 2px 6px rgba(0,0,0,.15);
  }
  .top-banner h1 span { color: var(--brand-gold); }
  .top-banner .badge-logo { display:flex; flex-direction:column; align-items:center; }
  .top-banner .badge-logo img {
    width:64px; height:64px; border-radius:50%; background:#fff; padding:5px;
    box-shadow: 0 3px 10px rgba(0,0,0,.25); border: 2px solid var(--brand-gold);
  }
  .top-banner .badge-logo span {
    font-size:.72rem; font-weight:700; margin-top:6px; color:#fff;
    background: rgba(0,0,0,.2); padding: 2px 10px; border-radius: 20px;
  }

  .grid { display:grid; grid-template-columns: 1fr 1.15fr 1.3fr; gap:18px; padding:22px; max-width:1320px; margin:0 auto; }
  @media (max-width:1000px){ .grid{ grid-template-columns:1fr; } }

  .col { display:flex; flex-direction:column; gap:18px; }

  .panel {
    background:#fff; border-radius:14px; padding:20px;
    box-shadow: var(--card-shadow);
    border-top: 4px solid var(--brand-blue);
  }
  .panel.alt { border-top-color: var(--brand-gold); }
  .panel.white { border-top-color: #dfe7ec; }

  .section-tag {
    display:inline-block; background: linear-gradient(120deg, var(--brand-blue), var(--brand-blue-dark));
    color:#fff; font-weight:800; font-size:.78rem; padding:6px 16px; border-radius:20px;
    margin-bottom:16px; text-transform:uppercase; letter-spacing:.6px;
    box-shadow: 0 3px 8px rgba(0,147,221,.35);
  }
  .section-tag.gold { background: linear-gradient(120deg, var(--brand-gold), var(--brand-gold-dark)); color: var(--brand-dark); box-shadow: 0 3px 8px rgba(248,195,0,.4); }

  .big-number {
    font-size:3.3rem; font-weight:800; line-height:1;
    background: linear-gradient(120deg, var(--brand-blue-deep), var(--brand-blue));
    -webkit-background-clip: text; background-clip: text; color: transparent;
  }
  .big-label { font-size:.95rem; font-weight:700; margin-top:6px; color:var(--ink); }

  .gauge-wrap { text-align:center; margin-top:6px; }
  .gauge-wrap svg { width:170px; height:100px; }
  .gauge-value { font-size:1.8rem; font-weight:800; margin-top:-38px; }
  .gauge-label { font-size:.85rem; font-weight:700; color:var(--ink); margin-top:2px; }

  canvas { max-width:100%; }

  .stat-title { font-size:1.35rem; font-weight:800; color:var(--brand-blue-deep); margin-bottom:4px; }
  .stat-sub { font-size:.85rem; color:var(--ink-soft); }

  .chart-heading { font-weight:800; margin-bottom:10px; color: var(--brand-blue-deep); font-size:.95rem; }

  .footer-note {
    text-align:center; color:#7a8894; font-size:.78rem; padding:26px;
    border-top: 1px solid #e2eaf0; margin-top: 10px; background: #fff;
  }
  .footer-note a { color:var(--brand-blue); text-decoration:none; font-weight:700; }
  .footer-note a:hover { text-decoration: underline; }
</style>
</head>
<body>

  <div class="top-banner">
    <h1>DASHBOARD <span>PÚBLICO</span><br><span style="font-size:1rem;font-weight:600;color:rgba(255,255,255,.85);">Conselho de Imprensa de Timor-Leste</span></h1>
    <div class="badge-logo">
      <img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa">
      <span>{{ now()->translatedFormat('F Y') }}</span>
    </div>
  </div>

  <div class="grid">

    <!-- ═══ KOLONA 1: DATA OVERVIEW ═══ -->
    <div class="col">
      <div class="panel">
        <span class="section-tag">Dadus Jerál</span>
        <div class="big-number">{{ $totalEmployees }}</div>
        <div class="big-label">Total Funsionáriu Ativu</div>

        <div class="big-number mt-3" style="margin-top:18px;">{{ $overview->total_direcoes }}</div>
        <div class="big-label">Diresaun</div>

        <div style="margin-top:22px;">
          @if($attendanceRate !== null)
            <div class="gauge-wrap">
              <canvas id="gaugePrezensa"></canvas>
              <div class="gauge-label">Taxa Prezensa — {{ $attendancePeriodLabel }}</div>
            </div>
          @else
            <div class="gauge-wrap" style="opacity:.55;">
              <div style="font-size:2.2rem;">—</div>
              <div class="gauge-label">Taxa Prezensa (seidauk iha dadus import)</div>
            </div>
          @endif
        </div>
        <div style="margin-top:14px;">
          <div class="gauge-wrap">
            <canvas id="gaugeAtividade"></canvas>
            <div class="gauge-label">Taxa Rejistu Atividade Ohin</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ═══ KOLONA 2: TIPU EMPRÉGU + DIRESAUN ═══ -->
    <div class="col">
      <div class="panel alt">
        <span class="section-tag gold">Tipu Emprégu</span>
        <canvas id="chartTipoEmprego" height="150"></canvas>
      </div>

      <div class="panel white">
        <div class="stat-title">{{ $overview->total_direcoes }} Diresaun</div>
        <div class="stat-sub">{{ $overview->total_departamentos }} departamentu iha total</div>
        <div style="text-align:center;font-size:3rem;margin:14px 0;">🏛️</div>
      </div>

      <div class="panel alt">
        <div class="chart-heading">Distribuisaun tuir Diresaun</div>
        <canvas id="chartDiresaun" height="180"></canvas>

        <div class="chart-heading" style="margin-top:18px;">Tempu Servisu (Anu)</div>
        <canvas id="chartTempuServisu" height="120"></canvas>
      </div>

      <div class="panel white">
        <div class="chart-heading">Kresimentu Funsionáriu</div>
        <div class="stat-sub" style="margin-bottom:10px;">Total admissaun foun kada tinan</div>
        <canvas id="chartKresimentu" height="160"></canvas>
      </div>
    </div>

    <!-- ═══ KOLONA 3: DEMOGRAFIA ═══ -->
    <div class="col">
      <div class="panel">
        <span class="section-tag">Demografia</span>
        <div class="big-number">{{ $overview->avg_age ?? '—' }}</div>
        <div class="big-label">Média Idade Funsionáriu</div>

        <div class="chart-heading" style="margin-top:18px;">Idade (grupu)</div>
        <canvas id="chartIdade" height="150"></canvas>
      </div>

      <div class="panel white">
        <div class="chart-heading">Distribuisaun tuir Grau</div>
        <canvas id="chartGrau" height="180"></canvas>
      </div>

      <div class="panel white">
        <div class="chart-heading">Jéneru</div>
        <canvas id="chartJenero" height="150"></canvas>
      </div>

      <div class="panel white">
        <div class="chart-heading">Habilitasaun Akadémika</div>
        <canvas id="chartHabilitasaun" height="150"></canvas>
      </div>
    </div>

  </div>

  <div class="footer-note">
    Atualiza automátikamente kada 5 minutu· última atualizasaun dadus: {{ $geradaAs }}<br>
    Conselho de Imprensa de Timor-Leste © {{ date('Y') }} · <a href="{{ route('login') }}">Login Staff</a>
  </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const PALETTE = ['#0093DD','#F8C300','#1F1A17','#00B4D8','#FF8C42','#6A4C93','#2E8B57','#8D99AE'];
const BRAND_BLUE = '#0093DD';
const BRAND_BLUE_DEEP = '#005E91';
const BRAND_GOLD = '#F8C300';
const BRAND_DARK = '#1F1A17';

function gauge(id, value, color) {
  new Chart(document.getElementById(id), {
    type: 'doughnut',
    data: { datasets: [{ data: [value, 100-value], backgroundColor: [color, '#e6e6e6'], borderWidth:0 }] },
    options: {
      circumference: 180, rotation: 270, cutout: '75%',
      plugins: { legend:{display:false}, tooltip:{enabled:false} },
      responsive:true, maintainAspectRatio:true,
    },
    plugins: [{
      id: 'gaugeText',
      afterDraw(chart) {
        const {ctx, chartArea:{width,height}} = chart;
        ctx.save();
        ctx.font = 'bold 22px Segoe UI';
        ctx.fillStyle = '#1F1A17';
        ctx.textAlign = 'center';
        ctx.fillText(value + '%', width/2, height + 4);
        ctx.restore();
      }
    }]
  });
}

@if($attendanceRate !== null)
gauge('gaugePrezensa', {{ $attendanceRate }}, BRAND_BLUE);
@endif
gauge('gaugeAtividade', {{ $activityRate }}, BRAND_GOLD);

new Chart(document.getElementById('chartTipoEmprego'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porTipuEmprego->map(fn($t)=>['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.'][$t->employment_type] ?? $t->employment_type)) !!},
    datasets: [{ data: {!! json_encode($porTipuEmprego->pluck('total')) !!}, backgroundColor:BRAND_GOLD, borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartDiresaun'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porDiresaun->pluck('name')) !!},
    datasets: [{ data: {!! json_encode($porDiresaun->pluck('total')) !!}, backgroundColor:BRAND_GOLD, borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartTempuServisu'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porTempuServisu->pluck('bucket')) !!},
    datasets: [{ data: {!! json_encode($porTempuServisu->pluck('total')) !!}, backgroundColor:BRAND_BLUE_DEEP, borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartKresimentu'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porKresimentu->pluck('year')) !!},
    datasets: [{ data: {!! json_encode($porKresimentu->pluck('hired_that_year')) !!}, backgroundColor:BRAND_BLUE, borderRadius:5 }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartIdade'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porIdade->pluck('age_range')) !!},
    datasets: [{ data: {!! json_encode($porIdade->pluck('total')) !!}, backgroundColor:BRAND_BLUE, borderRadius:5 }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartGrau'), {
  type: 'pie',
  data: {
    labels: {!! json_encode($porGrau->map(fn($g)=>'Grau '.$g->grade_code)) !!},
    datasets: [{ data: {!! json_encode($porGrau->pluck('total')) !!}, backgroundColor: PALETTE }]
  },
  options: { plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:10}}}} }
});

new Chart(document.getElementById('chartJenero'), {
  type: 'doughnut',
  data: {
    labels: {!! json_encode($porJenero->map(fn($g)=>$g->gender==='M'?'Mane':'Feto')) !!},
    datasets: [{ data: {!! json_encode($porJenero->pluck('total')) !!}, backgroundColor:[BRAND_BLUE, BRAND_GOLD] }]
  },
  options: { plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:10}}}} }
});

new Chart(document.getElementById('chartHabilitasaun'), {
  type: 'pie',
  data: {
    labels: {!! json_encode($porHabilitasaun->pluck('level')) !!},
    datasets: [{ data: {!! json_encode($porHabilitasaun->pluck('total')) !!}, backgroundColor: PALETTE }]
  },
  options: { plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:9}}}} }
});
</script>

</body>
</html>
