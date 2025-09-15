<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// Tipos de relaciones
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'timezone',
        'status',              // 'active' | 'suspended'
        'license_key',
        'license_expires_at',
    ];

    protected $casts = [
        'license_expires_at' => 'date',
    ];

    /* =========================
       Relaciones
       ========================= */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class);
    }

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }

    public function credentials(): HasMany
    {
        return $this->hasMany(Credential::class);
    }

    public function accessEvents(): HasMany
    {
        return $this->hasMany(AccessEvent::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    /* =========================
       Helpers / Scopes
       ========================= */

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    /** ¿La licencia está vigente? */
    public function licenseIsValid(): bool
    {
        return $this->status === 'active'
            && (is_null($this->license_expires_at) || $this->license_expires_at->isFuture());
    }

    /** Leer un setting rápido (KV) */
    public function getSetting(string $key, $default = null)
    {
        return $this->settings()
            ->where('key', $key)
            ->value('value') ?? $default;
    }
}
