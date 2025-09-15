<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'phone',
        'password',
        'role',      // enum('admin','vigilante')
        'status',    // enum('active','inactive')
        'email_verified_at',
        'remember_token',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'tenant_id'         => 'integer',
        'email_verified_at' => 'datetime',
        'role'              => 'string',
        'status'            => 'string',
        'password'          => 'hashed',
    ];

    protected $attributes = [
        'status' => 'active',
        'role'   => 'admin',
    ];

    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    /** ===== Helpers nativos de rol (tu esquema) ===== */
    public function isAdmin(): bool
    {
        return strtolower((string)($this->role ?? '')) === 'admin';
    }

    public function isVigilante(): bool
    {
        return strtolower((string)($this->role ?? '')) === 'vigilante';
    }

    public function scopeOfTenant($q, ?int $tenantId)
    {
        return $q->where('tenant_id', $tenantId);
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    /** ====== SHIM de compatibilidad estilo Spatie ======
     *  Para que no truene si en la app hay llamadas a:
     *  hasRole(), hasAnyRole(), hasAllRoles(), getRoleNames(),
     *  assignRole(), syncRoles(), removeRole()
     */

    /**
     * hasRole('admin') | hasRole(['admin','vigilante'])
     */
    public function hasRole($roles, $guard = null): bool
    {
        if (is_null($roles) || $roles === '') return false;
        $current = strtolower((string)($this->role ?? ''));

        if (is_string($roles)) {
            // permitir 'admin|vigilante'
            if (strpos($roles, '|') !== false) {
                $roles = explode('|', $roles);
            } else {
                $roles = [$roles];
            }
        }

        foreach ((array)$roles as $r) {
            if ($current === strtolower(trim((string)$r))) {
                return true;
            }
        }
        return false;
    }

    /**
     * hasAnyRole('admin|vigilante') | hasAnyRole('admin','vigilante') | hasAnyRole(['admin','vigilante'])
     */
    public function hasAnyRole(...$roles): bool
    {
        if (count($roles) === 1 && is_array($roles[0])) {
            $roles = $roles[0];
        }
        if (count($roles) === 1 && is_string($roles[0]) && strpos($roles[0], '|') !== false) {
            $roles = explode('|', $roles[0]);
        }
        return $this->hasRole($roles);
    }

    /**
     * hasAllRoles('admin|vigilante') | hasAllRoles(['admin','vigilante'])
     * (en tu esquema sólo existe un rol, así que será true si coincide con todos → sólo posible con un rol)
     */
    public function hasAllRoles($roles, $guard = null): bool
    {
        if (is_string($roles) && strpos($roles, '|') !== false) {
            $roles = explode('|', $roles);
        }
        $roles = (array)$roles;
        if (count($roles) <= 1) {
            return $this->hasRole($roles);
        }
        // con un solo rol en DB, "todos" solo se cumple si la lista contiene exactamente ese rol
        return count($roles) === 1 && $this->hasRole($roles[0]);
    }

    /**
     * getRoleNames(): Collection (para Blades heredados)
     */
    public function getRoleNames(): Collection
    {
        $r = $this->role ? [strtolower($this->role)] : [];
        return collect($r);
    }

    /**
     * assignRole('admin') – atajo simple
     */
    public function assignRole(...$roles)
    {
        if (count($roles) === 1 && is_array($roles[0])) {
            $roles = $roles[0];
        }
        if (count($roles) === 1 && is_string($roles[0]) && strpos($roles[0], '|') !== false) {
            $roles = explode('|', $roles[0]);
        }
        // en tu esquema sólo permitimos un rol → toma el primero válido
        foreach ($roles as $r) {
            $r = strtolower(trim((string)$r));
            if (in_array($r, ['admin','vigilante'], true)) {
                $this->role = $r;
                $this->save();
                break;
            }
        }
        return $this;
    }

    /**
     * syncRoles(['admin']) – igual que assignRole pero reemplaza directamente
     */
    public function syncRoles($roles)
    {
        return $this->assignRole($roles);
    }

    /**
     * removeRole('admin') – no hay rol nulo en enum; no-op seguro
     */
    public function removeRole($role)
    {
        // Si necesitas "quitar", cámbialo a 'vigilante' o fuerza admin según tu política.
        // Aquí lo dejamos como no-op para no romper el enum.
        return $this;
    }
}
