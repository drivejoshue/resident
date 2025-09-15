@extends('layouts.guest-argon')

@section('title','Crear cuenta')

@section('content')
<div class="col-xl-5 col-lg-6 col-md-8 mx-auto">
  <div class="card z-index-0">
    <div class="card-header text-center pt-4">
      <h5>Crear cuenta</h5>
      <p class="text-sm text-muted mb-0">Regístrate para empezar</p>
    </div>

    @if ($errors->any())
      <div class="mx-4 alert alert-danger text-sm mb-0">
        <ul class="mb-0">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card-body">
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nombre</label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Tu nombre">
        </div>

        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="username" placeholder="tucorreo@dominio.com">
        </div>

        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Mín. 8 caracteres">
        </div>

        <div class="mb-3">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Repite la contraseña">
        </div>

               <div class="text-center">
          @if (config('app.demo'))
            <div class="alert alert-warning py-2 small mb-2">
              Registro deshabilitado en esta demo.
            </div>
            <button class="btn btn-secondary w-100 my-2" disabled>
              Crear cuenta
            </button>
          @else
            <button type="submit" class="btn btn-primary w-100 my-2">
              Crear cuenta
            </button>
          @endif
        </div>


        <div class="text-center mt-3">
          <span class="text-sm">¿Ya tienes cuenta?</span>
          <a class="text-sm fw-bold" href="{{ route('login') }}">Inicia sesión</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
