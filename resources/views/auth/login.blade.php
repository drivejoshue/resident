@extends('layouts.guest-argon')

@section('title','Iniciar sesión')

@section('content')
<div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
  <div class="card z-index-0">
    <div class="card-header text-center pt-4">
      <h5>Iniciar sesión</h5>
      <p class="text-sm text-muted mb-0">Accede con tus credenciales</p>
    </div>

    {{-- Mensajes de estado/errores --}}
    @if (session('status'))
      <div class="mx-4 alert alert-success text-sm mb-0">{{ session('status') }}</div>
    @endif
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
      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label class="form-label">Correo</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="tucorreo@dominio.com">
        </div>

        <div class="mb-3">
          <label class="form-label">Contraseña</label>
          <input type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
        </div>

        <div class="form-check form-switch d-flex align-items-center mb-3">
          <input class="form-check-input" type="checkbox" id="remember" name="remember">
          <label class="form-check-label ms-2" for="remember">Recordarme</label>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-primary w-100 my-2">Entrar</button>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
          @if (Route::has('password.request'))
            <a class="text-sm" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
          @endif
          @if (Route::has('register'))
            <a class="text-sm" href="{{ route('register') }}">Crear cuenta</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  {{-- USUARIOS DEMO --}}
  <div class="card mt-4 shadow-sm">
    <div class="card-header py-3">
      <h6 class="mb-0">Usuarios demo</h6>
      <small class="text-muted">Haz clic en “Autocompletar” para probar</small>
    </div>
    <ul class="list-group list-group-flush">
      <li class="list-group-item d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Admin Demo</div>
          <div class="small text-muted">admin@demo.local · admin1234</div>
        </div>
        <button type="button"
                class="btn btn-sm btn-outline-primary"
                data-email="admin@demo.local"
                data-pass="password"
                onclick="fillDemo(this)">
          Autocompletar
        </button>
      </li>

      <li class="list-group-item d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">Vigilante Demo</div>
          <div class="small text-muted">guard@demo.local · guard1234</div>
        </div>
        <button type="button"
                class="btn btn-sm btn-outline-success"
                data-email="guard@demo.local"
                data-pass="password"
                onclick="fillDemo(this)">
          Autocompletar
        </button>
      </li>
    </ul>
   
  </div>
</div>
@endsection

@push('scripts')
<script>
  function fillDemo(btn){
    const form = document.querySelector('form[action="{{ route('login') }}"]');
    if(!form) return;
    form.querySelector('input[name="email"]').value = btn.dataset.email || '';
    form.querySelector('input[name="password"]').value = btn.dataset.pass || '';
    const remember = document.getElementById('remember');
    if (remember) remember.checked = true;
    form.querySelector('input[name="email"]').focus();
  }
</script>
@endpush
