<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    @page { size: letter; margin: 15mm; }   /* márgenes de la hoja */
    html, body { height: 100%; }
    * { box-sizing: border-box; }

    /* Centramos vertical/horizontal con tabla (compatible con Dompdf) */
    table.sheet { width: 100%; height: 100%; border-collapse: collapse; }
    td.center { text-align: center; vertical-align: middle; }

    /* Tarjeta vertical */
    .card {
      display: inline-block;
      width: 62mm;           /* ancho tarjeta */
      height: 98mm;          /* alto tarjeta */
      padding: 4mm 4mm 3mm;
      border: 0.4mm solid #e5e7eb;
      border-radius: 3mm;
    }

    .brand   { font: 700 8.5pt/1.2 "DejaVu Sans", Arial, sans-serif; color:#111; }
    .tenant  { font: 400 7pt/1.2  "DejaVu Sans", Arial, sans-serif; color:#6b7280; margin-top: .8mm; }

    .name    { font: 700 12pt/1.2 "DejaVu Sans", Arial, sans-serif; margin: 2mm 0 0; }
    .unit    { font: 400 9pt/1.2  "DejaVu Sans", Arial, sans-serif; color:#6b7280; margin: .6mm 0 1.8mm; }

     .qr { width: 50mm; height: 50mm; margin: 0 auto 2mm; }
  .qr img { width: 50mm; height: 50mm; display:block; }

    .hint {
      font: 400 7pt/1.25 "DejaVu Sans", Arial, sans-serif;
      color:#4b5563; text-align: center; margin-top: 1.2mm;
    }
  </style>
</head>
<body>
  <table class="sheet">
    <tr>
      <td class="center">
        <div class="card">
          <div class="brand">{{ $appName }}</div>
          @if($tenantName)<div class="tenant">{{ $tenantName }}</div>@endif

          <div class="name">{{ $resident->full_name }}</div>
          @if($resident->unit_label)<div class="unit">{{ $resident->unit_label }}</div>@endif

         <div class="qr">
  <img src="{{ $qrDataUri }}" alt="QR">
</div>

          <div class="hint">
            Presenta este código en el acceso. Mantén brillo alto en pantalla.<br>
            No compartas tu código. Si hay problemas, contacta a la administración.
          </div>
        </div>
      </td>
    </tr>
  </table>
</body>
</html>
