<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // comprobar si ya existe el índice (evita error si la migración falló a medias)
        $indexName = 'users_tenant_status_index';
        $hasIndex = collect(DB::select("SHOW INDEX FROM `users` WHERE Key_name = ?", [$indexName]))->isNotEmpty();

        Schema::table('users', function (Blueprint $t) use ($indexName, $hasIndex) {
            // tenant_id con FK solo si no existe
            if (!Schema::hasColumn('users', 'tenant_id')) {
                $t->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $t->string('phone')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'status')) {
                $t->enum('status', ['active','inactive'])->default('active')->after('email_verified_at');
            }

            // ⚠️ NO volver a agregar remember_token si ya existe (Laravel lo trae por defecto)
            if (!Schema::hasColumn('users', 'remember_token')) {
                $t->rememberToken();
            }

            if (!$hasIndex) {
                $t->index(['tenant_id','status'], $indexName);
            }
        });
    }

    public function down(): void
    {
        $indexName = 'users_tenant_status_index';
        $hasIndex = collect(DB::select("SHOW INDEX FROM `users` WHERE Key_name = ?", [$indexName]))->isNotEmpty();

        if ($hasIndex) {
            Schema::table('users', function (Blueprint $t) use ($indexName) {
                $t->dropIndex($indexName);
            });
        }

        Schema::table('users', function (Blueprint $t) {
            if (Schema::hasColumn('users', 'tenant_id')) {
                // elimina FK + columna si existiera
                $t->dropConstrainedForeignId('tenant_id');
            }
            if (Schema::hasColumn('users', 'phone')) {
                $t->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'status')) {
                $t->dropColumn('status');
            }
            // no tocamos remember_token en down() porque es propio del esquema base de Laravel
        });
    }
};
