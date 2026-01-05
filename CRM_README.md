# Sistema CRM - Backend Laravel 12

Sistema de gestión de relaciones con clientes (CRM) modular basado en Laravel 12, inspirado en Odoo CRM.

## 🚀 Características

### Módulos Implementados

#### 1. MANTENIMIENTO
- ✅ Gestión de Empresas y Sedes (multi-empresa)
- ✅ Clientes con información completa
- ✅ Productos y Servicios
- ✅ Proveedores
- ✅ Medios de Contacto (WhatsApp, Facebook, Email, etc.)
- ✅ Niveles CRM (Estados del embudo de ventas)
- ✅ SoftDeletes en entidades críticas

#### 2. CRM
- ✅ **Leads**: Gestión completa del ciclo de vida
  - CRUD completo
  - Asignación de usuarios
  - Seguimiento de interacciones
  - Conversión a cliente
- ✅ **Clientes**: Gestión post-conversión
  - Historial heredado del lead
  - Productos y servicios contratados
- ✅ **Canvas CRM (Kanban)**: Vista de embudo interactiva
  - Agrupación por niveles
  - Movimiento entre estados
  - Métricas en tiempo real
- ✅ **Embudo de Ventas**: Análisis de conversión
  - Total de leads por nivel
  - Tasa de cierre
  - Métricas de ventas
- ✅ **Campañas de Marketing**
  - Presupuesto y gasto
  - ROI y costo por lead
  - Leads asociados

#### 3. REPORTES (Blade Views)
- ✅ Reporte por Producto/Servicio
- ✅ Reporte por Usuario (Desempeño de ventas)
- ✅ Reporte de Ingresos (Ventas concretadas)
- ✅ Reporte de Leads por Nivel
- ✅ Gráficos interactivos con Chart.js
- ✅ Exportación a PDF (print-friendly)

#### 4. API REST
- ✅ Rutas versionadas (`/api/v1`)
- ✅ Respuestas JSON estandarizadas
- ✅ Validación con FormRequests
- ✅ Policies de autorización
- ✅ Paginación y filtros

## 📋 Requisitos

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Laravel 12

## 🛠️ Instalación

### 1. Instalar dependencias
```bash
composer install
```

### 2. Configurar base de datos
```bash
# Copiar archivo de configuración
cp .env.example .env

# Editar .env con tus credenciales de base de datos
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_bd
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

### 3. Ejecutar migraciones
```bash
php artisan migrate
```

### 4. Poblar base de datos con datos de prueba
```bash
php artisan db:seed --class=CrmSeeder
```

Este seeder creará:
- 2 Empresas con sus sedes
- Medios de contacto (WhatsApp, Facebook, etc.)
- 7 Niveles CRM (Nuevo → Ganado/Perdido)
- Productos y servicios
- Proveedores
- 2 Usuarios vendedores
- 2 Campañas activas
- 5 Leads de ejemplo
- 1 Cliente convertido
- Interacciones de ejemplo

### 5. Generar clave de aplicación
```bash
php artisan key:generate
```

### 6. Iniciar servidor
```bash
php artisan serve
```

## 📚 Endpoints API

### Autenticación
```
POST   /api/auth/token          - Generar token de acceso
POST   /api/auth/legacy/login   - Login
POST   /api/logout              - Cerrar sesión
GET    /api/me                  - Usuario autenticado
```

### Empresas y Sedes
```
GET    /api/v1/empresas         - Listar empresas
POST   /api/v1/empresas         - Crear empresa
GET    /api/v1/empresas/{id}    - Ver empresa
PUT    /api/v1/empresas/{id}    - Actualizar empresa
DELETE /api/v1/empresas/{id}    - Eliminar empresa

