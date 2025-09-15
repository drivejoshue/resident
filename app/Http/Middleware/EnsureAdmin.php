<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->guest(route('login'));
        }
        $u = auth()->user();

        // 1) Columna role
        if (Schema::hasColumn($u->getTable(), 'role')) {
            if (strtolower((string)$u->role) === 'admin') {
                return $next($request);
            }
        }

        // 2) Fallback a tablas Spatie (si existen)
        try {
            if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
                $has = DB::table('model_has_roles')
                    ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->where('model_has_roles.model_type', get_class($u))
                    ->where('model_has_roles.model_id', $u->id)
                    ->whereRaw('LOWER(roles.name) = "admin"')
                    ->exists();
                if ($has) return $next($request);
            }
        } catch (\Throwable $e) {}

        abort(403, 'This action is unauthorized.');
    }
}
