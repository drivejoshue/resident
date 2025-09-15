<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title', config('app.name'))</title>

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





  {{-- CSRF --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @stack('head')
</head>

<body class="g-sidenav-show bg-gray-100">
  {{-- Header oscuro detrás del navbar (como el demo) --}}
  <div class="min-height-300 bg-dark position-absolute w-100"></div>

  {{-- SIDENAV --}}
  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4"
         id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
         id="iconSidenav" aria-hidden="true"></i>
      <a class="navbar-brand m-0 d-flex align-items-center gap-2"
         href="{{ route('dashboard') }}">
        <img src="{{ asset('argon/img/logo-ct-dark.png') }}" class="navbar-brand-img" width="26" height="26" alt="logo">
        <span class="ms-1 font-weight-bold">{{ tenant()->name ?? config('app.name') }}</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('residents.*') ? 'active' : '' }}" href="{{ route('residents.index') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Residentes</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('areas.*') ? 'active' : '' }}" href="{{ route('areas.index') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-world-2 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Áreas</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}" href="{{ route('devices.index') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tablet-button text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Dispositivos</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}" href="{{ route('events.index') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-bullet-list-67 text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Bitácora</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-settings text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1">Settings</span>
          </a>
        </li>
      </ul>
    </div>

    {{-- Footer del sidenav (opcional) --}}
    <div class="sidenav-footer mx-3 d-none d-lg-block">
      <a class="btn btn-primary btn-sm w-100" href="#" onclick="return false;">Soporte</a>
    </div>
  </aside>

  {{-- CONTENIDO PRINCIPAL --}}
 <main class="main-content position-relative border-radius-lg d-flex flex-column min-vh-100">
  {{-- Navbar superior --}}
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
    <div class="container-fluid py-1 px-3">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="javascript:;">Panel</a></li>
          <li class="breadcrumb-item text-sm text-white active" aria-current="page">@yield('page-title','Dashboard')</li>
        </ol>
        <h6 class="font-weight-bolder text-white mb-0">@yield('page-title','Dashboard')</h6>
      </nav>
      <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
        <ul class="navbar-nav justify-content-end ms-auto">
          <li class="nav-item d-flex align-items-center text-white">
            {{ auth()->user()->name ?? '' }}
          </li>
          <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
            <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
              <div class="sidenav-toggler-inner">
                <i class="sidenav-toggler-line bg-white"></i>
                <i class="sidenav-toggler-line bg-white"></i>
                <i class="sidenav-toggler-line bg-white"></i>
              </div>
            </a>
          </li>
          <li class="nav-item d-flex align-items-center ms-3">
            <a class="btn btn-sm btn-outline-light mb-0" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="fa-solid fa-right-from-bracket me-1"></i>Salir
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- Contenido (crece para empujar el footer) --}}
  <div class="container-fluid py-4 flex-grow-1">
    @yield('content')
  </div>

  {{-- Footer STICKY al pie de la página --}}
  <footer class="footer mt-auto pt-3">
    <div class="container-fluid">
      <div class="row align-items-center justify-content-lg-between">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <div class="text-center text-sm text-muted text-lg-start">
            © {{ date('Y') }}, By <i class="fa fa-heart"></i> para {{ config('app.name') }}
          </div>
        </div>
        <div class="col-lg-6">
          <ul class="nav nav-footer justify-content-center justify-content-lg-end">
            <li class="nav-item"><a href="#" class="nav-link text-muted" target="_blank">Ayuda</a></li>
            <li class="nav-item"><a href="#" class="nav-link text-muted" target="_blank">Términos</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</main>


  {{-- JS Core y plugins (como el demo) --}}
  <script src="{{ asset('argon/js/core/popper.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/core/bootstrap.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/chartjs.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/argon-dashboard.min.js') }}?v=2.1.0" defer></script>

  @stack('scripts')
</body>
</html>
