<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'RH Painel') — Jestaun Rekursu Humanu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#122446;
    --ink-soft:#1C3459;
    --ink-line:#2E4A75;
    --canvas:#F4F6FA;
    --paper:#FFFFFF;
    --emerald:#1D5CA6;
    --emerald-dark:#154480;
    --gold:#D8A727;
    --coral:#C0392B;
    --text-main:#1A2333;
    --text-muted:#66707F;
    --card-line:#E1E5EE;
    --radius:14px;
  }
  *{box-sizing:border-box;}
  html,body{max-width:100%;overflow-x:hidden;}
  body{background:var(--canvas);color:var(--text-main);font-family:'Inter',sans-serif;font-size:14.5px;}
  h1,h2,h3,h4,.brand,.nav-section-label,.card-kpi .kpi-value{font-family:'Space Grotesk',sans-serif;}
  .mono{font-family:'IBM Plex Mono',monospace;}

  .sidebar{width:264px;min-height:100vh;background:var(--ink);position:fixed;top:0;left:0;bottom:0;display:flex;flex-direction:column;padding:22px 16px;z-index:1030;transition:transform .25s ease;}
  .brand{color:#fff;font-weight:700;font-size:1.25rem;display:flex;align-items:center;gap:10px;padding:0 8px 22px 8px;letter-spacing:.2px;}
  .brand .tab-mark{width:26px;height:26px;background:var(--gold);border-radius:6px 6px 6px 2px;display:flex;align-items:center;justify-content:center;color:var(--ink);font-size:13px;font-weight:700;}
  .nav-section-label{color:#7C8898;text-transform:uppercase;font-size:.68rem;letter-spacing:1.4px;font-weight:600;padding:16px 12px 8px;}
  .nav-tab{position:relative;display:flex;align-items:center;gap:12px;color:#B7C0CC;text-decoration:none;padding:10px 12px;border-radius:8px;font-size:.9rem;font-weight:500;margin-bottom:2px;}
  .nav-tab i{font-size:1.05rem;width:18px;text-align:center;}
  .nav-tab:hover{background:var(--ink-soft);color:#fff;}
  .nav-tab.active{background:var(--ink-soft);color:#fff;}
  .nav-tab.active::before{content:"";position:absolute;left:-16px;top:8px;bottom:8px;width:4px;background:var(--gold);border-radius:0 4px 4px 0;}
  .nav-tab .badge-count{margin-left:auto;background:var(--coral);color:#fff;font-size:.65rem;padding:2px 7px;border-radius:20px;font-weight:600;}
  .sidebar-footer{margin-top:auto;border-top:1px solid var(--ink-line);padding-top:14px;display:flex;align-items:center;gap:10px;color:#B7C0CC;font-size:.82rem;}
  .sidebar-footer .avatar-sm{width:34px;height:34px;border-radius:8px;background:var(--emerald);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:.8rem;}

  .main{margin-left:264px;padding:24px 30px 60px;}
  .topbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:26px;}
  .topbar-actions{display:flex;align-items:center;gap:10px;margin-left:auto;}
  .search-box{background:var(--paper);border:1px solid var(--card-line);border-radius:10px;padding:9px 14px;display:flex;align-items:center;gap:8px;color:var(--text-muted);max-width:340px;width:100%;}
  @media (max-width: 767px){
    .topbar-actions{margin-left:0;width:100%;justify-content:space-between;}
    .search-box{order:3;max-width:100%;margin-top:2px;}
    .btn-emerald span{display:none;}
    .btn-emerald{padding:9px 12px;}
  }
  .search-box input{border:none;outline:none;background:transparent;width:100%;font-size:.88rem;}
  .icon-btn{width:40px;height:40px;border-radius:10px;background:var(--paper);border:1px solid var(--card-line);display:flex;align-items:center;justify-content:center;color:var(--text-main);position:relative;}
  .icon-btn .dot{position:absolute;top:8px;right:9px;width:7px;height:7px;border-radius:50%;background:var(--coral);border:1.5px solid var(--paper);}
  .btn-emerald{background:var(--emerald);border:none;color:#fff;font-weight:600;font-size:.85rem;padding:9px 16px;border-radius:10px;}
  .btn-emerald:hover{background:var(--emerald-dark);color:#fff;}

  .page-title{font-weight:700;font-size:1.55rem;color:var(--ink);margin-bottom:2px;}
  .page-sub{color:var(--text-muted);font-size:.88rem;}

  .card-kpi{background:var(--paper);border:1px solid var(--card-line);border-radius:var(--radius);padding:18px 20px 16px;position:relative;overflow:visible;height:100%;}
  .card-kpi::before{content:"";position:absolute;top:-9px;left:18px;width:46px;height:9px;background:var(--tab-color, var(--emerald));border-radius:6px 6px 0 0;}
  .card-kpi .kpi-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;margin-bottom:12px;background:var(--tab-color, var(--emerald));}
  .card-kpi .kpi-label{color:var(--text-muted);font-size:.78rem;font-weight:500;text-transform:uppercase;letter-spacing:.5px;}
  .card-kpi .kpi-value{font-size:1.7rem;font-weight:700;color:var(--ink);margin:2px 0 6px;}
  .kpi-trend{font-size:.78rem;font-weight:600;}
  .kpi-trend.up{color:var(--emerald);}
  .kpi-trend.down{color:var(--coral);}

  .panel{background:var(--paper);border:1px solid var(--card-line);border-radius:var(--radius);padding:20px 22px;}
  .panel-title{font-weight:700;font-size:1.02rem;color:var(--ink);}
  .panel-sub{color:var(--text-muted);font-size:.8rem;}
  .legend-dot{width:9px;height:9px;border-radius:50%;display:inline-block;margin-right:6px;}

  .emp-card{background:var(--paper);border:1px solid var(--card-line);border-radius:12px;padding:14px 16px;position:relative;display:flex;align-items:center;gap:12px;}
  .emp-card::after{content:"";position:absolute;right:16px;top:0;width:26px;height:8px;background:var(--canvas);border:1px solid var(--card-line);border-top:none;border-radius:0 0 6px 6px;}
  .emp-avatar{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;}
  .emp-name{font-weight:600;font-size:.88rem;color:var(--ink);}
  .emp-role{font-size:.76rem;color:var(--text-muted);}
  .status-pill{font-size:.68rem;font-weight:600;padding:3px 10px;border-radius:20px;}
  .status-active{background:#E5F1EC;color:var(--emerald-dark);}
  .status-leave{background:#FBEFE0;color:#9A7415;}
  .status-off{background:#F3E7E5;color:var(--coral);}

  table.hr-table{font-size:.85rem;}
  table.hr-table th{color:var(--text-muted);font-weight:600;font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--card-line);padding-bottom:10px;}
  table.hr-table td{padding:12px 8px;border-bottom:1px solid var(--card-line);vertical-align:middle;}
  table.hr-table tr:last-child td{border-bottom:none;}

  .activity-item{display:flex;gap:12px;padding:11px 0;border-bottom:1px solid var(--card-line);}
  .activity-item:last-child{border-bottom:none;padding-bottom:0;}
  .activity-dot{width:8px;height:8px;border-radius:50%;margin-top:6px;flex-shrink:0;}
  .activity-text{font-size:.83rem;color:var(--text-main);}
  .activity-time{font-size:.72rem;color:var(--text-muted);}

  .sidebar-backdrop{display:none;position:fixed;inset:0;background:rgba(15,20,28,.45);z-index:1020;}
  .sidebar-backdrop.show{display:block;}

  @media (max-width: 991px){
    .sidebar{transform:translateX(-100%);}
    .sidebar.show{transform:translateX(0);}
    .main{margin-left:0;padding:18px 16px 40px;}
  }
  @media (max-width: 575px){
    .main{padding:14px 12px 32px;}
    .page-title{font-size:1.25rem;}
    .card-kpi .kpi-value{font-size:1.4rem;}
    table.hr-table{font-size:.78rem;}
  }

  @yield('extra-styles')
</style>
</head>
<body>

@include('partials.sidebar')

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<main class="main">
  @include('partials.topbar')

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const toggleBtn = document.getElementById('sidebarToggle');

  function openSidebar(){ sidebar.classList.add('show'); backdrop.classList.add('show'); document.body.style.overflow = 'hidden'; }
  function closeSidebar(){ sidebar.classList.remove('show'); backdrop.classList.remove('show'); document.body.style.overflow = ''; }
  toggleBtn.addEventListener('click', () => { sidebar.classList.contains('show') ? closeSidebar() : openSidebar(); });
  backdrop.addEventListener('click', closeSidebar);
  window.addEventListener('resize', () => { if (window.innerWidth > 991) closeSidebar(); });
</script>

@yield('scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
