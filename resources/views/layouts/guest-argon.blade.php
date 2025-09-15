<!DOCTYPE html>
<html lang="{{ str_replace('_','-',app()->getLocale()) }}">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>@yield('title', config('app.name'))</title>

  {{-- Tipografías & Nucleo (como el demo) --}}
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet"/>
  <link href="{{ asset('argon/css/nucleo-icons.css') }}" rel="stylesheet"/>
  <link href="{{ asset('argon/css/nucleo-svg.css') }}" rel="stylesheet"/>

  {{-- CSS principal del tema (Argon Dashboard FREE) --}}
  <link id="pagestyle" href="{{ asset('argon/css/argon-dashboard.min.css') }}?v=2.1.0" rel="stylesheet"/>

  {{-- (Opcional) solo JS de tu app si necesitas Alpine/axios --}}
  @vite(['resources/js/app.js'])

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    .bg-gradient-primary {
      background: linear-gradient(87deg,#5e72e4 0,#825ee4 100%) !important;
    }
    .shape-blob {
      position: absolute; inset: 0;
      background: url('{{ asset('argon/img/curved-images/curved14.jpg') }}') center/cover no-repeat;
      opacity:.35;
    }
  </style>

  @stack('head')
</head>
<body class="g-sidenav-show bg-gray-100 d-flex flex-column min-vh-100">

  {{-- Hero/overlay superior --}}
  <div class="min-height-300 bg-gradient-primary position-absolute w-100" style="z-index:0;">
    <span class="shape-blob"></span>
  </div>

  {{-- Contenido principal (ocupa el alto disponible) --}}
  <main class="main-content mt-0 position-relative flex-grow-1" style="z-index:1;">
    <section>
      <div class="page-header min-vh-75">
        <div class="container">
          <div class="row justify-content-center">
            @yield('content')
          </div>
        </div>
      </div>
    </section>
  </main>

  {{-- Footer al pie del sitio (fuera de <main>) --}}
  <footer class="footer mt-auto py-3">
    <div class="container">
      <div class="row align-items-center justify-content-between">
        <div class="col-12 text-center text-muted small">
          © {{ date('Y') }} · {{ config('app.name') }}
        </div>
      </div>
    </div>
  </footer>

  {{-- Core JS Argon --}}
  <script src="{{ asset('argon/js/core/popper.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/core/bootstrap.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/perfect-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/plugins/smooth-scrollbar.min.js') }}" defer></script>
  <script src="{{ asset('argon/js/argon-dashboard.min.js') }}?v=2.1.0" defer></script>

  @stack('scripts')
</body>
</html>
