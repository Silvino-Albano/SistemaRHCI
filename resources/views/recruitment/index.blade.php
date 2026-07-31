@extends('layouts.app')
@section('title', 'Rekrutamentu')
@section('page-title', 'Rekrutamentu')
@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-person-plus" aria-hidden="true"></i></span>
      <div>
        <h1 class="h3 mb-1">Rekrutamentu</h1>
        <p class="text-muted mb-0">Jestaun aplikasaun emprego.</p>
      </div>
    </div>
  </div>

  <section class="panel">
    <div class="text-center py-5">
      <i class="bi bi-person-plus" style="font-size:2.5rem;color:var(--text-muted);"></i>
      <p class="mt-3 text-muted mb-0">
        Módulu Rekrutamentu seidauk implementa — schema database seidauk iha tabela ba
        aplikasaun emprego. Favor haruka mensajen se ita hakarak hau dezenvolve módulu ida-ne'e.
      </p>
    </div>
  </section>
</div>
@endsection
