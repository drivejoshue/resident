{{-- resources/views/guard/scan.blade.php --}}
@extends('layouts.guard')

@section('title','Escanear QR')
@section('page-title','Escanear')

@section('content')
<div class="row g-4">
  <div class="col-12 col-lg-7">
    <div class="card card-tight">
      <div class="card-header d-flex align-items-center justify-content-between">
        <div>
          <h6 class="mb-0"><i class="ni ni-camera-compact me-2"></i>Escáner QR</h6>
          <small class="text-muted">Apunta al código y espera el resultado.</small>
        </div>
        <div class="d-flex gap-2">
          <button id="btnStart" class="btn btn-primary btn-compact"><i class="fa-solid fa-play me-1"></i> Iniciar</button>
          <button id="btnStop"  class="btn btn-light btn-compact"><i class="fa-solid fa-stop me-1"></i> Detener</button>
        </div>
      </div>

      <div class="card-body">
        {{-- Contenedor del escáner con look tipo Android --}}
        <div class="position-relative rounded overflow-hidden bg-black" style="aspect-ratio:3/4">
          <div id="reader" class="w-100 h-100"></div>

          {{-- Marco de enfoque y máscara oscura --}}
          <div class="position-absolute top-50 start-50 translate-middle"
               style="width:72%;height:72%;box-shadow:0 0 0 9999px rgba(0,0,0,.35);border-radius:14px;border:3px solid rgba(255,255,255,.9);">
          </div>

          {{-- Estado “pausado / leído” --}}
          <div id="pausedOverlay" class="position-absolute top-0 start-0 w-100 h-100 d-none"
               style="background:rgba(0,200,83,.18);backdrop-filter:saturate(150%) blur(1px);">
            <div class="position-absolute top-50 start-50 translate-middle text-white text-center">
              <div class="fs-4 fw-bold mb-1">Código leído</div>
              <div class="small opacity-75">Toca “Nueva lectura” para continuar</div>
            </div>
          </div>

          {{-- Controles flotantes (tipo FAB) --}}
          <div class="position-absolute bottom-0 end-0 p-3 d-flex flex-column gap-2">
            <button id="btnFlip"  class="btn btn-light rounded-circle shadow" style="width:48px;height:48px" title="Cambiar cámara">
              <i class="fa-solid fa-camera-rotate"></i>
            </button>
            <button id="btnTorch" class="btn btn-light rounded-circle shadow" style="width:48px;height:48px" title="Linterna">
              <i class="fa-solid fa-bolt"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Panel lateral: búsqueda y tips --}}
  <div class="col-12 col-lg-5">
    <div class="card card-tight">
      <div class="card-body">
        <label class="form-label">Buscar residente</label>
        <div class="input-group">
          <input type="text" id="searchInput" class="form-control" placeholder="Ej. Juan Pérez o A-204">
          <button class="btn btn-outline-primary" id="btnSearch">
            <i class="fa fa-search me-1"></i> Buscar
          </button>
        </div>
        {{-- Solo un contenedor de resultados (el anterior estaba duplicado) --}}
        <div id="searchResults" class="list-group mt-2" style="max-height: 260px; overflow:auto;"></div>

        {{-- Token de dispositivo (si tu instalación lo usa) --}}
        <label class="form-label mt-3 d-flex justify-content-between">
          <span>Token del dispositivo (opcional)</span>
          <button type="button" class="btn btn-xs btn-outline-primary" id="btnSaveToken">
            <i class="ni ni-folder-17 me-1"></i> Guardar
          </button>
        </label>
        <input type="password" id="deviceToken" class="form-control" placeholder="Pega el token de este dispositivo">
        <div class="form-text">Se guarda localmente en este navegador.</div>
      </div>
    </div>

    <div class="card mt-4 card-tight">
      <div class="card-body">
        <h6 class="mb-3"><i class="ni ni-single-copy-04 me-2"></i>Consejos</h6>
        <ul class="list-group list-group-flush">
          <li class="list-group-item px-0">Alinea el QR dentro del marco y espera el sonido.</li>
          <li class="list-group-item px-0">Usa la linterna si el ambiente es oscuro.</li>
          <li class="list-group-item px-0">También puedes buscar al residente por nombre.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

