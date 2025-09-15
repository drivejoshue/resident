@extends('layouts.argon-dashboard')

@section('title','Settings')
@section('page-title','Configuración del tenant')

@section('content')
<form action="{{ route('settings.store') }}" method="POST">
  @csrf
  <div class="row">
    <div class="col-12 col-xl-8">
      <div class="card">
        <div class="card-header"><h6 class="mb-0">Escaneo</h6></div>
        <div class="card-body">
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="scan_auto_dir"
              name="settings[scan.auto_direction_toggle]"
              @checked(old('settings.scan.auto_direction_toggle', data_get($settings,'scan.auto_direction_toggle',true)))>
            <label class="form-check-label" for="scan_auto_dir">
              Alternar automáticamente entrada/salida si no se indica
            </label>
          </div>

          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="scan_require_device"
              name="settings[scan.require_device_token]"
              @checked(old('settings.scan.require_device_token', data_get($settings,'scan.require_device_token',false)))>
            <label class="form-check-label" for="scan_require_device">
              Requerir token de dispositivo para registrar evento
            </label>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Tamaño QR (px)</label>
              <input type="number" min="120" max="1000" step="20"
                     name="settings[qr.size]"
                     class="form-control"
                     value="{{ old('settings.qr.size', data_get($settings,'qr.size',600)) }}">
            </div>
            <div class="col-md-8">
              <label class="form-label">Leyenda en tarjeta PDF</label>
              <input type="text" name="settings[pdf.hint]"
                     class="form-control"
                     value="{{ old('settings.pdf.hint', data_get($settings,'pdf.hint','Presenta este código en el acceso.')) }}">
              <div class="form-text">Se muestra abajo del QR.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header"><h6 class="mb-0">Credenciales</h6></div>
        <div class="card-body">
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="auto_issue"
              name="settings[credentials.auto_issue_on_resident_create]"
              @checked(old('settings.credentials.auto_issue_on_resident_create', data_get($settings,'credentials.auto_issue_on_resident_create',true)))>
            <label class="form-check-label" for="auto_issue">
              Crear credencial automáticamente al crear residente
            </label>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header"><h6 class="mb-0">Notificaciones</h6></div>
        <div class="card-body">
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="notif_denied"
              name="settings[notifications.email_on_denied]"
              @checked(old('settings.notifications.email_on_denied', data_get($settings,'notifications.email_on_denied',false)))>
            <label class="form-check-label" for="notif_denied">
              Enviar email a admin cuando se niegue acceso
            </label>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Correo de notificación</label>
              <input type="email" name="settings[notifications.to_email]"
                     class="form-control"
                     value="{{ old('settings.notifications.to_email', data_get($settings,'notifications.to_email','')) }}">
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header"><h6 class="mb-0">Marca</h6></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre de la app</label>
              <input type="text" name="settings[ui.brand_name]"
                     class="form-control"
                     value="{{ old('settings.ui.brand_name', data_get($settings,'ui.brand_name', config('app.name'))) }}">
            </div>
            <div class="col-md-6">
              <label class="form-label">Zona horaria</label>
              <input type="text" name="settings[app.timezone]"
                     class="form-control"
                     value="{{ old('settings.app.timezone', data_get($settings,'app.timezone', tenant()->timezone ?? 'America/Mexico_City')) }}">
            </div>
          </div>
        </div>
      </div>

      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Guardar settings</button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancelar</a>
      </div>
    </div>
  </div>
</form>
@endsection
