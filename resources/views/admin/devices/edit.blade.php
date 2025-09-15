@extends('layouts.argon-dashboard')

@section('title','Editar dispositivo')
@section('page-title','Editar dispositivo')

@section('content')
<div class="row">
  <div class="col-12 col-xl-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Edición de dispositivo</h6>
        <a href="{{ route('devices.index') }}" class="btn btn-sm btn-light">Volver</a>
      </div>
      <div class="card-body">
        <form action="{{ route('devices.update',$device) }}" method="POST">
          @csrf @method('PUT')
          @include('admin.devices.partials.form', ['device'=>$device,'areas'=>$areas])
          <div class="mt-3 d-flex gap-2">
            <button class="btn btn-primary">Guardar cambios</button>
            <a class="btn btn-outline-secondary" href="{{ route('devices.index') }}">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
ss