<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Iniciando seeders del CRM...');
        
        // Seeders en orden de dependencias
        $this->call([
            RoleSeeder::class,      // 1. Roles primero
            EmpresaSedeSeeder::class, // 2. Empresas y sedes
            UserSeeder::class,      // 3. Usuarios (necesita sedes)
            ConfiguracionCrmSeeder::class, // 4. Configuración CRM
            ProductoServicioSeeder::class, // 5. Productos y servicios
            CrmDataSeeder::class,   // 6. Datos de prueba del CRM
        ]);

        $this->command->info('✅ Seeders completados exitosamente');
    }
}

