@extends('layouts.app')
@section('title', 'Detallu Prezensa — ' . $employee->full_name)
@section('page-title', 'Detallu Prezensa')
@section('page-subtitle', $employee->full_name . ' — ' . \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y'))
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">

  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-fingerprint" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">{{ $employee->full_name }}</h1>
        <p class="text-muted mb-0">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }} — dadus husi import fingerprint</p>
      </div>
    </div>
    <a href="{{ route('reports.prezensa-import', ['month' => $month]) }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Fila</a>
  </div>

  <section class="panel">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>Data</th><th>Loron</th><th>Sesaun</th><th>Clock In</th><th>Clock Out</th><th>Nota</th></tr>
        </thead>
        <tbody>
          @foreach($calendar as $day)
            @if($day['is_weekend'] && ! $day['has_data'])
              @continue
            @endif
            <tr class="{{ (! $day['has_data'] && ! $day['is_future'] && ! $day['is_weekend']) ? 'table-danger' : '' }}">
              <td>{{ $day['date']->format('d/m/Y') }}</td>
              <td>{{ $day['date']->translatedFormat('l') }}</td>
              <td>
                @forelse($day['rows'] as $r)
                  <span class="badge text-bg-secondary">{{ $r->timetable }}</span>
                @empty
                  —
                @endforelse
              </td>
              <td>
                @foreach($day['rows'] as $r)
                  {{ $r->clock_in ? substr($r->clock_in, 0, 5) : '—' }}<br>
                @endforeach
              </td>
              <td>
                @foreach($day['rows'] as $r)
                  {{ $r->clock_out ? substr($r->clock_out, 0, 5) : '—' }}<br>
                @endforeach
              </td>
              <td>
                @if(! $day['has_data'])
                  @if($day['is_future'])
                    <span class="text-muted">—</span>
                  @elseif($day['is_weekend'])
                    <span class="text-muted">Weekend</span>
                  @else
                    <span class="badge text-bg-secondary">Seidauk Import</span>
                  @endif
                @elseif($day['is_absent'])
                  <span class="badge text-bg-danger">Falta</span>
                @else
                  <span class="badge text-bg-success">Prezente</span>
                  @if($day['is_late'])<span class="badge text-bg-warning">Atrasadu</span>@endif
                  @if($day['is_early'])<span class="badge text-bg-warning">Sai Sedu</span>@endif
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

</div>
@endsection
