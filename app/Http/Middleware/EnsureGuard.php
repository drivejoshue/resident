<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class EnsureGuard
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->guest(route('login'));
        }
        $u = auth()->user();

        // 1) Columna role (admin O vigilante)
        if (Schema::hasColumn($u->getTable(), 'role')) {
            $r = strtolower((string)$u->role);
            if ($r === 'admin' || $r === 'vigilante') {
                return $next($request);
            }
        }

        // 2) Fallback Spatie (si existen)
        try {
            if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
                $has = DB::table('model_has_roles')
                    ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->where('model_has_roles.model_type', get_class($u))
                    ->where('model_has_roles.model_id', $u->id)
                    ->whereIn(DB::raw('LOWER(roles.name)'), ['admin','vigilante'])
                    ->exists();
                if ($has) return $next($request);
            }
        } catch (\Throwable $e) {}

        abort(403, 'This action is unauthorized.');
    }
}
