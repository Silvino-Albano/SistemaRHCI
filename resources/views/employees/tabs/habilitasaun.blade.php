<div class="row g-3">
  <div class="col-lg-5">
    <section class="panel h-100">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle"></i><span>Aumenta Habilitasaun</span></h2></div></div>
      <form method="POST" action="{{ route('employees.educations.store', $employee) }}" data-ajax-tab-form>
        @csrf
        <div class="mb-3">
          <label class="form-label">Nível</label>
          <select name="level" class="form-select" required>
            <option value="">-- Hili --</option>
            @foreach(['Ensinu Sekundáriu','Diploma','Bacharelato','Lisensiatura','Mestradu','Doutoramentu'] as $lvl)
              <option value="{{ $lvl }}">{{ $lvl }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Instituisaun</label><input name="institution" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Kursu/Área</label><input name="course" class="form-control"></div>
        <div class="mb-3"><label class="form-label">Tinan Graduasaun</label><input type="number" name="graduation_year" class="form-control" min="1950" max="{{ date('Y') + 1 }}"></div>
        <button class="btn btn-primary w-100">Rai</button>
      </form>
    </section>
  </div>
  <div class="col-lg-7">
    <section class="panel h-100">
      <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-mortarboard"></i><span>Istória Akadémika</span></h2></div></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Nível</th><th>Instituisaun</th><th>Kursu</th><th>Tinan</th><th></th></tr></thead>
          <tbody>
            @forelse($employee->educations as $edu)
              <tr>
                <td>{{ $edu->level }}</td>
                <td>{{ $edu->institution }}</td>
                <td>{{ $edu->course ?? '—' }}</td>
                <td>{{ $edu->graduation_year ?? '—' }}</td>
                <td>
                  <form method="POST" action="{{ route('employees.educations.destroy', [$employee, $edu]) }}" class="js-confirm-delete" data-confirm-message="Hasai habilitasaun '{{ $edu->level }}' husi {{ $edu->institution }}?" data-ajax-tab-form>
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Seidauk iha habilitasaun akadémika rejistadu.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
</div>
