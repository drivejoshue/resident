<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $t->string('key');
            $t->text('value')->nullable();
            $t->timestamps();

            $t->unique(['tenant_id','key']);  // KV por tenant
        });
    }
    public function down(): void {
        Schema::dropIfExists('settings');
    }
};
