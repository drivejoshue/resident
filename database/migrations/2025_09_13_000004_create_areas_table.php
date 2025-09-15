<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('areas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('type')->nullable();           // p.ej. gate/parking/tower
            $t->boolean('active')->default(true);
            $t->timestamps();

            $t->unique(['tenant_id','name']);        // evitar duplicados por tenant
            $t->index(['tenant_id','active']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('areas');
    }
};
