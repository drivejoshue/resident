@extends('layouts.argon-dashboard')

@section('title','Dispositivos')
@section('page-title','Dispositivos')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-end">
      <form class="row g-2" method="GET" action="{{ route('devices.index') }}">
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
          <label class="form-label text-xs mb-1">Estatus</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">(Todos)</option>
            @foreach(['active'=>'Activo','suspended'=>'Suspendido'] as $v=>$lbl)
              <option value="{{ $v }}" @selected(request('status')===$v)>{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12 col-md-4 d-flex align-items-end">
          <button class="btn btn-sm btn-primary">Filtrar</button>
          <a href="{{ route('devices.index') }}" class="btn btn-sm btn-light ms-2">Limpiar</a>
        </div>
      </form>

      <a href="{{ route('devices.create') }}" class="btn btn-sm btn-success">
        <i class="ni ni-fat-add me-1"></i> Nuevo dispositivo
      </a>
    </div>
  </div>

  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="px-3">Nombre</th>
            <th>Área</th>
            <th>Estatus</th>
            <th>Último visto</th>
            <th class="text-end pe-3">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse($devices as $d)
            <tr>
              <td class="px-3">
                <strong>{{ $d->name }}</strong>
                <div class="text-xs text-muted">
                  ID #{{ $d->id }}
                </div>
              </td>
              <td class="text-sm">{{ $d->area->name ?? '—' }}</td>
              <td>
                <span class="badge {{ $d->status==='active'?'bg-success':'bg-secondary' }}">
                  {{ $d->status==='active' ? 'Activo' : 'Suspendido' }}
                </span>
              </td>
              <td class="text-sm">{{ $d->last_seen_at?->diffForHumans() ?? '—' }}</td>
              <td class="text-end pe-3">
                <a class="btn btn-xs btn-outline-primary" href="{{ route('devices.edit',$d) }}">Editar</a>
                <form action="{{ route('devices.destroy',$d) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('¿Eliminar dispositivo? Esta acción no se puede deshacer.')">
                  @csrf @method('DELETE')
                  <button class="btn btn-xs btn-outline-danger">Eliminar</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No hay dispositivos</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="p-3">
      {{ $devices->links() }}
    </div>
  </div>
</div>
@endsection
