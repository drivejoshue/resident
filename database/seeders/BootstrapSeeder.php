<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

// Spatie (roles)
use Spatie\Permission\Models\Role;

class BootstrapSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();

        try {
            // 1) Tenant demo
            $tenantId = DB::table('tenants')->insertGetId([
                'name' => 'Condominio Demo',
                'slug' => 'demo',
                'domain' => null,
                'timezone' => 'America/Mexico_City',
                'status' => 'active',
                'license_key' => 'DEMO-'.Str::upper(Str::random(16)),
                'license_expires_at' => now()->addYear()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2) Roles (globales). Si usas teams, luego pasas $tenantId al assignRole.
            $roleAdmin = Role::findOrCreate('admin', 'web');
            $roleGuard = Role::findOrCreate('vigilante', 'web');

            // 3) Usuarios
            $adminId = DB::table('users')->insertGetId([
                'tenant_id' => $tenantId,
                'name' => 'Admin Demo',
                'email' => 'admin@demo.local',
                'phone' => '555-000-0001',
                'email_verified_at' => now(),
                'password' => Hash::make('admin1234'),
                'status' => 'active',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $guardId = DB::table('users')->insertGetId([
                'tenant_id' => $tenantId,
                'name' => 'Guardia Demo',
                'email' => 'guard@demo.local',
                'phone' => '555-000-0002',
                'email_verified_at' => now(),
                'password' => Hash::make('guard1234'),
                'status' => 'active',
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 4) Asignar roles
            $admin = \App\Models\User::find($adminId);
            $guard = \App\Models\User::find($guardId);

            // 👉 Si NO usas teams (por defecto):
            $admin->assignRole('admin');
            $guard->assignRole('vigilante');

            // 👉 Si activaste teams en Spatie y configuraste 'team_foreign_key' => 'tenant_id',
            // usa estas dos líneas en su lugar:
            // $admin->assignRole('admin', $tenantId);
            // $guard->assignRole('vigilante', $tenantId);

            // 5) Área demo
            $areaId = DB::table('areas')->insertGetId([
                'tenant_id' => $tenantId,
                'name' => 'Portón Principal',
                'type' => 'gate',
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 6) Settings mínimos
            DB::table('settings')->insert([
                ['tenant_id'=>$tenantId,'key'=>'app.name','value'=>'Condominio Demo','created_at'=>now(),'updated_at'=>now()],
                ['tenant_id'=>$tenantId,'key'=>'scan.require_https','value'=>'0','created_at'=>now(),'updated_at'=>now()],
                ['tenant_id'=>$tenantId,'key'=>'scan.require_device_link','value'=>'0','created_at'=>now(),'updated_at'=>now()],
                ['tenant_id'=>$tenantId,'key'=>'scan.debounce_seconds','value'=>'3','created_at'=>now(),'updated_at'=>now()],
                ['tenant_id'=>$tenantId,'key'=>'scan.auto_direction','value'=>'1','created_at'=>now(),'updated_at'=>now()],
                ['tenant_id'=>$tenantId,'key'=>'credential.ttl_days','value'=>'0','created_at'=>now(),'updated_at'=>now()],
            ]);

            // 7) Residente + Credencial demo
            $residentId = DB::table('residents')->insertGetId([
                'tenant_id' => $tenantId,
                'full_name' => 'Juan Pérez',
                'email' => 'juan.perez@example.com',
                'phone' => '555-123-4567',
                'unit_label' => 'A-101',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $ulid = (string) Str::ulid();
            DB::table('credentials')->insert([
                'id' => $ulid,
                'tenant_id' => $tenantId,
                'resident_id' => $residentId,
                'status' => 'active',
                'issued_at' => now(),
                'expires_at' => null,
                'last_used_at' => null,
                'meta' => json_encode(['note'=>'credencial demo']),
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);

            // 8) Evento demo opcional (entrada previa)
            DB::table('access_events')->insert([
                'tenant_id' => $tenantId,
                'credential_id' => $ulid,
                'area_id' => $areaId,
                'guard_id' => $guardId,
                'direction' => 'in',
                'scanned_at' => Carbon::now()->subMinutes(5),
                'method' => 'scan',
                'ip' => '127.0.0.1',
                'user_agent' => 'Seeder',
                'notes' => 'Evento demo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            $this->command->info('✅ Bootstrap listo.');
            $this->command->warn('Credenciales:');
            $this->command->line('  Admin:    admin@demo.local / admin1234');
            $this->command->line('  Vigilante: guard@demo.local / guard1234');
            $this->command->line('ULID demo (QR): '.$ulid);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
