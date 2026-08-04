<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  @page { margin: 18px 26px; }
  body { font-family: 'DejaVu Sans', sans-serif; font-size: 10.5px; color: #1a1a1a; }
  .header { text-align: center; margin-bottom: 8px; }
  .header-row { display: table; width: 100%; }
  .header-logo-cell { display: table-cell; width: 50px; vertical-align: middle; }
  .header-logo-cell img { width: 42px; height: 42px; }
  .header-title-cell { display: table-cell; vertical-align: middle; text-align: center; }
  .header h1 { font-size: 15px; margin: 0; color: #122446; }
  .header p { font-size: 9px; color: #555; margin: 2px 0 0; }
  .gold-rule { border: none; border-top: 2px solid #D8A727; margin: 8px 0 14px; }

  .doc-title { text-align: center; margin-bottom: 14px; }
  .doc-title h2 { font-size: 17px; color: #122446; margin: 0; }
  .doc-title p { color: #8a97a0; font-size: 10px; margin: 3px 0 0; text-transform: uppercase; letter-spacing: .5px; }

  h3.section-title { color: #fff; background: #122446; font-size: 11.5px; padding: 5px 10px; margin: 14px 0 8px; border-radius: 3px; }

  .kpi-row { display: table; width: 100%; margin-bottom: 6px; }
  .kpi { display: table-cell; text-align: center; border: 1px solid #dfe3ea; padding: 8px 4px; }
  .kpi strong { display: block; font-size: 16px; color: #1D5CA6; }
  .kpi span { font-size: 8.5px; color: #666; text-transform: uppercase; }

  table.data-table { width: 100%; border-collapse: collapse; margin: 4px 0 10px; font-size: 9.6px; }
  table.data-table th { background: #eef2ff; color: #122446; padding: 4px 7px; text-align: left; border: 1px solid #dfe3ea; }
  table.data-table td { border: 1px solid #dfe3ea; padding: 4px 7px; }
  table.data-table tr:nth-child(even) td { background: #f9fafc; }

  .two-col { display: table; width: 100%; }
  .col { display: table-cell; width: 50%; vertical-align: top; padding-right: 10px; }

  .footer-note { margin-top: 18px; padding-top: 6px; border-top: 1px solid #ccc; font-size: 8px; color: #8a97a0; text-align: center; }
</style>
</head>
<body>

  <div class="header">
    <div class="header-row">
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-rdtl.png') }}"></div>
      <div class="header-title-cell">
        <h1>Conselho de Imprensa de Timor-Leste</h1>
        <p>Sistema RH</p>
      </div>
      <div class="header-logo-cell"><img src="{{ public_path('images/logo-conselho.png') }}"></div>
    </div>
  </div>
  <hr class="gold-rule">

  <div class="doc-title">
    <h2>Relatóriu Ezekutivu</h2>
    <p>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</p>
  </div>

  <h3 class="section-title">1. Rezumu Funsionáriu</h3>
  <div class="kpi-row">
    <div class="kpi"><strong>{{ $overview['total_ativu'] }}</strong><span>Ativu</span></div>
    <div class="kpi"><strong>{{ $overview['total_lisensa'] }}</strong><span>Iha Lisensa</span></div>
    <div class="kpi"><strong>{{ $overview['total_folga'] }}</strong><span>Iha Folga</span></div>
    <div class="kpi"><strong>{{ $overview['total_inativu'] }}</strong><span>Inativu</span></div>
    <div class="kpi"><strong>{{ $overview['total_terminadu'] }}</strong><span>Terminadu</span></div>
  </div>

  <div class="two-col">
    <div class="col">
      <table class="data-table">
        <tr><th colspan="2">Tuir Diresaun</th></tr>
        @forelse($byDirecao as $row)
          <tr><td>{{ $row->direcao->name ?? '—' }}</td><td>{{ $row->total }}</td></tr>
        @empty
          <tr><td colspan="2">Seidauk iha dadus</td></tr>
        @endforelse
      </table>
    </div>
    <div class="col">
      <table class="data-table">
        <tr><th colspan="2">Tuir Grau</th></tr>
        @forelse($byGrade as $row)
          <tr><td>Grau {{ $row->grade_code }}</td><td>{{ $row->total }}</td></tr>
        @empty
          <tr><td colspan="2">Seidauk iha dadus</td></tr>
        @endforelse
      </table>
    </div>
  </div>

  <div class="two-col">
    <div class="col">
      <table class="data-table">
        <tr><th colspan="2">Tuir Tipu Kontratu</th></tr>
        @php $labels = ['permanente'=>'Permanente','contratado'=>'Kontratadu','casual'=>'Kazuál','agente_admin_publica'=>'Ajente Adm.']; @endphp
        @forelse($byEmploymentType as $type => $total)
          <tr><td>{{ $labels[$type] ?? $type }}</td><td>{{ $total }}</td></tr>
        @empty
          <tr><td colspan="2">Seidauk iha dadus</td></tr>
        @endforelse
      </table>
    </div>
    <div class="col">
      <table class="data-table">
        <tr><th colspan="2">Tuir Jéneru</th></tr>
        @forelse($byGender as $g => $total)
          <tr><td>{{ $g === 'M' ? 'Mane' : 'Feto' }}</td><td>{{ $total }}</td></tr>
        @empty
          <tr><td colspan="2">Seidauk iha dadus</td></tr>
        @endforelse
      </table>
    </div>
  </div>

  <h3 class="section-title">2. Lisensa (períodu selecionadu)</h3>
  <div class="kpi-row">
    <div class="kpi"><strong>{{ $leaveStats['total_submetidu'] }}</strong><span>Submetidu</span></div>
    <div class="kpi"><strong>{{ $leaveStats['total_aprovadu'] }}</strong><span>Aprovadu</span></div>
    <div class="kpi"><strong>{{ $leaveStats['total_rejeitadu'] }}</strong><span>Rejeitadu</span></div>
    <div class="kpi"><strong>{{ $leaveStats['total_pendente'] }}</strong><span>Hein Aprovasaun</span></div>
  </div>
  <table class="data-table">
    <tr><th>Tipu Lisensa</th><th>Total</th></tr>
    @forelse($byLeaveType as $row)
      <tr><td>{{ $row->name }}</td><td>{{ $row->total }}</td></tr>
    @empty
      <tr><td colspan="2">Seidauk iha pedidu iha períodu ida-ne'e</td></tr>
    @endforelse
  </table>

  <h3 class="section-title">3. Prezensa & Atividade Diária</h3>
  <div class="kpi-row">
    <div class="kpi"><strong>{{ $attendanceStats['total_scan'] }}</strong><span>Total Scan</span></div>
    <div class="kpi"><strong>{{ $attendanceStats['total_atrasadu'] }}</strong><span>Atrasadu</span></div>
    <div class="kpi"><strong>{{ $attendanceStats['total_sai_sedu'] }}</strong><span>Sai Sedu</span></div>
    <div class="kpi"><strong>{{ $attendanceStats['total_oras_extra'] }}</strong><span>Scan Oras Extra</span></div>
    <div class="kpi"><strong>{{ $activityRate['rate'] }}%</strong><span>Taxa Atividade</span></div>
  </div>

  <h3 class="section-title">4. Prosesu Disiplinár</h3>
  <div class="kpi-row">
    <div class="kpi"><strong>{{ $discStats['total_kazu'] }}</strong><span>Kazu Loke</span></div>
    <div class="kpi"><strong>{{ $discStats['total_decidida'] }}</strong><span>Decidida</span></div>
    <div class="kpi"><strong>{{ $discStats['total_arquivada'] }}</strong><span>Arquivada</span></div>
    <div class="kpi"><strong>{{ $discStats['total_aberta'] }}</strong><span>Hein Prosesu</span></div>
  </div>
  @if($bySanction->isNotEmpty())
    @php $sancLabels = ['sem_sancao'=>'Sein Sansaun','advertencia_verbal'=>'Advertênsia Verbál','advertencia_escrita'=>'Advertênsia Eskrita','multa'=>'Multa','suspensao'=>'Suspensaun','demissao'=>'Demissaun']; @endphp
    <table class="data-table">
      <tr><th>Sansaun</th><th>Total</th></tr>
      @foreach($bySanction as $row)
        <tr><td>{{ $sancLabels[$row->final_sanction] ?? $row->final_sanction }}</td><td>{{ $row->total }}</td></tr>
      @endforeach
    </table>
  @endif

  <h3 class="section-title">5. Kresimentu Organizasaun (Tinan {{ $year }})</h3>
  <div class="kpi-row">
    <div class="kpi"><strong>{{ $hiredThisYear }}</strong><span>Admissaun Foun</span></div>
    <div class="kpi"><strong>{{ $terminatedThisYear }}</strong><span>Terminadu</span></div>
  </div>

  <div class="footer-note">
    Relatóriu ida-ne'e la inklui informasaun saláriu/finanseiru. Jeradu automátikamente — {{ now()->format('d/m/Y H:i') }}<br>
    Conselho de Imprensa de Timor-Leste — Sistema RH
  </div>

</body>
</html>
