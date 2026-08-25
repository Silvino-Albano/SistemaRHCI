@php
  $routesReady = \Illuminate\Support\Facades\Route::has('employees.avaliasaun.store');
@endphp

<div class="p-1">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h5 class="mb-0"><i class="bi bi-star-fill"></i> Avaliasaun Dezempeñu</h5>
      <p class="text-muted small mb-0">{{ $employee->full_name }} — istória Avaliasaun Dezempeñu (AD) + progresaun escalão.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('reports.avaliasaun-dezempenho') }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-bar-chart-line"></i> Relatóriu & Gráfiku
      </a>
      @if($canEvaluate && $routesReady)
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNovaAvaliasaun">
          <i class="bi bi-plus-circle"></i> Aumenta Avaliasaun Foun
        </button>
      @endif
    </div>
  </div>

  @unless($routesReady)
    <div class="alert alert-warning">
      <i class="bi bi-exclamation-triangle-fill"></i>
      <strong>Módulu Avaliasaun Dezempeñu seidauk kompletu instala.</strong>
      Favor kola konteúdu husi <code>routes/performance-evaluation-snippet.php</code>, depois <code>php artisan optimize:clear</code>.
    </div>
  @endunless

  <div class="alert alert-light border small mb-3">
    <strong>Eskala atuál:</strong> {{ $config->muito_bom_min }}-36 = <span class="badge text-bg-success">Muito Bom</span>
    · {{ $config->bom_min }}-{{ $config->muito_bom_min - 1 }} = <span class="badge text-bg-primary">Bom</span>
    · {{ $config->suficiente_min }}-{{ $config->bom_min - 1 }} = <span class="badge text-bg-warning">Suficiente</span>
    · 0-{{ $config->suficiente_min - 1 }} = <span class="badge text-bg-danger">Insuficiente</span>
    &nbsp;|&nbsp; Progresaun: Muito Bom {{ $config->muito_bom_streak_years }}× ka Bom {{ $config->bom_streak_years }}× tuir-malu
  </div>

  @if($history->isEmpty())
    <div class="text-center text-muted py-5">
      <i class="bi bi-inbox" style="font-size:2rem;"></i>
      <p class="mt-2 mb-0">Seidauk iha avaliasaun rejistadu ba funsionáriu ida-ne'e.</p>
    </div>
  @else
    <div class="table-responsive">
      <table class="table table-sm align-middle mb-0">
        <thead>
          <tr>
            <th>Tinan</th><th>Tipu</th><th>Total</th><th>Klasifikasaun</th><th>Avaliador</th><th>Escalão</th><th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @foreach($history as $ev)
            <tr>
              <td class="fw-semibold">{{ $ev->year }}</td>
              <td>{{ $ev->typeLabel() }}</td>
              <td>{{ $ev->total_score }}/36</td>
              <td><span class="badge text-bg-{{ $ev->classificationColor() }}">{{ $ev->classificationLabel() }}</span></td>
              <td>{{ $ev->evaluator->full_name ?? '—' }}</td>
              <td>
                @if($ev->triggered_progression)
                  <span class="badge" style="background:#7E57C2;color:#fff;">{{ $ev->escalao_before }} → {{ $ev->escalao_after }} 🎉</span>
                @else
                  <span class="text-muted small">—</span>
                @endif
              </td>
              <td class="text-end">
                <button type="button" class="btn btn-light btn-sm" data-bs-toggle="collapse" data-bs-target="#evDetail{{ $ev->id }}" title="Detallu">
                  <i class="bi bi-chevron-down"></i>
                </button>
                <a href="{{ route('employees.avaliasaun.pdf', [$employee, $ev]) }}" target="_blank" class="btn btn-outline-danger btn-sm" title="Export PDF">
                  <i class="bi bi-file-earmark-pdf"></i>
                </a>
                @if($canEvaluate && $routesReady)
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $ev->id }}" title="Edita">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <form method="POST" action="{{ route('employees.avaliasaun.destroy', [$employee, $ev]) }}" class="d-inline js-confirm-delete"
                        data-confirm-title="Hasai Avaliasaun?"
                        data-confirm-message="{{ $ev->triggered_progression ? 'ATENSAUN: avaliasaun ida-ne\'e ona gatilhu progresaun escalão ('.$ev->escalao_before.'→'.$ev->escalao_after.') — se hasai, escalão sei REVERTE fila-fali ba '.$ev->escalao_before.'.' : 'Avaliasaun ida-ne\'e sei hasai permanente.' }}"
                        data-confirm-button="Sin, hasai">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hasai"><i class="bi bi-trash"></i></button>
                  </form>
                @endif
              </td>
            </tr>
            <tr class="collapse" id="evDetail{{ $ev->id }}">
              <td colspan="7" class="bg-light">
                <div class="p-2">
                  @if($ev->type === 'extraordinaria' && $ev->extraordinaria_reason)
                    <div class="mb-2"><strong>Motivu:</strong> {{ $ev->extraordinaria_reason }}</div>
                  @endif
                  <table class="table table-sm mb-2">
                    <tbody>
                      @foreach($ev->scores as $s)
                        <tr><td style="width:70%;">{{ $s->factor_name }}</td><td class="text-center">{{ $s->score }}/4</td></tr>
                      @endforeach
                    </tbody>
                  </table>
                  @if($ev->appreciation)<div class="mb-1"><strong>Apreciação:</strong> {{ $ev->appreciation }}</div>@endif
                  @if($ev->recommendations)<div><strong>Recomendações:</strong> {{ $ev->recommendations }}</div>@endif
                </div>
              </td>
            </tr>

            @if($canEvaluate && $routesReady)
            <!-- MODAL EDITA -->
            <div class="modal fade" id="modalEdit{{ $ev->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('employees.avaliasaun.update', [$employee, $ev]) }}" class="modal-content">
                  @csrf @method('PUT')
                  <div class="modal-header">
                    <h5 class="modal-title">Edita Avaliasaun {{ $ev->year }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    @if($ev->triggered_progression)
                      <div class="alert alert-warning small">
                        <i class="bi bi-exclamation-triangle"></i> Avaliasaun ida-ne'e ona gatilhu progresaun escalão
                        ({{ $ev->escalao_before }}→{{ $ev->escalao_after }}). Se ita troka pontuasaun ho numeru ne'ebé
                        LA sufisiente ona, progresaun sei REVERTE automátiku.
                      </div>
                    @endif
                    <div class="row g-2 mb-3">
                      <div class="col-md-4">
                        <label class="form-label small">Tipu</label>
                        <select name="type" class="form-select form-select-sm">
                          <option value="ordinaria" @selected($ev->type == 'ordinaria')>Ordinária</option>
                          <option value="extraordinaria" @selected($ev->type == 'extraordinaria')>Extraordinária</option>
                        </select>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label small">Tinan</label>
                        <input type="number" name="year" class="form-control form-control-sm" value="{{ $ev->year }}" required>
                      </div>
                      <div class="col-md-4">
                        <label class="form-label small">Data Avaliasaun</label>
                        <input type="date" name="evaluated_at" class="form-control form-control-sm" value="{{ optional($ev->evaluated_at)->toDateString() }}">
                      </div>
                    </div>

                    <table class="table table-sm">
                      <tbody>
                        @foreach($ev->scores as $s)
                          <tr>
                            <td style="width:70%;">{{ $s->factor_name }}</td>
                            <td>
                              <select name="scores[{{ $s->factor_code }}]" class="form-select form-select-sm">
                                <option value="1" @selected($s->score == 1)>1 — Insuficiente</option>
                                <option value="2" @selected($s->score == 2)>2 — Suficiente</option>
                                <option value="3" @selected($s->score == 3)>3 — Bom</option>
                                <option value="4" @selected($s->score == 4)>4 — Muito Bom</option>
                              </select>
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>

                    <div class="mb-2">
                      <label class="form-label small">Apreciação Jerál</label>
                      <textarea name="appreciation" class="form-control form-control-sm" rows="3">{{ $ev->appreciation }}</textarea>
                    </div>
                    <div class="mb-2">
                      <label class="form-label small">Recomendações</label>
                      <textarea name="recommendations" class="form-control form-control-sm" rows="2">{{ $ev->recommendations }}</textarea>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
                    <button type="submit" class="btn btn-primary">Rai Mudansa</button>
                  </div>
                </form>
              </div>
            </div>
            @endif
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

@if($canEvaluate && $routesReady)
<!-- MODAL: AUMENTA AVALIASAUN FOUN -->
<div class="modal fade" id="modalNovaAvaliasaun" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="{{ route('employees.avaliasaun.store', $employee) }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Avaliasaun Dezempeñu Foun — {{ $employee->full_name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-2 mb-3">
          <div class="col-md-4">
            <label class="form-label small">Tipu</label>
            <select name="type" id="aeType" class="form-select form-select-sm" required>
              <option value="ordinaria">Ordinária (anual)</option>
              <option value="extraordinaria">Extraordinária</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small">Tinan</label>
            <input type="number" name="year" class="form-control form-control-sm" value="{{ now()->year }}" required>
          </div>
          <div class="col-md-4">
            <label class="form-label small">Data Avaliasaun</label>
            <input type="date" name="evaluated_at" class="form-control form-control-sm" value="{{ now()->toDateString() }}">
          </div>
        </div>

        <div class="row g-2 mb-3" id="aeExtraFields" style="display:none;">
          <div class="col-md-4">
            <label class="form-label small">Períodu Husi</label>
            <input type="date" name="period_start" class="form-control form-control-sm">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Períodu To'o</label>
            <input type="date" name="period_end" class="form-control form-control-sm">
          </div>
          <div class="col-md-4">
            <label class="form-label small">Motivu Extraordinária</label>
            <input type="text" name="extraordinaria_reason" class="form-control form-control-sm">
          </div>
        </div>

        <p class="small text-muted mb-2">Fator avaliadu tuir kargu atuál (<strong>{{ $factorSet === 'direcao_chefia' ? 'Direcção/Chefia' : 'Sem Cargo' }}</strong>).</p>

        <table class="table table-sm">
          <tbody>
            @foreach($factors as $factor)
              <tr>
                <td style="width:60%;">
                  <strong>{{ $factor->name }}</strong>
                  <div class="text-muted small">{{ $factor->description }}</div>
                </td>
                <td>
                  <select name="scores[{{ $factor->code }}]" class="form-select form-select-sm ae-score" required>
                    <option value="1">1 — Insuficiente</option>
                    <option value="2">2 — Suficiente</option>
                    <option value="3" selected>3 — Bom</option>
                    <option value="4">4 — Muito Bom</option>
                  </select>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="alert alert-primary d-flex justify-content-between align-items-center">
          <span>Total Pontuasaun:</span>
          <strong id="aeTotalScore">{{ 3 * $factors->count() }}</strong>/{{ 4 * $factors->count() }}
        </div>

        <div class="mb-2">
          <label class="form-label small">Apreciação Jerál</label>
          <textarea name="appreciation" class="form-control form-control-sm" rows="3"></textarea>
        </div>
        <div class="mb-2">
          <label class="form-label small">Recomendações</label>
          <textarea name="recommendations" class="form-control form-control-sm" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Kansela</button>
        <button type="submit" class="btn btn-primary">Rejista Avaliasaun</button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  const typeSelect = document.getElementById('aeType');
  const extraFields = document.getElementById('aeExtraFields');
  if (typeSelect) {
    typeSelect.addEventListener('change', function () {
      extraFields.style.display = this.value === 'extraordinaria' ? 'flex' : 'none';
    });
  }
  function recalcTotal() {
    const scores = document.querySelectorAll('.ae-score');
    let total = 0;
    scores.forEach(s => total += parseInt(s.value || 0));
    const el = document.getElementById('aeTotalScore');
    if (el) el.textContent = total;
  }
  document.querySelectorAll('.ae-score').forEach(s => s.addEventListener('change', recalcTotal));
})();
</script>
@endif
