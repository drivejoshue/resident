<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('residents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();

            $t->string('full_name');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->string('unit_label')->nullable();     // texto libre: depto/piso/etc.
            $t->enum('status', ['active','inactive'])->default('active');

            $t->timestamps();
            $t->softDeletes();

            // búsquedas comunes
            $t->index(['tenant_id','full_name']);
            $t->index(['tenant_id','status']);
            // únicos "tolerantes" a NULL (MySQL permite múltiples NULLs)
            $t->unique(['tenant_id','email']);
            $t->unique(['tenant_id','phone']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('residents');
    }
};
