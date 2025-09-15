@php
  $d = $device;
@endphp

<div class="row g-3">
  <div class="col-md-7">
    <label class="form-label">Nombre</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name',$d->name ?? '') }}" required>
    @error('name')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-5">
    <label class="form-label">Área</label>
    <select name="area_id" class="form-select">
      <option value="">(Sin área)</option>
      @foreach($areas as $a)
        <option value="{{ $a->id }}" @selected(old('area_id',$d->area_id ?? null)==$a->id)>{{ $a->name }}</option>
      @endforeach
    </select>
    @error('area_id')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Estatus</label>
    <select name="status" class="form-select">
      @foreach(['active'=>'Activo','suspended'=>'Suspendido'] as $v=>$lbl)
        <option value="{{ $v }}" @selected(old('status',$d->status ?? 'active')===$v)>{{ $lbl }}</option>
      @endforeach
    </select>
  </div>

  {{-- Generación de token en cliente; el controlador hará Hash::make() --}}
  <div class="col-md-8">
    <label class="form-label d-flex align-items-center justify-content-between">
      <span>Token del dispositivo</span>
      <button type="button" class="btn btn-xs btn-outline-primary" onclick="genDeviceToken()">Generar</button>
    </label>
    <div class="input-group">
      <input type="text" id="token" name="token" class="form-control"
             placeholder="No cambiar si no deseas regenerar"
             value="">
      <button class="btn btn-outline-secondary" type="button" onclick="copyToken()">Copiar</button>
    </div>
    <div class="form-text">
      Pega este token en la tablet del guardia. Si regeneras, el anterior dejará de funcionar.
    </div>
    @error('token')<div class="text-danger text-xs mt-1">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <label class="form-label">Notas</label>
    <textarea name="meta[notes]" class="form-control" rows="2">{{ old('meta.notes', data_get($d,'meta.notes')) }}</textarea>
  </div>

  @if(!empty($d))
    <div class="col-12">
      <div class="alert alert-light border">
        <div class="d-flex justify-content-between">
          <div>
            <div class="text-xs text-muted">Último visto</div>
            <strong>{{ $d->last_seen_at?->format('Y-m-d H:i:s') ?? '—' }}</strong>
          </div>
          <div>
            <div class="text-xs text-muted">ID</div>
            <strong>#{{ $d->id }}</strong>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>

@push('scripts')
<script>
function genDeviceToken(){
  const rand = (n=16)=>Array.from(crypto.getRandomValues(new Uint8Array(n))).map(b=>b.toString(16).padStart(2,'0')).join('');
  const tok = 'dev-'+rand(8);
  const el = document.getElementById('token');
  el.value = tok;
  el.focus(); el.select();
}
async function copyToken(){
  const el = document.getElementById('token');
  if(!el.value){ alert('No hay token para copiar'); return; }
  try{
    await navigator.clipboard.writeText(el.value);
    alert('Token copiado.');
  }catch(e){
    el.select(); document.execCommand('copy');
    alert('Token copiado.');
  }
}
</script>
@endpush
