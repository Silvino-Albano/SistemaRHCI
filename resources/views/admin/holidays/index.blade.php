@extends('layouts.app')
@section('title', 'Kalendáriu Feriadu')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Kalendáriu Feriadu Nasionál</h1>
      <p class="text-muted mb-0">Jere feriadu nasionál — apoia relatóriu atividade mensál.</p>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <section class="panel h-100">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle" aria-hidden="true"></i><span>Aumenta Feriadu</span></h2></div>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('admin.holidays.store') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">Data</label>
          <input type="date" name="holiday_date" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Naran Feriadu</label>
          <input name="name" class="form-control" placeholder="ex: Sesta-Feira Santa" required>
        </div>
        <div class="form-check mb-3">
          <input type="checkbox" name="is_recurring" value="1" class="form-check-input" id="is_recurring" checked>
          <label class="form-check-label" for="is_recurring">
            Repete kada tinan (data fixu — ex: 1 Janeiru)
          </label>
        </div>
        <p class="text-muted small">
          Se DESMARKA "repete kada tinan": uza ba feriadu ho data VARIÁVEL
          (ex: Sesta-Feira Santa, Korpu de Deus) ne'ebé muda kada tinan tuir
          kalendáriu Katólika — favor aumenta data exatu kada tinan.
        </p>
        <button class="btn btn-primary w-100">Aumenta</button>
      </form>
    </section>
  </div>

  <div class="col-lg-8">
    <section class="panel">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-list" aria-hidden="true"></i><span>Lista Feriadu</span></h2></div>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Data</th><th>Naran</th><th>Tipu</th><th class="text-end">Aksaun</th></tr></thead>
          <tbody>
            @forelse($holidays as $h)
              <tr>
                <td>{{ $h->holiday_date->format('d/m') }}{{ $h->is_recurring ? '' : '/' . $h->holiday_date->format('Y') }}</td>
                <td>{{ $h->name }}</td>
                <td>
                  @if($h->is_recurring)
                    <span class="badge text-bg-primary">Repete kada tinan</span>
                  @else
                    <span class="badge text-bg-secondary">Data fixu {{ $h->holiday_date->format('Y') }}</span>
                  @endif
                </td>
                <td class="text-end">
                  <form method="POST" action="{{ route('admin.holidays.destroy', $h) }}" class="js-confirm-delete" data-confirm-message="Hasai feriadu '{{ $h->name }}' husi kalendáriu?">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Seidauk iha feriadu rejistadu.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
@endsection
