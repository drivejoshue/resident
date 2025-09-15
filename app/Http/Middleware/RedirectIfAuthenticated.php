<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Mostrar login
    public function create(): View|RedirectResponse
    {
        // Si ya está logueado, redirige según el rol
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->hasRole('vigilante')) {
                return redirect()->route('guard.scan');
            }

            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    // Procesar login
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        // Guardia → su vista
        if ($user->hasRole('vigilante')) {
            return redirect()->intended(route('guard.scan'));
        }

        // Otros (admin, etc.) → dashboard
        return redirect()->intended(route('dashboard'));
    }

    // Logout (sin cambios normalmente)
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
