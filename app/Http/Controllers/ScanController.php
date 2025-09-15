<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credential;
use App\Models\AccessEvent;
use Illuminate\Support\Carbon;

class ScanController extends Controller
{
    public function scan(Request $r)
    {
        $r->validate([
            'code'         => ['required','string','max:26'], // ULID
            'direction'    => ['nullable','in:in,out'],
            'area_id'      => ['nullable','integer'],
            'device_token' => ['nullable','string','max:255'],
        ]);

        // Tenant seguro: usa helper si existe; si no, cae a auth()->user()->tenant_id
        $tenantObj = function_exists('tenant') ? tenant() : null;
        $tenantId  = $tenantObj->id ?? (auth()->user()->tenant_id ?? null);

        $ulid = strtoupper(trim($r->string('code')->toString()));

        // SETTINGS: sin helpers externos. Defaults sólidos para demo/producción.
        // Puedes definir config/scan.php si quieres sobreescribir:
        //   return ['auto_direction_toggle' => true, 'require_device_token' => false];
        $autoToggle = (bool) (config('scan.auto_direction_toggle', true));
        $requireDeviceToken = (bool) (config('scan.require_device_token', false));

        // Token requerido (si está prendido)
        if ($requireDeviceToken && !$r->filled('device_token')) {
            return $this->deny('Falta token de dispositivo.');
        }

        // Buscar credencial por ULID (PK en credentials.id)
        $cred = Credential::with('resident')
            ->where('tenant_id', $tenantId)
            ->where('id', $ulid)
            ->first();

        if (!$cred) {
            $this->logEvent($tenantId, null, null, auth()->id(), $r->area_id, null, 'not_found', 'Credencial no encontrada.');
            return $this->deny('Credencial no encontrada.');
        }

        // 1) Archivadas: no participan en procesos (solo histórico)
        if ((int) $cred->is_archived === 1) {
            $this->logEvent($tenantId, $cred->id, $cred->resident_id, auth()->id(), $r->area_id, null, 'archived', 'Credencial archivada por el usuario.');
            return $this->deny('Credencial archivada/oculta.', $cred);
        }

        // 2) Revocadas
        if (($cred->status ?: 'active') === 'revoked') {
            $this->logEvent($tenantId, $cred->id, $cred->resident_id, auth()->id(), $r->area_id, null, 'revoked', 'Credencial revocada.');
            return $this->deny('Credencial revocada.', $cred);
        }

        // 3) Expirada: si venció, marcar status=expired (por si no corre el EVENT scheduler)
        if (!empty($cred->expires_at) && Carbon::parse($cred->expires_at)->isPast()) {
            if ($cred->status !== 'expired') {
                $cred->forceFill(['status' => 'expired'])->save();
            }
            $this->logEvent($tenantId, $cred->id, $cred->resident_id, auth()->id(), $r->area_id, null, 'expired', 'Credencial expirada.');
            return $this->deny('Credencial expirada.', $cred);
        }

        // 4) Residente inactivo
        if ((optional($cred->resident)->status ?: 'active') !== 'active') {
            $this->logEvent($tenantId, $cred->id, $cred->resident_id, auth()->id(), $r->area_id, null, 'inactive', 'Residente inactivo.');
            return $this->deny('Residente inactivo.', $cred);
        }

        // Determinar dirección
        $direction = $r->input('direction');
        if (!$direction && $autoToggle) {
            $last = AccessEvent::where('tenant_id', $tenantId)
                ->where('credential_id', $cred->id)
                ->orderByDesc('id')->first();
            $direction = $last ? ($last->direction === 'in' ? 'out' : 'in') : 'in';
        }
        if (!$direction) $direction = 'in';

        // Registrar evento OK
        $event = $this->logEvent(
            $tenantId, $cred->id, $cred->resident_id, auth()->id(), $r->area_id, $direction, 'ok', 'Acceso permitido.'
        );

        // Marcar último uso (si quieres vigencia rodante, descomenta expires_at)
        $cred->forceFill([
            'last_used_at' => now(),
            // 'expires_at'    => now()->addDays(30), // <- vigencia rodante opcional
        ])->save();

        return response()->json([
            'ok'        => true,
            'message'   => 'Acceso permitido.',
            'direction' => $direction,
            'resident'  => [
                'id'         => $cred->resident->id,
                'full_name'  => $cred->resident->full_name,
                'unit_label' => $cred->resident->unit_label,
                'photo_url'  => $cred->resident->photo_url ?? null,
            ],
            'credential' => [
                'id'          => $cred->id,      // ULID
                'status'      => $cred->status,
                'expires_at'  => optional($cred->expires_at)->format('Y-m-d H:i:s'),
                'last_used_at'=> optional($cred->last_used_at)->format('Y-m-d H:i:s'),
            ],
            'event_id' => $event->id,
        ]);
    }

    protected function deny(string $msg, Credential $cred = null)
    {
        return response()->json([
            'ok'      => false,
            'message' => $msg,
            'resident' => $cred ? [
                'id'         => $cred->resident->id ?? null,
                'full_name'  => $cred->resident->full_name ?? null,
                'unit_label' => $cred->resident->unit_label ?? null,
                'photo_url'  => $cred->resident->photo_url ?? null,
            ] : null,
            'credential' => $cred ? [
                'id'         => $cred->id,
                'status'     => $cred->status,
                'expires_at' => optional($cred->expires_at)->format('Y-m-d H:i:s'),
            ] : null,
        ]);
    }

    protected function logEvent($tenantId, $credentialId, $residentId, $userId, $areaId, $direction, $result, $message)
    {
        return AccessEvent::create([
            'tenant_id'     => $tenantId,
            'credential_id' => $credentialId,
            'resident_id'   => $residentId,
            'user_id'       => $userId,
            'device_id'     => null,
            'area_id'       => $areaId ?: null,
            'direction'     => $direction,
            'result'        => $result,
            'message'       => $message,
            'scanned_at'    => now(),
            'meta'          => null,
        ]);
    }
}
