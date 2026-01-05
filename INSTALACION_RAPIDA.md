# ⚡ INSTALACIÓN RÁPIDA - CRM BACKEND

## 🚀 Método 1: Script Automático (Recomendado)

### Windows PowerShell
```powershell
# Desde la raíz del proyecto
.\install.ps1
```

### Comandos Manuales (si prefieres hacerlo paso a paso)
```bash
# Paso 1: Instalar dependencias
composer install --no-interaction --prefer-dist --optimize-autoloader

# Paso 2: Crear base de datos
php artisan migrate:fresh --force

# Paso 3: Poblar datos de prueba
php artisan db:seed --force

# Paso 4: Generar clave de aplicación
php artisan key:generate --force

# Paso 5: Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## 🛠️ Método 2: Instalación Manual Detallada

### 1. Instalar Dependencias
```bash
composer install
```

### 2. Configurar Archivo .env
```bash
# Copiar archivo de ejemplo
cp .env.example .env

# Editar configuración de base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crm_backend
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generar Clave de Aplicación
```bash
php artisan key:generate
```

### 4. Ejecutar Migraciones
```bash
php artisan migrate:fresh
```

### 5. Ejecutar Seeders
```bash
# Opción A: Todos los seeders (recomendado)
php artisan db:seed

# Opción B: Solo CRM
php artisan db:seed --class=CrmSeeder

# Opción C: Paso a paso
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=EmpresaSedeSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=ConfiguracionCrmSeeder
php artisan db:seed --class=ProductoServicioSeeder
php artisan db:seed --class=CrmDataSeeder
```

### 6. Iniciar Servidor
```bash
php artisan serve
```

**Aplicación disponible en:** `http://localhost:8000`

---

## 👥 Usuarios de Prueba

| Email | Password | Rol |
|-------|----------|-----|
| `admin@crm.com` | `admin123` | Administrador |
| `gerente@crm.com` | `gerente123` | Gerente |
| `vendedor1@crm.com` | `vendedor123` | Vendedor |
| `vendedor2@crm.com` | `vendedor123` | Vendedor |
| `usuario@crm.com` | `usuario123` | Usuario |

---

## 🧪 Probar la API

### 1. Login
```bash
curl -X POST http://localhost:8000/api/auth/legacy/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@crm.com",
    "password": "admin123"
  }'
```

### 2. Obtener Usuario Autenticado
```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer TU_TOKEN"
```

### 3. Listar Leads
```bash
curl -X GET http://localhost:8000/api/v1/leads \
  -H "Authorization: Bearer TU_TOKEN"
```

---

## ✅ Verificación

### Verificar Migraciones
```bash
php artisan migrate:status
```

### Verificar Usuarios
```bash
php artisan tinker
```
```php
User::all()->pluck('email');
```

### Verificar Roles
```php
Role::all()->pluck('display_name', 'name');
```

---

## 🔧 Troubleshooting

### Error: "SQLSTATE[HY000] [1049] Unknown database"
```bash
# Crear la base de datos primero
mysql -u root -p
CREATE DATABASE crm_backend CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

### Error: "Class 'User' not found"
```bash
composer dump-autoload
```

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "Your Composer dependencies require a PHP version >= 8.3.0"
En Laragon:
1. Clic derecho en el ícono de Laragon
2. PHP → Version → Selecciona 8.3 o superior
3. Reinicia Laragon
4. Verifica: `php -v`

### Limpiar Todo y Empezar de Nuevo
```bash
php artisan migrate:fresh
php artisan db:seed
php artisan cache:clear
php artisan config:clear
```

---

## 📚 Documentación Completa

- **Autenticación:** `AUTENTICACION.md`
- **Ejemplos de API:** `EJEMPLOS_API.md`
- **Cambios en Migraciones:** `MIGRACIONES_REESTRUCTURADAS.md`
- **README Principal:** `CRM_README.md`

---

## 🎯 Después de la Instalación

### Iniciar el Servidor
```bash
php artisan serve
```

### Acceder a la Aplicación
- **API:** http://localhost:8000/api
- **Reportes:** http://localhost:8000/reportes

### Probar el Login
1. Ir a tu frontend
2. Usar email: `admin@crm.com`
3. Password: `admin123`
4. Guardar el token recibido
5. Usar el token en todos los requests

---

**💡 Consejo:** Usa Postman o Insomnia para probar los endpoints más fácilmente.
```
Base URL: http://localhost:8000/api/v1
```

### Reportes Web
```
Dashboard: http://localhost:8000/reportes
```

---

## 📚 Endpoints Principales

### Autenticación
```bash
# Obtener token
POST http://localhost:8000/api/auth/token
{
  "email": "vendedor1@techcrm.com",
  "password": "password123"
}
```

### Leads
```bash
# Listar leads
GET http://localhost:8000/api/v1/leads
Authorization: Bearer {token}