GET    /api/v1/sedes            - Listar sedes
POST   /api/v1/sedes            - Crear sede
GET    /api/v1/sedes/{id}       - Ver sede
PUT    /api/v1/sedes/{id}       - Actualizar sede
DELETE /api/v1/sedes/{id}       - Eliminar sede
```

### Clientes
```
GET    /api/v1/clientes                      - Listar clientes
POST   /api/v1/clientes                      - Crear cliente
GET    /api/v1/clientes/{id}                 - Ver cliente
PUT    /api/v1/clientes/{id}                 - Actualizar cliente
DELETE /api/v1/clientes/{id}                 - Eliminar cliente
GET    /api/v1/clientes/{id}/historial       - Historial de interacciones
GET    /api/v1/clientes/{id}/contrataciones  - Productos y servicios contratados
```

### Leads
```
GET    /api/v1/leads                     - Listar leads
POST   /api/v1/leads                     - Crear lead
GET    /api/v1/leads/{id}                - Ver lead
PUT    /api/v1/leads/{id}                - Actualizar lead
DELETE /api/v1/leads/{id}                - Eliminar lead
POST   /api/v1/leads/{id}/mover-nivel    - Mover lead entre niveles
POST   /api/v1/leads/{id}/convertir      - Convertir lead a cliente
GET    /api/v1/leads/{id}/interacciones  - Historial de interacciones
```

### Canvas CRM (Kanban)
```
GET    /api/v1/canvas               - Vista de embudo (leads por nivel)
POST   /api/v1/canvas/mover-lead    - Mover lead (drag & drop)
GET    /api/v1/canvas/estadisticas  - Estadísticas del canvas
```

### Embudo de Ventas
```
GET    /api/v1/embudo                   - Métricas del embudo
GET    /api/v1/embudo/tiempo-por-nivel  - Análisis de tiempos
```

### Campañas
```
GET    /api/v1/campanas              - Listar campañas
POST   /api/v1/campanas              - Crear campaña
GET    /api/v1/campanas/{id}         - Ver campaña
PUT    /api/v1/campanas/{id}         - Actualizar campaña
DELETE /api/v1/campanas/{id}         - Eliminar campaña
GET    /api/v1/campanas/{id}/metricas - Métricas de campaña
```

### Productos y Servicios
```
GET    /api/v1/productos   - Listar productos
POST   /api/v1/productos   - Crear producto
GET    /api/v1/servicios   - Listar servicios
POST   /api/v1/servicios   - Crear servicio
```

### Interacciones
```
GET    /api/v1/interacciones                       - Listar interacciones
POST   /api/v1/interacciones                       - Registrar interacción
GET    /api/v1/interacciones/pendientes/seguimiento - Interacciones con seguimiento pendiente
```

## 📊 Reportes Web

Accede a los reportes en:
```
http://localhost:8000/reportes
```

Reportes disponibles:
- **Productos y Servicios**: Ventas por producto/servicio
- **Desempeño por Usuario**: Rendimiento de vendedores
- **Ingresos**: Análisis de ventas concretadas
- **Leads por Nivel**: Distribución en el embudo
- **Campañas**: Métricas y ROI

## 🔐 Autenticación

El sistema usa **Laravel Sanctum** para autenticación API.

### Obtener Token
```bash
POST /api/auth/token
Content-Type: application/json

{
  "email": "vendedor1@techcrm.com",
  "password": "password123"
}
```

### Usar Token
```bash
GET /api/v1/leads
Authorization: Bearer {tu_token}
```

## 🗄️ Estructura de Base de Datos

### Tablas Principales
- `empresas` - Empresas del sistema
- `sedes` - Sedes de empresas (multi-ubicación)
- `users` - Usuarios del sistema
- `clientes` - Clientes convertidos
- `leads` - Oportunidades de venta
- `productos` - Catálogo de productos
- `servicios` - Catálogo de servicios
- `proveedores` - Proveedores
- `campanas` - Campañas de marketing
- `interacciones` - Historial de contactos
- `medios_contacto` - Canales de captación
- `niveles_crm` - Estados del embudo

### Relaciones Importantes
- Cada tabla está amarrada a una **sede** (multi-empresa)
- Los leads pueden convertirse en **clientes**
- Las **interacciones** son polimórficas (Lead/Cliente)
- Clientes pueden tener múltiples **productos** y **servicios**

## 🎨 Buenas Prácticas Implementadas

✅ **Repository Pattern** (opcional, listo para implementar)  
✅ **FormRequests** para validación  
✅ **Policies** para autorización  
✅ **Scopes** en modelos  
✅ **Accessors** para datos calculados  
✅ **SoftDeletes** en entidades críticas  
✅ **Respuestas API estandarizadas**  
✅ **Código limpio y comentado**  
✅ **Seeders realistas**  

## 📝 Usuarios de Prueba

Después de ejecutar el seeder:

```
Vendedor 1:
Email: vendedor1@techcrm.com
Password: password123

Vendedor 2:
Email: vendedor2@techcrm.com
Password: password123
```

## 🔧 Comandos Útiles

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Ver rutas
php artisan route:list

# Ejecutar migraciones desde cero
php artisan migrate:fresh --seed

# Ejecutar solo el seeder del CRM
php artisan db:seed --class=CrmSeeder
```

## 📦 Módulos Futuros (Extensible)

- [ ] Dashboard con widgets
- [ ] Notificaciones en tiempo real
- [ ] Exportación de reportes a Excel
- [ ] Integración con email (SMTP)
- [ ] Integración con WhatsApp Business API
- [ ] Calendario de actividades
- [ ] Tareas y recordatorios
- [ ] Cotizaciones y contratos

## 🤝 Contribución

Este sistema está listo para ser extendido. La arquitectura modular permite agregar nuevas funcionalidades sin afectar el código existente.

## 📄 Licencia

Sistema desarrollado para uso empresarial.

---

**Desarrollado con ❤️ usando Laravel 12**
