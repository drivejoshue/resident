<div class="row">
  <div class="col-12">
    @include('partials.alerts')
  </div>

  {{-- Tarjeta estilo "profile" a la izquierda --}}
  <div class="col-12 col-xl-4">
    <div class="card card-profile">
      <img src="{{ asset('argon/img/bg-profile.jpg') }}" class="card-img-top" alt="bg">
      <div class="row justify-content-center">
        <div class="col-4 order-lg-2">
          <div class="mt-n4 mt-lg-n6 mb-4">
            <img id="photoPreview" src="{{ $resident->photo_url ?? asset('argon/img/team-2.jpg') }}" class="rounded-circle img-fluid border border-2 border-white">
          </div>
        </div>
      </div>
      <div class="card-body pt-0 text-center">
        <h5 class="mb-0">{{ old('full_name',$resident->full_name) ?: 'Nuevo Residente' }}</h5>
        <p class="text-sm text-secondary mb-0">{{ old('unit_label',$resident->unit_label) ?: 'Unidad' }}</p>
      </div>
    </div>
@php
  $activeCred = isset($resident->id)
    ? $resident->credentials()->where('status','active')->latest('issued_at')->first()
    : null;
@endphp

@if($activeCred)
  <div class="card mt-4">
    <div class="card-header">
      <h6 class="mb-0">QR actual</h6>
    </div>

    <div class="card-body text-center">
      <img src="{{ route('admin.credential.svg',$activeCred->id) }}" alt="QR"
           class="img-fluid" style="max-width:240px">
      <div class="mt-2 small text-muted">
        ULID: <code>{{ $activeCred->id }}</code>
      </div>
    </div>

    {{-- Acciones: SIEMPRE dentro del card y responsivas --}}
    <div class="px-3 pb-3">
      <div class="d-flex flex-wrap gap-2 justify-content-center">
        <a class="btn btn-sm btn-outline-primary"
           target="_blank"
           href="{{ route('admin.credential.svg',$activeCred->id) }}">
          Ver SVG
        </a>

        <a class="btn btn-sm btn-outline-dark"
           target="_blank"
           href="{{ route('admin.credential.card',$activeCred->id) }}">
          Tarjeta PDF
        </a>

        <a class="btn btn-sm btn-outline-secondary"
           href="{{ route('admin.credential.svg',$activeCred->id) }}"
           download="qr-{{ $activeCred->id }}.svg">
          Descargar
        </a>

        {{-- Split button: compartir (Web Share) + menú de opciones --}}
        <div class="btn-group">
          <button type="button"
                  class="btn btn-sm btn-success"
                  onclick="shareQr('{{ $activeCred->id }}', this)">
            <i class="fa fa-share-nodes me-1"></i> Compartir
          </button>
          <button type="button"
                  id="shareToggle-{{ $activeCred->id }}"
                  class="btn btn-sm btn-success dropdown-toggle dropdown-toggle-split"
                  data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Abrir opciones</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            @php $shareUrl = route('admin.credential.svg',$activeCred->id); @endphp
            <li>
              <a class="dropdown-item"
                 target="_blank"
                 href="https://wa.me/?text={{ urlencode('Tu código de acceso: '.$shareUrl) }}">
                WhatsApp
              </a>
            </li>
            <li>
              <a class="dropdown-item"
                 href="mailto:?subject={{ rawurlencode('QR de acceso') }}&body={{ rawurlencode('Tu código de acceso: '.$shareUrl) }}">
                Email
              </a>
            </li>
           
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" target="_blank" href="{{ $shareUrl }}">
                Abrir SVG
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
@else
  <div class="card mt-4">
    <div class="card-body text-center">
      <p class="text-muted mb-2">Este residente aún no tiene credencial activa.</p>
      @isset($resident->id)
      <form action="{{ route('residents.credentials.store', $resident) }}" method="post">
        @csrf
        <button class="btn btn-sm btn-primary">
          <i class="ni ni-single-copy-04 me-1"></i> Crear credencial (QR)
        </button>
      </form>
      @endisset
    </div>
  </div>
