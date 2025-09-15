<?php

namespace App\Http\Controllers;

use App\Models\TenantSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $rows = TenantSetting::where('tenant_id', tenant()->id)->get();

        // Construye arreglo anidado: key => value
        $settings = [];
        foreach ($rows as $row) {
            data_set($settings, $row->key, $row->value);
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $input = $request->input('settings', []);

        // Normaliza (checkboxes, números)
        $settings = $this->normalizeSettings($input);

        foreach ($settings as $key => $value) {
            TenantSetting::updateOrCreate(
                ['tenant_id' => tenant()->id, 'key' => $key],
                ['value'     => $value]
            );
        }

        // Si cacheas settings por tenant, limpia aquí:
        // cache()->forget('settings:'.tenant()->id);

        return back()->with('ok', 'Settings guardados.');
    }

    /**
     * Convierte "on" -> true, "0"/"1" -> bool/int cuando aplica,
     * y asegura que algunos campos sean del tipo esperado.
     */
    protected function normalizeSettings(array $settings): array
    {
        // Aplana (key plana => valor) y luego reconstruye al guardar
        $flat = $this->dotArray($settings);

        foreach ($flat as $key => $val) {
            // checkboxes
            if ($val === 'on') $flat[$key] = true;

            // Coerciones específicas (ajusta las que uses)
            if ($key === 'qr.size') {
                $flat[$key] = max(120, min(1000, (int) $val));
            }

            if (in_array($key, [
                'scan.auto_direction_toggle',
                'scan.require_device_token',
                'credentials.auto_issue_on_resident_create',
                'notifications.email_on_denied',
            ], true)) {
                // acepta "on", "1", 1, true
                $flat[$key] = filter_var($val, FILTER_VALIDATE_BOOL);
            }
        }

        return $flat;
    }

    /**
     * Convierte array anidado a claves tipo "a.b.c" => valor
     */
    protected function dotArray(array $array, string $prepend = ''): array
    {
        $results = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $results = array_merge($results, $this->dotArray($value, $prepend.$key.'.'));
            } else {
                $results[$prepend.$key] = $value;
            }
        }
        return $results;
    }
}
