<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sedeId = DB::table('sedes')->where('es_principal', true)->value('id') ?? 1;

        $users = [
            [
                'name' => 'Admin Sistema',
                'email' => 'admin@crm.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status' => true,
                'sede_id' => $sedeId,
                'phone' => '999888777',
                'dni' => '12345678',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Carlos Gerente',
                'email' => 'gerente@crm.com',
                'password' => Hash::make('gerente123'),
                'role' => 'gerente',
                'status' => true,
                'sede_id' => $sedeId,
                'phone' => '988777666',
                'dni' => '23456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Juan Vendedor',
                'email' => 'vendedor1@crm.com',
                'password' => Hash::make('vendedor123'),
                'role' => 'vendedor',
                'status' => true,
                'sede_id' => $sedeId,
                'phone' => '977666555',
                'dni' => '34567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'María Vendedora',
                'email' => 'vendedor2@crm.com',
                'password' => Hash::make('vendedor123'),
                'role' => 'vendedor',
                'status' => true,
                'sede_id' => $sedeId,
                'phone' => '966555444',
                'dni' => '45678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pedro Usuario',
                'email' => 'usuario@crm.com',
                'password' => Hash::make('usuario123'),
                'role' => 'usuario',
                'status' => true,
                'sede_id' => $sedeId,
                'phone' => '955444333',
                'dni' => '56789012',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);

        $this->command->info('✅ 5 usuarios creados correctamente');
        $this->command->info('   - admin@crm.com / admin123');
        $this->command->info('   - gerente@crm.com / gerente123');
        $this->command->info('   - vendedor1@crm.com / vendedor123');
        $this->command->info('   - vendedor2@crm.com / vendedor123');
        $this->command->info('   - usuario@crm.com / usuario123');
    }
}
