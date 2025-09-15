@extends('layouts.guest-argon')

@section('title','Restablecer contraseña')

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
  <div class="card z-index-0">
    <div class="card-header text-center pt-4">
      <h5>Restablecer contraseña</h5>
      <p class="text-sm text-muted mb-0">Ingresa tu nueva contraseña.</p>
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
      <form method="POST" action="{{ route('password.store') }}">
        @csrf
        {{-- Breeze / Laravel espera token + email --}}
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', request('email')) }}" required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Nueva contraseña</label>
          <input type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Mín. 8 caracteres">
        </div>

        <div class="mb-3">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Repite la contraseña">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary w-100 my-2">Restablecer</button>
        </div>

        <div class="text-center mt-2">
          <a class="text-sm" href="{{ route('login') }}">Volver a iniciar sesión</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
