<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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




  <meta name="csrf-token" content="{{ csrf_token() }}">
  @stack('head')
</head>

<body class="g-sidenav-show bg-gray-100">
  {{-- Sidebar --}}
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 fixed-start bg-white" id="sidenav-main">
    <div class="sidenav-header">
      <a class="navbar-brand m-0 d-flex align-items-center gap-2 px-3 py-2" href="{{ route('dashboard') }}">
        <i class="fa-solid fa-shield-halved"></i>
        <span class="ms-1 font-weight-bold">{{ tenant()->name ?? config('app.name') }}</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tv-2"></i>
            </div>
            <span class="nav-link-text">Dashboard</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('residents.*') ? 'active' : '' }}" href="{{ route('residents.index') }}">
            <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-single-02"></i>
            </div>
            <span class="nav-link-text">Residentes</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('areas.*') ? 'active' : '' }}" href="{{ route('areas.index') }}">
            <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-world-2"></i>
            </div>
            <span class="nav-link-text">Áreas</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}" href="{{ route('devices.index') }}">
            <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-tablet-button"></i>
            </div>
            <span class="nav-link-text">Dispositivos</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
            <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
              <i class="ni ni-settings"></i>
            </div>
            <span class="nav-link-text">Settings</span>
          </a>
        </li>
      </ul>
    </div>
  </aside>

  {{-- Main --}}
  <main class="main-content position-relative bg-gray-100 max-height-vh-100 h-100 border-radius-lg">
    {{-- Topbar --}}
    <nav class="navbar navbar-main navbar-expand-lg px-3 shadow-none" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <h6 class="font-weight-bolder mb-0">@yield('page-title','Panel')</h6>
          <span class="text-sm text-muted">Tenant: {{ tenant()->name ?? '—' }}</span>
        </nav>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item d-flex align-items-center">
            <span class="me-3">{{ auth()->user()->name ?? '' }}</span>
            <a class="btn btn-sm btn-outline-secondary mb-0" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="fa-solid fa-right-from-bracket me-1"></i>Salir
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
          </li>
        </ul>
      </div>
    </nav>

    <div class="container-fluid py-4">
      @yield('content')

      <footer class="footer pt-3">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-between">
            <div class="col-6 text-muted small">© {{ date('Y') }} · {{ config('app.name') }}</div>
            <div class="col-6 text-end small">v{{ config('app.version', '1.0.0') }}</div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  {{-- JS de Argon (los de Dashboard incluyen Bootstrap y plugins) --}}
  <script src="{{ asset('argon/js/core/popper.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/core/bootstrap.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/argon-dashboard.min.js') }}?v=2.1.0" defer></script>

  @stack('scripts')
</body>
</html>
