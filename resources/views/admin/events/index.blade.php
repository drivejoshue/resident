@extends('layouts.argon-dashboard')

@section('title','Bitácora')
@section('page-title','Bitácora')

@section('content')
@push('head')
<style>
  /* Unifica aspecto del date y dejamos el icono del input-group */
  input[type="date"] {
    position: relative;
    border-radius: .65rem !important; /* igual que rounded-3 */
  }
  /* Oculta el calendario nativo y hace clickeable todo el input */
  input[type="date"]::-webkit-calendar-picker-indicator{
    opacity:0;
    position:absolute;
    left:0; top:0; right:0; bottom:0;
    width:auto; height:auto;
    cursor:pointer;
  }
  input[type="date"]::-webkit-inner-spin-button { display: none; }
  input[type="date"]::-webkit-clear-button { display: none; }
</style>
@endpush

<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h6 class="mb-0">Eventos de Acceso</h6>
          <span class="text-sm text-secondary">Entradas/Salidas registradas</span>
        </div>
        <i class="fa-solid fa-list-ul text-secondary"></i>
      </div>

      <div class="card-body pb-0">
        {{-- Filtros --}}
      <form method="GET" class="row g-2 align-items-end">
  <div class="col-lg-3 col-md-6">
    <label class="form-label text-xs mb-1">Buscar</label>
    <input type="text" name="s" value="{{ request('s') }}" class="form-control rounded-3" placeholder="Nombre o unidad…">
  </div>

  <div class="col-lg-2 col-md-6">
    <label class="form-label text-xs mb-1">Dirección</label>
    <select name="direction" class="form-select rounded-3">
      <option value="">Todas</option>
      <option value="in"  @selected(request('direction')==='in')>Entrada</option>
      <option value="out" @selected(request('direction')==='out')>Salida</option>
    </select>
  </div>

  <div class="col-lg-2 col-md-6">
    <label class="form-label text-xs mb-1">Desde</label>
    <div class="input-group input-group-sm">
      <input type="date" name="from" value="{{ request('from') }}" class="form-control rounded-start-3 pe-5">
      <span class="input-group-text rounded-end-3">
        <i class="fa-regular fa-calendar"></i>
      </span>
    </div>
  </div>

  <div class="col-lg-2 col-md-6">
    <label class="form-label text-xs mb-1">Hasta</label>
    <div class="input-group input-group-sm">
      <input type="date" name="to" value="{{ request('to') }}" class="form-control rounded-start-3 pe-5">
      <span class="input-group-text rounded-end-3">
        <i class="fa-regular fa-calendar"></i>
      </span>
    </div>
  </div>

  <div class="col-lg-3 col-md-12 text-end">
    <button class="btn btn-primary btn-sm px-4"><i class="fa-solid fa-filter me-1"></i> Filtrar</button>
    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
  </div>
</form>

      </div>

      <div class="table-responsive">
        <table class="table align-items-center mb-0">
          <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Fecha</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Residente</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Unidad</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Área</th>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Dirección</th>
          </tr>
          </thead>
          <tbody>
          @forelse ($events as $ev)
            <tr>
              <td>
                <span class="text-xs font-weight-bold">
                  {{ $ev->created_at?->format('Y-m-d H:i') }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-xs me-2">
                    @php $photo = $ev->resident?->photo_path; @endphp
                    <img src="{{ $photo ? asset($photo) : asset('argon/img/team-1.jpg') }}"
                         class="border-radius-sm" alt="photo">
                  </div>
                  <span class="text-xs">{{ $ev->resident?->full_name ?? '—' }}</span>
                </div>
              </td>
              <td><span class="text-xs">{{ $ev->resident?->unit_label ?? '—' }}</span></td>
              <td><span class="text-xs">{{ $ev->area?->name ?? '—' }}</span></td>
              <td>
                @if ($ev->direction === 'in')
                  <span class="badge bg-gradient-success">Entrada</span>
                @elseif ($ev->direction === 'out')
                  <span class="badge bg-gradient-danger">Salida</span>
                @else
                  <span class="badge bg-secondary">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-secondary text-sm py-4">
                No hay eventos con los filtros aplicados.
              </td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>

      @if ($events->hasPages())
        <div class="card-footer d-flex justify-content-end">
          {{ $events->withQueryString()->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
