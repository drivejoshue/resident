{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name','ResidentQr') }}</title>

  {{-- Argon / Bootstrap (FREE) --}}
  <link href="{{ asset('argon/css/argon-dashboard.min.css') }}?v=2.1.0" rel="stylesheet">

  {{-- Font Awesome (para evitar cuadritos en iconos) --}}
  <link rel="stylesheet" href="https://unpkg.com/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">

  <link rel="icon" type="image/png" href="{{ asset('images/iconlogo.png') }}"/>

  <style>
    :root{
      --resident-blue:#2b5cbf; /* steel/royal-ish */
      --qr-black:#0f172a;
    }
    .brand-logo{height:38px}
    .brand-title{font-weight:800; font-size:1.55rem; letter-spacing:-.25px}
    .brand-title .resident{color:var(--resident-blue)}
    .brand-title .qr{color:var(--qr-black)}
    .nav-blur{backdrop-filter: blur(6px); background: rgba(255,255,255,.65)}
    .hero-img{border-radius:1rem; box-shadow:0 10px 30px rgba(0,0,0,.12)}
    .qr-badge{position:absolute; right:1rem; bottom:1rem; background:#fff; padding:.6rem; border-radius:.75rem; box-shadow:0 10px 25px rgba(0,0,0,.15)}
    .qr-badge img{width:140px; height:auto; display:block}
    .lead-sm{font-size:.98rem}
  </style>
</head>
<body class="bg-gray-100 d-flex flex-column min-vh-100">

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg top-0 z-index-3 w-100 nav-blur shadow-none py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
        <img src="{{ asset('images/iconlogo.png') }}" class="brand-logo" alt="ResidentQr logo">
        <span class="brand-title">
          <span class="resident">Resident</span><span class="qr">Qr</span>
        </span>
      </a>

      <div class="ms-auto">
        @if (Route::has('login'))
          @auth
            <a href="{{ url('/dashboard') }}" class="btn btn-sm btn-dark me-2">
              <i class="fa-solid fa-chart-line me-1"></i> Panel
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary me-2">
              <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="btn btn-sm btn-outline-dark">
                <i class="fa-solid fa-user-plus me-1"></i> Registrarse
              </a>
            @endif
          @endauth
        @endif
      </div>
    </div>
  </nav>

  <main class="flex-grow-1">
    {{-- Hero --}}
    <header class="py-6 py-md-7">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <span class="badge bg-gradient-primary mb-3">Control de acceso por QR</span>
            <h1 class="mb-3">
              Bienvenido a <span class="text-primary">{{ config('app.name','ResidentQr') }}</span>
            </h1>
            <p class="lead lead-sm text-secondary mb-4">
              Minisistema para condominios con <strong>credenciales QR</strong>, roles de
              <em>admin</em> y <em>vigilante</em>, bitácora de entradas/salidas y panel Argon.
            </p>

            <ul class="list-unstyled mb-4">
              <li class="mb-2">
                <i class="fa-solid fa-circle-check text-success me-2"></i>
                Emisión de credenciales (SVG) y tarjeta PDF
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-circle-check text-success me-2"></i>
                Escaneo web (HTTPS) y alternancia Entrada/Salida
              </li>
              <li class="mb-2">
                <i class="fa-solid fa-circle-check text-success me-2"></i>
                Bitácora filtrable por fecha, área y estado
              </li>
            </ul>

            <div class="d-flex flex-wrap gap-2">
              @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">Ir al panel</a>
              @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                  <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión
                </a>
                @if (Route::has('register'))
                  <a href="{{ route('register') }}" class="btn btn-outline-dark">
                    <i class="fa-solid fa-user-plus me-1"></i> Registrarse
                  </a>
                @endif
              @endauth
            </div>
          </div>

          {{-- Imagen + QR --}}
          <div class="col-lg-6">
            <div class="position-relative">
              <img
                src="{{ asset('argon/img/curved-images/curved9.jpg') }}"
                class="img-fluid hero-img"
                alt="ResidentQr demo"
                loading="lazy"
              >
              <div class="qr-badge">
                <img src="{{ route('qr.test', 'ResidentQr Demo') }}" alt="QR demo" loading="lazy">
                <div class="text-center small text-muted mt-1">QR de muestra</div>
              </div>
            </div>
          </div>
        </div>

        {{-- Mini features --}}
        <div class="row mt-5 g-3">
          <div class="col-md-4">
            <div class="card shadow-sm">
              <div class="card-body">
                <div class="icon icon-shape bg-gradient-primary text-white rounded-circle shadow text-center mb-3">
                  <i class="fa-solid fa-id-badge"></i>
                </div>
                <h6 class="mb-1">Credenciales</h6>
                <p class="text-sm text-secondary mb-0">Genera, comparte o descarga el QR del residente en segundos.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm">
              <div class="card-body">
                <div class="icon icon-shape bg-gradient-success text-white rounded-circle shadow text-center mb-3">
                  <i class="fa-solid fa-camera"></i>
                </div>
                <h6 class="mb-1">Escaneo web</h6>
                <p class="text-sm text-secondary mb-0">Funciona en navegador con cámara (HTTPS), ideal para tablets.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card shadow-sm">
              <div class="card-body">
                <div class="icon icon-shape bg-gradient-dark text-white rounded-circle shadow text-center mb-3">
                  <i class="fa-solid fa-clipboard-list"></i>
                </div>
                <h6 class="mb-1">Bitácora</h6>
                <p class="text-sm text-secondary mb-0">Registra Entradas/salidas por área y estado, con filtros y auditoría en tiempo real.</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </header>
  </main>

  {{-- Footer pegado al pie --}}
  <footer class="mt-auto py-4">
    <div class="container">
      <div class="text-center text-muted small">
        © {{ date('Y') }} · {{ config('app.name','SysApp-ResidentQr') }}
      </div>
    </div>
  </footer>

  {{-- JS básicos --}}
  <script src="{{ asset('argon/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('argon/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('argon/js/argon-dashboard.min.js') }}?v=2.1.0"></script>
</body>
</html>
