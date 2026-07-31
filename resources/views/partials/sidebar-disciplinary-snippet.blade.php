{{--
  KONA-BA FATIN: Kola bloku ida-ne'e iha resources/views/partials/sidebar.blade.php,
  DIRETAMENTE ANTES husi bloku "GRUPU: ADMINISTRASAUN" (favor haree file orijinál).

  Menu ida-ne'e visível ba HOTU-HOTU user login (hanesan "Pedidu Lisensa"):
  funcionário komún haree deit kazu an-nia rasik (read-only, la bele loke
  kazu foun — Controller no view kondisiona botaun "Loke Kazu" ba
  @unless(auth()->user()->isFuncionario())); xefia/DRH/topo/admin haree
  no jere tuir eskopu sira-nian (kontrola kompletu iha Controller).
--}}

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
