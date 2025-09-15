<?php

use App\Models\Tenant;
use Illuminate\Support\Facades\Auth;

if (! function_exists('tenant')) {
    /**
     * Retorna el tenant “actual”.
     * - Si el usuario está logueado y tiene tenant -> ese.
     * - Si no, intenta el primero (demo) para no romper vistas.
     */
    function tenant(): ?Tenant
    {
        $user = Auth::user();
        if ($user && method_exists($user, 'tenant')) {
            return $user->tenant; // requiere relación en User->tenant()
        }
        return Tenant::first(); // fallback demo
    }
}
