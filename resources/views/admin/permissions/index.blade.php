@extends('layouts.app')
@section('title', 'Permissaun')
@section('page-title', 'Permissaun Sistema')
@section('page-subtitle', 'Kria/hasai permissaun — asosia ba role liu husi pájina Role')

@section('content')
<div class="row g-3">
  <div class="col-lg-4">
    <div class="panel">
      <div class="panel-title mb-3">Aumenta Permissaun Foun</div>
      <form method="POST" action="{{ route('admin.permissions.store') }}">
        @csrf
        <div class="mb-3">
          <label>Kódigu (ex: report.export)</label>
          <input name="code" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Módulu (ex: report)</label>
          <input name="module" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Deskrisaun</label>
          <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn-emerald">Rai</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="panel">
      <div class="panel-title mb-3">Lista Permissaun</div>
      @foreach($permissions as $module => $items)
        <div class="mb-3">
          <div style="font-weight:600;font-size:.8rem;color:var(--emerald);text-transform:uppercase;">{{ $module }}</div>
          <table class="table hr-table mb-0">
            <tbody>
              @foreach($items as $perm)
                <tr>
                  <td class="mono">{{ $perm->code }}</td>
                  <td class="text-muted" style="font-size:.8rem;">{{ $perm->description }}</td>
                  <td style="width:40px;">
                    <form method="POST" action="{{ route('admin.permissions.destroy', $perm) }}" onsubmit="return confirm('Hasai permissaun ne\'e?');">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
