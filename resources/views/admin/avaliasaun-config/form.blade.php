@extends('layouts.app')
@section('title', $config ? 'Edita Konfigurasaun' : 'Kria Konfigurasaun')
@section('page-title', $config ? 'Edita Konfigurasaun' : 'Kria Konfigurasaun Foun')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-sliders" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">{{ $config ? 'Edita' : 'Kria' }} Konfigurasaun Avaliasaun</h1></div>
    </div>
    <a href="{{ route('admin.avaliasaun-config.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Fila</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <section class="panel">
    <form method="POST" action="{{ $config ? route('admin.avaliasaun-config.update', $config->id) : route('admin.avaliasaun-config.store') }}" class="p-4">
      @csrf
      @if($config) @method('PUT') @endif

      <div class="mb-3">
        <label class="form-label">Naran Versaun</label>
        <input type="text" name="label" class="form-control" value="{{ old('label', $config->label ?? '') }}" placeholder="ez: Konfigurasaun 2027" required>
      </div>

      <h2 class="h6 mb-3 mt-4">Balotu Klasifikasaun (total pontuasaun 9-36)</h2>
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <label class="form-label">Muito Bom (mínimu)</label>
          <input type="number" name="muito_bom_min" class="form-control" value="{{ old('muito_bom_min', $config->muito_bom_min ?? 33) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Bom (mínimu)</label>
          <input type="number" name="bom_min" class="form-control" value="{{ old('bom_min', $config->bom_min ?? 24) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Suficiente (mínimu)</label>
          <input type="number" name="suficiente_min" class="form-control" value="{{ old('suficiente_min', $config->suficiente_min ?? 15) }}" required>
        </div>
      </div>

      <h2 class="h6 mb-3">Regra Progresaun Escalão Automátiku</h2>
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <label class="form-label">Muito Bom × tinan tuir-malu</label>
          <input type="number" name="muito_bom_streak_years" class="form-control" value="{{ old('muito_bom_streak_years', $config->muito_bom_streak_years ?? 2) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Bom × tinan tuir-malu</label>
          <input type="number" name="bom_streak_years" class="form-control" value="{{ old('bom_streak_years', $config->bom_streak_years ?? 3) }}" required>
        </div>
      </div>

      <div class="form-check mb-4">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" {{ old('is_active', $config->is_active ?? false) ? 'checked' : '' }}>
        <label class="form-check-label" for="isActive">Sai konfigurasaun <strong>ATIVU</strong> (uza kada avaliasaun foun)</label>
      </div>

      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Rai</button>
    </form>
  </section>

</div>
@endsection
