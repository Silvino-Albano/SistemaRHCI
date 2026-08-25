<div class="p-1">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
      <h5 class="mb-0"><i class="bi bi-fingerprint"></i> Prezensa — {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</h5>
      <p class="text-muted small mb-0">Kalendáriu prezensa {{ $employee->full_name }} (fingerprint/QR/manuál).</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
      <input type="month" id="prezensaTabMonth" value="{{ $month }}" class="form-control form-control-sm" style="width:150px;">
      <a href="{{ route('attendance.monthly', ['employee_id' => $employee->id, 'month' => $month]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> Relatóriu Kompletu
      </a>
    </div>
  </div>

  @php
    $totalDays = collect($calendar)->where('is_weekend', false)->where('is_holiday', false)->where('is_future', false)->count();
    $presentDays = collect($calendar)->where('has_entry', true)->count();
    $lateDays = collect($calendar)->where('is_late', true)->count();
    $earlyDays = collect($calendar)->where('is_early_leave', true)->count();
    $missingDays = collect($calendar)->filter(fn($d) => !$d['is_weekend'] && !$d['is_holiday'] && !$d['is_future'] && !$d['has_entry'])->count();
  @endphp

  <div class="row g-2 mb-3">
    <div class="col-4 col-lg-2">
      <div class="metric-card metric-primary py-2"><div class="metric-label small">Loron Servisu</div><div class="metric-value h5 mb-0">{{ $totalDays }}</div></div>
    </div>
    <div class="col-4 col-lg-2">
      <div class="metric-card metric-success py-2"><div class="metric-label small">Prezensa</div><div class="metric-value h5 mb-0">{{ $presentDays }}</div></div>
    </div>
    <div class="col-4 col-lg-2">
      <div class="metric-card metric-danger py-2"><div class="metric-label small">Falta</div><div class="metric-value h5 mb-0">{{ $missingDays }}</div></div>
    </div>
    <div class="col-4 col-lg-2">
      <div class="metric-card metric-warning py-2"><div class="metric-label small">Atrasadu</div><div class="metric-value h5 mb-0">{{ $lateDays }}</div></div>
    </div>
    <div class="col-4 col-lg-2">
      <div class="metric-card metric-warning py-2"><div class="metric-label small">Sai Sedu</div><div class="metric-value h5 mb-0">{{ $earlyDays }}</div></div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="table-responsive" style="max-height:380px;overflow-y:auto;">
        <table class="table table-sm align-middle mb-0">
          <thead><tr><th>Data</th><th>Loron</th><th>Sesaun</th><th>Oras Servisu</th><th>Nota</th></tr></thead>
          <tbody>
            @foreach($calendar as $day)
              @if($day['is_holiday'])
                <tr class="table-secondary">
                  <td>{{ $day['date']->format('d/m') }}</td>
                  <td>{{ $day['date']->translatedFormat('D') }}</td>
                  <td colspan="3"><i class="bi bi-flag-fill text-muted"></i> Feriadu — {{ $day['holiday_name'] }}</td>
                </tr>
              @elseif(! $day['has_entry'])
                <tr class="{{ $day['is_future'] ? '' : 'table-danger' }}">
                  <td>{{ $day['date']->format('d/m') }}</td>
                  <td>{{ $day['date']->translatedFormat('D') }}</td>
                  <td colspan="3">{{ $day['is_future'] ? '—' : (($day['is_weekend'] ?? false) ? 'Weekend' : 'Laiha rejistu (Falta)') }}</td>
                </tr>
              @else
                <tr class="{{ ($day['is_weekend'] ?? false) ? 'table-light' : '' }}">
                  <td>{{ $day['date']->format('d/m') }}</td>
                  <td>{{ $day['date']->translatedFormat('D') }}</td>
                  <td>
                    @foreach($day['logs'] as $log)
                      <span class="badge text-bg-{{ $log->scan_type === 'tama' ? 'success' : 'secondary' }}">{{ $log->sessionLabelText() }} {{ $log->scanned_at->format('H:i') }}</span>
                    @endforeach
                  </td>
                  <td>{{ $day['hours_worked'] }}h</td>
                  <td>
                    @if($day['is_weekend'] ?? false)<span class="badge" style="background:#7E57C2;color:#fff;">Extra</span>@endif
                    @if($day['is_late'])<span class="badge text-bg-warning">Atrasadu</span>@endif
                    @if($day['is_early_leave'])<span class="badge text-bg-warning">Sai Sedu</span>@endif
                  </td>
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="border rounded p-2">
        <div class="small text-muted mb-2">Tendénsia Taxa Prezensa (6 fulan ikus)</div>
        <canvas id="prezensaTrendChart" height="200"></canvas>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
  const ctx = document.getElementById('prezensaTrendChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode(collect($trend)->pluck('label')) !!},
        datasets: [{
          label: 'Taxa Prezensa (%)',
          data: {!! json_encode(collect($trend)->pluck('rate')) !!},
          borderColor: '#1D5CA6',
          backgroundColor: 'rgba(29,92,166,.1)',
          fill: true,
          tension: 0.3,
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } }
      }
    });
  }

  const monthInput = document.getElementById('prezensaTabMonth');
  if (! monthInput) return;

  monthInput.addEventListener('change', async function () {
    const container = document.getElementById('tabContentContainer');
    container.innerHTML = '<div class="text-center text-muted py-5"><i class="bi bi-hourglass-split"></i> A karega...</div>';

    try {
      const res = await fetch(`${TAB_BASE_URL}/tab/prezensa?month=${this.value}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if (! res.ok) throw new Error('HTTP ' + res.status);
      container.innerHTML = await res.text();
    } catch (err) {
      container.innerHTML = '<div class="alert alert-danger m-3">Erru karega: ' + err.message + '</div>';
    }
  });
})();
</script>
