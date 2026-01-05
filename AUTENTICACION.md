# 🔐 GUÍA DE AUTENTICACIÓN - CRM BACKEND

## 📋 Estructura de Base de Datos

### Tabla: `roles`
```sql
id bigint [pk]
name varchar [unique] -- admin, gerente, vendedor, usuario
display_name varchar
description text
status boolean
created_at timestamp
updated_at timestamp
```

### Tabla: `users`
```sql
id bigint [pk]
name varchar
email varchar [unique]
password varchar
role varchar -- admin, gerente, vendedor, usuario
status boolean
email_verified_at timestamp
remember_token varchar
created_at timestamp
updated_at timestamp
sede_id bigint [fk: sedes.id]
phone varchar
address text
dni varchar
photo varchar
last_login_at timestamp
```

---

## 🚀 Instalación y Migración

### 1. Ejecutar Migraciones
```bash
php artisan migrate:fresh
```

### 2. Ejecutar Seeders
```bash
# Opción 1: Seeder individual de roles
php artisan db:seed --class=RoleSeeder

# Opción 2: Seeder individual de usuarios
php artisan db:seed --class=UserSeeder

# Opción 3: Todo junto (CRM completo)
php artisan db:seed --class=CrmSeeder
```

---

## 👥 Usuarios de Prueba

| Email | Password | Rol | Permisos |
|-------|----------|-----|----------|
| `admin@crm.com` | `admin123` | admin | Acceso total (*) |
| `gerente@crm.com` | `gerente123` | gerente | Leads, Clientes, Campañas, Reportes |
| `vendedor1@crm.com` | `vendedor123` | vendedor | Leads, Clientes, Interacciones |
| `vendedor2@crm.com` | `vendedor123` | vendedor | Leads, Clientes, Interacciones |
| `usuario@crm.com` | `usuario123` | usuario | Solo lectura |

---

## 🔑 Endpoints de Autenticación

### 1. Login (Obtener Token)
```http
POST /api/auth/legacy/login
Content-Type: application/json

{
  "email": "vendedor1@crm.com",
  "password": "vendedor123",
  "device_name": "web-browser"
}
```

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "message": "Login exitoso",
  "data": {
    "access_token": "1|abcdefghijklmnopqrstuvwxyz",
    "token_type": "Bearer",
    "user": {
      "id": 3,
      "name": "Juan Vendedor",
      "email": "vendedor1@crm.com",
      "role": "vendedor",
      "status": true,
      "sede_id": 1
    },
    "abilities": [
      "leads:*",
      "clientes:*",
      "campanas:read",
      "interacciones:*",
      "productos:read",
      "servicios:read"
    ]
  }
}
```

**Error 401 (Credenciales Inválidas):**
```json
{
  "success": false,
  "message": "Credenciales inválidas"
}
```

**Error 403 (Usuario Bloqueado):**
```json
{
  "success": false,
  "message": "Usuario bloqueado o inactivo"
}
```

---

### 2. Obtener Información del Usuario Autenticado
```http
GET /api/me
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz
```

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "id": 3,
    "name": "Juan Vendedor",
    "email": "vendedor1@crm.com",
    "role": "vendedor",
    "status": true,
    "sede_id": 1,
    "phone": "977666555",
    "dni": "34567890",
    "last_login_at": "2026-01-04T15:30:00.000000Z"
  }
}
```

---

### 3. Logout (Cerrar Sesión)
```http
POST /api/logout
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Token revocado"
}
```

---

### 4. Cambiar Contraseña
```http
POST /api/auth/password/update
Authorization: Bearer 1|abcdefghijklmnopqrstuvwxyz
Content-Type: application/json

{
  "current_password": "vendedor123",
  "new_password": "nuevapassword123",
  "new_password_confirmation": "nuevapassword123"
}
```

---

## 🎯 Sistema de Permisos (Abilities)

### Admin
```json
["*"]  // Acceso total
```

