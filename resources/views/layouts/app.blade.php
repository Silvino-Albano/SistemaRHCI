<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'RH Painel') — Conselho de Imprensa</title>

<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <!-- <script src="{{ asset('assets/js/sweetalert2@11') }}"></script> -->


<style>
  /* ===== Override paleta ba identidade Conselho de Imprensa (navy/gold) ===== */
  :root {
    --admin-primary: #1D5CA6;
    --admin-primary-dark: #154480;
    --admin-sidebar: #122446;
    --admin-sidebar-soft: #1C3459;
    --admin-sidebar-border: #2E4A75;
    --admin-sidebar-text-strong: #ffffff;
    --admin-sidebar-muted: #9fb3d1;
  }
  .brand-icon { background: none !important; padding: 2px; }
  .brand-icon img { width: 100%; height: 100%; object-fit: contain; }
  @yield('extra-styles')
</style>
</head>
<body>

<div class="sidebar-backdrop" data-sidebar-close></div>

@include('partials.sidebar')

<div class="admin-main">
  @include('partials.topbar')

  <main class="dashboard-content">
    <div class="container-fluid">
      @yield('content')
    </div>
  </main>
    @include('partials.footer')
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script>
  // Naran/role user login nian REAL — atu main.js (initUserProfile) la
  // substitui ho dadus demo "Admin Hasan"
  window.adminHMDUser = {
    name: @json(auth()->user()->name ?? 'Uzuáriu'),
    workspace: @json(auth()->user()->roleLabel() ?? ''),
    avatar: null,
  };
</script>
<script src="{{ asset('assets/js/main.js') }}"></script>

<script>
  // ===== SweetAlert2 — mensajen susesu (toast) =====
  @if (session('status'))
    Swal.fire({
      icon: 'success',
      title: 'Susesu!',
      text: @json(session('status')),
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3800,
      timerProgressBar: true,
    });
  @endif

  // ===== SweetAlert2 — konfirmasaun delete/dizativa universál =====
  // Uza: <form class="js-confirm-delete" data-confirm-message="..." data-confirm-title="...">
  // NOTA: uza EVENT DELEGATION (listener iha "document", la'ós forma ida-ida)
  // atu mós funciona ba forma ne'ebé AJAX karega tuir mai (ezemplu tab
  // perfil funsionáriu) — la'ós mesak forma ne'ebé iha ona bainhira page load.
  document.addEventListener('submit', function (e) {
    const form = e.target.closest('.js-confirm-delete');
    if (!form) return;

    e.preventDefault();

    Swal.fire({
      title: form.dataset.confirmTitle || 'Ita loos katak hakarak halo ida-ne\'e?',
      text: form.dataset.confirmMessage || 'Aksaun ida-ne\'e labele fila fali.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#dc2626',
      cancelButtonColor: '#6b7280',
      confirmButtonText: form.dataset.confirmButton || 'Sin, konfirma',
      cancelButtonText: 'Kansela',
    }).then(function (result) {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>

@yield('scripts')
</body>
</html>
