@extends('layouts.app')
@section('title', 'Asinatura Digital')
@section('page-title', 'Asinatura Digital')
@section('page-subtitle', 'Aparese automátiku iha PDF bainhira ita aprova pedidu lisensa')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <section class="panel" style="max-width:520px;">
    <div class="panel-header">
      <div>
        <h2 class="h5 mb-1 section-title"><i class="bi bi-vector-pen" aria-hidden="true"></i><span>Asinatura Digital</span></h2>
        <p class="text-muted mb-0">Upload imajen asinatura ita-nian (PNG fundu transparente rekomenda).</p>
      </div>
    </div>

    <div class="p-3">
      @if($employee->hasSignature())
        <div class="mb-3">
          <label class="form-label d-block">Asinatura Atuál</label>
          <img src="{{ $employee->signatureDataUri() }}" style="max-height:80px;border:1px solid #dee2e6;border-radius:8px;padding:8px;background:#fff;">
        </div>
        <form method="POST" action="{{ route('security.signature.destroy') }}" class="mb-4 js-confirm-delete" data-confirm-message="Hasai asinatura digital ita-nian? Ita presiza upload foun antes aprova lisensa/dokumentu tan.">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hasai Asinatura</button>
        </form>
        <hr>
      @endif

      <form method="POST" action="{{ route('security.signature.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
          <label class="form-label">{{ $employee->hasSignature() ? 'Troka Asinatura' : 'Upload Asinatura Foun' }}</label>
          <input type="file" name="signature" class="form-control" accept="image/png,image/jpeg" required>
          @error('signature') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-upload" aria-hidden="true"></i> Rai Asinatura
        </button>
      </form>
    </div>
  </section>
</div>
@endsection
