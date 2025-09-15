<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tenants', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();              // para subdominio o /t/{slug}
            $t->string('domain')->nullable()->unique();// dominio dedicado opcional
            $t->string('timezone')->default('America/Mexico_City');
            $t->enum('status', ['active','suspended'])->default('active');

            // Licenciamiento mínimo
            $t->string('license_key')->nullable();
            $t->date('license_expires_at')->nullable();

            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tenants');
    }
};
