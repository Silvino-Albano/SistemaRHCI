@extends('layouts.app')
@section('title', 'Atividade Diária')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Atividade Servisu Diária</h1>
      <p class="text-muted mb-0">Rejista no monitora atividade servisu loron-loron.</p>
    </div>
  </div>
  <div class="heading-actions">
    <a href="{{ route('activities.monthly') }}" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-calendar-month" aria-hidden="true"></i> Relatóriu Mensál
    </a>
  </div>
</div>

@if($windowNotice)
  <div class="alert alert-warning d-flex align-items-center gap-2">
    <i class="bi bi-lock-fill"></i> {{ $windowNotice }}
  </div>
@endif

<div class="row g-3">
  <div class="col-lg-4">
    <section class="panel h-100">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle" aria-hidden="true"></i><span>Rejista Atividade</span></h2></div>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <fieldset {{ $canRegister ? '' : 'disabled' }}>
        <form method="POST" action="{{ route('activities.store') }}">
          @csrf
          <div class="mb-3"><label class="form-label">Títulu</label><input name="title" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Deskrisaun</label><textarea name="description" class="form-control" rows="2"></textarea></div>
          <div class="row g-2">
            <div class="col-6 mb-3"><label class="form-label">Ora Hahú</label><input type="time" name="start_time" class="form-control"></div>
            <div class="col-6 mb-3"><label class="form-label">Ora Remata</label><input type="time" name="end_time" class="form-control"></div>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="planu">Planu</option>
              <option value="hala'o">Hala'o</option>
              <option value="remata">Remata</option>
              <option value="atrasadu">Atrasadu</option>
            </select>
          </div>
          <button class="btn btn-primary w-100" {{ $canRegister ? '' : 'disabled' }}>
            {{ $canRegister ? 'Rai' : 'Sistema Taka' }}
          </button>
        </form>
      </fieldset>
      <p class="text-muted small mt-2 mb-0">
        Rejistu deit loron servisu (segunda–sexta), oras {{ config('daily_activity.start_time') }}–{{ config('daily_activity.end_time') }}.
      </p>
    </section>
  </div>

  <div class="col-lg-8">
    <section class="panel">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-list-task" aria-hidden="true"></i><span>Lista Atividade</span></h2></div>
        <form method="GET">
          <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" onchange="this.form.submit()">
        </form>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Funsionáriu</th><th>Títulu</th><th>Ora</th><th>Status</th><th class="text-end">Aksaun</th></tr></thead>
          <tbody>
            @forelse($activities as $a)
              <tr>
                <td>
                  @if($a->employee)
                    <a href="{{ route('employees.show', $a->employee) }}?tab=atividade-diaria" class="fw-semibold text-decoration-none">
                      {{ $a->employee->full_name }}
                    </a>
                  @else
                    —
                  @endif
                </td>
                <td>{{ $a->title }}</td>
                <td>{{ $a->start_time }} - {{ $a->end_time }}</td>
                <td>
                  @php $cls = match($a->status){'remata'=>'success','atrasadu'=>'danger',default=>'warning'}; @endphp
                  <span class="badge text-bg-{{ $cls }}">{{ ucfirst($a->status) }}</span>
                </td>
                <td class="text-end">
                  @if($a->employee_id === auth()->user()->employee_id && $a->activity_date->isToday())
                    <form method="POST" action="{{ route('activities.destroy', $a) }}" class="d-inline js-confirm-delete" data-confirm-message="Hasai atividade '{{ $a->title }}'?">
                      @csrf @method('DELETE')
                      <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha atividade ba data ne'e.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="p-3">{{ $activities->links() }}</div>
    </section>
  </div>
</div>
@endsection
