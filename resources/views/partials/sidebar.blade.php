<aside class="sidebar" id="sidebar">
  <div class="brand">
    <img src="{{ asset('images/logo-conselho.png') }}" alt="Conselho de Imprensa" style="width:34px;height:34px;object-fit:contain;">
    Conselho de Imprensa
  </div>

  <div class="nav-section-label">Jerál</div>
  <a href="{{ route('dashboard') }}" class="nav-tab {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2-fill"></i> Dashboard
  </a>
  <a href="{{ route('employees.index') }}" class="nav-tab {{ request()->routeIs('employees.*') ? 'active' : '' }}">
    <i class="bi bi-people-fill"></i> Funsionáriu
  </a>
  <a href="{{ route('departments.index') }}" class="nav-tab {{ request()->routeIs('departments.*') ? 'active' : '' }}">
    <i class="bi bi-diagram-3-fill"></i> Departamentu
  </a>

  <div class="nav-section-label">Operasaun</div>
  <a href="{{ route('attendance.index') }}" class="nav-tab {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
    <i class="bi bi-calendar-check-fill"></i> Prezensa
  </a>
  <a href="{{ route('leaves.index') }}" class="nav-tab {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
    <i class="bi bi-envelope-open-fill"></i> Pedidu Lisensa
    @if(($pendingLeaveCount ?? 0) > 0)
      <span class="badge-count">{{ $pendingLeaveCount }}</span>
    @endif
  </a>
  <a href="{{ route('activities.index') }}" class="nav-tab {{ request()->routeIs('activities.*') ? 'active' : '' }}">
    <i class="bi bi-journal-check"></i> Atividade Diária
  </a>
  @if(auth()->user()->isManagement())
  <a href="{{ route('payroll.index') }}" class="nav-tab {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
    <i class="bi bi-cash-coin"></i> Saláriu
  </a>
  <a href="{{ route('recruitment.index') }}" class="nav-tab {{ request()->routeIs('recruitment.*') ? 'active' : '' }}">
    <i class="bi bi-person-plus-fill"></i> Rekrutamentu
  </a>
  @endif

  <div class="nav-section-label">Sistema</div>
  @if(auth()->user()->isTopLevel() || auth()->user()->isAdmin())
  <a href="{{ route('reports.index') }}" class="nav-tab {{ request()->routeIs('reports.*') ? 'active' : '' }}">
    <i class="bi bi-bar-chart-fill"></i> Relatóriu
  </a>
  @endif
  <a href="{{ route('security.two-factor') }}" class="nav-tab {{ request()->routeIs('security.*') ? 'active' : '' }}">
    <i class="bi bi-gear-fill"></i> Konfigurasaun
  </a>

  @if(auth()->user()->isAdmin())
  <div class="nav-section-label">Administrasaun</div>
  <a href="{{ route('admin.users.index') }}" class="nav-tab {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
    <i class="bi bi-person-badge-fill"></i> Registu Uzuáriu
  </a>
  <a href="{{ route('admin.roles.index') }}" class="nav-tab {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
    <i class="bi bi-shield-lock-fill"></i> Role & Permissaun
  </a>
  @endif
  @if(auth()->user()->isAdmin() || auth()->user()->isTopLevel())
  <a href="{{ route('admin.audit-log.index') }}" class="nav-tab {{ request()->routeIs('admin.audit-log.*') ? 'active' : '' }}">
    <i class="bi bi-clock-history"></i> Auditoria
  </a>
  @endif

  <div class="sidebar-footer">
    <div class="avatar-sm">{{ Illuminate\Support\Str::of(auth()->user()->name ?? 'US')->explode(' ')->map(fn($p) => mb_substr($p,0,1))->take(2)->join('') }}</div>
    <div>
      <div style="color:#fff;font-weight:600;font-size:.82rem;">{{ auth()->user()->name ?? 'Convidadu' }}</div>
      <div style="font-size:.72rem;">{{ auth()->user()->roleLabel() }}</div>
    </div>
  </div>
</aside>
