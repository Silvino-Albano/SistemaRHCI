@extends('layouts.app')
@section('title', 'IP Bloke Automátiku')
@section('page-title', 'IP Bloke Automátiku')
@section('page-subtitle', 'IP ne\'ebé sistema bloke automátiku tanba aktividade abuzivu (liu limite request)')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-shield-slash" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">IP Bloke Automátiku</h1>
        <p class="text-muted mb-0">Limite: {{ config('security.auto_block_threshold_per_minute') }} request/minutu → bloke {{ config('security.auto_block_duration_hours') }} oras</p>
      </div>
    </div>
  </div>

  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>IP</th><th>Bloke Iha</th><th>Request/Minutu</th><th>Fatin (path)</th><th>User Agent</th><th>Expira</th><th class="text-end">Aksaun</th>
          </tr>
        </thead>
        <tbody>
          @forelse($blocked as $b)
            <tr>
              <td class="fw-semibold">{{ $b['ip'] }}</td>
              <td>{{ $b['blocked_at'] }}</td>
              <td><span class="badge text-bg-danger">{{ $b['requests'] }}</span></td>
              <td class="small text-muted">{{ $b['path'] }}</td>
              <td class="small text-muted" style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $b['user_agent'] }}</td>
              <td class="small">{{ $b['expires_at'] }}</td>
              <td class="text-end">
                <form method="POST" action="{{ route('admin.blocked-ips.unblock', $b['ip']) }}" class="d-inline js-confirm-delete"
                      data-confirm-title="Hasai Bloke?" data-confirm-message="IP {{ $b['ip'] }} sei bele aksesu fila-fali imediatamente." data-confirm-button="Sin, hasai">
                  @csrf
                  <button type="submit" class="btn btn-outline-success btn-sm"><i class="bi bi-unlock"></i> Hasai Bloke</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Laiha IP bloke atuál — sistema seguru.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div class="alert alert-light border small mt-3">
    <i class="bi bi-info-circle"></i> Se IP loloos (funsionáriu) bloke sala (ez: hela rede públiku hamutuk ho ema seluk),
    favor click "Hasai Bloke". Ajusta limite iha <code>config/security.php</code> ka <code>.env</code>
    (<code>AUTO_BLOCK_THRESHOLD</code>, <code>AUTO_BLOCK_DURATION_HOURS</code>).
  </div>

</div>
@endsection
