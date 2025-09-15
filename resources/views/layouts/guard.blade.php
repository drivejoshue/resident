<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title', 'Guardia — ' . (tenant()->name ?? config('app.name')))</title>

  {{-- Favicon --}}
<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('argon/img/apple-icon.png') }}">
<link rel="icon" type="image/png" href="{{ asset('argon/img/favicon.png') }}">

{{-- Font Awesome (fa-*) --}}
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css"
      crossorigin="anonymous" referrerpolicy="no-referrer" />

 <!-- Nucleo Icons -->
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="https://demos.creative-tim.com/argon-dashboard-pro/assets/css/nucleo-svg.css" rel="stylesheet" />

{{-- Argon Dashboard (CSS principal) --}}
<link id="pagestyle" href="{{ asset('argon/css/argon-dashboard.min.css') }}?v=2.1.0" rel="stylesheet">



  {{-- CSS principal Argon (el mismo que usas en admin) --}}
  <link id="pagestyle" href="{{ asset('argon/css/argon-dashboard.min.css') }}?v=2.1.0" rel="stylesheet"/>

  {{-- (Opcional) sólo JS de tu app para no pisar estilos --}}
  @vite(['resources/js/app.js'])

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    body { background:#f8fafc; }
    #reader{ width:100%; max-width:480px; aspect-ratio:1/1; margin:auto; }
    .btn-compact{ padding:.4rem .7rem; }
    .card-tight .card-body{ padding:1rem 1.25rem; }
  </style>

  @stack('head')
</head>

<body class="g-sidenav-show bg-gray-100">
  {{-- Header oscuro al estilo Argon --}}
  <div class="min-height-200 bg-dark position-absolute w-100"></div>

  {{-- CONTENIDO PRINCIPAL (sin sidenav) --}}
  <main class="main-content position-relative border-radius-lg d-flex flex-column min-vh-100">
    {{-- Topbar Argon --}}
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-2 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('guard.scan') }}">Guardia</a></li>
            <li class="breadcrumb-item text-sm text-white active" aria-current="page">@yield('page-title','Escanear')</li>
          </ol>
          <h6 class="font-weight-bolder text-white mb-0">{{ tenant()->name ?? config('app.name') }}</h6>
        </nav>

        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item me-2">
              <a class="nav-link text-white" href="{{ route('guard.scan') }}"><i class="ni ni-camera-compact me-1"></i> Escanear</a>
            </li>
            <li class="nav-item me-3">
            <a class="nav-link text-white" href="{{ route('guard.events.index') }}">
  <i class="ni ni-bullet-list-67 me-1"></i> Bitácora
</a>
            </li>
            <li class="nav-item d-flex align-items-center">
              <span class="text-sm text-white opacity-9 me-3">{{ auth()->user()->name ?? '' }}</span>
              <a class="btn btn-sm btn-outline-light mb-0" href="{{ route('logout') }}"
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="ni ni-user-run me-1"></i> Salir
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    {{-- Contenido --}}
    <div class="container-fluid py-4 flex-grow-1">
      @yield('content')
    </div>

    {{-- Footer sticky --}}
    <footer class="footer mt-auto pt-3">
      <div class="container-fluid">
        <div class="row align-items-center justify-content-lg-between">
          <div class="col-lg-6 mb-lg-0 mb-2">
            <div class="text-center text-sm text-muted text-lg-start">
              © {{ date('Y') }} · {{ config('app.name') }}
            </div>
          </div>
          <div class="col-lg-6">
            <ul class="nav nav-footer justify-content-center justify-content-lg-end">
              <li class="nav-item"><a href="#" class="nav-link text-muted">Ayuda</a></li>
              <li class="nav-item"><a href="#" class="nav-link text-muted">Términos</a></li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
  </main>

  {{-- JS Core Argon (mismas rutas que tu admin) --}}
  <script src="{{ asset('argon/js/core/popper.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/core/bootstrap.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/argon-dashboard.min.js') }}?v=2.1.0" defer></script>

  @stack('scripts')
</body>
</html>
