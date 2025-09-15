<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('access_events', function (Blueprint $t) {
      $t->id();
      $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();

      $t->ulid('credential_id');                       // id de credentials
      $t->foreignId('resident_id')->constrained('residents')->cascadeOnDelete();
      $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // guardia que escaneó
      $t->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();
      $t->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();

      $t->enum('direction',['in','out'])->nullable();  // opcional: si no mandan, la API lo alterna
      $t->enum('result',['ok','revoked','expired','inactive','not_found','error'])->default('ok');
      $t->string('message')->nullable();

      $t->timestamp('scanned_at')->useCurrent();
      $t->json('meta')->nullable();
      $t->timestamps();

      $t->index(['tenant_id','scanned_at']);
      $t->index(['tenant_id','result']);
      $t->index(['tenant_id','resident_id']);
    });
  }
  public function down(): void {
    Schema::dropIfExists('access_events');
  }
};
