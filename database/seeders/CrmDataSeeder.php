<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sede;
use App\Models\Campana;
use App\Models\Lead;
use App\Models\Cliente;
use App\Models\MedioContacto;
use App\Models\NivelCrm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CrmDataSeeder extends Seeder
{
    public function run(): void
    {
        $sede = Sede::where('codigo', 'LIM-001')->first();

        if (!$sede) {
            $this->command->warn('No se encontró la sede. Ejecuta los seeders anteriores primero.');
            return;
        }

        // Obtener usuarios vendedores creados por UserSeeder
        $vendedor1 = User::where('email', 'vendedor1@crm.com')->first();
        $vendedor2 = User::where('email', 'vendedor2@crm.com')->first();

        if (!$vendedor1 || !$vendedor2) {
            $this->command->warn('⚠️  Usuarios vendedores no encontrados. Ejecuta UserSeeder primero.');
            return;
        }

        // Campañas
        $campana1 = Campana::create([
            'sede_id' => $sede->id,
            'nombre' => 'Campaña Facebook Verano 2026',
            'descripcion' => 'Campaña de captación de leads para servicios de transformación digital',
            'tipo' => 'facebook',
            'presupuesto' => 5000.00,
            'gastado' => 2800.00,
            'fecha_inicio' => now()->subDays(30),
            'fecha_fin' => now()->addDays(30),
            'estado' => 'activa',
            'responsable_id' => $vendedor1->id,
            'objetivo' => 'Generación de Leads',
        ]);

        $campana2 = Campana::create([
            'sede_id' => $sede->id,
            'nombre' => 'Google Ads - Productos Tech',
            'descripcion' => 'Campaña enfocada en venta de hardware empresarial',
            'tipo' => 'google',
            'presupuesto' => 3000.00,
            'gastado' => 1500.00,
            'fecha_inicio' => now()->subDays(15),
            'fecha_fin' => now()->addDays(45),
            'estado' => 'activa',
            'responsable_id' => $vendedor2->id,
            'objetivo' => 'Ventas Directas',
        ]);

        // Obtener medios y niveles
        $medios = MedioContacto::all();
        $niveles = NivelCrm::orderBy('orden')->get();

        // Leads
        $leadsData = [
            [
                'nombres' => 'Roberto',
                'apellidos' => 'Sánchez López',
                'empresa' => 'Comercial San Pedro S.A.C.',
                'email' => 'rsanchez@sanpedro.com',
                'telefono' => '01-2345678',
                'celular' => '987123456',
                'medio_contacto_id' => $medios->where('nombre', 'WhatsApp')->first()->id,
                'nivel_crm_id' => $niveles[2]->id, // Calificado
                'usuario_asignado_id' => $vendedor1->id,
                'campana_id' => $campana1->id,
                'valor_estimado' => 8000.00,
                'probabilidad' => 70,
                'fecha_esperada_cierre' => now()->addDays(15),
                'necesidad' => 'Requiere implementación de CRM para mejorar gestión comercial',
            ],
            [
                'nombres' => 'Patricia',
                'apellidos' => 'Ramírez Flores',
                'empresa' => 'Importaciones Global E.I.R.L.',
                'email' => 'p.ramirez@global.pe',
                'telefono' => null,
                'celular' => '965874123',
                'medio_contacto_id' => $medios->where('nombre', 'Facebook')->first()->id,
                'nivel_crm_id' => $niveles[1]->id, // Contactado
                'usuario_asignado_id' => $vendedor1->id,
                'campana_id' => $campana1->id,
                'valor_estimado' => 3500.00,
                'probabilidad' => 40,
                'fecha_esperada_cierre' => now()->addDays(30),
                'necesidad' => 'Interesada en consultoría de transformación digital',
            ],
            [
                'nombres' => 'Luis',
                'apellidos' => 'Mendoza Castro',
                'empresa' => 'Distribuidora del Norte',
                'email' => 'lmendoza@delnorte.pe',
                'telefono' => '01-5556677',
                'celular' => '943217865',
                'medio_contacto_id' => $medios->where('nombre', 'Llamada Telefónica')->first()->id,
                'nivel_crm_id' => $niveles[3]->id, // Propuesta enviada
                'usuario_asignado_id' => $vendedor2->id,
                'campana_id' => $campana2->id,
                'valor_estimado' => 12000.00,
                'probabilidad' => 80,
                'fecha_esperada_cierre' => now()->addDays(10),
                'necesidad' => 'Renovación de equipos de cómputo para 20 colaboradores',
            ],
            [
                'nombres' => 'Carmen',
                'apellidos' => 'Torres Vega',
                'empresa' => null,
                'email' => 'carmen.torres@email.com',
                'telefono' => null,
                'celular' => '921456789',
                'medio_contacto_id' => $medios->where('nombre', 'Instagram')->first()->id,
                'nivel_crm_id' => $niveles[0]->id, // Nuevo
                'usuario_asignado_id' => $vendedor1->id,
                'campana_id' => null,
                'valor_estimado' => 1500.00,
                'probabilidad' => 20,
                'fecha_esperada_cierre' => now()->addDays(45),
                'necesidad' => 'Consulta sobre diseño de imagen corporativa',
            ],
            [
                'nombres' => 'Fernando',
                'apellidos' => 'Gutiérrez Rojas',
                'empresa' => 'Consultores Asociados S.A.',
                'email' => 'fgutierrez@consultores.pe',
                'telefono' => '01-8889900',
                'celular' => '987456123',
                'medio_contacto_id' => $medios->where('nombre', 'Email')->first()->id,
                'nivel_crm_id' => $niveles[4]->id, // Negociación
                'usuario_asignado_id' => $vendedor2->id,
                'campana_id' => $campana1->id,
                'valor_estimado' => 6500.00,
                'probabilidad' => 85,
                'fecha_esperada_cierre' => now()->addDays(7),
                'necesidad' => 'Desarrollo de aplicación web personalizada',
            ],
        ];

        foreach ($leadsData as $leadData) {
            $lead = Lead::create(array_merge(['sede_id' => $sede->id], $leadData));

            // Agregar interacciones a algunos leads
            $lead->interacciones()->create([
                'tipo' => 'llamada',
                'asunto' => 'Primer contacto',
                'descripcion' => 'Llamada inicial para conocer necesidades del cliente',
                'usuario_id' => $lead->usuario_asignado_id,
                'fecha_interaccion' => now()->subDays(rand(1, 10)),
                'duracion' => 15,
                'resultado' => 'exitoso',
            ]);
        }

        // Clientes (algunos leads convertidos)
        $cliente1 = Cliente::create([
            'sede_id' => $sede->id,
            'tipo_documento' => 'RUC',
            'numero_documento' => '20555666777',
            'nombres' => 'Tech Empresarial',
            'apellidos' => null,
            'razon_social' => 'Tech Empresarial S.A.C.',
            'email' => 'contacto@techempresarial.pe',
            'telefono' => '01-1112233',
            'celular' => '998877665',
            'direccion' => 'Av. República de Panamá 567',
            'ciudad' => 'Lima',
            'estado' => 'activo',
            'usuario_asignado_id' => $vendedor1->id,
        ]);

        // Lead convertido
        $leadConvertido = Lead::create([
            'sede_id' => $sede->id,
            'nombres' => 'Tech Empresarial',
            'apellidos' => null,
            'empresa' => 'Tech Empresarial S.A.C.',
            'email' => 'contacto@techempresarial.pe',
            'celular' => '998877665',
            'medio_contacto_id' => $medios->where('nombre', 'Referencia Personal')->first()->id,
            'nivel_crm_id' => $niveles->where('nombre', 'Ganado')->first()->id,
            'usuario_asignado_id' => $vendedor1->id,
            'valor_estimado' => 15000.00,
            'probabilidad' => 100,
            'convertido' => true,
            'cliente_id' => $cliente1->id,
            'fecha_conversion' => now()->subDays(5),
        ]);

        $this->command->info('✅ Datos CRM creados exitosamente');
    }
}
