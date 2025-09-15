<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('devices', function (Blueprint $t) {
      $t->id();
      $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
      $t->foreignId('area_id')->nullable()->constrained()->nullOnDelete();
      $t->string('name');
      $t->string('token_hash')->unique();             // hash del token del dispositivo
      $t->enum('status',['active','suspended'])->default('active');
      $t->timestamp('last_seen_at')->nullable();
      $t->json('meta')->nullable();
      $t->timestamps();

      $t->index(['tenant_id','status']);
    });
  }
  public function down(): void {
    Schema::dropIfExists('devices');
  }
};
