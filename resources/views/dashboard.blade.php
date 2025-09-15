@extends('layouts.argon-dashboard')

@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')
<div class="row">
  {{-- 4 tarjetas como el demo --}}
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold">Accesos Hoy</p>
              <h5 class="font-weight-bolder">{{ $kpis['hoy'] ?? 0 }}</h5>
              <p class="mb-0"><span class="text-success text-sm font-weight-bolder">{{ $kpis['delta'] ?? '+0%' }}</span> vs ayer</p>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
              <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold">Usuarios activos</p>
              <h5 class="font-weight-bolder">{{ $kpis['usuarios'] ?? 0 }}</h5>
              <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+3%</span> semana</p>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-danger shadow-danger text-center rounded-circle">
              <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold">Nuevos residentes</p>
              <h5 class="font-weight-bolder">{{ $kpis['nuevos'] ?? 0 }}</h5>
              <p class="mb-0"><span class="text-danger text-sm font-weight-bolder">-2%</span> trimestre</p>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
              <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold">Accesos Mes</p>
              <h5 class="font-weight-bolder">{{ $kpis['mes'] ?? 0 }}</h5>
              <p class="mb-0"><span class="text-success text-sm font-weight-bolder">+5%</span> vs pasado</p>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
              <i class="ni ni-cart text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Gráfico + carrusel (como en el demo) --}}
<div class="row mt-4">
  <div class="col-lg-7 mb-lg-0 mb-4">
    <div class="card z-index-2 h-100">
      <div class="card-header pb-0 pt-3 bg-transparent">
        <h6 class="text-capitalize">Accesos por día</h6>
        <p class="text-sm mb-0">
          <i class="fa fa-arrow-up text-success"></i>
          <span class="font-weight-bold">4% más</span> este mes
        </p>
      </div>
      <div class="card-body p-3">
        <div class="chart">
          <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-carousel overflow-hidden h-100 p-0">
      <div id="carouselExampleCaptions" class="carousel slide h-100" data-bs-ride="carousel">
        <div class="carousel-inner border-radius-lg h-100">
          <div class="carousel-item h-100 active" style="background-image:url('{{ asset('argon/img/carousel-1.jpg') }}'); background-size:cover;">
            <div class="carousel-caption d-none d-md-block bottom-0 text-start start-0 ms-5">
              <div class="icon icon-shape icon-sm bg-white text-center border-radius-md mb-3">
                <i class="ni ni-camera-compact text-dark opacity-10"></i>
              </div>
              <h5 class="text-white mb-1">Bienvenido</h5>
              <p>Controla accesos del condominio fácilmente.</p>
            </div>
          </div>
          <div class="carousel-item h-100" style="background-image:url('{{ asset('argon/img/carousel-2.jpg') }}'); background-size:cover;"></div>
          <div class="carousel-item h-100" style="background-image:url('{{ asset('argon/img/carousel-3.jpg') }}'); background-size:cover;"></div>
        </div>
        <button class="carousel-control-prev w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next w-5 me-3" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
@php
  $seriesData = $series ?? [50,40,300,220,500,250,400];
@endphp
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.Chart) return;
  const ctx = document.getElementById('chart-line').getContext('2d');
  const gradient = ctx.createLinearGradient(0, 230, 0, 50);
  gradient.addColorStop(1, 'rgba(94, 114, 228, 0.2)');
  gradient.addColorStop(0.2, 'rgba(94, 114, 228, 0.0)');
  gradient.addColorStop(0, 'rgba(94, 114, 228, 0)');

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'],
      datasets: [{
        label: 'Accesos',
        tension: 0.4,
        pointRadius: 0,
        borderColor: '#5e72e4',
        backgroundColor: gradient,
        borderWidth: 3,
        fill: true,
        data: @json($seriesData),
        maxBarThickness: 6,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      interaction: { intersect: false, mode: 'index' },
      scales: {
        y: {
          grid: { drawBorder:false, display:true, drawOnChartArea:true, drawTicks:false, borderDash:[5,5] },
          ticks: { display:true, padding:10, color:'#fbfbfb', font:{ size:11, family:'Open Sans', lineHeight:2 } }
        },
        x: {
          grid: { drawBorder:false, display:false, drawOnChartArea:false, drawTicks:false, borderDash:[5,5] },
          ticks: { display:true, padding:20, color:'#ccc', font:{ size:11, family:'Open Sans', lineHeight:2 } }
        }
      }
    }
  });
});
</script>
@endpush
