<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResidentRequest;
use App\Models\Resident;
use Illuminate\Support\Facades\Storage;

class ResidentController extends Controller
{
    protected function tenantId(): ?int
    {
        // Obtiene el tenant actual de forma segura (compatible con ambientes sin helper tenant())
        try {
            if (function_exists('tenant') && tenant()) {
                return tenant()->id;
            }
        } catch (\Throwable $e) {
            // ignore
        }
        return optional(auth()->user())->tenant_id;
    }

    public function index()
    {
        $tenantId = $this->tenantId();
        $q = request('q');

        $residents = Resident::where('tenant_id', $tenantId)
            ->when($q, fn($qq) => $qq->where(function ($w) use ($q) {
                $w->where('full_name', 'like', "%$q%")
                  ->orWhere('unit_label', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%");
            }))
            ->orderBy('full_name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.residents.index', compact('residents', 'q'));
    }

    public function create()
    {
        $resident = new Resident(['status' => 'active']);
        return view('admin.residents.create', compact('resident'));
    }

    public function store(ResidentRequest $request)
    {
        $tenantId = $this->tenantId();

        $data = $request->validated() + ['tenant_id' => $tenantId];

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('residents/' . $tenantId, 'public');
        }

        $resident = Resident::create($data);

        // Auto-emitir credencial según tenant_settings (NO settings)
        // tsetting_bool() lee desde la tabla tenant_settings (helper sugerido).
        // Si no existe el helper en este entorno, cae a false por defecto.
        $autoIssue = function_exists('tsetting_bool')
            ? tsetting_bool('credentials.auto_issue_on_resident_create', false, $tenantId)
            : false;

        if ($autoIssue) {
            app(\App\Http\Controllers\Admin\ResidentCredentialController::class)->store($request, $resident);
        }

        return redirect()->route('residents.index')->with('ok', 'Residente creado.');
    }

    public function edit(Resident $resident)
    {
        $tenantId = $this->tenantId();
        abort_if($resident->tenant_id !== $tenantId, 403);

        $resident->load('credentials');
        return view('admin.residents.edit', compact('resident'));
    }

    public function update(ResidentRequest $request, Resident $resident)
    {
        $tenantId = $this->tenantId();
        abort_if($resident->tenant_id !== $tenantId, 403);

        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($resident->photo_path) {
                Storage::disk('public')->delete($resident->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('residents/' . $tenantId, 'public');
        }

        $resident->update($data);
        return redirect()->route('residents.index')->with('ok', 'Residente actualizado.');
    }

    public function destroy(Resident $resident)
    {
        $tenantId = $this->tenantId();
        abort_if($resident->tenant_id !== $tenantId, 403);

        $resident->delete();
        return back()->with('ok', 'Residente eliminado.');
    }
}
