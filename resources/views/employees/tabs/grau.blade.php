<div class="row g-3">
  <div class="col-lg-5">
    <section class="panel h-100">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-award" aria-hidden="true"></i><span>Grau/Escalão Atuál</span></h2>
          <p class="text-muted mb-0">Tipu emprégu: <strong>{{ $employee->employmentTypeLabel() }}</strong></p>
        </div>
      </div>

      @if(!$employee->canProgressEscalao())
        <div class="alert alert-warning small mb-3">
          <i class="bi bi-info-circle"></i> Funsionáriu tipu "{{ $employee->employmentTypeLabel() }}" mesak bele iha <strong>Escalão 1</strong> — só funsionáriu <strong>Permanente</strong> bele muda escalão.
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger small">
          <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
      @endif

      <form method="POST" action="{{ route('employees.grade.update', $employee) }}" class="row g-3" data-ajax-tab-form>
        @csrf @method('PUT')
        <div class="col-6">
          <label class="form-label">Grau</label>
          <select name="grade_code" class="form-select" required>
            <option value="">-- Hili --</option>
            @foreach($grades as $g)
              <option value="{{ $g->code }}" @selected($employee->grade_code === $g->code)>
                {{ $g->code }} — {{ $g->category }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <label class="form-label">Escalão</label>
          <select name="escalao" class="form-select" required {{ $employee->canProgressEscalao() ? '' : 'disabled' }}>
            @for($i = 1; $i <= 7; $i++)
              <option value="{{ $i }}" @selected($employee->escalao == $i)>{{ $i }}</option>
            @endfor
          </select>
          @if(!$employee->canProgressEscalao())
            <input type="hidden" name="escalao" value="1">
          @endif
        </div>
        <div class="col-12">
          <label class="form-label">Razaun Mudansa</label>
          <input name="reason" class="form-control" placeholder="ex: Promosaun, avaliasaun anuál">
        </div>
        <div class="col-12">
          <button class="btn btn-primary"><i class="bi bi-check-circle"></i> Rai Mudansa Grau/Escalão</button>
        </div>
      </form>
    </section>
  </div>

  <div class="col-lg-7">
    <section class="panel h-100">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-clock-history" aria-hidden="true"></i><span>Istória Grau/Escalão</span></h2></div>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Grau</th><th>Escalão</th><th>Data Hahú</th><th>Data Fim</th><th>Razaun</th></tr></thead>
          <tbody>
            @forelse($employee->gradeHistory as $h)
              <tr class="{{ is_null($h->end_date) ? 'table-success' : '' }}">
                <td>{{ $h->grade_code }}</td>
                <td>{{ $h->escalao }}</td>
                <td>{{ $h->start_date->format('d/m/Y') }}</td>
                <td>{{ $h->end_date?->format('d/m/Y') ?? 'Atuál' }}</td>
                <td>{{ $h->reason ?? '—' }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha istória.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
