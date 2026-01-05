<?php

namespace Database\Seeders;

use App\Models\Empresa;
use App\Models\Sede;
use Illuminate\Database\Seeder;

class EmpresaSedeSeeder extends Seeder
{
    public function run(): void
    {
        // Empresa 1
        $empresa1 = Empresa::create([
            'razon_social' => 'Corporación TechCRM S.A.C.',
            'nombre_comercial' => 'TechCRM',
            'ruc' => '20123456789',
            'telefono' => '01-4567890',
            'email' => 'contacto@techcrm.com',
            'direccion' => 'Av. Javier Prado 123, San Isidro',
            'representante_legal' => 'Carlos Rodríguez Pérez',
            'estado' => 'activa',
        ]);

        Sede::create([
            'empresa_id' => $empresa1->id,
            'nombre' => 'Sede Principal Lima',
            'codigo' => 'LIM-001',
            'telefono' => '01-4567890',
            'email' => 'lima@techcrm.com',
            'direccion' => 'Av. Javier Prado 123, San Isidro',
            'ciudad' => 'Lima',
            'pais' => 'Perú',
            'es_principal' => true,
            'estado' => 'activa',
        ]);

        Sede::create([
            'empresa_id' => $empresa1->id,
            'nombre' => 'Sede Arequipa',
            'codigo' => 'AQP-001',
            'telefono' => '054-234567',
            'email' => 'arequipa@techcrm.com',
            'direccion' => 'Calle Mercaderes 456',
            'ciudad' => 'Arequipa',
            'pais' => 'Perú',
            'es_principal' => false,
            'estado' => 'activa',
        ]);

        // Empresa 2
        $empresa2 = Empresa::create([
            'razon_social' => 'Inversiones Digitales del Perú E.I.R.L.',
            'nombre_comercial' => 'InverDigital',
            'ruc' => '20987654321',
            'telefono' => '01-9876543',
            'email' => 'info@inverdigital.pe',
            'direccion' => 'Av. La Marina 890, San Miguel',
            'representante_legal' => 'María Gonzales Torres',
            'estado' => 'activa',
        ]);

        Sede::create([
            'empresa_id' => $empresa2->id,
            'nombre' => 'Sede San Miguel',
            'codigo' => 'SMG-001',
            'telefono' => '01-9876543',
            'email' => 'sanmiguel@inverdigital.pe',
            'direccion' => 'Av. La Marina 890, San Miguel',
            'ciudad' => 'Lima',
            'pais' => 'Perú',
            'es_principal' => true,
            'estado' => 'activa',
        ]);
    }
}
