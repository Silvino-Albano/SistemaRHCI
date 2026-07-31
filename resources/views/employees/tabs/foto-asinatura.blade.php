<div class="row g-3">
  <div class="col-lg-6">
    <section class="panel h-100">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-camera" aria-hidden="true"></i><span>Foto Funsionáriu</span></h2>
          <p class="text-muted mb-0">Kaptura foto liu husi webcam/camera konektadu.</p>
        </div>
      </div>
      <div class="text-center mb-3">
        <video id="webcamVideo" autoplay playsinline style="width:100%;max-width:320px;border-radius:10px;background:#000;display:none;"></video>
        <canvas id="photoCanvas" style="display:none;"></canvas>
        <img id="photoPreview" src="{{ $employee->hasPhoto() ? $employee->photoDataUri() : '' }}"
             style="width:100%;max-width:320px;border-radius:10px;{{ $employee->hasPhoto() ? '' : 'display:none;' }}">
      </div>
      <div class="d-flex gap-2 justify-content-center flex-wrap">
        <button type="button" id="startCameraBtn" class="btn btn-outline-primary btn-sm"><i class="bi bi-camera-video"></i> Loke Camera</button>
        <button type="button" id="captureBtn" class="btn btn-primary btn-sm" disabled><i class="bi bi-camera-fill"></i> Kaptura</button>
        <button type="button" id="retakeBtn" class="btn btn-outline-secondary btn-sm d-none"><i class="bi bi-arrow-counterclockwise"></i> Kaptura Fila</button>
        <button type="button" id="savePhotoBtn" class="btn btn-success btn-sm d-none"><i class="bi bi-check-circle"></i> Rai Foto</button>
      </div>
    </section>
  </div>

  <div class="col-lg-6">
    <section class="panel h-100">
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-vector-pen" aria-hidden="true"></i><span>Asinatura Digital</span></h2>
          <p class="text-muted mb-0">Dese uza rato, touchscreen, ka caneta digital/tablet.</p>
        </div>
      </div>
      @if($employee->hasSignature())
        <p class="text-muted small mb-2">Asinatura atuál:</p>
        <img src="{{ $employee->signatureDataUri() }}" style="max-height:80px;border:1px solid #dee2e6;border-radius:8px;padding:8px;background:#fff;margin-bottom:10px;">
      @endif

      <ul class="nav nav-pills nav-fill mb-3" style="max-width:320px;">
        <li class="nav-item">
          <button type="button" class="nav-link active" id="modeDrawBtn" onclick="toggleSignatureMode('draw')">
            <i class="bi bi-pen"></i> Dese ho Rato/Touch
          </button>
        </li>
        <li class="nav-item">
          <button type="button" class="nav-link" id="modeTypeBtn" onclick="toggleSignatureMode('type')">
            <i class="bi bi-fonts"></i> Hakerek Naran
          </button>
        </li>
      </ul>

      <div id="drawModePanel">
        <canvas id="signatureCanvas" style="border:2px dashed #dbe4ef;border-radius:10px;width:100%;height:180px;touch-action:none;"></canvas>
        <div class="d-flex gap-2 justify-content-center mt-3">
          <button type="button" id="clearSignatureBtn" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eraser"></i> Limpa</button>
          <button type="button" id="saveSignatureBtn" class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Rai Asinatura</button>
        </div>
      </div>

      <div id="typeModePanel" class="d-none">
        <input type="text" id="typedNameInput" class="form-control mb-2" placeholder="Hakerek naran ita-nian..." value="{{ $employee->full_name }}">
        <div class="mb-2">
          <label class="form-label small">Estilu Letra</label>
          <select id="fontStyleSelect" class="form-select form-select-sm">
            <option value="'Dancing Script', cursive">Dancing Script</option>
            <option value="'Great Vibes', cursive">Great Vibes</option>
            <option value="'Sacramento', cursive">Sacramento</option>
          </select>
        </div>
        <canvas id="typedCanvas" style="border:2px dashed #dbe4ef;border-radius:10px;width:100%;height:120px;background:#fff;"></canvas>
        <div class="d-flex gap-2 justify-content-center mt-3">
          <button type="button" id="saveTypedSignatureBtn" class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Rai Asinatura</button>
        </div>
      </div>
    </section>
  </div>
</div>
