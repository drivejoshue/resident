<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('access_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();

            // ULID FK a credentials
            $t->char('credential_id', 26);
            $t->foreign('credential_id')->references('id')->on('credentials')->restrictOnDelete();

            $t->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete();
            $t->foreignId('guard_id')->nullable()->constrained('users')->nullOnDelete();

            $t->enum('direction', ['in','out']);
            $t->timestamp('scanned_at');               // UTC (aplica TZ en vistas)
            $t->string('method')->default('scan');     // por si luego hay “manual/visit”
            $t->string('ip')->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->string('notes')->nullable();

            $t->timestamps();

            // índices para reportes
            $t->index(['tenant_id','scanned_at']);
            $t->index(['tenant_id','direction','scanned_at']);
            $t->index(['tenant_id','area_id','scanned_at']);
            $t->index(['tenant_id','guard_id','scanned_at']);
            $t->index('credential_id');
        });
    }
    public function down(): void {
        Schema::dropIfExists('access_events');
    }
};
