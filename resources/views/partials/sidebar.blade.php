<aside class="admin-sidebar">
  <div class="sidebar-header">
    <a href="{{ route('dashboard') }}" class="brand-mark">
      <span class="brand-icon"><img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa"></span>
      <span class="brand-copy">
        <span class="brand-title">Conselho de Imprensa</span>
        <span class="brand-subtitle">Sistema RH</span>
      </span>
    </a>
  </div>

  <nav class="sidebar-nav">

    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
      <span class="nav-text">Dashboard</span>
    </a>

    
    {{-- ═══════════ MÓDULU: FUNSIONÁRIU ═══════════ --}}
    {{-- Mesak dadus/rejistu funsionáriu rasik (naran, ID, kartaun) — la'ós
         estrutura organizasaun (haree módulu "Organizasaun" iha okos). --}}
    @php
      $groupFuncionarioActive = request()->routeIs('employees.*', 'id-cards.*');
    @endphp
    <div class="nav-group">
      <a href="#navGroupFuncionario" class="nav-link nav-group-toggle {{ $groupFuncionarioActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupFuncionarioActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
        <span class="nav-text">Funsionáriu</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupFuncionarioActive ? 'show' : '' }}" id="navGroupFuncionario">
        <div class="nav-submenu">
          <a href="{{ route('employees.index') }}" class="nav-link nav-sublink {{ request()->routeIs('employees.*') ? 'active' : '' }}">Lista Funsionáriu</a>
          @if(auth()->user()->isXefeDepartamento() || auth()->user()->isDiretor() || auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('id-cards.index') }}" class="nav-link nav-sublink {{ request()->routeIs('id-cards.*') ? 'active' : '' }}">ID Card</a>
          @endif
        </div>
      </div>
    </div>

       {{-- ═══════════ MÓDULU:  ATIVIDADE ═══════════ --}}
    {{-- Auto-servisu diáriu (rejistu atividade) — mesak
         aksaun loron-loron, separadu husi "Relatóriu" (análise/kompilasaun). --}}
    @php
      $groupPrezensaActive = request()->routeIs('attendance.*', 'activities.*');
    @endphp
    <div class="nav-group">
      <a href="#navGroupPrezensa" class="nav-link nav-group-toggle {{ $groupPrezensaActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupPrezensaActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-calendar-check-fill"></i></span>
        <span class="nav-text">Ficha Trabalho</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupPrezensaActive ? 'show' : '' }}" id="navGroupPrezensa">
        <div class="nav-submenu">
          <!-- <a href="{{ route('attendance.index') }}" class="nav-link nav-sublink {{ request()->routeIs('attendance.*') ? 'active' : '' }}">Prezensa</a> -->
          <a href="{{ route('activities.index') }}" class="nav-link nav-sublink {{ request()->routeIs('activities.*') ? 'active' : '' }}">Atividade Diária</a>
        </div>
      </div>
    </div>

    {{-- ═══════════ LINK DIRETU: PEDIDU LISENSA ═══════════ --}}
    {{-- Frequente uzadu husi hotu-hotu user (submete/aprova) — link diretu
         (la'ós grupu) atu evita click adisionál "expande". --}}
    <a href="{{ route('leaves.index') }}" class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
      <span class="nav-icon"><i class="bi bi-calendar2-check-fill"></i></span>
      <span class="nav-text">Pedidu Lisensa</span>
      @if(($pendingLeaveCount ?? 0) > 0)
        <span class="badge text-bg-danger ms-auto">{{ $pendingLeaveCount }}</span>
      @endif
    </a>

 {{-- ═══════════ Avaliasaun Desempenhu ═══════════ --}}
@if(auth()->user()->isXefeDepartamento() || auth()->user()->isDiretor() || auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
  @php
    $groupAvaliasaunActive = request()->routeIs('reports.avaliasaun-dezempenho*', 'admin.avaliasaun-config.*');
  @endphp
  <div class="nav-group">
    <a href="#navGroupAvaliasaun" class="nav-link nav-group-toggle {{ $groupAvaliasaunActive ? 'active' : '' }}"
       data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupAvaliasaunActive ? 'true' : 'false' }}">
      <span class="nav-icon"><i class="bi bi-star-fill"></i></span>
      <span class="nav-text">Avaliasaun Dezempeñu</span>
      <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
    </a>
    <div class="collapse {{ $groupAvaliasaunActive ? 'show' : '' }}" id="navGroupAvaliasaun">
      <div class="nav-submenu">
        <a href="{{ route('reports.avaliasaun-dezempenho') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.avaliasaun-dezempenho*') ? 'active' : '' }}">Relatóriu & Gráfiku</a>
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.avaliasaun-config.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.avaliasaun-config.*') ? 'active' : '' }}">Konfigurasaun Eskala</a>
        @endif
      </div>
    </div>
  </div>
@endif

    {{-- ═══════════ LINK DIRETU: PROSESU DISIPLINÁR ═══════════ --}}
    <a href="{{ route('disciplinary.index') }}" class="nav-link {{ request()->routeIs('disciplinary.*') ? 'active' : '' }}">
      <span class="nav-icon"><i class="bi bi-exclamation-octagon-fill"></i></span>
      <span class="nav-text">Prosesu Disiplinár</span>
    </a>


    {{-- ═══════════ MÓDULU: ORGANIZASAUN ═══════════ --}}
    {{-- Estrutura organizasaun no karreira funsionáriu públiku (referénsia/
         konfigurasaun), separadu husi dadus funsionáriu individuál. --}}
    @php
      $groupOrganizasaunActive = request()->routeIs('direcoes.*', 'departments.*', 'admin.grades.*');
    @endphp
    <div class="nav-group">
      <a href="#navGroupOrganizasaun" class="nav-link nav-group-toggle {{ $groupOrganizasaunActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupOrganizasaunActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-diagram-3-fill"></i></span>
        <span class="nav-text">Organizasaun</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupOrganizasaunActive ? 'show' : '' }}" id="navGroupOrganizasaun">
        <div class="nav-submenu">
          <a href="{{ route('direcoes.index') }}" class="nav-link nav-sublink {{ request()->routeIs('direcoes.*') ? 'active' : '' }}">Diresaun</a>
          <a href="{{ route('departments.index') }}" class="nav-link nav-sublink {{ request()->routeIs('departments.*') ? 'active' : '' }}">Departamentu</a>
          @if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('admin.grades.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}">Grau & Escalão</a>
          @endif
        </div>
      </div>
    </div>

 

    {{-- ═══════════ MÓDULU: RELATÓRIU (jestaun/topo deit) ═══════════ --}}
    {{-- Análise/kompilasaun (la'ós auto-servisu diáriu) — mesak visível ba
         nível ne'ebé loloos presiza monitora ekipa/instituisaun tomak. --}}
    @if(auth()->user()->isXefeDepartamento() || auth()->user()->isDiretor() || auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
      @php
        $groupRelatorioActive = request()->routeIs('reports.*');
      @endphp



@if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente() || auth()->user()->isTopLevel())
      @php
        $groupAdminActive = request()->routeIs('admin.users.*','admin.roles.*','admin.permissions.*','admin.holidays.*','admin.scan-devices.*','admin.audit-log.*');
      @endphp
    <div class="nav-group">
      <a href="#navGroupPrezensa" class="nav-link nav-group-toggle {{ $groupPrezensaActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupPrezensaActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-calendar-check-fill"></i></span>
        <span class="nav-text">Prezensa</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupPrezensaActive ? 'show' : '' }}" id="navGroupPrezensa">
        <div class="nav-submenu">
           @if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
              <a href="{{ route('admin.fingerprint-import.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.fingerprint-import.*') ? 'active' : '' }}">Import Prezensa Fingerprint</a>
            @endif
        </div>
      </div>
    </div>
    @endif

      <div class="nav-group">
        <a href="#navGroupRelatorio" class="nav-link nav-group-toggle {{ $groupRelatorioActive ? 'active' : '' }}"
           data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupRelatorioActive ? 'true' : 'false' }}">
          <span class="nav-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
          <span class="nav-text">Relatóriu</span>
          <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
        </a>
        <div class="collapse {{ $groupRelatorioActive ? 'show' : '' }}" id="navGroupRelatorio">
          <div class="nav-submenu">
            <a href="{{ route('reports.presenca-lisensa') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.presenca-lisensa*') ? 'active' : '' }}">Prezensa/Lisensa</a>
            <a href="{{ route('reports.prezensa-import') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.prezensa-import*') ? 'active' : '' }}">Prezensa (Import Fingerprint)</a>
            <a href="{{ route('reports.monthly-hours') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.monthly-hours*') ? 'active' : '' }}">Kalkulasaun Oras Servisu</a>
            
            @if(auth()->user()->isTopLevel() || auth()->user()->isAdmin())
              <a href="{{ route('reports.index') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.index') ? 'active' : '' }}">Relatóriu Ezekutivu</a>
              <a href="{{ route('institutional-reports.hub') }}" class="nav-link nav-sublink {{ request()->routeIs('institutional-reports.*') ? 'active' : '' }}">Relatóriu Diresaun</a>

              @endif
          </div>
        </div>
      </div>
    @endif

    {{-- ═══════════ MÓDULU: JESTAUN RH (management deit) ═══════════ --}}
    @if(auth()->user()->isManagement())
      @php $groupJestaunActive = request()->routeIs('payroll.*','recruitment.*'); @endphp
      <!-- <div class="nav-group">
        <a href="#navGroupJestaun" class="nav-link nav-group-toggle {{ $groupJestaunActive ? 'active' : '' }}"
           data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupJestaunActive ? 'true' : 'false' }}">
          <span class="nav-icon"><i class="bi bi-cash-coin"></i></span>
          <span class="nav-text">Jestaun RH</span>
          <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
        </a>
        <div class="collapse {{ $groupJestaunActive ? 'show' : '' }}" id="navGroupJestaun">
          <div class="nav-submenu">
            <a href="{{ route('payroll.index') }}" class="nav-link nav-sublink {{ request()->routeIs('payroll.*') ? 'active' : '' }}">Saláriu</a>
            <a href="{{ route('recruitment.index') }}" class="nav-link nav-sublink {{ request()->routeIs('recruitment.*') ? 'active' : '' }}">Rekrutamentu</a>
          </div>
        </div>
      </div> -->
    @endif



    {{-- ═══════════ MÓDULU: ADMINISTRASAUN ═══════════ --}}
    @if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente() || auth()->user()->isTopLevel())
      @php
        $groupAdminActive = request()->routeIs('admin.users.*','admin.roles.*','admin.permissions.*','admin.holidays.*','admin.scan-devices.*','admin.audit-log.*');
      @endphp
      <div class="nav-group">
        <a href="#navGroupAdmin" class="nav-link nav-group-toggle {{ $groupAdminActive ? 'active' : '' }}"
           data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupAdminActive ? 'true' : 'false' }}">
          <span class="nav-icon"><i class="bi bi-shield-lock-fill"></i></span>
          <span class="nav-text">Administrasaun</span>
          <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
        </a>

        
        <div class="collapse {{ $groupAdminActive ? 'show' : '' }}" id="navGroupAdmin">
          <div class="nav-submenu">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Registu Uzuáriu</a>
            <a href="{{ route('admin.roles.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? 'active' : '' }}">Role & Permissaun</a>
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('admin.holidays.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.holidays.*') ? 'active' : '' }}">Kalendáriu Feriadu</a>
            <a href="{{ route('admin.scan-devices.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.scan-devices.*') ? 'active' : '' }}">Estasaun Scan</a>
            <!-- <a href="{{ route('admin.fingerprint-import.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.fingerprint-import.*') ? 'active' : '' }}">Import Prezensa Fingerprint</a> -->
            <a href="{{ route('admin.avaliasaun-config.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.avaliasaun-config.*') ? 'active' : '' }}">Konfig. Avaliasaun Dezempeñu</a>
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->isTopLevel() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('admin.audit-log.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.audit-log.*') ? 'active' : '' }}">Auditoria</a>
            @endif
            <a href="{{ route('admin.blocked-ips.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.blocked-ips.*') ? 'active' : '' }}">IP Bloke Automátiku</a>
          </div>
        </div>
      </div>
    @endif

    {{-- ═══════════ KONTA ITA-NIAN ═══════════ --}}
    @php $groupContaActive = request()->routeIs('security.*'); @endphp
    <div class="nav-group">
      <a href="#navGroupConta" class="nav-link nav-group-toggle {{ $groupContaActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupContaActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-person-gear"></i></span>
        <span class="nav-text">Konta Ita-nian</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupContaActive ? 'show' : '' }}" id="navGroupConta">
        <div class="nav-submenu">
          <a href="{{ route('security.two-factor') }}" class="nav-link nav-sublink {{ request()->routeIs('security.two-factor') ? 'active' : '' }}">Konfigurasaun 2FA</a>
          @if(auth()->user()->isManagement())
            <a href="{{ route('security.signature.edit') }}" class="nav-link nav-sublink {{ request()->routeIs('security.signature.*') ? 'active' : '' }}">Asinatura Digital</a>
          @endif
        </div>
      </div>
    </div>

  </nav>

  <div class="sidebar-user">
    <span class="avatar-img avatar-sm d-flex align-items-center justify-content-center fw-semibold text-white" style="background:#1D5CA6;">
      {{ Illuminate\Support\Str::of(auth()->user()->name ?? 'US')->explode(' ')->map(fn($p) => mb_substr($p,0,1))->take(2)->join('') }}
    </span>
    <strong>{{ auth()->user()->name }}</strong>
    <small>{{ auth()->user()->roleLabel() }}</small>
  </div>
</aside>

<style>
  /* ===== Submenu — aumenta ba padrão admin-sidebar ona iha ===== */
  .nav-group-toggle .nav-caret { transition: transform .2s ease; font-size: .7rem; }
  .nav-group-toggle[aria-expanded="true"] .nav-caret { transform: rotate(180deg); }
  .nav-group-toggle::after { display: none !important; } /* hasai default Bootstrap caret ba [data-bs-toggle] */

  .nav-submenu { display: flex; flex-direction: column; padding: 2px 0 4px 0; }
  .nav-sublink {
    padding-left: 46px !important; /* indenta hanesan nav-icon width, la muda kór — herda husi .nav-link */
    font-size: .82rem !important;
    margin: 0 8px !important;
  }
  .nav-sublink.active {
    background: rgba(216,167,39,.15) !important;
    color: #D8A727 !important;
    font-weight: 600;
  }
</style>
