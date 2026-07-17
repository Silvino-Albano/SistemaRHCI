<div class="topbar">
  <button class="icon-btn d-lg-none" id="sidebarToggle">
    <i class="bi bi-list"></i>
  </button>
  <div>
    <div class="page-title">@yield('page-title', 'Dashboard')</div>
    <div class="page-sub">
      {{ \Carbon\Carbon::now()->locale('pt')->translatedFormat('l, d \d\e F Y') }}
      — @yield('page-subtitle', 'Bem-vindu fila, ' . (auth()->user()->name ?? ''))
    </div>
  </div>
  <div class="search-box d-none d-md-flex">
    <i class="bi bi-search"></i>
    <input type="text" placeholder="Buka funsionáriu, departamentu...">
  </div>
  <div class="topbar-actions">
    <button class="icon-btn"><i class="bi bi-bell-fill"></i><span class="dot"></span></button>
    @yield('topbar-actions')

    <div class="dropdown">
      <button class="icon-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius:10px;">
        <i class="bi bi-person-circle"></i>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:10px;border-color:var(--card-line);">
        <li><span class="dropdown-item-text" style="font-size:.8rem;color:var(--text-muted);">{{ auth()->user()->name }} — {{ auth()->user()->roleLabel() }}</span></li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item" href="{{ route('security.two-factor') }}">
            <i class="bi bi-shield-lock me-2"></i>Konfigurasaun 2FA
          </a>
        </li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
              <i class="bi bi-box-arrow-right me-2"></i>Sai (Logout)
            </button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</div>
