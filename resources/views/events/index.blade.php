@extends('layouts.argon-dashboard')

@section('title','Bitácora')
@section('page-title','Bitácora de accesos')

@section('content')
<div class="card">
  <div class="card-header">
    <form class="row g-2 align-items-end" method="GET" action="{{ route('events.index') }}">
      <div class="col-6 col-md-2">
        <label class="form-label text-xs mb-1">Desde</label>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label text-xs mb-1">Hasta</label>
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label text-xs mb-1">Área</label>
        <select name="area_id" class="form-select form-select-sm">
          <option value="">(Todas)</option>
          @foreach($areas as $a)
            <option value="{{ $a->id }}" @selected(request('area_id')==$a->id)>{{ $a->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label text-xs mb-1">Resultado</label>
        <select name="result" class="form-select form-select-sm">
          <option value="">(Todos)</option>
          @foreach(['ok','revoked','expired','inactive','not_found','error'] as $r)
            <option value="{{ $r }}" @selected(request('result')===$r)>{{ $r }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12 col-md-3 d-flex">
        <input type="search" name="s" value="{{ request('s') }}" class="form-control form-control-sm me-2" placeholder="Nombre / Unidad">
        <button class="btn btn-sm btn-primary">Filtrar</button>
      </div>
    </form>
  </div>

  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-secondary text-xxs font-weight-bolder px-3">Fecha</th>
            <th class="text-secondary text-xxs font-weight-bolder">Residente</th>
            <th class="text-secondary text-xxs font-weight-bolder">Unidad</th>
            <th class="text-secondary text-xxs font-weight-bolder">Área</th>
            <th class="text-secondary text-xxs font-weight-bolder">Dirección</th>
            <th class="text-secondary text-xxs font-weight-bolder">Resultado</th>
            <th class="text-secondary text-xxs font-weight-bolder">Dispositivo</th>
            <th class="text-secondary text-xxs font-weight-bolder pe-3">Guardia</th>
          </tr>
        </thead>
        <tbody>
          @forelse($events as $e)
            <tr>
              <td class="px-3 text-sm">{{ optional($e->scanned_at)->format('Y-m-d H:i:s') }}</td>
              <td class="text-sm">{{ $e->resident->full_name ?? '—' }}</td>
              <td class="text-sm">{{ $e->resident->unit_label ?? '—' }}</td>
              <td class="text-sm">{{ $e->area->name ?? '—' }}</td>
              <td>
                <span class="badge bg-secondary">{{ $e->direction ?? '-' }}</span>
              </td>
              <td>
                <span class="badge {{ $e->result==='ok' ? 'bg-success' : 'bg-danger' }}">
                  {{ $e->result }}
                </span>
                @if($e->message)
                  <small class="text-muted ms-1">{{ $e->message }}</small>
                @endif
              </td>
              <td class="text-sm">{{ $e->device->name ?? '—' }}</td>
              <td class="text-sm">{{ $e->guardUser->name ?? '—' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">Sin registros</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">
      {{ $events->links() }}
    </div>
  </div>
</div>
@endsection
