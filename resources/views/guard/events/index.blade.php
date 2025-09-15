@extends('layouts.guard')
@section('title','Bitácora')
@section('page-title','Bitácora')

@section('content')
<div class="card">
  <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
    <h6 class="mb-0"><i class="ni ni-bullet-list-67 me-2"></i> Bitácora de accesos</h6>
    <form method="get" class="row gy-2 gx-2 align-items-center">
      <div class="col-auto">
        <input type="text" name="s" value="{{ request('s') }}" class="form-control form-control-sm"
               placeholder="Buscar residente / unidad">
      </div>
      <div class="col-auto">
        <select name="direction" class="form-select form-select-sm">
          <option value="">Dirección</option>
          <option value="in"  @selected(request('direction')==='in')>Entrada</option>
          <option value="out" @selected(request('direction')==='out')>Salida</option>
        </select>
      </div>
      <div class="col-auto">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
      </div>
      <div class="col-auto">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
      </div>
      <div class="col-auto">
        <button class="btn btn-sm btn-primary"><i class="ni ni-zoom-split-in me-1"></i> Filtrar</button>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Fecha</th>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Residente</th>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Unidad</th>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Dirección</th>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Área</th>
          <th class="text-uppercase text-xxs font-weight-bolder opacity-7">ULID</th>
        </tr>
      </thead>
      <tbody>
        @forelse($events as $ev)
          <tr>
            <td class="text-sm">{{ $ev->created_at->format('Y-m-d H:i') }}</td>
            <td class="text-sm">{{ $ev->resident->full_name ?? '—' }}</td>
            <td class="text-sm text-muted">{{ $ev->resident->unit_label ?? '—' }}</td>
            <td>
              @if($ev->direction === 'in')
                <span class="badge bg-gradient-success">Entrada</span>
              @else
                <span class="badge bg-gradient-dark">Salida</span>
              @endif
            </td>
            <td class="text-sm">{{ $ev->area->name ?? '—' }}</td>
            <td class="text-xs"><code>{{ $ev->credential_id }}</code></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">Sin registros</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="card-footer d-flex justify-content-end">
    {{ $events->withQueryString()->links() }}
  </div>
</div>
@endsection
