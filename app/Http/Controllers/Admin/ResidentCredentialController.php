<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\Credential;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class ResidentCredentialController extends Controller
{
    /**
     * Crea una nueva credencial (QR) para el residente.
     * - Lee días de vigencia desde tenant_settings: credentials.auto_expiry_days (default 30)
     * - Si 'credentials.revoke_older_on_new' = true (default), revoca las activas anteriores
     */
    public function store(Request $request, Resident $resident)
    {
        // Seguridad básica de tenant (si usas multi-tenant)
        $userTenant = optional(Auth::user())->tenant_id;
        if ($resident->tenant_id !== $userTenant) {
            abort(403);
        }

        $tenantId = $resident->tenant_id;

        // Settings por tenant desde tenant_settings
        $expiryDays   = tsetting_int('credentials.auto_expiry_days', 30, $tenantId);
        $revokeOlder  = tsetting_bool('credentials.revoke_older_on_new', true, $tenantId);
        // (Opcional) sólo permitir una activa:
        $singleActive = tsetting_bool('credentials.single_active', true, $tenantId);

        DB::beginTransaction();
        try {
            // Revoca activas vigentes anteriores si aplica
            if ($revokeOlder || $singleActive) {
                Credential::where('tenant_id', $tenantId)
                    ->where('resident_id', $resident->id)
                    ->where('status', 'active')
                    ->update([
                        'status'         => 'revoked',
                        'revoked_at'     => now(),
                        'revoked_by'     => Auth::id(),
                        'revoked_reason' => 'Nueva credencial emitida',
                        'updated_at'     => now(),
                    ]);
            }

            // ULID como PK (26 chars)
            $ulid = Str::ulid()->toString(); // ejemplo: 01H…
            $expiresAt = now()->addDays(max(1, $expiryDays));

            $cred = Credential::create([
                'id'          => $ulid,
                'tenant_id'   => $tenantId,
                'resident_id' => $resident->id,
                'status'      => 'active',
                'expires_at'  => $expiresAt,
                'is_archived' => 0,
            ]);

            DB::commit();

            return back()->with('success', 'Credencial creada: ' . $cred->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', 'No se pudo crear la credencial.');
        }
    }

    /**
     * Revocar credencial
     */
    public function revoke(Request $request, Credential $credential)
    {
        $userTenant = optional(Auth::user())->tenant_id;
        if ($credential->tenant_id !== $userTenant) {
            abort(403);
        }

        if ((int)$credential->is_archived === 1) {
            return back()->with('warning', 'La credencial está archivada.');
        }

        if ($credential->status === 'revoked') {
            return back()->with('info', 'La credencial ya estaba revocada.');
        }

        $credential->forceFill([
            'status'         => 'revoked',
            'revoked_at'     => now(),
            'revoked_by'     => Auth::id(),
            'revoked_reason' => $request->string('reason')->toString() ?: 'Revocada manualmente',
        ])->save();

        return back()->with('success', 'Credencial revocada.');
    }

    /**
     * Activar credencial (si no está expirada ni archivada).
     * Si está configurado 'credentials.single_active', revoca las demás activas del mismo residente.
     */
    public function activate(Request $request, Credential $credential)
    {
        $userTenant = optional(Auth::user())->tenant_id;
        if ($credential->tenant_id !== $userTenant) {
            abort(403);
        }

        if ((int)$credential->is_archived === 1) {
            return back()->with('warning', 'No se puede activar una credencial archivada.');
        }

        // No reactivar si expiró (política de seguridad)
        if ($credential->expires_at && Carbon::parse($credential->expires_at)->isPast()) {
            return back()->with('error', 'La credencial está expirada. Emite una nueva.');
        }

        $tenantId     = $credential->tenant_id;
        $singleActive = tsetting_bool('credentials.single_active', true, $tenantId);
        $expiryDays   = tsetting_int('credentials.auto_expiry_days', 30, $tenantId);

        DB::beginTransaction();
        try {
            if ($singleActive) {
                Credential::where('tenant_id', $tenantId)
                    ->where('resident_id', $credential->resident_id)
                    ->where('id', '!=', $credential->id)
                    ->where('status', 'active')
                    ->update([
                        'status'         => 'revoked',
                        'revoked_at'     => now(),
                        'revoked_by'     => Auth::id(),
                        'revoked_reason' => 'Activación de otra credencial',
                        'updated_at'     => now(),
                    ]);
            }

            // Asegura fecha de expiración
            if (!$credential->expires_at) {
                $credential->expires_at = now()->addDays(max(1, $expiryDays));
            }

            $credential->status = 'active';
            $credential->save();

            DB::commit();
            return back()->with('success', 'Credencial activada.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', 'No se pudo activar la credencial.');
        }
    }
}
