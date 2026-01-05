# 🚀 SCRIPT DE INSTALACIÓN RÁPIDA

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "   CRM BACKEND - INSTALACIÓN" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# Verificar si estamos en el directorio correcto
if (-not (Test-Path "artisan")) {
    Write-Host "❌ Error: No se encuentra el archivo 'artisan'" -ForegroundColor Red
    Write-Host "   Ejecuta este script desde la raíz del proyecto Laravel" -ForegroundColor Yellow
    exit 1
}

Write-Host "📦 Paso 1: Instalando dependencias..." -ForegroundColor Yellow
composer install --no-interaction --prefer-dist --optimize-autoloader

Write-Host ""
Write-Host "🗄️  Paso 2: Creando base de datos..." -ForegroundColor Yellow
php artisan migrate:fresh --force

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Error en las migraciones" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "🌱 Paso 3: Poblando base de datos..." -ForegroundColor Yellow
php artisan db:seed --force

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Error en los seeders" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "🔑 Paso 4: Generando clave de aplicación..." -ForegroundColor Yellow
php artisan key:generate --force

Write-Host ""
Write-Host "🧹 Paso 5: Limpiando caché..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan route:clear

Write-Host ""
Write-Host "=====================================" -ForegroundColor Green
Write-Host "   ✅ INSTALACIÓN COMPLETADA" -ForegroundColor Green
Write-Host "=====================================" -ForegroundColor Green
Write-Host ""
Write-Host "👥 USUARIOS DE PRUEBA:" -ForegroundColor Cyan
Write-Host "   📧 admin@crm.com" -ForegroundColor White
Write-Host "   🔐 admin123" -ForegroundColor Gray
Write-Host ""
Write-Host "   📧 gerente@crm.com" -ForegroundColor White
Write-Host "   🔐 gerente123" -ForegroundColor Gray
Write-Host ""
Write-Host "   📧 vendedor1@crm.com" -ForegroundColor White
Write-Host "   🔐 vendedor123" -ForegroundColor Gray
Write-Host ""
Write-Host "🚀 Para iniciar el servidor:" -ForegroundColor Yellow
Write-Host "   php artisan serve" -ForegroundColor White
Write-Host ""
Write-Host "📚 Documentación disponible en:" -ForegroundColor Yellow
Write-Host "   - AUTENTICACION.md" -ForegroundColor White
Write-Host "   - EJEMPLOS_API.md" -ForegroundColor White
Write-Host "   - MIGRACIONES_REESTRUCTURADAS.md" -ForegroundColor White
Write-Host ""
