# IPDNSAC Backend - Sistema ERP (Casa de Empeño + Créditos Vehiculares)

API REST desarrollada con **Laravel 12** + **Sanctum** para autenticación con base de datos

## 📋 Requisitos

- **PHP**: >= 8.3
- **Composer**: >= 2.x
- **MySQL**: >= 5.7 / MariaDB >= 10.3
- **Node.js**: >= 20.x (para assets)
- **Laragon** (recomendado) o servidor web con soporte PHP

---

## 🚀 Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/gerssonoliva/ipdnsac-backend.git
cd ipdnsac-backend
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar variables de entorno

Copia el archivo de ejemplo y genera la clave de aplicación:

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Configurar base de datos


Edita el archivo .env con las credenciales de tu base de datos legacy existente:

```bash
# Configuración regional (Perú)
APP_TIMEZONE=America/Lima
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
APP_FAKER_LOCALE=es_PE

# Base de datos MySQL legacy
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ipdnsac_legacy  # Tu base de datos existente
DB_USERNAME=root
DB_PASSWORD=

# Sesiones (requerido para Sanctum)
SESSION_DRIVER=database
SESSION_DOMAIN=localhost

# Sanctum para SPA (Vue3)
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173

# CORS para desarrollo local
# Configurado en config/cors.php
```

### 5. Ejecutar migraciones

⚠️ IMPORTANTE: Este proyecto trabaja sobre una base de datos legacy existente. Las migraciones NO crean las tablas principales, solo agregan columnas/índices necesarios para Laravel.

```bash
# Crear tablas auxiliares de Laravel (cache, jobs, sessions, tokens)
php artisan migrate
```

---

## 🌐 CORS (Cross-Origin)

Configurado en cors.php para permitir Vue3 en desarrollo:

```php
<?php
'allowed_origins' => [
    'http://localhost:5173',  // Vite dev server
    'http://127.0.0.1:5173',
],
'supports_credentials' => true,
```

---

## 📝 Convenciones

Nombres de Tablas Legacy
Mantener nomenclatura original con prefijo tb_:

- tb_usuario - Usuarios del sistema
- tb_creditomenor - Créditos vehiculares
- tb_cliente - Clientes
- tb_cuotatipo - Tipos de cuota

Respuestas API

Usar trait ApiResponse para consistencia:

```bash
// Success
return $this->success($data, 'Mensaje', 200);

// Error
return $this->error('Mensaje de error', 422);
```


---

## 📦 Stack Tecnológico

- Backend: Laravel 12 (PHP 8.3)
- Base de datos: MySQL/MariaDB (legacy schema)
- Autenticación: Laravel Sanctum 4.2
- Hash: Bcrypt (migración desde MD5)
- API: RESTful JSON
- Logs: Monolog (stack channel)

---

## 📂 Estructura del Proyecto

```graph
ipdnsac-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php         # Login/logout con tokens
│   │   │   ├── LegacyAuthController.php   # Login legacy MD5→bcrypt
│   │   │   └── PasswordController.php     # Cambio de contraseña
│   │   ├── Middleware/
│   │   │   └── ApiRequestLogger.php       # Log de requests API
│   │   └── Responses/
│   │       └── ApiResponse.php            # Trait para respuestas JSON
│   └── Models/
│       ├── User.php                       # Modelo legacy (tb_usuario)
│       ├── Cliente.php                    # Clientes de créditos
│       ├── Creditomenor.php               # Créditos vehiculares
│       ├── Cuotatipo.php                  # Tipos de cuota
│       ├── Moneda.php                     # Monedas (PEN, USD)
│       ├── Representante.php              # Representantes legales
│       ├── Cuentadeposito.php             # Cuentas bancarias
│       └── Empresa.php                    # Datos de la empresa
├── bootstrap/
│   └── app.php                            # Configuración Laravel 12 (middleware, excepciones)
├── config/
│   └── cors.php                           # CORS para Vue3/Flutter
├── database/
│   ├── migrations/                        # Solo actualizaciones a tablas legacy
│   └── seeders/
│       └── AdminUserSeeder.php            # Usuario de prueba
├── routes/
│   └── api.php                            # Rutas API REST
└── .env.example                           # Variables de entorno
```