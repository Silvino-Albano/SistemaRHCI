<div class="row g-3">
  @foreach(['bi' => 'BI', 'eleitoral' => 'Kartaun Eleitorál', 'passaporte' => 'Pasaporte', 'certificado_habilitacao' => 'Sertifikadu Akadémiku'] as $type => $label)
    @php $doc = $employee->document($type); @endphp
    <div class="col-md-6">
      <section class="panel h-100">
        <div class="panel-header">
          <div>
            <h2 class="h5 mb-1 section-title"><i class="bi bi-file-earmark-pdf" aria-hidden="true"></i><span>{{ $label }}</span></h2>
          </div>
        </div>

        @if($doc)
          <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded mb-3">
            <div>
              <p class="fw-semibold mb-0"><i class="bi bi-file-earmark-pdf-fill text-danger"></i> {{ $doc->file_name }}</p>
              <p class="text-muted small mb-0">Upload: {{ $doc->uploaded_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-1">
              <a href="{{ route('employees.documents.view', [$employee, $type]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye"></i> Loke
              </a>
              <form method="POST" action="{{ route('employees.documents.destroy', [$employee, $type]) }}" class="js-confirm-delete" data-confirm-message="Hasai dokumentu '{{ $label }}'?" data-ajax-tab-form>
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
              </form>
            </div>
          </div>
          <p class="text-muted small mb-2">Upload foun atu troka:</p>
        @else
          <p class="text-muted small mb-3">Seidauk iha dokumentu upload.</p>
        @endif

        <form method="POST" action="{{ route('employees.documents.upload', $employee) }}" enctype="multipart/form-data" id="uploadForm-{{ $type }}" data-ajax-tab-form>
          @csrf
          <input type="hidden" name="document_type" value="{{ $type }}">
          <div class="input-group mb-2">
            <input type="file" name="file" id="fileInput-{{ $type }}" class="form-control" accept="application/pdf" required>
            <button type="submit" class="btn btn-primary"><i class="bi bi-upload"></i> Upload</button>
          </div>
        </form>

        <button type="button" class="btn btn-outline-success btn-sm w-100 scan-direct-btn" data-type="{{ $type }}" data-label="{{ $label }}">
          <i class="bi bi-printer"></i> Scan Direta (uza scanner konektadu)
        </button>
        <p class="text-muted small mt-1 mb-0">
          Ka upload manuál: scan uza software scanner ita-nian (Fujitsu ScanSnap/Plustek), depois upload PDF ne'ebé mak rejulta.
        </p>
      </section>
    </div>
  @endforeach
</div>
