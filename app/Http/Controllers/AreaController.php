<?php

namespace App\Http\Controllers;

use App\Http\Requests\AreaRequest;
use App\Models\Area;

class AreaController extends Controller
{
    public function index()
    {
        $tenantId = tenant()->id;
        $q = request('q');

        $areas = Area::where('tenant_id', $tenantId)
            ->when($q, fn($qq) => $qq->where('name','like',"%$q%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.areas.index', compact('areas','q'));
    }

    public function create()
    {
        $area = new Area(['active' => true]);
        return view('admin.areas.create', compact('area'));
    }

    public function store(AreaRequest $request)
    {
        Area::create($request->validated() + ['tenant_id' => tenant()->id]);
        return redirect()->route('areas.index')->with('ok','Área creada.');
    }

    public function edit(Area $area)
    {
        abort_if($area->tenant_id !== tenant()->id, 403);
        return view('admin.areas.edit', compact('area'));
    }

    public function update(AreaRequest $request, Area $area)
    {
        abort_if($area->tenant_id !== tenant()->id, 403);
        $area->update($request->validated());
        return redirect()->route('areas.index')->with('ok','Área actualizada.');
    }

    public function destroy(Area $area)
    {
        abort_if($area->tenant_id !== tenant()->id, 403);
        $area->delete();
        return back()->with('ok','Área eliminada.');
    }
}
