@extends('layouts.app')
@section('title', 'Kazu ' . $case->case_number)
@section('page-title', 'Kazu ' . $case->case_number)
@section('page-subtitle', 'Detallu prosesu disiplinár')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">{{ $case->case_number }}</h1>
        <p class="text-muted mb-0">{{ $case->employee->full_name }} — {{ $case->employee->position }}</p>
      </div>
    </div>
    <a href="{{ route('disciplinary.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Fila</a>
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="row g-3">
    <!-- INFORMASAUN KAZU -->
    <div class="col-lg-5">
      <section class="panel h-100">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-info-circle"></i><span>Informasaun Kazu</span></h2>
        </div>
        <div class="p-3">
          <dl class="row mb-0">
            <dt class="col-5">Status</dt>
            <dd class="col-7"><span class="badge text-bg-primary">{{ $case->statusLabel() }}</span></dd>

            <dt class="col-5">Tipu Infrasaun</dt>
            <dd class="col-7">{{ $case->infractionType->name ?? '—' }} <span class="text-muted">({{ $case->infractionType?->severityLabel() }})</span></dd>

            <dt class="col-5">Data Loke</dt>
            <dd class="col-7">{{ optional($case->opened_date)->format('d/m/Y') }}</dd>

            <dt class="col-5">Rejistadu husi</dt>
            <dd class="col-7">{{ $case->reportedBy->full_name ?? '—' }}</dd>

            <dt class="col-5">Instrutor</dt>
            <dd class="col-7">{{ $case->instructor->full_name ?? 'Seidauk atribui' }}</dd>

            <dt class="col-12 mt-2 border-top pt-2">Deskrisaun Fatu</dt>
            <dd class="col-12">{{ $case->description }}</dd>

            @if($case->status === 'decidida' || $case->status === 'recurso')
              <dt class="col-5 border-top pt-2 mt-2">Sansaun Final</dt>
              <dd class="col-7 border-top pt-2 mt-2"><strong>{{ $case->sanctionLabel() }}</strong></dd>
              @if($case->sanction_detail)
                <dt class="col-5">Detallu</dt>
                <dd class="col-7">{{ $case->sanction_detail }}</dd>
              @endif
              <dt class="col-5">Decidida husi</dt>
              <dd class="col-7">{{ $case->decidedBy->full_name ?? '—' }} ({{ optional($case->decided_at)->format('d/m/Y') }})</dd>
            @endif
          </dl>
        </div>
      </section>
    </div>

    <!-- ISTÓRIA/TIMELINE -->
    <div class="col-lg-7">
      <section class="panel h-100">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-clock-history"></i><span>Istória / Timeline</span></h2>
        </div>
        <div class="p-3">
          <ul class="list-unstyled mb-0">
            @forelse($case->actions as $action)
              <li class="d-flex gap-3 mb-3">
                <div><span class="badge text-bg-light border">{{ $action->actionLabel() }}</span></div>
                <div class="flex-grow-1">
                  <div class="small text-muted">{{ $action->actor?->full_name ?? 'Sistema' }} — {{ $action->action_date->format('d/m/Y H:i') }}</div>
                  <div>{{ $action->comment }}</div>
                </div>
              </li>
            @empty
              <li class="text-muted">Seidauk iha aksaun rejistadu.</li>
            @endforelse
          </ul>
        </div>
      </section>
    </div>
  </div>

  <div class="row g-3 mt-1">
    <!-- FORMA AUMENTA AKSAUN -->
    @if($case->isOpen())
    <div class="col-lg-6">
      <section class="panel h-100">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-plus-circle"></i><span>Aumenta Aksaun</span></h2>
        </div>
        <form method="POST" action="{{ route('disciplinary.action.store', $case) }}" class="p-3">
          @csrf
          <div class="mb-3">
            <label class="form-label">Tipu Aksaun</label>
            <select name="action_type" class="form-select" required>
              <option value="investigacao">Investigasaun</option>
              <option value="defesa">Defeza (funsionáriu akuzadu)</option>
              <option value="parecer">Parecer DRH</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Komentáriu <span class="text-danger">*</span></label>
            <textarea name="comment" class="form-control" rows="3" required></textarea>
          </div>
          <button type="submit" class="btn btn-outline-primary"><i class="bi bi-send"></i> Rejista Aksaun</button>
        </form>
      </section>
    </div>
    @endif

    <!-- FORMA DESIZAUN FINAL -->
    @if($case->isOpen() && (auth()->user()->isDiretorRH() || auth()->user()->isDiretorExecutivo() || auth()->user()->isPresidente() || auth()->user()->isAdmin()))
    <div class="col-lg-6">
      <section class="panel h-100 border-danger-subtle">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-gavel"></i><span>Desizaun Final</span></h2>
        </div>
        <form method="POST" action="{{ route('disciplinary.decide', $case) }}" class="p-3"
              data-confirm-title="Konfirma Desizaun Final?"
              data-confirm-message="Desizaun ida-ne'e sei taka kazu no notifika funsionáriu. Ida-ne'e la bele fila fali."
              data-confirm-button="Sin, konfirma">
          @csrf
          <div class="mb-3">
            <label class="form-label">Sansaun Final <span class="text-danger">*</span></label>
            <select name="final_sanction" class="form-select" required>
              <option value="sem_sancao">Sein Sansaun</option>
              <option value="advertencia_verbal">Advertênsia Verbál</option>
              <option value="advertencia_escrita">Advertênsia Eskrita</option>
              <option value="multa">Multa</option>
              <option value="suspensao">Suspensaun</option>
              @if(auth()->user()->isDiretorExecutivo() || auth()->user()->isPresidente() || auth()->user()->isAdmin())
                <option value="demissao">Demissaun</option>
              @endif
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Detallu Sansaun</label>
            <textarea name="sanction_detail" class="form-control" rows="2" placeholder="ez: suspensaun 5 loron sein vensimentu"></textarea>
          </div>
          <button type="submit" class="btn btn-danger"><i class="bi bi-check-circle"></i> Konfirma Desizaun</button>
        </form>
      </section>
    </div>
    @endif

    <!-- REKURSU (funsionáriu akuzadu, kazu ona decidida) -->
    @if($case->status === 'decidida' && auth()->user()->employee?->id === $case->employee_id)
    <div class="col-lg-6">
      <section class="panel h-100">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-arrow-counterclockwise"></i><span>Submete Rekursu</span></h2>
        </div>
        <form method="POST" action="{{ route('disciplinary.appeal', $case) }}" class="p-3">
          @csrf
          <div class="mb-3">
            <label class="form-label">Razaun Rekursu <span class="text-danger">*</span></label>
            <textarea name="comment" class="form-control" rows="3" required></textarea>
          </div>
          <button type="submit" class="btn btn-outline-warning">Submete Rekursu</button>
        </form>
      </section>
    </div>
    @endif

    <!-- ARQUIVA (DRH/topo) -->
    @if($case->isOpen() && (auth()->user()->isDiretorRH() || auth()->user()->isAdmin()))
    <div class="col-lg-6">
      <section class="panel h-100">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-archive"></i><span>Arquiva Kazu</span></h2>
        </div>
        <div class="p-3">
          <p class="text-muted">Se investigasaun konfirma laiha falta, kazu bele taka sein sansaun.</p>
          <form method="POST" action="{{ route('disciplinary.archive', $case) }}"
                data-confirm-title="Arquiva Kazu?"
                data-confirm-message="Kazu sei taka sein sansaun. Konfirma?"
                data-confirm-button="Sin, arquiva">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">Arquiva Sein Sansaun</button>
          </form>
        </div>
      </section>
    </div>
    @endif
  </div>

  <!-- DOKUMENTU -->
  <div class="row g-3 mt-1">
    <div class="col-12">
      <section class="panel">
        <div class="panel-header">
          <h2 class="h5 mb-0 section-title"><i class="bi bi-paperclip"></i><span>Dokumentu</span></h2>
        </div>
        <div class="p-3">
          <ul class="list-group mb-3">
            @forelse($case->documents as $doc)
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-text"></i> {{ $doc->file_name }} <span class="text-muted small">({{ $doc->document_type }})</span></span>
                <a href="{{ route('disciplinary.documents.view', $doc) }}" target="_blank" class="btn btn-light btn-sm"><i class="bi bi-eye"></i></a>
              </li>
            @empty
              <li class="list-group-item text-muted">Seidauk iha dokumentu upload.</li>
            @endforelse
          </ul>

          <form method="POST" action="{{ route('disciplinary.documents.upload', $case) }}" enctype="multipart/form-data" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-4">
              <label class="form-label">Tipu Dokumentu</label>
              <select name="document_type" class="form-select" required>
                <option value="notificacao">Notifikasaun</option>
                <option value="defesa">Defeza</option>
                <option value="relatorio">Relatóriu Investigasaun</option>
                <option value="decisao">Desizaun</option>
                <option value="outro">Seluk</option>
              </select>
            </div>
            <div class="col-md-5">
              <label class="form-label">Fitu (PDF/Imajen, max 10MB)</label>
              <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload"></i> Upload</button>
            </div>
          </form>
        </div>
      </section>
    </div>
  </div>

</div>
@endsection
