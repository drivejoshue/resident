<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade; 

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Si usas helpers de settings (tsetting/settings_for), cárgalos aquí
        $path = app_path('Support/settings.php');
        if (file_exists($path)) {
            require_once $path;
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compat con índices largos en MySQL antiguos
        Schema::defaultStringLength(191);

        // Gates sin Spatie:
        Gate::define('admin-area', function ($user) {
            return $user && method_exists($user,'isAdmin') && $user->isAdmin();
        });

        Gate::define('guard-area', function ($user) {
            // Pueden entrar vigilantes y admins
            if (!$user) return false;
            if (method_exists($user,'isAdmin') && $user->isAdmin()) return true;
            return method_exists($user,'isVigilante') && $user->isVigilante();
        });

        // Pase libre a admin para cualquier Gate/Policy
        Gate::before(function ($user, $ability = null) {
            return $user && method_exists($user,'isAdmin') && $user->isAdmin() ? true : null;
        });

         Blade::if('role', function ($role) {
        return auth()->check() && auth()->user()->hasRole($role);
    });

    // @hasanyrole('admin|vigilante') ... @endhasanyrole
    Blade::if('hasanyrole', function ($roles) {
        if (!auth()->check()) return false;
        return auth()->user()->hasAnyRole($roles);
    });

    // @hasallroles('admin|vigilante') ... @endhasallroles
    Blade::if('hasallroles', function ($roles) {
        if (!auth()->check()) return false;
        return auth()->user()->hasAllRoles($roles);
    });
    }


}
