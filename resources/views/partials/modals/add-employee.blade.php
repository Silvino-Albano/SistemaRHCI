{{--
    Modal: Aumenta Funsionáriu Foun
    Kór: paleta institusionál Conselho de Imprensa
    - Azul-marinhu: #122446   (header)
    - Azul institusionál: #1D5CA6  (botaun primáriu, foco)
    - Dourado: #D8A727       (tab/accent linha)
    - Vermelhu: #C0392B      (validasaun/erru)
--}}
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content ci-modal">

      <div class="modal-header ci-modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="ci-modal-tab"></span>
          <h5 class="modal-title" id="addEmployeeModalLabel">Aumenta Funsionáriu Foun</h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Taka"></button>
      </div>

      <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="modal-body ci-modal-body">

          @if ($errors->any())
            <div class="ci-alert-error mb-3">
              <i class="bi bi-exclamation-triangle-fill me-1"></i>
              Favor korije eru sira iha formuláriu kraik.
            </div>
          @endif

          <div class="row g-3">

            <div class="col-md-4 text-center">
              <label for="photo_url" class="ci-photo-upload" id="photoUploadLabel">
                <i class="bi bi-camera-fill"></i>
                <span>Aumenta Foto</span>
              </label>
              <input type="file" name="photo_url" id="photo_url" accept="image/*" class="d-none" onchange="ciPreviewPhoto(this)">
              @error('photo_url')
                <div class="ci-field-error">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-md-8">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="ci-label">Naran Kompletu <span class="text-danger">*</span></label>
                  <input type="text" name="full_name" value="{{ old('full_name') }}"
                         class="form-control ci-input @error('full_name') is-invalid @enderror"
                         placeholder="ex: Ana Freitas" required>
                  @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                  <label class="ci-label">Kódigu Funsionáriu <span class="text-danger">*</span></label>
                  <input type="text" name="employee_code" value="{{ old('employee_code') }}"
                         class="form-control ci-input mono @error('employee_code') is-invalid @enderror"
                         placeholder="ex: CIP-2026-014" required>
                  @error('employee_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="ci-label">Email <span class="text-danger">*</span></label>
              <input type="email" name="email" value="{{ old('email') }}"
                     class="form-control ci-input @error('email') is-invalid @enderror"
                     placeholder="naran@conselhoimprensa.tl" required>
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Telefone</label>
              <input type="text" name="phone" value="{{ old('phone') }}"
                     class="form-control ci-input @error('phone') is-invalid @enderror"
                     placeholder="+670 7xxxxxxx">
              @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Data Moris</label>
              <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                     class="form-control ci-input @error('birth_date') is-invalid @enderror">
              @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Sexu</label>
              <select name="gender" class="form-select ci-input @error('gender') is-invalid @enderror">
                <option value="">Hili...</option>
                <option value="M" {{ old('gender') === 'M' ? 'selected' : '' }}>Mane</option>
                <option value="F" {{ old('gender') === 'F' ? 'selected' : '' }}>Feto</option>
              </select>
              @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-4">
              <label class="ci-label">Data Tama Servisu <span class="text-danger">*</span></label>
              <input type="date" name="hired_at" value="{{ old('hired_at', date('Y-m-d')) }}"
                     class="form-control ci-input @error('hired_at') is-invalid @enderror" required>
              @error('hired_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
              <label class="ci-label">Enderesu</label>
              <textarea name="address" rows="2" class="form-control ci-input @error('address') is-invalid @enderror"
                        placeholder="Aldeia, Suku, Postu Administrativu, Munisípiu">{{ old('address') }}</textarea>
              @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12"><hr class="ci-divider"></div>

            <div class="col-md-6">
              <label class="ci-label">Kargu / Posisaun <span class="text-danger">*</span></label>
              <input type="text" name="position" value="{{ old('position') }}"
                     class="form-control ci-input @error('position') is-invalid @enderror"
                     placeholder="ex: Ofisiál RH" required>
              @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Role <span class="text-danger">*</span></label>
              <select name="role_id" class="form-select ci-input @error('role_id') is-invalid @enderror" required>
                <option value="">Hili role...</option>
                @foreach(($roles ?? []) as $role)
                  <option value="{{ $role->id }}" {{ (string) old('role_id') === (string) $role->id ? 'selected' : '' }}>
                    {{ $role->name ?? $role->slug }}
                  </option>
                @endforeach
              </select>
              @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Diresaun</label>
              <select name="direcao_id" id="direcao_id" class="form-select ci-input @error('direcao_id') is-invalid @enderror">
                <option value="">Hili diresaun...</option>
                @foreach(($direcoes ?? []) as $direcao)
                  <option value="{{ $direcao->id }}" {{ (string) old('direcao_id') === (string) $direcao->id ? 'selected' : '' }}>
                    {{ $direcao->naran ?? $direcao->name }}
                  </option>
                @endforeach
              </select>
              @error('direcao_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Departamentu</label>
              <select name="department_id" id="department_id" class="form-select ci-input @error('department_id') is-invalid @enderror">
                <option value="">Hili departamentu...</option>
                @foreach(($departments ?? []) as $department)
                  <option value="{{ $department->id }}"
                          data-direcao="{{ $department->diresaun_id ?? $department->direcao_id }}"
                          {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>
                    {{ $department->naran ?? $department->name }}
                  </option>
                @endforeach
              </select>
              @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Xefe Diretu (Manager)</label>
              <select name="manager_id" class="form-select ci-input @error('manager_id') is-invalid @enderror">
                <option value="">La iha / Hili...</option>
                @foreach(($managers ?? []) as $manager)
                  <option value="{{ $manager->id }}" {{ (string) old('manager_id') === (string) $manager->id ? 'selected' : '' }}>
                    {{ $manager->full_name ?? $manager->naran }}
                  </option>
                @endforeach
              </select>
              @error('manager_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
              <label class="ci-label">Saláriu Mensál (USD)</label>
              <div class="input-group">
                <span class="input-group-text ci-input-addon">$</span>
                <input type="number" step="0.01" min="0" name="monthly_salary" value="{{ old('monthly_salary') }}"
                       class="form-control ci-input @error('monthly_salary') is-invalid @enderror" placeholder="0.00">
              </div>
              @error('monthly_salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

          </div>
        </div>

        <div class="modal-footer ci-modal-footer">
          <button type="button" class="btn ci-btn-cancel" data-bs-dismiss="modal">Kansela</button>
          <button type="submit" class="btn ci-btn-submit">
            <i class="bi bi-check-lg me-1"></i>Rejista Funsionáriu
          </button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
  function ciPreviewPhoto(input) {
    const label = document.getElementById('photoUploadLabel');
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = e => {
        label.style.backgroundImage = `url('${e.target.result}')`;
        label.classList.add('has-photo');
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Filtra departamentu tuir diresaun ne'ebé hili (opsional, la obrigatóriu)
  document.addEventListener('DOMContentLoaded', function () {
    const direcaoSelect = document.getElementById('direcao_id');
    const departmentSelect = document.getElementById('department_id');
    if (!direcaoSelect || !departmentSelect) return;

    const allOptions = Array.from(departmentSelect.options);

    direcaoSelect.addEventListener('change', function () {
      const selectedDirecao = this.value;
      departmentSelect.innerHTML = '';
      allOptions.forEach(opt => {
        if (!opt.value || !selectedDirecao || opt.dataset.direcao === selectedDirecao) {
          departmentSelect.appendChild(opt.cloneNode(true));
        }
      });
    });
  });

  @if ($errors->any())
    document.addEventListener('DOMContentLoaded', function () {
      const modalEl = document.getElementById('addEmployeeModal');
      if (modalEl) new bootstrap.Modal(modalEl).show();
    });
  @endif
</script>