# Canvas Kanban
GET http://localhost:8000/api/v1/canvas
Authorization: Bearer {token}

# Embudo de ventas
GET http://localhost:8000/api/v1/embudo
Authorization: Bearer {token}
```

### Clientes
```bash
GET http://localhost:8000/api/v1/clientes
Authorization: Bearer {token}
```

---

## 🎨 Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/V1/          # Controladores REST API
│   ├── Requests/             # Validaciones (FormRequests)
│   └── Responses/            # Trait ApiResponse
├── Models/                   # Modelos Eloquent
└── Policies/                 # Autorización

database/
├── migrations/               # Todas las tablas del CRM
└── seeders/
    ├── EmpresaSedeSeeder.php
    ├── ConfiguracionCrmSeeder.php
    ├── ProductoServicioSeeder.php
    ├── CrmDataSeeder.php
    └── CrmSeeder.php         # ⭐ Seeder principal

resources/views/reportes/     # Vistas Blade de reportes

routes/
├── api.php                   # Rutas API versionadas
└── web.php                   # Rutas de reportes
```

---

## ✅ Verificación Post-Instalación

### Verificar Migraciones
```bash
php artisan migrate:status
```

### Verificar Rutas API
```bash
php artisan route:list --path=api/v1
```

### Verificar Datos
```bash
# Conéctate a tu base de datos y verifica:
SELECT COUNT(*) FROM empresas;      # Debe ser 2
SELECT COUNT(*) FROM leads;          # Debe ser >= 5
SELECT COUNT(*) FROM medios_contacto;# Debe ser 9
SELECT COUNT(*) FROM niveles_crm;   # Debe ser 7
```

---

## 🔥 Comandos Rápidos

```bash
# Reiniciar todo desde cero
php artisan migrate:fresh --seed

# Solo ejecutar seeder CRM (sin borrar datos)
php artisan db:seed --class=CrmSeeder

# Ver todas las rutas
php artisan route:list

# Limpiar cache
php artisan optimize:clear
```

---

## 🧪 Probar la API

### Con cURL:
```bash
# 1. Obtener token
curl -X POST http://localhost:8000/api/auth/token \
  -H "Content-Type: application/json" \
  -d '{"email":"vendedor1@techcrm.com","password":"password123"}'

# 2. Listar leads
curl -X GET http://localhost:8000/api/v1/leads \
  -H "Authorization: Bearer TU_TOKEN_AQUI"
```

### Con Postman:
1. Importa la colección (puedes crear una con los endpoints del README)
2. Configura variable de entorno `base_url`: `http://localhost:8000`
3. Obtén token en `/api/auth/token`
4. Usa el token en las demás peticiones

---

## 📊 Probar Reportes

1. Abre en navegador: `http://localhost:8000/reportes`
2. Verás el dashboard con 6 reportes disponibles
3. Cada reporte tiene filtros por fecha
4. Puedes imprimir con el botón "Imprimir"

---

## ❓ Solución de Problemas

### Error: "SQLSTATE[HY000] [2002]"
```bash
# Verifica que MySQL esté corriendo
# En Windows (XAMPP/Laragon): Inicia MySQL desde el panel
# Verifica .env:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
```

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Token mismatch"
```bash
php artisan key:generate
php artisan config:clear
```

---

## 🎯 Próximos Pasos

1. ✅ Ejecutar migraciones y seeders
2. ✅ Probar autenticación API
3. ✅ Explorar endpoints de leads
4. ✅ Ver reportes en navegador
5. 🚀 Comenzar a desarrollar tu frontend

---

**¿Necesitas ayuda?** Revisa `CRM_README.md` para documentación completa.
