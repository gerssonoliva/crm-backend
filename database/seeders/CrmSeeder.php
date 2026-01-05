<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CrmSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,            // Roles primero
            EmpresaSedeSeeder::class,     // Empresas y sedes
            UserSeeder::class,            // Usuarios
            ConfiguracionCrmSeeder::class, // Configuración CRM
            ProductoServicioSeeder::class, // Productos y servicios
            CrmDataSeeder::class,         // Datos de prueba
        ]);

        $this->command->info('');
        $this->command->info('🎉 ¡Sistema CRM poblado exitosamente!');
        $this->command->info('');
        $this->command->info('📊 Datos creados:');
        $this->command->info('   - Roles de usuario');
        $this->command->info('   - Empresas y Sedes');
        $this->command->info('   - Usuarios del sistema');
        $this->command->info('   - Medios de Contacto');
        $this->command->info('   - Niveles CRM (Embudo)');
        $this->command->info('   - Productos y Servicios');
        $this->command->info('   - Proveedores');
        $this->command->info('   - Campañas');
        $this->command->info('   - Leads y Clientes');
        $this->command->info('   - Interacciones');
        $this->command->info('');
        $this->command->info('👤 Usuarios de prueba:');
        $this->command->info('   admin@crm.com / admin123');
        $this->command->info('   gerente@crm.com / gerente123');
        $this->command->info('   vendedor1@crm.com / vendedor123');
        $this->command->info('');
    }
}
