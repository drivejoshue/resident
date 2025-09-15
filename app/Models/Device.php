<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
  protected $fillable = ['tenant_id','area_id','name','token_hash','status','meta','last_seen_at'];
  protected $casts = ['meta'=>'array','last_seen_at'=>'datetime'];

  public function area(){ return $this->belongsTo(Area::class); }
}
