<?php
use App\Models\TenantSetting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('current_tenant_id')) {
    function current_tenant_id(): ?int
    {
        // Usa el helper tenant() si existe, si no cae a auth()->user()->tenant_id
        try {
            if (function_exists('tenant') && tenant()) {
                return tenant()->id;
            }
        } catch (\Throwable $e) {}
        return optional(auth()->user())->tenant_id;
    }
}

/**
 * Obtiene una clave de configuración (string) con prioridad:
 * 1) valor del tenant
 * 2) valor global (tenant_id NULL)
 * 3) $default
 */
if (!function_exists('tsetting')) {
    function tsetting(string $key, $default = null, ?int $tenantId = null)
    {
        $tenantId = $tenantId ?? current_tenant_id();
        $cacheKey = 'tset:' . ($tenantId ?? 'null') . ':' . $key;

        return Cache::remember($cacheKey, 60, function () use ($tenantId, $key, $default) {
            $q = TenantSetting::query()->where('key', $key);

            if (!is_null($tenantId)) {
                $val = (clone $q)->where('tenant_id', $tenantId)->value('value');
                if (!is_null($val)) return $val;
            }

            $global = (clone $q)->whereNull('tenant_id')->value('value');
            return $global ?? $default;
        });
    }
}

if (!function_exists('tsetting_bool')) {
    function tsetting_bool(string $key, bool $default = false, ?int $tenantId = null): bool
    {
        $v = tsetting($key, $default ? '1' : '0', $tenantId);
        if (is_bool($v)) return $v;
        $v = strtolower((string)$v);
        return in_array($v, ['1','true','on','yes','y','si','sí'], true);
    }
}

if (!function_exists('tsetting_int')) {
    function tsetting_int(string $key, int $default = 0, ?int $tenantId = null): int
    {
        $v = tsetting($key, $default, $tenantId);
        return (int) $v;
    }
}

/**
 * Compatibilidad con código existente:
 * Devuelve TODAS las claves como array asociativo para un tenant,
 * combinando globales (tenant_id NULL) + overrides del tenant.
 */
if (!function_exists('settings_for')) {
    function settings_for(?int $tenantId = null): array
    {
        $tenantId = $tenantId ?? current_tenant_id();

        $globals = TenantSetting::query()
            ->whereNull('tenant_id')
            ->pluck('value', 'key')
            ->toArray();

        if (is_null($tenantId)) {
            return $globals;
        }

        $locals = TenantSetting::query()
            ->where('tenant_id', $tenantId)
            ->pluck('value', 'key')
            ->toArray();

        // Tenant sobrescribe global
        return array_replace($globals, $locals);
    }
}
