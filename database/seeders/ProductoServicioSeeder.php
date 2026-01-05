<?php

namespace Database\Seeders;

use App\Models\Sede;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ProductoServicioSeeder extends Seeder
{
    public function run(): void
    {
        $sede = Sede::where('codigo', 'LIM-001')->first();

        if (!$sede) {
            $this->command->warn('No se encontró la sede LIM-001. Ejecuta EmpresaSedeSeeder primero.');
            return;
        }

        // Proveedores
        $proveedor1 = Proveedor::create([
            'sede_id' => $sede->id,
            'razon_social' => 'Distribuidora Tech Solutions S.A.',
            'nombre_comercial' => 'TechSol',
            'ruc' => '20111222333',
            'telefono' => '01-3334455',
            'email' => 'ventas@techsol.pe',
            'direccion' => 'Av. Universitaria 1500',
            'contacto_nombre' => 'Jorge López',
            'contacto_telefono' => '987654321',
            'contacto_email' => 'jlopez@techsol.pe',
            'tipo' => 'producto',
            'estado' => 'activo',
        ]);

        $proveedor2 = Proveedor::create([
            'sede_id' => $sede->id,
            'razon_social' => 'Servicios Empresariales Global E.I.R.L.',
            'nombre_comercial' => 'ServiGlobal',
            'ruc' => '20444555666',
            'telefono' => '01-7778899',
            'email' => 'contacto@serviglobal.pe',
            'direccion' => 'Jr. Las Flores 234',
            'contacto_nombre' => 'Ana Martínez',
            'contacto_telefono' => '965432178',
            'contacto_email' => 'amartinez@serviglobal.pe',
            'tipo' => 'servicio',
            'estado' => 'activo',
        ]);

        // Productos
        $productos = [
            [
                'codigo' => 'PROD-001',
                'nombre' => 'Laptop HP ProBook 450',
                'descripcion' => 'Laptop empresarial Intel Core i5, 8GB RAM, 256GB SSD',
                'categoria' => 'Hardware',
                'precio_venta' => 2500.00,
                'precio_compra' => 2000.00,
                'stock' => 15,
                'stock_minimo' => 5,
                'proveedor_id' => $proveedor1->id,
            ],
            [
                'codigo' => 'PROD-002',
                'nombre' => 'Monitor Dell 24 pulgadas',
                'descripcion' => 'Monitor Full HD IPS, conexión HDMI y VGA',
                'categoria' => 'Hardware',
                'precio_venta' => 650.00,
                'precio_compra' => 500.00,
                'stock' => 25,
                'stock_minimo' => 10,
                'proveedor_id' => $proveedor1->id,
            ],
            [
                'codigo' => 'PROD-003',
                'nombre' => 'Teclado Mecánico Logitech',
                'descripcion' => 'Teclado mecánico RGB retroiluminado',
                'categoria' => 'Periféricos',
                'precio_venta' => 180.00,
                'precio_compra' => 120.00,
                'stock' => 40,
                'stock_minimo' => 15,
                'proveedor_id' => $proveedor1->id,
            ],
            [
                'codigo' => 'PROD-004',
                'nombre' => 'Mouse Inalámbrico',
                'descripcion' => 'Mouse ergonómico inalámbrico 2.4GHz',
                'categoria' => 'Periféricos',
                'precio_venta' => 45.00,
                'precio_compra' => 30.00,
                'stock' => 60,
                'stock_minimo' => 20,
                'proveedor_id' => $proveedor1->id,
            ],
            [
                'codigo' => 'PROD-005',
                'nombre' => 'Router TP-Link Dual Band',
                'descripcion' => 'Router inalámbrico AC1200 Dual Band',
                'categoria' => 'Redes',
                'precio_venta' => 120.00,
                'precio_compra' => 85.00,
                'stock' => 30,
                'stock_minimo' => 10,
                'proveedor_id' => $proveedor1->id,
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create(array_merge(['sede_id' => $sede->id], $producto));
        }

        // Servicios
        $servicios = [
            [
                'codigo' => 'SERV-001',
                'nombre' => 'Desarrollo de Software a Medida',
                'descripcion' => 'Desarrollo de aplicaciones web y móviles personalizadas',
                'categoria' => 'Desarrollo',
                'precio' => 5000.00,
                'tipo_precio' => 'proyecto',
                'duracion_estimada' => 14400, // 240 horas en minutos
            ],
            [
                'codigo' => 'SERV-002',
                'nombre' => 'Consultoría en Transformación Digital',
                'descripcion' => 'Asesoría estratégica para digitalización empresarial',
                'categoria' => 'Consultoría',
                'precio' => 150.00,
                'tipo_precio' => 'hora',
                'duracion_estimada' => 60,
            ],
            [
                'codigo' => 'SERV-003',
                'nombre' => 'Mantenimiento de Infraestructura TI',
                'descripcion' => 'Servicio mensual de mantenimiento preventivo y correctivo',
                'categoria' => 'Soporte',
                'precio' => 800.00,
                'tipo_precio' => 'mes',
                'duracion_estimada' => null,
            ],
            [
                'codigo' => 'SERV-004',
                'nombre' => 'Implementación de CRM',
                'descripcion' => 'Implementación y configuración de sistema CRM',
                'categoria' => 'Implementación',
                'precio' => 3500.00,
                'tipo_precio' => 'proyecto',
                'duracion_estimada' => 9600, // 160 horas
            ],
            [
                'codigo' => 'SERV-005',
                'nombre' => 'Capacitación en Herramientas Digitales',
                'descripcion' => 'Capacitación en Office 365, Google Workspace, etc.',
                'categoria' => 'Capacitación',
                'precio' => 500.00,
                'tipo_precio' => 'dia',
                'duracion_estimada' => 480, // 8 horas
            ],
            [
                'codigo' => 'SERV-006',
                'nombre' => 'Diseño de Imagen Corporativa',
                'descripcion' => 'Diseño de logo, branding y material gráfico',
                'categoria' => 'Diseño',
                'precio' => 1200.00,
                'tipo_precio' => 'proyecto',
                'duracion_estimada' => 2400, // 40 horas
            ],
        ];

        foreach ($servicios as $servicio) {
            Servicio::create(array_merge(['sede_id' => $sede->id], $servicio));
        }
    }
}