### Gerente
```json
[
  "leads:*",
  "clientes:*",
  "campanas:*",
  "reportes:*",
  "usuarios:read",
  "productos:*",
  "servicios:*"
]
```

### Vendedor
```json
[
  "leads:*",
  "clientes:*",
  "campanas:read",
  "interacciones:*",
  "productos:read",
  "servicios:read"
]
```

### Usuario
```json
[
  "leads:read",
  "clientes:read",
  "productos:read",
  "servicios:read"
]
```

---

## 🛡️ Middleware de Protección

### Proteger Rutas con Sanctum
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leads', [LeadController::class, 'index']);
});
```

### Proteger con Abilities Específicos
```php
Route::middleware(['auth:sanctum', 'abilities:leads:create'])->group(function () {
    Route::post('/leads', [LeadController::class, 'store']);
});
```

---

## 🔧 Uso en el Frontend

### 1. Guardar Token después del Login
```javascript
// Login
const response = await fetch('/api/auth/legacy/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    email: 'vendedor1@crm.com',
    password: 'vendedor123',
    device_name: 'web-app'
  })
});

const data = await response.json();

if (data.success) {
  // Guardar token en localStorage
  localStorage.setItem('token', data.data.access_token);
  localStorage.setItem('user', JSON.stringify(data.data.user));
  localStorage.setItem('abilities', JSON.stringify(data.data.abilities));
}
```

### 2. Enviar Token en Requests
```javascript
const token = localStorage.getItem('token');

const response = await fetch('/api/v1/leads', {
  method: 'GET',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});

const leads = await response.json();
```

### 3. Logout
```javascript
const token = localStorage.getItem('token');

await fetch('/api/logout', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

// Limpiar localStorage
localStorage.removeItem('token');
localStorage.removeItem('user');
localStorage.removeItem('abilities');
```

### 4. Verificar Permisos en el Frontend
```javascript
const abilities = JSON.parse(localStorage.getItem('abilities'));

function canCreate(resource) {
  return abilities.includes('*') || 
         abilities.includes(`${resource}:*`) || 
         abilities.includes(`${resource}:create`);
}

// Uso
if (canCreate('leads')) {
  // Mostrar botón "Crear Lead"
}
```

---

## 🧪 Pruebas con cURL

### Login
```bash
curl -X POST http://localhost:8000/api/auth/legacy/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "vendedor1@crm.com",
    "password": "vendedor123"
  }'
```

### Obtener Usuario
```bash
curl -X GET http://localhost:8000/api/me \
  -H "Authorization: Bearer TU_TOKEN"
```

### Listar Leads
```bash
curl -X GET http://localhost:8000/api/v1/leads \
  -H "Authorization: Bearer TU_TOKEN"
```

---

## ✅ Checklist de Integración

- [ ] Migraciones ejecutadas (`php artisan migrate:fresh`)
- [ ] Seeders ejecutados (`php artisan db:seed`)
- [ ] Login funcionando con usuarios de prueba
- [ ] Token guardado en localStorage
- [ ] Headers Authorization en todos los requests
- [ ] Manejo de errores 401 (token inválido/expirado)
- [ ] Redirección a login cuando token expire
- [ ] Logout limpia localStorage
- [ ] Permisos verificados en el frontend según abilities

---

## 🔍 Troubleshooting

### Error: "Unauthenticated"
- Verificar que el header `Authorization: Bearer TOKEN` esté presente
- Verificar que el token no haya sido revocado
- Verificar que el token sea válido

### Error: "Usuario bloqueado o inactivo"
- Verificar campo `status` del usuario en la base de datos
- Actualizar: `UPDATE users SET status = 1 WHERE email = 'usuario@email.com'`

### Token no funciona después de migrate:fresh
- Ejecutar seeders nuevamente
- Generar nuevo token con login

---

**💡 Nota:** El sistema usa Laravel Sanctum para autenticación basada en tokens. Cada token tiene abilities específicos según el rol del usuario.
