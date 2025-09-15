<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\TenantSetting;

class GuardScanPage extends Controller
{
    public function __invoke()
    {
        $tenantId = tenant()->id;

        // Carga settings
        $rows = \App\Models\TenantSetting::where('tenant_id', $tenantId)->get();
        $settings = [];
        foreach ($rows as $row) data_set($settings, $row->key, $row->value);

        $autoToggle = (bool) data_get($settings, 'scan.auto_direction_toggle', true);
        $requireDeviceToken = (bool) data_get($settings, 'scan.require_device_token', false);

        $areas = Area::where('tenant_id', $tenantId)->where('active', true)->orderBy('name')->get();

       return view('guard.scan', [
    'areas' => $areas,                // Collection de áreas o []
    'autoToggle' => $autoToggle,      // bool
    'requireDeviceToken' => $requireDeviceToken, // bool
]);
    }
}
