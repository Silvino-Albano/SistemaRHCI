@extends('layouts.app')
@section('title', 'Permissaun')
@section('page-title', 'Permissaun Sistema')
@section('page-subtitle', 'Kria/hasai permissaun — asosia ba role liu husi pájina Role')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-key" aria-hidden="true"></i></span>
      <div><h1 class="h3 mb-1">Permissaun Sistema</h1></div>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-4">
      <section class="panel">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-plus-circle"></i><span>Aumenta Permissaun</span></h2></div></div>
        <form method="POST" action="{{ route('admin.permissions.store') }}" class="p-3">
          @csrf
          <div class="mb-3"><label class="form-label">Kódigu (ex: report.export)</label><input name="code" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Módulu (ex: report)</label><input name="module" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Deskrisaun</label><textarea name="description" class="form-control"></textarea></div>
          <button class="btn btn-primary w-100">Rai</button>
        </form>
      </section>
    </div>
    <div class="col-lg-8">
      <section class="panel">
        <div class="panel-header"><div><h2 class="h5 mb-1 section-title"><i class="bi bi-list"></i><span>Lista Permissaun</span></h2></div></div>
        <div class="p-3">
          @foreach($permissions as $module => $items)
            <div class="mb-3">
              <div class="fw-semibold text-primary text-uppercase small mb-1">{{ $module }}</div>
              <table class="table align-middle mb-0">
                <tbody>
                  @foreach($items as $perm)
                    <tr>
                      <td>{{ $perm->code }}</td>
                      <td class="text-muted small">{{ $perm->description }}</td>
                      <td style="width:40px;">
                        <form method="POST" action="{{ route('admin.permissions.destroy', $perm) }}" class="js-confirm-delete" data-confirm-message="Ita hasai permissaun '{{ $perm->code }}'? Role ne'ebé asosia ba permissaun ne'e sei lakon aksesu.">
                          @csrf @method('DELETE')
                          <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endforeach
        </div>
      </section>
    </div>
  </div>
</div>
@endsection
