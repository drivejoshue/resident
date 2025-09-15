<div class="card">
  <div class="card-header"><h6 class="mb-0">Datos del área</h6></div>
  <div class="card-body">
    <form method="post" action="{{ $route }}">
      @csrf
      @if($method !== 'post') @method($method) @endif

      <div class="row">
        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input type="text" name="name" class="form-control" value="{{ old('name',$area->name) }}" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Tipo</label>
          <input type="text" name="type" class="form-control" value="{{ old('type',$area->type) }}" placeholder="gate/parking/tower">
        </div>
        <div class="col-md-2 d-flex align-items-end">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="active" value="1" {{ old('active',$area->active) ? 'checked' : '' }}>
            <label class="form-check-label">Activa</label>
          </div>
        </div>
      </div>

      <div class="mt-4">
        <a href="{{ route('areas.index') }}" class="btn btn-light">Cancelar</a>
        <button class="btn btn-primary">Guardar</button>
      </div>
    </form>
  </div>
</div>
