<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccessEvent;

class AccessEventController extends Controller
{
    public function indexAdmin(Request $request)
    {
        $events = $this->baseQuery($request)->paginate(25);
        return view('admin.events.index', compact('events')); // layout admin
    }

    public function indexGuard(Request $request)
    {
        $events = $this->baseQuery($request)->paginate(25);
        return view('guard.events.index', compact('events')); // layout guard
    }

    protected function baseQuery(Request $request)
    {
        $q = AccessEvent::with([
    'resident:id,full_name,unit_label,photo_path',
    'area:id,name',
    'credential:id' // sólo necesita el id (ULID)
    ])
    ->where('tenant_id', tenant()->id ?? null)
    ->latest();

        if ($request->filled('direction')) $q->where('direction', $request->direction); // in|out
        if ($request->filled('from'))      $q->whereDate('created_at','>=',$request->date('from'));
        if ($request->filled('to'))        $q->whereDate('created_at','<=',$request->date('to'));

        if ($s = $request->get('s')) {
            $q->whereHas('resident', fn($qq)=>$qq->where('full_name','like',"%$s%")
                                                 ->orWhere('unit_label','like',"%$s%"));
        }

        return $q;
    }
}
