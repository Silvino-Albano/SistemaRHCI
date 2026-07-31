<header class="admin-navbar bg-white d-flex align-items-center gap-3 px-3 px-lg-4">
  <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Toggle sidebar" aria-expanded="true">
    <span></span><span></span><span></span>
  </button>

  <div class="flex-grow-1 d-none d-md-block">
    <input type="search" class="form-control search-input" placeholder="Buka funsionáriu, departamentu...">
  </div>

  <div class="navbar-actions ms-auto">
    <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
      <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
    </button>

    <div class="dropdown">
      <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notifBellBtn" data-recent-url="{{ route('notifications.recent') }}">
        <i class="bi bi-bell-fill"></i>
        <span class="notification-dot" id="notifDot" style="display:none"></span>
      </button>
      <div class="dropdown-menu dropdown-menu-end notification-menu p-0" id="notifDropdownMenu" style="width:340px;max-height:440px;overflow-y:auto;">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light sticky-top">
          <span class="fw-semibold small">Notifikasaun</span>
          <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="btnMarkAllRead" data-mark-all-url="{{ route('notifications.read-all') }}">Marka hotu lidu</button>
        </div>
        <div id="notifList" data-read-url-template="{{ route('notifications.read', ['notification' => '__ID__']) }}">
          <div class="text-center text-muted py-4 small"><i class="bi bi-hourglass-split"></i> A karrega...</div>
        </div>
        <div class="text-center border-top">
          <a href="{{ route('notifications.index') }}" class="d-block py-2 small fw-semibold text-decoration-none">Haree hotu-hotu notifikasaun</a>
        </div>
      </div>
    </div>

    <div class="dropdown">
      <button class="profile-button" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="avatar-img profile-avatar d-flex align-items-center justify-content-center fw-semibold">
          {{ Illuminate\Support\Str::of(auth()->user()->name ?? 'US')->explode(' ')->map(fn($p) => mb_substr($p,0,1))->take(2)->join('') }}
        </span>
        <span class="profile-name d-none d-lg-inline">{{ auth()->user()->name }}</span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm">
        <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->roleLabel() }}</span></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="{{ route('security.two-factor') }}"><i class="bi bi-shield-lock me-2"></i>Konfigurasaun 2FA</a></li>
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sai (Logout)</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</header>
