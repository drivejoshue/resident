<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Credential extends Model
{
    use HasFactory, SoftDeletes, HasUlids;

    protected $table = 'credentials';
    protected $primaryKey = 'id';
    public $incrementing = false;     // ULID string
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'tenant_id', 'resident_id', 'status',
        'issued_at', 'expires_at', 'last_used_at', 'meta',
    ];

    protected $casts = [
        'issued_at'   => 'datetime',
        'expires_at'  => 'datetime',
        'last_used_at'=> 'datetime',
        'meta'        => 'array',
    ];

    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
    public function resident(): BelongsTo { return $this->belongsTo(Resident::class); }

    public function isActive(): bool { return $this->status === 'active' && (!$this->expires_at || $this->expires_at->isFuture()); }
}
