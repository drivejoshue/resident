<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // <-- agrega esto

class AccessEvent extends Model
{
    protected $fillable = [
        'tenant_id','credential_id','resident_id','user_id','device_id','area_id',
        'direction','result','message','scanned_at','meta'
    ];
    protected $casts = ['meta'=>'array','scanned_at'=>'datetime'];

    public function resident(){ return $this->belongsTo(Resident::class); }
    public function area(){ return $this->belongsTo(Area::class); }
    public function device(){ return $this->belongsTo(Device::class); }

    // Renombrado: antes public function guard()
    public function guardUser(){ return $this->belongsTo(User::class,'user_id'); }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

  
    public function credential()
    {
        // credential_id es ULID (string) que referencia al PK 'id' de credentials
        return $this->belongsTo(Credential::class, 'credential_id', 'id');
    }

   
}
