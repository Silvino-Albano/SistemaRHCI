<div class="row g-3">
  <div class="col-lg-5">
    <section class="panel h-100">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-diagram-3" aria-hidden="true"></i><span>Pozisaun Atuál</span></h2></div>
      </div>
      <form method="POST" action="{{ route('employees.position.update', $employee) }}" class="row g-3" data-ajax-tab-form>
        @csrf @method('PUT')
        <div class="col-12">
          <label class="form-label">Kargu/Títulu</label>
          <input name="position" class="form-control" value="{{ $employee->position }}" required>
        </div>
        <div class="col-12">
          <label class="form-label">Role</label>
          <select name="role_id" class="form-select">
            <option value="">-- La muda --</option>
            @foreach($roles as $r)
              <option value="{{ $r->id }}" @selected($employee->role_id === $r->id)>{{ $r->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <label class="form-label">Diresaun</label>
          <select name="direcao_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($direcoes as $d)
              <option value="{{ $d->id }}" @selected($employee->direcao_id === $d->id)>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <label class="form-label">Departamentu</label>
          <select name="department_id" class="form-select">
            <option value="">-- Laiha --</option>
            @foreach($departamentos as $d)
              <option value="{{ $d->id }}" @selected($employee->department_id === $d->id)>{{ $d->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Razaun Mudansa</label>
          <input name="reason" class="form-control" placeholder="ex: Promosaun ba Diretor, transferénsia">
        </div>
        <div class="col-12">
          <button class="btn btn-primary"><i class="bi bi-check-circle"></i> Rai Mudansa Pozisaun</button>
        </div>
      </form>
      <p class="text-muted small mt-3 mb-0">
        <i class="bi bi-info-circle"></i> Bainhira ita "Rai", pozisaun atuál automátikamente "taka" (data fim = ohin) no pozisaun foun hahú husi ohin — istória mantein kompletu.
      </p>
    </section>
  </div>

  <div class="col-lg-7">
    <section class="panel h-100">
      <div class="panel-header">
        <div><h2 class="h5 mb-1 section-title"><i class="bi bi-clock-history" aria-hidden="true"></i><span>Istória Pozisaun</span></h2></div>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Kargu</th><th>Diresaun/Dept.</th><th>Data Hahú</th><th>Data Fim</th></tr></thead>
          <tbody>
            @forelse($employee->positionHistory as $h)
              <tr class="{{ is_null($h->end_date) ? 'table-success' : '' }}">
                <td>{{ $h->position_title }}</td>
                <td>{{ $h->department->name ?? $h->direcao->name ?? '—' }}</td>
                <td>{{ $h->start_date->format('d/m/Y') }}</td>
                <td>{{ $h->end_date?->format('d/m/Y') ?? 'Atuál' }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Seidauk iha istória.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
