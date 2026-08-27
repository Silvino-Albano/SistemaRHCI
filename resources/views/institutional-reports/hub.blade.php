@extends('layouts.app')
@section('title', 'Relatóriu Diresaun')
@section('page-title', 'Relatóriu Diresaun')
@section('page-subtitle', 'Submisaun Relatóriu Mensál, Trimestral no Anuál — aprovasaun Diretor Ezekutivu')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Relatóriu Diresaun</h1>
        <p class="text-muted mb-0">Hili folder atu haree/submete relatóriu.</p>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">

    <div class="col-md-4">
      <a href="{{ route('institutional-reports.folder', 'mensal') }}" class="text-decoration-none">
        <div class="folder-card" style="--folder-accent:#1D5CA6;">
          <div class="folder-icon"><i class="bi bi-folder-fill"></i></div>
          <h3>Relatóriu Mensál</h3>
          <p>Relatóriu submete kada fulan husi Diresaun.</p>
          <div class="folder-stats">
            <span class="badge text-bg-light">{{ $counts['mensal']['total'] }} total</span>
            @if($counts['mensal']['pendente'] > 0)
              <span class="badge text-bg-warning">{{ $counts['mensal']['pendente'] }} hein aprovasaun</span>
            @endif
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('institutional-reports.folder', 'trimestral') }}" class="text-decoration-none">
        <div class="folder-card" style="--folder-accent:#D8A727;">
          <div class="folder-icon"><i class="bi bi-folder-fill"></i></div>
          <h3>Relatóriu Trimestral</h3>
          <p>Relatóriu submete kada trimestre (3 fulan) husi Diresaun.</p>
          <div class="folder-stats">
            <span class="badge text-bg-light">{{ $counts['trimestral']['total'] }} total</span>
            @if($counts['trimestral']['pendente'] > 0)
              <span class="badge text-bg-warning">{{ $counts['trimestral']['pendente'] }} hein aprovasaun</span>
            @endif
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('institutional-reports.folder', 'anual') }}" class="text-decoration-none">
        <div class="folder-card" style="--folder-accent:#2F6F5E;">
          <div class="folder-icon"><i class="bi bi-folder-fill"></i></div>
          <h3>Relatóriu Anuál</h3>
          <p>Relatóriu submete kada tinan husi Diresaun.</p>
          <div class="folder-stats">
            <span class="badge text-bg-light">{{ $counts['anual']['total'] }} total</span>
            @if($counts['anual']['pendente'] > 0)
              <span class="badge text-bg-warning">{{ $counts['anual']['pendente'] }} hein aprovasaun</span>
            @endif
          </div>
        </div>
      </a>
    </div>

  </div>
</div>

<style>
  .folder-card {
    background: #fff; border-radius: 16px; padding: 28px 24px;
    box-shadow: 0 6px 20px rgba(0,0,0,.08); border-top: 5px solid var(--folder-accent);
    transition: transform .15s ease, box-shadow .15s ease; height: 100%;
  }
  .folder-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,.14); }
  .folder-icon {
    width: 58px; height: 58px; border-radius: 14px; background: var(--folder-accent);
    color: #fff; display: flex; align-items: center; justify-content: center; font-size: 26px; margin-bottom: 16px;
  }
  .folder-card h3 { color: #122446; font-size: 1.15rem; font-weight: 700; margin-bottom: 6px; }
  .folder-card p { color: #5b6b74; font-size: .88rem; margin-bottom: 14px; }
  .folder-stats { display: flex; gap: 8px; flex-wrap: wrap; }
</style>
@endsection
