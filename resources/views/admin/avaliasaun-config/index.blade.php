@extends('layouts.app')
@section('title', 'Konfigurasaun Avaliasaun Dezempeñu')
@section('page-title', 'Konfigurasaun Avaliasaun Dezempeñu')
@section('page-subtitle', 'CRUD versaun eskala pontuasaun — mesak 1 ativu iha tempu ida-ne\'e')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-sliders" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Konfigurasaun Avaliasaun Dezempeñu</h1>
        <p class="text-muted mb-0">Kada versaun rai istória — kria versaun foun sein hasai antigu.</p>
      </div>
    </div>
    <a href="{{ route('admin.avaliasaun-config.create') }}" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-circle"></i> Kria Versaun Foun
    </a>
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Naran</th><th class="text-center">Muito Bom</th><th class="text-center">Bom</th><th class="text-center">Suficiente</th>
            <th class="text-center">Streak MB</th><th class="text-center">Streak Bom</th><th class="text-center">Status</th><th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @forelse($configs as $c)
            <tr class="{{ $c->is_active ? 'table-success' : '' }}">
              <td class="fw-semibold">{{ $c->label }}</td>
              <td class="text-center">≥{{ $c->muito_bom_min }}</td>
              <td class="text-center">≥{{ $c->bom_min }}</td>
              <td class="text-center">≥{{ $c->suficiente_min }}</td>
              <td class="text-center">{{ $c->muito_bom_streak_years }}×</td>
              <td class="text-center">{{ $c->bom_streak_years }}×</td>
              <td class="text-center">
                @if($c->is_active)
                  <span class="badge text-bg-success">ATIVU</span>
                @else
                  <form method="POST" action="{{ route('admin.avaliasaun-config.set-active', $c->id) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Ativa</button>
                  </form>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('admin.avaliasaun-config.edit', $c->id) }}" class="btn btn-light btn-sm"><i class="bi bi-pencil"></i></a>
                @unless($c->is_active)
                  <form method="POST" action="{{ route('admin.avaliasaun-config.destroy', $c->id) }}" class="d-inline js-confirm-delete"
                        data-confirm-title="Hasai Konfigurasaun?" data-confirm-message="Versaun '{{ $c->label }}' sei hasai permanente." data-confirm-button="Sin, hasai">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                @endunless
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Seidauk iha konfigurasaun.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

</div>
@endsection
