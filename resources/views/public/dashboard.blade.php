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

<title>Dashboard Públiku — Conselho de Imprensa</title>
<style>
  * { box-sizing: border-box; }
  body { margin:0; font-family:'Segoe UI',Arial,sans-serif; background:#eef3f2; color:#122446; }

  .top-banner { background:#F5B942; padding:26px 36px; display:flex; align-items:center; justify-content:space-between; }
  .top-banner h1 { font-size:1.9rem; font-weight:800; margin:0; letter-spacing:.5px; }
  .top-banner .badge-logo { display:flex; flex-direction:column; align-items:center; }
  .top-banner .badge-logo img { width:56px; height:56px; border-radius:50%; background:#fff; padding:4px; }
  .top-banner .badge-logo span { font-size:.7rem; font-weight:700; margin-top:4px; }

  .grid { display:grid; grid-template-columns: 1fr 1.15fr 1.3fr; gap:16px; padding:18px; max-width:1300px; margin:0 auto; }
  @media (max-width:1000px){ .grid{ grid-template-columns:1fr; } }

  .col { display:flex; flex-direction:column; gap:16px; }

  .panel { background:#cdeee7; border-radius:10px; padding:18px; }
  .panel.alt { background:#fdf1de; }
  .panel.white { background:#fff; box-shadow:0 2px 10px rgba(0,0,0,.05); }

  .section-tag { display:inline-block; background:#F5B942; color:#122446; font-weight:800; font-size:.8rem; padding:5px 14px; border-radius:5px; margin-bottom:14px; text-transform:uppercase; letter-spacing:.5px; }

  .big-number { font-size:3.2rem; font-weight:800; color:#122446; line-height:1; }
  .big-label { font-size:.95rem; font-weight:700; margin-top:4px; color:#122446; }

  .gauge-wrap { text-align:center; margin-top:6px; }
  .gauge-wrap svg { width:170px; height:100px; }
  .gauge-value { font-size:1.8rem; font-weight:800; margin-top:-38px; }
  .gauge-label { font-size:.85rem; font-weight:700; color:#122446; margin-top:2px; }

  canvas { max-width:100%; }

  .stat-title { font-size:1.3rem; font-weight:800; color:#122446; margin-bottom:4px; }
  .stat-sub { font-size:.85rem; color:#5b6b74; }

  .footer-note { text-align:center; color:#8a97a0; font-size:.78rem; padding:24px; }
  .footer-note a { color:#1D5CA6; text-decoration:none; font-weight:600; }
</style>
</head>
<body>

  <div class="top-banner">
    <h1>DASHBOARD PÚBLIKU<br><span style="font-size:1rem;font-weight:600;">Conselho de Imprensa de Timor-Leste</span></h1>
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
          <div class="gauge-wrap">
            <canvas id="gaugePrezensa"></canvas>
            <div class="gauge-label">Taxa Prezensa Ohin</div>
          </div>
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
        <span class="section-tag" style="background:#e07a3f;color:#fff;">Tipu Emprégu</span>
        <canvas id="chartTipoEmprego" height="150"></canvas>
      </div>

      <div class="panel white">
        <div class="stat-title">{{ $overview->total_direcoes }} Diresaun</div>
        <div class="stat-sub">{{ $overview->total_departamentos }} departamentu iha total</div>
        <div style="text-align:center;font-size:3rem;margin:14px 0;">🏛️</div>
      </div>

      <div class="panel alt">
        <div style="font-weight:800;margin-bottom:10px;">Distribuisaun tuir Diresaun</div>
        <canvas id="chartDiresaun" height="180"></canvas>

        <div style="font-weight:800;margin:16px 0 8px;">Tempu Servisu (Anu)</div>
        <canvas id="chartTempuServisu" height="120"></canvas>
      </div>

      <div class="panel white">
        <div style="font-weight:800;margin-bottom:4px;">Kresimentu Funsionáriu</div>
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

        <div style="font-weight:800;margin:18px 0 6px;">Idade (grupu)</div>
        <canvas id="chartIdade" height="150"></canvas>
      </div>

      <div class="panel white">
        <div style="font-weight:800;margin-bottom:8px;">Distribuisaun tuir Grau</div>
        <canvas id="chartGrau" height="180"></canvas>
      </div>

      <div class="panel white">
        <div style="font-weight:800;margin-bottom:8px;">Jéneru</div>
        <canvas id="chartJenero" height="150"></canvas>
      </div>

      <div class="panel white">
        <div style="font-weight:800;margin-bottom:8px;">Habilitasaun Akadémika</div>
        <canvas id="chartHabilitasaun" height="150"></canvas>
      </div>
    </div>

  </div>

  <div class="footer-note">
    Atualiza automátikamente kada 5 minutu (husi PostgreSQL views) · última atualizasaun dadus: {{ $geradaAs }}<br>
    Conselho de Imprensa de Timor-Leste © {{ date('Y') }} · <a href="{{ route('login') }}">Login Staff</a>
  </div>
 <script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script> -->
<script>
const PALETTE = ['#1D5CA6','#D8A727','#2F6F5E','#C0392B','#7E57C2','#0E8388','#B8891E','#5B6B74'];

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
        ctx.fillStyle = '#122446';
        ctx.textAlign = 'center';
        ctx.fillText(value + '%', width/2, height + 4);
        ctx.restore();
      }
    }]
  });
}

gauge('gaugePrezensa', {{ $attendanceRate }}, '#1D5CA6');
gauge('gaugeAtividade', {{ $activityRate }}, '#2F6F5E');

new Chart(document.getElementById('chartTipoEmprego'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porTipuEmprego->map(fn($t)=>['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.'][$t->employment_type] ?? $t->employment_type)) !!},
    datasets: [{ data: {!! json_encode($porTipuEmprego->pluck('total')) !!}, backgroundColor:'#e07a3f', borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartDiresaun'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porDiresaun->pluck('name')) !!},
    datasets: [{ data: {!! json_encode($porDiresaun->pluck('total')) !!}, backgroundColor:'#1D5CA6', borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartTempuServisu'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porTempuServisu->pluck('bucket')) !!},
    datasets: [{ data: {!! json_encode($porTempuServisu->pluck('total')) !!}, backgroundColor:'#2F6F5E', borderRadius:5 }]
  },
  options: { indexAxis:'y', plugins:{legend:{display:false}}, scales:{x:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartKresimentu'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porKresimentu->pluck('year')) !!},
    datasets: [{ data: {!! json_encode($porKresimentu->pluck('hired_that_year')) !!}, backgroundColor:'#1D5CA6', borderRadius:5 }]
  },
  options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{precision:0}}} }
});

new Chart(document.getElementById('chartIdade'), {
  type: 'bar',
  data: {
    labels: {!! json_encode($porIdade->pluck('age_range')) !!},
    datasets: [{ data: {!! json_encode($porIdade->pluck('total')) !!}, backgroundColor:'#2F6F5E', borderRadius:5 }]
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
    datasets: [{ data: {!! json_encode($porJenero->pluck('total')) !!}, backgroundColor:['#F5B942','#1D5CA6'] }]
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
