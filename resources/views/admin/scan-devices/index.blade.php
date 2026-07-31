@extends('layouts.app')
@section('title', 'Estasaun Scan')

@section('content')
<div class="page-heading">
  <div class="page-heading-copy">
    <span class="page-icon"><i class="bi bi-qr-code-scan" aria-hidden="true"></i></span>
    <div>
      <h1 class="h3 mb-1">Estasaun Scan Prezensa</h1>
      <p class="text-muted mb-0">Jere kiosk QR no dispositivu fingerprint ba prezensa loro-loron.</p>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <section class="panel h-100">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle"></i><span>Aumenta Estasaun</span></h2></div></div>
      <form method="POST" action="{{ route('admin.scan-devices.store') }}" class="p-3">
        @csrf
        <div class="mb-3">
          <label class="form-label">Tipu Estasaun</label>
          <select name="device_type" class="form-select" id="deviceTypeSelect" required>
            <option value="qr_kiosk">Kiosk QR Code</option>
            <option value="fingerprint">Fingerprint (Rede/LAN)</option>
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Kódigu Estasaun</label><input name="device_code" class="form-control" placeholder="ex: FINGERPRINT-01" required></div>
        <div class="mb-3"><label class="form-label">Fatin</label><input name="location" class="form-control" placeholder="ex: Odamatan Prinsipál" required></div>
        <div class="mb-3" id="ipField" style="display:none;">
          <label class="form-label">IP Address Dispositivu</label>
          <input name="ip_address" class="form-control" placeholder="ex: 192.168.1.201">
        </div>
        <button class="btn btn-primary w-100">Kria Estasaun</button>
      </form>
    </section>
  </div>
  <div class="col-lg-8">
    <section class="panel">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-list"></i><span>Lista Estasaun</span></h2></div></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Kódigu</th><th>Tipu</th><th>Fatin</th><th>Konfigurasaun</th><th>Status</th><th>Total Scan</th><th class="text-end">Aksaun</th></tr></thead>
          <tbody>
            @forelse($devices as $d)
              <tr>
                <td>{{ $d->device_code }}</td>
                <td>
                  @if($d->device_type === 'fingerprint')
                    <span class="badge text-bg-primary"><i class="bi bi-fingerprint"></i> Fingerprint</span>
                  @else
                    <span class="badge text-bg-secondary"><i class="bi bi-qr-code-scan"></i> QR Kiosk</span>
                  @endif
                </td>
                <td>{{ $d->location }}</td>
                <td>
                  @if($d->device_type === 'fingerprint')
                    <div class="small text-muted">IP: {{ $d->ip_address ?? '—' }}</div>
                    <div class="input-group input-group-sm" style="max-width:220px;">
                      <input type="text" class="form-control form-control-sm" readonly value="{{ $d->api_key }}" id="key-{{ $d->id }}">
                      <button class="btn btn-outline-secondary btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('key-{{ $d->id }}').value); Swal.fire({icon:'success',title:'Kopiadu!',toast:true,position:'top-end',showConfirmButton:false,timer:1500})">
                        <i class="bi bi-clipboard"></i>
                      </button>
                    </div>
                  @else
                    <div class="input-group input-group-sm" style="max-width:280px;">
                      <input type="text" class="form-control form-control-sm" readonly value="{{ url('/attendance/scan-station?device_key=' . $d->api_key) }}" id="url-{{ $d->id }}">
                      <button class="btn btn-outline-secondary btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('url-{{ $d->id }}').value); Swal.fire({icon:'success',title:'Kopiadu!',toast:true,position:'top-end',showConfirmButton:false,timer:1500})">
                        <i class="bi bi-clipboard"></i>
                      </button>
                    </div>
                  @endif
                </td>
                <td>
                  <span class="badge text-bg-{{ $d->is_active ? 'success' : 'secondary' }}">{{ $d->is_active ? 'Ativu' : 'Dizativu' }}</span>
                </td>
                <td>{{ $d->attendance_logs_count }}</td>
                <td class="text-end">
                  <form method="POST" action="{{ route('admin.scan-devices.toggle', $d) }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-power"></i></button>
                  </form>
                  <form method="POST" action="{{ route('admin.scan-devices.regenerate-key', $d) }}" class="d-inline js-confirm-delete"
                        data-confirm-title="Jera API Key Foun?"
                        data-confirm-message="Key antigu sei invalida imediatamente — favor atualiza konfigurasaun kiosk/script hafoin."
                        data-confirm-button="Sin, jera foun">
                    @csrf
                    <button class="btn btn-outline-warning btn-sm" title="Jera Key Foun"><i class="bi bi-arrow-repeat"></i></button>
                  </form>
                  <form method="POST" action="{{ route('admin.scan-devices.destroy', $d) }}" class="d-inline js-confirm-delete" data-confirm-message="Hasai estasaun '{{ $d->device_code }}'?">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">Seidauk iha estasaun.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>

<script>
  document.getElementById('deviceTypeSelect').addEventListener('change', function () {
    document.getElementById('ipField').style.display = this.value === 'fingerprint' ? 'block' : 'none';
  });
</script>
@endsection
