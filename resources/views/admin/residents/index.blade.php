@extends('layouts.argon-dashboard')
@section('title','Residentes')
@section('page-title','Residentes')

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
            <input type="search" class="form-control form-control-sm me-2" name="q" value="{{ $q ?? '' }}" placeholder="Buscar nombre/email/unidad">
            <button class="btn btn-sm btn-outline-primary">Buscar</button>
          </form>
          <a href="{{ route('residents.create') }}" class="btn btn-sm btn-primary">
            <i class="ni ni-fat-add me-1"></i> Nuevo residente
          </a>
        </div>
      </div>

      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 px-3">Residente</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Teléfono</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Unidad</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Estatus</th>
                <th class="text-secondary opacity-7"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($residents as $r)
              <tr>
                <td class="px-3">
                  <div class="d-flex align-items-center">
                    <img src="{{ $r->photo_url }}" class="avatar avatar-sm me-3 border-radius-lg" alt="foto">
                    <div class="d-flex flex-column">
                      <h6 class="mb-0 text-sm">{{ $r->full_name }}</h6>
                      <p class="text-xs text-secondary mb-0">ID #{{ $r->id }}</p>
                    </div>
                  </div>
                </td>
                <td class="text-sm">{{ $r->email ?: '—' }}</td>
                <td class="text-sm">{{ $r->phone ?: '—' }}</td>
                <td class="text-sm">{{ $r->unit_label ?: '—' }}</td>
                <td class="text-center">
                  <span class="badge {{ $r->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $r->status }}</span>
                </td>
                <td class="text-end">
                  <a href="{{ route('residents.edit',$r) }}" class="btn btn-sm btn-secondary">Editar</a>
                  <form action="{{ route('residents.destroy',$r) }}" method="post" class="d-inline" onsubmit="return confirm('¿Eliminar residente?')">
                    @csrf @method('delete')
                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                  </form>
                </td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">Sin registros</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="p-3">{{ $residents->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