{{-- MODAL: Resultado sobre la cámara --}}
<div class="modal fade" id="scanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title"><i class="ni ni-badge me-2"></i>Resultado</h6>
        <span id="resultBadge" class="badge bg-secondary ms-2">—</span>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-center gap-3">
          <img id="resPhoto" src="{{ asset('argon/img/team-2.jpg') }}" class="rounded-circle border" width="72" height="72" alt="Foto">
          <div>
            <div id="resName" class="fw-bold">—</div>
            <div id="resUnit" class="text-sm text-muted">—</div>
            <div class="text-xs text-muted">ULID: <code id="resUlid">—</code></div>
          </div>
        </div>

        {{-- Selector de dirección (solo si !autoToggle) --}}
        @if(!$autoToggle)
          <div class="mt-3">
            <label class="form-label mb-1">Dirección</label>
            <div class="btn-group" role="group" aria-label="Dirección">
              <input type="radio" class="btn-check" name="dirRadio" id="dirIn" autocomplete="off" checked>
              <label class="btn btn-outline-primary" for="dirIn"><i class="ni ni-bold-up me-1"></i>Entrada</label>

              <input type="radio" class="btn-check" name="dirRadio" id="dirOut" autocomplete="off">
              <label class="btn btn-outline-dark" for="dirOut"><i class="ni ni-bold-down me-1"></i>Salida</label>
            </div>
          </div>
        @endif

        <div id="resMessage" class="mt-3 text-sm"></div>
      </div>
      <div class="modal-footer">
        @if(!$autoToggle)
          <button id="btnForceIn"  class="btn btn-outline-primary"><i class="ni ni-bold-up me-1"></i> Registrar entrada</button>
          <button id="btnForceOut" class="btn btn-outline-dark"><i class="ni ni-bold-down me-1"></i> Registrar salida</button>
        @endif
        <a class="btn btn-light" href="{{ route('guard.events.index') }}"><i class="ni ni-bullet-list-67 me-1"></i> Bitácora</a>
        <button id="btnNewScan" class="btn btn-success"><i class="fa-solid fa-qrcode me-1"></i> Nueva lectura</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" defer></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const csrf      = document.querySelector('meta[name="csrf-token"]').content;
  const endpoint  = @json(route('api.scan'));
  const autoToggle= @json($autoToggle);
  const requireDeviceToken = @json($requireDeviceToken);
  const SEARCH_URL = @json(route('api.residents.search'));

  // UI base
  const readerBox = document.getElementById('reader');
  const btnStart  = document.getElementById('btnStart');
  const btnStop   = document.getElementById('btnStop');
  const btnFlip   = document.getElementById('btnFlip');
  const btnTorch  = document.getElementById('btnTorch');

  // Modal + campos
  const modalEl   = document.getElementById('scanModal');
  const resultBadge = document.getElementById('resultBadge');
  const resName   = document.getElementById('resName');
  const resUnit   = document.getElementById('resUnit');
  const resUlid   = document.getElementById('resUlid');
  const resMsg    = document.getElementById('resMessage');
  const resPhoto  = document.getElementById('resPhoto');
  const btnNewScan= document.getElementById('btnNewScan');
  const btnForceIn= document.getElementById('btnForceIn');
  const btnForceOut= document.getElementById('btnForceOut');
  const dirIn     = document.getElementById('dirIn');
  const dirOut    = document.getElementById('dirOut');

  // Token / búsqueda
  const tokenInp  = document.getElementById('deviceToken');
  const btnSaveToken = document.getElementById('btnSaveToken');
  const searchInput   = document.getElementById('searchInput');
  const btnSearch     = document.getElementById('btnSearch');
  const searchResults = document.getElementById('searchResults');

  // Estado
  let scanner = null;
  let currentCamId = null;
  let track = null;      // video track para linterna
  let paused = false;
  let locked = false;
  let lastCode = null;   // ULID extraído

  tokenInp.value = localStorage.getItem('deviceToken') || '';

  function toast(text){
    const el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-dark border-0 position-fixed bottom-0 end-0 m-3';
    el.innerHTML = `<div class="d-flex"><div class="toast-body">${text}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    document.body.appendChild(el);
    const t = new bootstrap.Toast(el); t.show(); setTimeout(()=>el.remove(), 3500);
  }

  const vibrate = ()=> navigator.vibrate?.(80);
  const beep = () => { try{
    const ctx = new (window.AudioContext||window.webkitAudioContext)();
    const o=ctx.createOscillator(), g=ctx.createGain(); o.connect(g); g.connect(ctx.destination);
    o.type='sine'; o.frequency.value=880; g.gain.value=.06; o.start();
    setTimeout(()=>{o.stop();ctx.close()},130);
  }catch{} };

  function ensureScanner(){
    if (!scanner) scanner = new Html5Qrcode("reader", { verbose:false });
    return scanner;
  }

  function hookTrackFromVideo(){
    const v = readerBox.querySelector('video');
    track = v?.srcObject?.getVideoTracks?.()[0] || null;
  }

  async function start(camId=null){
    try{
      ensureScanner();
      if (scanner.isScanning && paused) { await scanner.resume(); paused=false; setTimeout(hookTrackFromVideo,150); return; }
      if (scanner.isScanning) return;

      const cams = await Html5Qrcode.getCameras();
      if (!cams.length) throw { name:'NotFoundError' };
      currentCamId = camId || cams.find(c=>/back|rear|environment/i.test(c.label))?.id || cams[0].id;

      await scanner.start(currentCamId, { fps:10, qrbox:{width:280,height:280} }, onScanSuccess, ()=>{});
      setTimeout(hookTrackFromVideo, 200);
      paused=false; locked=false;
    }catch(e){
      let msg='No se pudo iniciar la cámara.';
      if(e?.name==='NotAllowedError') msg='Permiso denegado. Autoriza la cámara.';
      else if(e?.name==='NotReadableError') msg='La cámara está en uso por otra app.';
      else if(e?.name==='NotFoundError') msg='No se detectaron cámaras.';
      alert(msg);
    }
  }
  async function stop(){ try{ if(scanner?.isScanning) await scanner.stop(); } finally{ track=null; paused=false; locked=false; } }

  function ulidFrom(text){
    const m = (text||'').match(/[0-9A-HJKMNP-TV-Z]{26}/i);
    return m ? m[0].toUpperCase() : null;
  }

  function fillPreview({resident=null, credential_ulid=null}){
    resultBadge.className = 'badge bg-secondary ms-2';
    resultBadge.textContent = 'PENDIENTE';
    resName.textContent = resident?.full_name || '—';
    resUnit.textContent = resident?.unit_label || '—';
    resUlid.textContent = credential_ulid || (lastCode || '—');
    resMsg.textContent  = 'Confirma y registra.';
    if (resident?.photo_url) resPhoto.src = resident.photo_url;
  }

  function showFinal(data){
    resultBadge.classList.remove('bg-secondary','bg-danger','bg-success');
    if (data.ok) { resultBadge.classList.add('bg-success'); resultBadge.textContent='ACCESO PERMITIDO'; }
    else         { resultBadge.classList.add('bg-danger');  resultBadge.textContent='ACCESO DENEGADO'; }

    resName.textContent = data?.resident?.full_name || resName.textContent;
    resUnit.textContent = data?.resident?.unit_label || resUnit.textContent;
     resUlid.textContent = data?.credential?.id || resUlid.textContent;
    resMsg.textContent  = data?.message || resMsg.textContent;

    if (data?.resident?.photo_url) resPhoto.src = data.resident.photo_url;
  }

  function openModal(){ bootstrap.Modal.getOrCreateInstance(modalEl).show(); }

  async function handleCode(code){
    lastCode = code;
    if (!lastCode) {
      showFinal({ ok:false, message:'Código inválido. No se encontró ULID.' });
      openModal();
      return;
    }
    if (autoToggle) {
      const data = await createEvent({ code:lastCode, direction:null });
      showFinal(data); openModal();
    } else {
      // Solo preview, el guardia elige dirección o usa botones
      fillPreview({ credential_ulid:lastCode });
      openModal();
    }
  }

  async function onScanSuccess(text){
    if (locked) return;
    locked = true; paused = true;
    await scanner.pause(true);
    vibrate(); beep();
    const code = ulidFrom(text);
    await handleCode(code);
  }

  async function createEvent({ code, direction, area_id=null }){
    const payload = {
      code: (code||'').trim(),
      direction: direction || null,
      area_id: area_id,
      device_token: localStorage.getItem('deviceToken') || null,
    };

    if (requireDeviceToken && !payload.device_token)
      return { ok:false, message:'Este dispositivo requiere token. Guárdalo antes.' };

    try{
      const resp = await fetch(endpoint, {
        method:'POST',
        headers:{
          'Content-Type':'application/json',
          'X-CSRF-TOKEN': csrf,
          'X-Requested-With': 'XMLHttpRequest',
          'X-Device-Token': payload.device_token || '',
        },
        body: JSON.stringify(payload)
      });
      return await resp.json();
    }catch{
      return { ok:false, message:'Error de red o del servidor.' };
    }
  }

  // Modal: Nueva lectura → resume
  btnNewScan.addEventListener('click', async ()=>{
    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
    paused = false; locked = false;
    if (scanner?.isScanning) await scanner.resume();
  });

  // Botones manuales (cuando !autoToggle)
  btnForceIn?.addEventListener('click', async ()=>{
    if (!lastCode) return;
    const data = await createEvent({ code:lastCode, direction:'in' });
    showFinal(data);
  });
  btnForceOut?.addEventListener('click', async ()=>{
    if (!lastCode) return;
    const data = await createEvent({ code:lastCode, direction:'out' });
    showFinal(data);
  });

  // Búsqueda por nombre/unidad
  let sAbort=null, sTimer=null;
  async function doSearch(){
    const q = (searchInput.value||'').trim();
    searchResults.innerHTML = '';
    if (q.length < 2) {
      searchResults.innerHTML = '<div class="list-group-item small text-muted">Escribe al menos 2 caracteres…</div>';
      return;
    }

    btnSearch?.setAttribute('disabled','true');
    const old = btnSearch?.innerHTML;
    btnSearch && (btnSearch.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Buscando…');

    sAbort?.abort(); sAbort = new AbortController();
    try{
      const r = await fetch(`${SEARCH_URL}?s=${encodeURIComponent(q)}`, { signal:sAbort.signal });
      const data = await r.json();
      const items = data?.items || [];

      if (!items.length) {
        searchResults.innerHTML = '<div class="list-group-item small text-muted">Sin resultados</div>';
        return;
      }

      for (const row of items) {
        const a = document.createElement('a');
        a.href='#';
        a.className='list-group-item list-group-item-action d-flex align-items-center gap-3';
        const photo = row.photo_url ?? @json(asset('argon/img/team-2.jpg'));
        a.innerHTML = `
          <img src="${photo}" class="rounded-circle border" width="40" height="40" alt="">
          <div class="flex-grow-1">
            <div class="fw-semibold">${row.full_name}</div>
            <div class="text-xs text-muted">${row.unit_label ?? ''}</div>
          </div>
          <span class="badge ${row.credential_ulid ? 'bg-light text-dark' : 'bg-secondary'}">
            ${row.credential_ulid ? 'Con credencial' : 'Sin credencial'}
          </span>
        `;
        a.addEventListener('click', async (ev)=>{
          ev.preventDefault();
          if (!row.credential_ulid) { toast('El residente no tiene credencial activa.'); return; }
          // Mostrar exactamente el mismo popup que el escaneo:
          fillPreview({ resident:row, credential_ulid: row.credential_ulid });
          await handleCode(row.credential_ulid); // respeta autoToggle o modo manual
        });
        searchResults.appendChild(a);
      }
    } catch(e) {
      searchResults.innerHTML = '<div class="list-group-item text-danger small">Error en la búsqueda.</div>';
    } finally {
      btnSearch?.removeAttribute('disabled');
      if (btnSearch) btnSearch.innerHTML = old || '<i class="fa fa-search me-1"></i> Buscar';
    }
  }
  btnSearch?.addEventListener('click', doSearch);
  searchInput?.addEventListener('keydown', (e) => { if (e.key === 'Enter') doSearch(); });
  searchInput?.addEventListener('input', () => { clearTimeout(sTimer); sTimer = setTimeout(doSearch, 260); });

  // Cámara: iniciar / detener / voltear / linterna
  btnStart.addEventListener('click', ()=> start(currentCamId));
  btnStop .addEventListener('click',  stop);
  btnFlip ?.addEventListener('click', async ()=>{
    try{
      const cams = await Html5Qrcode.getCameras();
      if (!cams.length) return;
      const idx = Math.max(0, cams.findIndex(c=>c.id===currentCamId));
      const next = cams[(idx+1)%cams.length].id;
      await stop(); start(next);
    }catch{}
  });
  btnTorch?.addEventListener('click', async ()=>{
    if (!track) { toast('Inicia la cámara para usar la linterna'); return; }
    const caps = track.getCapabilities?.() || {};
    if (!('torch' in caps)) { toast('Este dispositivo no soporta linterna'); return; }
    const isOn = track.getConstraints()?.advanced?.some?.(a=>a.torch) || false;
    try { await track.applyConstraints({ advanced:[{ torch: !isOn }] }); }
    catch { toast('No se pudo alternar la linterna'); }
  });

  // Guardar token de dispositivo
  btnSaveToken?.addEventListener('click', () => {
    localStorage.setItem('deviceToken', tokenInp.value || ''); toast('Token guardado');
  });
});
</script>
@endpush
