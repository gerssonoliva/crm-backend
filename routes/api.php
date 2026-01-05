<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LegacyAuthController;
use App\Http\Controllers\PasswordController;

// ========== RUTAS API V1 CRM ==========
use App\Http\Controllers\Api\V1\EmpresaController;
use App\Http\Controllers\Api\V1\SedeController;
use App\Http\Controllers\Api\V1\ClienteController;
use App\Http\Controllers\Api\V1\LeadController;
use App\Http\Controllers\Api\V1\ProductoController;
use App\Http\Controllers\Api\V1\ServicioController;
use App\Http\Controllers\Api\V1\ProveedorController;
use App\Http\Controllers\Api\V1\CampanaController;
use App\Http\Controllers\Api\V1\InteraccionController;
use App\Http\Controllers\Api\V1\CanvasController;
use App\Http\Controllers\Api\V1\EmbudoController;
use App\Http\Controllers\Api\V1\MedioContactoController;

// Emisión de token personal (Bearer) para Postman / Flutter
Route::post('/auth/token', [AuthController::class, 'issueToken']);

// Login para CRM
Route::post('/v1/auth/legacy/login', [LegacyAuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/auth/password/update', [PasswordController::class,'update']);

// Rutas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {

    
    Route::get('/v1/me', [LegacyAuthController::class, 'me']); // Info del usuario autenticado
    Route::post('/v1/logout', [LegacyAuthController::class, 'logout']); // Cierre de sesion

    // Revocar el token actual (Bearer del header)
    Route::post('/auth/token/revoke', [AuthController::class, 'revokeCurrentToken']);

    // Ejemplo de protección por abilities (scopes del token)
    Route::get('/secure/pawn-items', function () {
        return response()->json(['ok' => true]);
    })->middleware('abilities:pawn:read');

    // ========== API V1 CRM ==========
    Route::prefix('v1')->group(function () {

        // Módulo Mantenimiento
        Route::apiResource('empresas', EmpresaController::class);
        Route::apiResource('sedes', SedeController::class);
        Route::apiResource('proveedores', ProveedorController::class);
        Route::apiResource('productos', ProductoController::class);
        Route::apiResource('servicios', ServicioController::class);

        // Módulo Configuración CRM
        Route::apiResource('medios-contacto', MedioContactoController::class);
        Route::get('medios-contacto/estadisticas/uso', [MedioContactoController::class, 'estadisticas']);
        Route::post('medios-contacto/{id}/restore', [MedioContactoController::class, 'restore']);
        Route::delete('medios-contacto/{id}/force', [MedioContactoController::class, 'forceDestroy']);

        // Módulo CRM - Clientes
        Route::apiResource('clientes', ClienteController::class);
        Route::get('clientes/{cliente}/historial', [ClienteController::class, 'historial']);
        Route::get('clientes/{cliente}/contrataciones', [ClienteController::class, 'contrataciones']);

        // Módulo CRM - Leads
        Route::apiResource('leads', LeadController::class);
        Route::post('leads/{lead}/mover-nivel', [LeadController::class, 'moverNivel']);
        Route::post('leads/{lead}/convertir', [LeadController::class, 'convertir']);
        Route::get('leads/{lead}/interacciones', [LeadController::class, 'interacciones']);

        // Módulo CRM - Canvas/Kanban
        Route::get('canvas', [CanvasController::class, 'index']);
        Route::post('canvas/mover-lead', [CanvasController::class, 'moverLead']);
        Route::get('canvas/estadisticas', [CanvasController::class, 'estadisticas']);

        // Módulo CRM - Embudo de Ventas
        Route::get('embudo', [EmbudoController::class, 'index']);
        Route::get('embudo/tiempo-por-nivel', [EmbudoController::class, 'tiempoPorNivel']);

        // Módulo CRM - Campañas
        Route::apiResource('campanas', CampanaController::class);
        Route::get('campanas/{campana}/metricas', [CampanaController::class, 'metricas']);

        // Módulo CRM - Interacciones
        Route::apiResource('interacciones', InteraccionController::class);
        Route::get('interacciones/pendientes/seguimiento', [InteraccionController::class, 'pendientesSeguimiento']);

    });
});
