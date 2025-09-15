<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = tenant()->id;

        $q = Device::with('area')->where('tenant_id', $tenantId);

        if ($request->filled('area_id')) {
            $q->where('area_id', (int) $request->area_id);
        }
        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $devices = $q->orderBy('name')->paginate(20)->withQueryString();
        $areas   = Area::where('tenant_id', $tenantId)->where('active', true)->orderBy('name')->get();

        return view('admin.devices.index', compact('devices', 'areas'));
    }

    public function create()
    {
        $areas = Area::where('tenant_id', tenant()->id)->where('active', true)->orderBy('name')->get();
        return view('admin.devices.create', compact('areas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'area_id' => ['nullable', 'integer'],
            'status'  => ['required', 'in:active,suspended'],
            'token'   => ['nullable', 'string', 'max:255'],
            'meta'    => ['nullable', 'array'],
        ]);

        $data['tenant_id']  = tenant()->id;
        $data['token_hash'] = !empty($data['token'])
            ? Hash::make($data['token'])
            : Hash::make(Str::random(40)); // evita null

        unset($data['token']);

        // Sanitiza area_id vacío
        if (empty($data['area_id'])) $data['area_id'] = null;

        Device::create($data);

        return redirect()->route('devices.index')->with('ok', 'Dispositivo creado.');
    }

    public function edit(Device $device)
    {
        $this->authorizeTenant($device->tenant_id);

        $areas = Area::where('tenant_id', tenant()->id)->where('active', true)->orderBy('name')->get();
        return view('admin.devices.edit', compact('device', 'areas'));
    }

    public function update(Request $request, Device $device)
    {
        $this->authorizeTenant($device->tenant_id);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'area_id' => ['nullable', 'integer'],
            'status'  => ['required', 'in:active,suspended'],
            'token'   => ['nullable', 'string', 'max:255'],
            'meta'    => ['nullable', 'array'],
        ]);

        if (!empty($data['token'])) {
            $data['token_hash'] = Hash::make($data['token']);
        }
        unset($data['token']);

        if (empty($data['area_id'])) $data['area_id'] = null;

        $device->update($data);

        return back()->with('ok', 'Cambios guardados.');
    }

    public function destroy(Device $device)
    {
        $this->authorizeTenant($device->tenant_id);
        $device->delete();

        return back()->with('ok', 'Dispositivo eliminado.');
    }

    protected function authorizeTenant($tenantId): void
    {
        abort_if($tenantId !== tenant()->id, 403);
    }
}
