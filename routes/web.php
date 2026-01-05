<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReporteController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas (añade en api.php si quieres usar mismo dominio para SPA; si no, en web.php)
Route::post('/auth/web/login', [AuthController::class, 'loginWeb']);
Route::post('/auth/web/logout', [AuthController::class, 'logoutWeb'])->middleware('auth');

// ========== RUTAS DE REPORTES ==========
Route::prefix('reportes')->name('reportes.')->group(function () {
    Route::get('/', [ReporteController::class, 'index'])->name('index');
    Route::get('/productos-servicios', [ReporteController::class, 'productosServicios'])->name('productos-servicios');
    Route::get('/usuarios', [ReporteController::class, 'usuarios'])->name('usuarios');
    Route::get('/ingresos', [ReporteController::class, 'ingresos'])->name('ingresos');
    Route::get('/leads-por-nivel', [ReporteController::class, 'leadsPorNivel'])->name('leads-por-nivel');
    Route::get('/campanas', [ReporteController::class, 'campanas'])->name('campanas');
    Route::get('/consolidado', [ReporteController::class, 'consolidado'])->name('consolidado');
});
