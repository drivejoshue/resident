<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DeviceLinkMiddleware
{
  public function handle(Request $request, Closure $next)
  {
    $token = $request->header('X-Device-Token') ?: $request->query('device_token');
    if ($token) {
      $device = Device::where('tenant_id', tenant()->id)
        ->where('status','active')
        ->get()
        ->first(fn($d)=> Hash::check($token, $d->token_hash));

      if ($device) {
        // Adjunta a la request para el ScanController
        $request->attributes->set('device', $device);
        $device->forceFill(['last_seen_at'=>now()])->saveQuietly();
      }
    }
    return $next($request);
  }
}
