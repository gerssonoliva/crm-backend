<?php

namespace Database\Seeders;

use App\Models\MedioContacto;
use App\Models\NivelCrm;
use Illuminate\Database\Seeder;

class ConfiguracionCrmSeeder extends Seeder
{
    public function run(): void
    {
        // Medios de Contacto
        $medios = [
            ['nombre' => 'WhatsApp', 'icono' => 'fab fa-whatsapp', 'color' => '#25D366'],
            ['nombre' => 'Facebook', 'icono' => 'fab fa-facebook', 'color' => '#4267B2'],
            ['nombre' => 'Instagram', 'icono' => 'fab fa-instagram', 'color' => '#E4405F'],
            ['nombre' => 'Llamada Telefónica', 'icono' => 'fas fa-phone', 'color' => '#007bff'],
            ['nombre' => 'Email', 'icono' => 'fas fa-envelope', 'color' => '#17a2b8'],
            ['nombre' => 'Referencia Personal', 'icono' => 'fas fa-user-friends', 'color' => '#6c757d'],
            ['nombre' => 'Sitio Web', 'icono' => 'fas fa-globe', 'color' => '#28a745'],
            ['nombre' => 'LinkedIn', 'icono' => 'fab fa-linkedin', 'color' => '#0077B5'],
            ['nombre' => 'Presencial', 'icono' => 'fas fa-handshake', 'color' => '#ffc107'],
        ];

        foreach ($medios as $medio) {
            MedioContacto::create($medio);
        }

        // Niveles CRM (Embudo de Ventas)
        $niveles = [
            [
                'nombre' => 'Nuevo',
                'descripcion' => 'Lead recién capturado, sin contacto inicial',
                'color' => '#6c757d',
                'orden' => 1,
                'es_inicial' => true,
                'es_final' => false,
                'tipo' => 'activo',
            ],
            [
                'nombre' => 'Contactado',
                'descripcion' => 'Primer contacto realizado',
                'color' => '#17a2b8',
                'orden' => 2,
                'es_inicial' => false,
                'es_final' => false,
                'tipo' => 'activo',
            ],
            [
                'nombre' => 'Calificado',
                'descripcion' => 'Lead calificado, tiene necesidad real',
                'color' => '#007bff',
                'orden' => 3,
                'es_inicial' => false,
                'es_final' => false,
                'tipo' => 'activo',
            ],
            [
                'nombre' => 'Propuesta Enviada',
                'descripcion' => 'Propuesta comercial enviada al prospecto',
                'color' => '#ffc107',
                'orden' => 4,
                'es_inicial' => false,
                'es_final' => false,
                'tipo' => 'activo',
            ],
            [
                'nombre' => 'Negociación',
                'descripcion' => 'En proceso de negociación de términos',
                'color' => '#fd7e14',
                'orden' => 5,
                'es_inicial' => false,
                'es_final' => false,
                'tipo' => 'activo',
            ],
            [
                'nombre' => 'Ganado',
                'descripcion' => 'Venta cerrada exitosamente',
                'color' => '#28a745',
                'orden' => 6,
                'es_inicial' => false,
                'es_final' => true,
                'tipo' => 'ganado',
            ],
            [
                'nombre' => 'Perdido',
                'descripcion' => 'Oportunidad perdida',
                'color' => '#dc3545',
                'orden' => 7,
                'es_inicial' => false,
                'es_final' => true,
                'tipo' => 'perdido',
            ],
        ];

        foreach ($niveles as $nivel) {
            NivelCrm::create($nivel);
        }
    }
}
