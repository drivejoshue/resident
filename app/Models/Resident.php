<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Resident extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tenant_id','full_name','email','phone','photo_path','unit_label','status',
    ];

    protected $casts = ['status' => 'string'];
    protected $appends = ['photo_url'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    

    public function credentials()
    {
        return $this->hasMany(Credential::class);
    }

    /**
     * Última credencial ACTIVA y vigente (no archivada y no expirada).
     * Útil para mostrar el ULID vigente en el perfil.
     */
    public function activeCredential()
    {
        return $this->hasOne(\App\Models\Credential::class, 'resident_id', 'id')
            ->where('status', 'active')
            ->where('is_archived', 0)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', Carbon::now());
            })
            ->latestOfMany('created_at');
    }

    public function scopeOfTenant($q, $tenantId)
    {
        return $q->where('tenant_id', $tenantId);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        return asset('argon/img/team-2.jpg'); // placeholder
    }
}
