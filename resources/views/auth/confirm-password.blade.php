@extends('layouts.guest-argon')

@section('title','Confirmar contraseña')

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
  <div class="card z-index-0">
    <div class="card-header text-center pt-4">
      <h5>Confirma tu contraseña</h5>
      <p class="text-sm text-muted mb-0">Por seguridad, confirma tu contraseña para continuar.</p>
    </div>

    @if ($errors->any())
      <div class="mx-4 mt-2 alert alert-danger text-sm mb-0">
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card-body">
      <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary w-100 my-2">Confirmar</button>
        </div>

        <div class="text-center mt-2">
          <a class="text-sm" href="{{ route('login') }}">Volver</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
