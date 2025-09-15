<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('credentials', function (Blueprint $t) {
            $t->ulid('id')->primary();               // QR = ULID
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $t->foreignId('resident_id')->constrained('residents')->restrictOnDelete();
            $t->enum('status', ['active','revoked','expired'])->default('active');
            $t->timestamp('issued_at')->nullable();
            $t->timestamp('expires_at')->nullable();
            $t->timestamp('last_used_at')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
            $t->softDeletes();

            $t->index(['tenant_id','resident_id']);
            $t->index(['tenant_id','status']);
            $t->index('issued_at');
        });
    }
    public function down(): void {
        Schema::dropIfExists('credentials');
    }
};
