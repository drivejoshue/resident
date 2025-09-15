@extends('layouts.argon')

@section('title', $title ?? 'Sección')
@section('page-title', $title ?? 'Sección')

@section('content')
  <div class="card">
    <div class="card-body">
      <h5 class="mb-2">{{ $title ?? 'Sección' }}</h5>
      <p class="text-muted mb-0">En construcción. Próximamente CRUD completo.</p>
    </div>
  </div>
@endsection
