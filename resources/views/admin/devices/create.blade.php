@extends('layouts.argon-dashboard')

@section('title','Nuevo dispositivo')
@section('page-title','Nuevo dispositivo')

@section('content')
<div class="row">
  <div class="col-12 col-xl-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Alta de dispositivo</h6>
        <a href="{{ route('devices.index') }}" class="btn btn-sm btn-light">Volver</a>
      </div>
      <div class="card-body">
        <form action="{{ route('devices.store') }}" method="POST">
          @csrf
          @include('admin.devices.partials.form', ['device'=>null,'areas'=>$areas])
          <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">Guardar</button>
            <a class="btn btn-outline-secondary" href="{{ route('devices.index') }}">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
