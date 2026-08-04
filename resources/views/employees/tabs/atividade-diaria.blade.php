<div class="p-1">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Atividade Diária — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</h5>
      <p class="text-muted small mb-0">Kalendáriu atividade servisu diária {{ $employee->full_name }}.</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
      <input type="month" id="activityTabMonth" value="{{ $month }}" class="form-control form-control-sm" style="width:150px;">
      <a href="{{ route('activities.monthly', ['employee_id' => $employee->id, 'month' => $month]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> Relatóriu Kompletu
      </a>
    </div>
  </div>

  @php
    $totalDays = count($calendar);
    $filledDays = collect($calendar)->filter(fn($d) => $d['has_entry'])->count();
    $missingDays = collect($calendar)->filter(fn($d) => ! $d['has_entry'] && ! $d['is_future'] && ! $d['is_holiday'])->count();
  @endphp

  <div class="row g-2 mb-3">
    <div class="col-4">
      <div class="metric-card metric-primary py-2">
        <div class="metric-label small">Loron Servisu</div>
        <div class="metric-value h5 mb-0">{{ $totalDays }}</div>
      </div>
    </div>
    <div class="col-4">
      <div class="metric-card metric-success py-2">
        <div class="metric-label small">Rejistadu</div>
        <div class="metric-value h5 mb-0">{{ $filledDays }}</div>
      </div>
    </div>
    <div class="col-4">
      <div class="metric-card metric-danger py-2">
        <div class="metric-label small">Falta</div>
        <div class="metric-value h5 mb-0">{{ $missingDays }}</div>
      </div>
    </div>
  </div>

  <div class="table-responsive" style="max-height:420px;overflow-y:auto;">
    <table class="table table-sm align-middle mb-0">
      <thead>
        <tr><th style="width:70px;">Data</th><th style="width:60px;">Loron</th><th>Atividade</th><th style="width:100px;">Ora</th><th style="width:90px;">Status</th></tr>
      </thead>
      <tbody id="activityTabBody">
        @foreach($calendar as $day)
          @if($day['is_holiday'])
            <tr class="table-secondary">
              <td>{{ $day['date']->format('d/m') }}</td>
              <td>{{ $day['date']->translatedFormat('D') }}</td>
              <td colspan="3"><i class="bi bi-flag-fill text-muted"></i> Feriadu — {{ $day['holiday_name'] }}</td>
            </tr>
          @elseif($day['activities']->isEmpty())
            <tr class="{{ $day['is_future'] ? '' : 'table-danger' }}">
              <td>{{ $day['date']->format('d/m') }}</td>
              <td>{{ $day['date']->translatedFormat('D') }}</td>
              <td colspan="3">
                @if($day['is_future'])
                  <span class="text-muted">—</span>
                @else
                  <i class="bi bi-exclamation-triangle-fill"></i> Laiha rejistu
                @endif
              </td>
            </tr>
          @else
            @foreach($day['activities'] as $act)
              <tr>
                <td>{{ $day['date']->format('d/m') }}</td>
                <td>{{ $day['date']->translatedFormat('D') }}</td>
                <td>{{ $act->title }}</td>
                <td>
                  @if($act->start_time)
                    {{ substr($act->start_time, 0, 5) }}{{ $act->end_time ? '–'.substr($act->end_time, 0, 5) : '' }}
                  @else
                    —
                  @endif
                </td>
                <td>
                  @php
                    $cls = match($act->status) { 'remata' => 'success', 'atrasadu' => 'danger', default => 'warning' };
                  @endphp
                  <span class="badge text-bg-{{ $cls }}">{{ ucfirst($act->status) }}</span>
                </td>
              </tr>
            @endforeach
          @endif
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  const monthInput = document.getElementById('activityTabMonth');
  if (! monthInput) return;

  monthInput.addEventListener('change', async function () {
    const container = document.getElementById('tabContentContainer');
    container.innerHTML = '<div class="text-center text-muted py-5"><i class="bi bi-hourglass-split"></i> A karega...</div>';

    try {
      const res = await fetch(`${TAB_BASE_URL}/tab/atividade-diaria?month=${this.value}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (! res.ok) throw new Error('HTTP ' + res.status);
      container.innerHTML = await res.text();
    } catch (err) {
      container.innerHTML = '<div class="alert alert-danger m-3">Erru karega: ' + err.message + '</div>';
    }
  });
})();
</script>
