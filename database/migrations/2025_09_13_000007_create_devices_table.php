<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('devices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('type')->default('web-tablet');
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // vigilante responsable
            $t->string('token_hash');                        // hash del token plano
            $t->enum('status', ['active','revoked'])->default('active');

            $t->string('last_seen_ip')->nullable();
            $t->string('user_agent', 255)->nullable();
            $t->timestamp('registered_at')->nullable();

            $t->timestamps();
            $t->softDeletes();

            $t->unique('token_hash');                       // no repetir tokens
            $t->index(['tenant_id','status']);
            $t->index(['tenant_id','user_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('devices');
    }
};
