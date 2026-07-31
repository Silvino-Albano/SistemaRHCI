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

    {{-- ═══════════ GRUPU: FUNSIONÁRIU ═══════════ --}}
    @php
      $groupFuncionarioActive = request()->routeIs('employees.*','departments.*','id-cards.*','admin.grades.*');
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
          <a href="{{ route('direcoes.index') }}" class="nav-link nav-sublink {{ request()->routeIs('direcoes.*') ? 'active' : '' }}">Diresaun</a>
          <a href="{{ route('departments.index') }}" class="nav-link nav-sublink {{ request()->routeIs('departments.*') ? 'active' : '' }}">Departamentu</a>
          @if(auth()->user()->isXefeDepartamento() || auth()->user()->isDiretor() || auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('id-cards.index') }}" class="nav-link nav-sublink {{ request()->routeIs('id-cards.*') ? 'active' : '' }}">ID Card</a>
          @endif
          @if(auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('admin.grades.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}">Grau & Escalão</a>
          @endif
        </div>
      </div>
    </div>

    {{-- ═══════════ GRUPU: OPERASAUN ═══════════ --}}
    @php
      $groupOperasaunActive = request()->routeIs('attendance.*','leaves.*','activities.*','reports.presenca-lisensa*','reports.index');
    @endphp
    <div class="nav-group">
      <a href="#navGroupOperasaun" class="nav-link nav-group-toggle {{ $groupOperasaunActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupOperasaunActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-briefcase-fill"></i></span>
        <span class="nav-text">Operasaun</span>
        @if(($pendingLeaveCount ?? 0) > 0)
          <span class="badge text-bg-danger ms-auto">{{ $pendingLeaveCount }}</span>
        @else
          <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
        @endif
      </a>
      <div class="collapse {{ $groupOperasaunActive ? 'show' : '' }}" id="navGroupOperasaun">
        <div class="nav-submenu">
          <a href="{{ route('attendance.index') }}" class="nav-link nav-sublink {{ request()->routeIs('attendance.*') ? 'active' : '' }}">Prezensa</a>
          <a href="{{ route('leaves.index') }}" class="nav-link nav-sublink {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
            Pedidu Lisensa
            @if(($pendingLeaveCount ?? 0) > 0)<span class="badge text-bg-danger ms-auto">{{ $pendingLeaveCount }}</span>@endif
          </a>
          <a href="{{ route('activities.index') }}" class="nav-link nav-sublink {{ request()->routeIs('activities.*') ? 'active' : '' }}">Atividade Diária</a>
          @if(auth()->user()->isXefeDepartamento() || auth()->user()->isDiretor() || auth()->user()->isTopLevel() || auth()->user()->isAdmin() || auth()->user()->isFuncionarioExperiente())
            <a href="{{ route('reports.presenca-lisensa') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.presenca-lisensa*') ? 'active' : '' }}">Relatóriu Prezensa/Lisensa</a>
          @endif
          @if(auth()->user()->isTopLevel() || auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="nav-link nav-sublink {{ request()->routeIs('reports.index') ? 'active' : '' }}">Relatóriu Ezekutivu</a>
          @endif
        </div>
      </div>
    </div>

    {{-- ═══════════ GRUPU: JESTAUN (management deit) ═══════════ --}}
    @if(auth()->user()->isManagement())
      @php $groupJestaunActive = request()->routeIs('payroll.*','recruitment.*'); @endphp
      <div class="nav-group">
        <a href="#navGroupJestaun" class="nav-link nav-group-toggle {{ $groupJestaunActive ? 'active' : '' }}"
           data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupJestaunActive ? 'true' : 'false' }}">
          <span class="nav-icon"><i class="bi bi-cash-coin"></i></span>
          <span class="nav-text">Jestaun</span>
          <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
        </a>
        <div class="collapse {{ $groupJestaunActive ? 'show' : '' }}" id="navGroupJestaun">
          <div class="nav-submenu">
            <a href="{{ route('payroll.index') }}" class="nav-link nav-sublink {{ request()->routeIs('payroll.*') ? 'active' : '' }}">Saláriu</a>
            <a href="{{ route('recruitment.index') }}" class="nav-link nav-sublink {{ request()->routeIs('recruitment.*') ? 'active' : '' }}">Rekrutamentu</a>
          </div>
        </div>
      </div>
    @endif

    {{-- ═══════════ GRUPU: DISIPLINÁR ═══════════ --}}
    {{-- Visível ba hotu-hotu user login (hanesan "Pedidu Lisensa"): funcionário
         komún haree deit kazu an-nia rasik (read-only), xefia/DRH/topo/admin
         haree no jere tuir eskopu sira-nian — kontrola kompletu iha Controller. --}}
    @php
      $groupDisciplinarActive = request()->routeIs('disciplinary.*');
    @endphp
    <div class="nav-group">
      <a href="#navGroupDisciplinar" class="nav-link nav-group-toggle {{ $groupDisciplinarActive ? 'active' : '' }}"
         data-bs-toggle="collapse" role="button" aria-expanded="{{ $groupDisciplinarActive ? 'true' : 'false' }}">
        <span class="nav-icon"><i class="bi bi-exclamation-octagon-fill"></i></span>
        <span class="nav-text">Disiplinár</span>
        <span class="nav-caret ms-auto"><i class="bi bi-chevron-down"></i></span>
      </a>
      <div class="collapse {{ $groupDisciplinarActive ? 'show' : '' }}" id="navGroupDisciplinar">
        <div class="nav-submenu">
          <a href="{{ route('disciplinary.index') }}" class="nav-link nav-sublink {{ request()->routeIs('disciplinary.*') ? 'active' : '' }}">Prosesu Disiplinár</a>
        </div>
      </div>
    </div>

    {{-- ═══════════ GRUPU: ADMINISTRASAUN ═══════════ --}}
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
            @endif
            @if(auth()->user()->isAdmin() || auth()->user()->isTopLevel() || auth()->user()->isFuncionarioExperiente())
              <a href="{{ route('admin.audit-log.index') }}" class="nav-link nav-sublink {{ request()->routeIs('admin.audit-log.*') ? 'active' : '' }}">Auditoria</a>
            @endif
          </div>
        </div>
      </div>
    @endif

    {{-- ═══════════ GRUPU: KONTA ITA-NIAN ═══════════ --}}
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