@endif


  </div>

  <div class="col-12 col-xl-8">
    <div class="card">
      <div class="card-header"><h6 class="mb-0">Datos del residente</h6></div>
      <div class="card-body">
        <form method="post" action="{{ $route }}" enctype="multipart/form-data">
          @csrf
          @if($method !== 'post') @method($method) @endif

          <div class="row">
            <div class="col-md-8">
              <label class="form-label">Nombre completo</label>
              <input type="text" name="full_name" class="form-control" value="{{ old('full_name',$resident->full_name) }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Unidad</label>
              <input type="text" name="unit_label" class="form-control" value="{{ old('unit_label',$resident->unit_label) }}" placeholder="A-101">
            </div>

            <div class="col-md-6 mt-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="{{ old('email',$resident->email) }}">
            </div>
            <div class="col-md-6 mt-3">
              <label class="form-label">Teléfono</label>
              <input type="text" name="phone" class="form-control" value="{{ old('phone',$resident->phone) }}">
            </div>

            <div class="col-md-6 mt-3">
              <label class="form-label">Estatus</label>
              <select name="status" class="form-select">
                <option value="active"   {{ old('status',$resident->status) === 'active' ? 'selected' : '' }}>Activo</option>
                <option value="inactive" {{ old('status',$resident->status) === 'inactive' ? 'selected' : '' }}>Inactivo</option>
              </select>
            </div>

            <div class="col-md-6 mt-3">
              <label class="form-label">Fotografía</label>
              <input type="file" name="photo" accept="image/*" class="form-control" onchange="previewPhoto(event)">
              <div class="form-text">JPG/PNG/WEBP hasta 2MB.</div>
            </div>
          </div>

          <div class="mt-4">
            <a href="{{ route('residents.index') }}" class="btn btn-light">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
          </div>
        </form>
      </div>
    </div>





    {{-- Bloque de credenciales (QR) --}}
    @isset($resident->id)
    <div class="card mt-4">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h6 class="mb-0">Credenciales (QR)</h6>
        <form action="{{ route('residents.credentials.store', $resident) }}" method="post" onsubmit="return confirm('¿Crear nueva credencial? Se revocarán activas si está configurado.')">
          @csrf
          <button class="btn btn-sm btn-primary"><i class="ni ni-single-copy-04 me-1"></i> Crear credencial (QR)</button>
        </form>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs text-uppercase opacity-7 px-3">ULID</th>
                <th class="text-secondary text-xxs text-uppercase opacity-7">Estatus</th>
                <th class="text-secondary text-xxs text-uppercase opacity-7">Emitida</th>
                <th class="text-secondary text-xxs text-uppercase opacity-7">Vence</th>
                <th class="text-secondary text-xxs text-uppercase opacity-7">Último uso</th>
                <th class="text-secondary opacity-7"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($resident->credentials()->orderByDesc('created_at')->get() as $c)
              <tr>
                <td class="px-3"><code>{{ $c->id }}</code></td>
                <td>
                  <span class="badge {{ $c->status === 'active' ? 'bg-success' : ($c->status === 'revoked' ? 'bg-secondary' : 'bg-warning') }}">{{ $c->status }}</span>
                </td>
                <td class="text-sm">{{ $c->issued_at?->format('Y-m-d H:i') ?? '—' }}</td>
                <td class="text-sm">{{ $c->expires_at?->format('Y-m-d') ?? '—' }}</td>
                <td class="text-sm">{{ $c->last_used_at?->diffForHumans() ?? '—' }}</td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-primary" target="_blank" href="{{ route('admin.credential.svg', $c->id) }}">Ver QR</a>
                  <a class="btn btn-sm btn-outline-dark" target="_blank" href="{{ route('admin.credential.card', $c->id) }}">Tarjeta PDF</a>

                  @if($c->status !== 'active')
                    <form action="{{ route('credentials.activate', $c) }}" method="post" class="d-inline">
                      @csrf
                      <button class="btn btn-sm btn-success" {{ ($c->expires_at && $c->expires_at->isPast()) ? 'disabled' : '' }}>Activar</button>
                    </form>
                  @endif
                  @if($c->status !== 'revoked')
                    <form action="{{ route('credentials.revoke', $c) }}" method="post" class="d-inline" onsubmit="return confirm('¿Revocar credencial?')">
                      @csrf
                      <button class="btn btn-sm btn-outline-danger">Revocar</button>
                    </form>
                  @endif
                </td>
              </tr>
              @empty
              <tr><td colspan="6" class="text-center text-muted py-4">Sin credenciales aún</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endisset
  </div>
</div>

@push('scripts')
<script>
  async function shareQr(ulid) {
  // Ruta al SVG (misma que “Ver SVG”)
  const url = "{{ route('admin.credential.svg', ':ULID') }}".replace(':ULID', ulid);

  try {
    // 1) ¿Se puede compartir archivos? (lo mejor para WhatsApp)
    if (navigator.canShare) {
      // Descargamos el SVG y lo compartimos como archivo
      const res  = await fetch(url, { credentials: 'include' });
      const blob = await res.blob(); // image/svg+xml
      const file = new File([blob], `qr-${ulid}.svg`, { type: blob.type || 'image/svg+xml' });

      if (navigator.canShare({ files: [file] })) {
        await navigator.share({
          files: [file],
          title: 'QR de acceso',
          text: 'Tu código de acceso'
        });
        return;
      }
    }

    // 2) Si no hay compartir de archivos pero sí Web Share, comparte el enlace
    if (navigator.share) {
      await navigator.share({
        title: 'QR de acceso',
        text: 'Tu código de acceso',
        url
      });
      return;
    }

    // 3) Fallback: copia enlace y abre en nueva pestaña
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(url);
      alert('Enlace copiado. Pégalo en WhatsApp u otra app.');
    }
    window.open(url, '_blank');
  } catch (err) {
    console.error(err);
    // Último recurso: abre el SVG
    window.open(url, '_blank');
  }
}
function previewPhoto(e){
  const [file] = e.target.files || [];
  if(!file) return;
  const img = document.getElementById('photoPreview');
  img.src = URL.createObjectURL(file);
}
</script>
@endpush
