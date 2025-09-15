<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Credential;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CredentialMediaController extends Controller
{
    // SVG directo (sin Imagick)
    public function svg(string $ulid)
    {
        $cred = Credential::where('id',$ulid)->firstOrFail();
        $this->authorizeTenant($cred->tenant_id);

        $svg = QrCode::format('svg')
            ->size(600)         // alta resolución (se escala bien)
            ->margin(0)
            ->generate($ulid);

        return response($svg)->header('Content-Type', 'image/svg+xml');
    }

    // Si intentas PNG y no hay Imagick, te mando al SVG
    public function png(string $ulid)
    {
        try {
            $cred = Credential::where('id',$ulid)->firstOrFail();
            $this->authorizeTenant($cred->tenant_id);

            // Esto requiere Imagick; si no existe lanza excepción:
            $png = QrCode::format('png')->size(600)->margin(0)->generate($ulid);
            return response($png)->header('Content-Type', 'image/png');
        } catch (\Throwable $e) {
            // Fallback limpio a SVG
            return redirect()->route('admin.credential.svg', $ulid);
        }
    }

    // Tu método PDF puede seguir igual; abajo te muestro cómo incrustar SVG
 public function cardPdf(string $ulid)
{
    $cred = \App\Models\Credential::where('id',$ulid)->with('resident')->firstOrFail();
    $this->authorizeTenant($cred->tenant_id);

    // QR en SVG (sin Imagick)
    $qrSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
        ->size(460)->margin(0)->generate($ulid);

    // <- CLAVE: convertir el SVG a data URI para Dompdf
    $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode($qrSvg);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.credentials.card_simple', [
            'resident'   => $cred->resident,
            'qrDataUri'  => $qrDataUri,  // <- usarás esto en la vista
            'appName'    => config('app.name'),
            'tenantName' => tenant()->name ?? '',
        ])
        ->setPaper('letter', 'portrait');

    return $pdf->stream("cred-{$ulid}.pdf");
}


    protected function authorizeTenant($tenantId): void
    {
        abort_if($tenantId !== tenant()->id, 403);
    }
}
