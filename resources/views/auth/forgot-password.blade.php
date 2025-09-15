@extends('layouts.guest-argon')

@section('title','Recuperar contraseña')

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
  <div class="card z-index-0">
    <div class="card-header text-center pt-4">
      <h5>¿Olvidaste tu contraseña?</h5>
      <p class="text-sm text-muted mb-0">Te enviaremos un enlace para restablecerla.</p>
    </div>

    @if (session('status'))
      <div class="mx-4 mt-2 alert alert-success text-sm mb-0">
        {{ session('status') }}
      </div>
    @endif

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
      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="tucorreo@dominio.com">
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary w-100 my-2">Enviar enlace</button>
        </div>

        <div class="text-center mt-2">
          <a class="text-sm" href="{{ route('login') }}">Volver a iniciar sesión</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
