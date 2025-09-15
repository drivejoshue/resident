<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Area extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id','name','type','active'];

    protected $casts = ['active' => 'bool'];

    public function tenant() { return $this->belongsTo(Tenant::class); }

    public function scopeOfTenant($q, $tenantId) { return $q->where('tenant_id', $tenantId); }
}
