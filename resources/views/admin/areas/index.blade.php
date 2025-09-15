@extends('layouts.argon-dashboard')
@section('title','Áreas')
@section('page-title','Áreas')

@section('content')
<div class="row">
  <div class="col-12">
    @include('partials.alerts')

    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h6 class="mb-0">Listado</h6>
          <small class="text-muted">Tenant: {{ tenant()->name ?? '—' }}</small>
        </div>
        <div class="d-flex gap-2">
          <form method="get" class="d-flex" role="search">
            <input type="search" class="form-control form-control-sm me-2" name="q" value="{{ $q ?? '' }}" placeholder="Buscar área">
            <button class="btn btn-sm btn-outline-primary">Buscar</button>
          </form>
          <a href="{{ route('areas.create') }}" class="btn btn-sm btn-primary">
            <i class="ni ni-fat-add me-1"></i> Nueva área
          </a>
        </div>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-3">Nombre</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tipo</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Activa</th>
                <th class="text-secondary opacity-7"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($areas as $a)
              <tr>
                <td class="px-3 text-sm">{{ $a->name }}</td>
                <td class="text-sm">{{ $a->type ?: '—' }}</td>
                <td class="text-center">
                  <span class="badge {{ $a->active ? 'bg-success' : 'bg-secondary' }}">{{ $a->active ? 'Sí' : 'No' }}</span>
                </td>
                <td class="text-end">
                  <a href="{{ route('areas.edit',$a) }}" class="btn btn-sm btn-secondary">Editar</a>
                  <form action="{{ route('areas.destroy',$a) }}" method="post" class="d-inline" onsubmit="return confirm('¿Eliminar área?')">
                    @csrf @method('delete')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Sin registros</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="p-3">
          {{ $areas->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
