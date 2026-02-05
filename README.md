# Sistema de Agenda de Citas para Concesionario de Vehículos

## 📋 Descripción

Sistema completo de gestión de citas para concesionarios de vehículos, desarrollado en Laravel. Permite la administración de múltiples sedes, talleres, técnicos, vehículos y la programación de citas de servicio con validaciones de negocio robustas.

## 🎯 Características Principales

### Gestión de Infraestructura
- ✅ **Sedes**: Administración de múltiples ubicaciones del concesionario
- ✅ **Talleres**: Múltiples talleres por sede con centro de costo único (3 dígitos)
- ✅ **Puestos de Trabajo**: Estaciones de servicio con asignación flexible de técnicos
- ✅ **Escalabilidad**: Preparado para crecimiento sin cambios estructurales

### Gestión de Personal
- ✅ **Técnicos**: Registro con especialidades y disponibilidad
- ✅ **Asignación Dinámica**: Los técnicos pueden cambiar de puesto sin afectar historial
- ✅ **Control de Disponibilidad**: Gestión del estado de disponibilidad de técnicos

### Gestión de Clientes y Vehículos
- ✅ **Propietarios**: Registro sin duplicados (documento y email únicos)
- ✅ **Vehículos**: Información completa con placa única
- ✅ **Relaciones**: Un propietario puede tener múltiples vehículos

### Sistema de Citas
- ✅ **Estados de Cita**: Programada → Confirmada → Atendida / Cancelada
- ✅ **Validaciones Automáticas**:
  - No solapamiento de horarios
  - Horario laboral (8:00 AM - 6:00 PM)
  - No domingos
  - No fechas pasadas
- ✅ **Horarios Disponibles**: Consulta de disponibilidad en tiempo real
- ✅ **Reportes**: Estadísticas por período y sede

## 🏗️ Arquitectura

### Estructura del Proyecto

```
concesionario-citas/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CitaController.php
│   │   │   ├── TallerController.php
│   │   │   └── ...
│   │   └── Requests/
│   │       ├── StoreCitaRequest.php
│   │       └── StoreTallerRequest.php
│   ├── Models/
│   │   ├── Sede.php
│   │   ├── Taller.php
│   │   ├── PuestoTrabajo.php
│   │   ├── Tecnico.php
│   │   ├── Propietario.php
│   │   ├── Vehiculo.php
│   │   └── Cita.php
│   └── Services/
│       └── CitaService.php
├── database/
│   ├── migrations/
│   └── seeders/
└── routes/
    └── api.php
```

## 📊 Modelo de Datos

### Entidades y Relaciones

```
SEDE (1) -----> (N) TALLER
                    |
                    v
              PUESTO_TRABAJO (N) <---- (1) TECNICO
                    |
                    v
                  CITA (N) -----> (1) VEHICULO (N) -----> (1) PROPIETARIO
```

### Detalles de Entidades

#### SEDE
- `id`: Identificador único
- `nombre`: Nombre de la sede
- `direccion`: Dirección física
- `activo`: Estado de la sede

#### TALLER
- `id`: Identificador único
- `sede_id`: Referencia a la sede
- `nombre`: Nombre del taller
- `direccion`: Dirección del taller
- `centro_costo`: 3 dígitos únicos (puede iniciar en 0)
- `activo`: Estado del taller

#### PUESTO_TRABAJO
- `id`: Identificador único
- `taller_id`: Referencia al taller
- `tecnico_id`: Referencia al técnico (nullable)
- `numero_puesto`: Número identificador del puesto
- `area_especialidad`: Especialidad técnica del puesto
- `activo`: Estado del puesto

#### TECNICO
- `id`: Identificador único
- `tipo_documento`: CC, CE, TI, PEP, NIT
- `numero_documento`: Único
- `nombres`: Nombres del técnico
- `apellidos`: Apellidos del técnico
- `especialidad`: Área de especialización
- `celular`: Número de contacto
- `email`: Correo electrónico
- `disponible`: Disponibilidad actual

#### PROPIETARIO
- `id`: Identificador único
- `tipo_documento`: CC, CE, TI, PEP, NIT
- `numero_documento`: Único
- `nombres`: Nombres del propietario
- `apellidos`: Apellidos del propietario
- `celular`: Número de contacto
- `email`: Correo único
- `timestamps`

#### VEHICULO
- `id`: Identificador único
- `propietario_id`: Referencia al propietario
- `placa`: Identificador único
- `marca`: Marca del vehículo
- `linea_estilo`: Línea/Estilo del vehículo
- `modelo_año`: Año del modelo

#### CITA
- `id`: Identificador único
- `puesto_trabajo_id`: Referencia al puesto
- `vehiculo_id`: Referencia al vehículo
- `fecha`: Fecha de la cita
- `hora_inicio`: Hora de inicio
- `hora_fin`: Hora de finalización
- `duracion_minutos`: Duración en minutos
- `estado`: programada, confirmada, atendida, cancelada
- `observaciones`: Notas adicionales
- `motivo_cancelacion`: Razón de cancelación (si aplica)
- `confirmada_at`, `atendida_at`, `cancelada_at`: Timestamps de estados

## 🚀 Instalación

### Requisitos Previos

- PHP >= 8.1
- Composer
- MySQL >= 5.7 / PostgreSQL >= 12
- Laravel 10.x

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <repository-url>
cd concesionario-citas
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar variables de entorno**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurar base de datos en `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=concesionario_citas
DB_USERNAME=root
DB_PASSWORD=
```

5. **Ejecutar migraciones**
```bash
php artisan migrate
```

6. **Poblar base de datos (opcional)**
```bash
php artisan db:seed
```

7. **Iniciar servidor de desarrollo**
```bash
php artisan serve
```

El sistema estará disponible en `http://localhost:8000`

## 📡 API Endpoints

### Sedes
- `GET /api/v1/sedes` - Listar todas las sedes
- `POST /api/v1/sedes` - Crear nueva sede
- `GET /api/v1/sedes/{id}` - Obtener sede específica
- `PUT /api/v1/sedes/{id}` - Actualizar sede
- `DELETE /api/v1/sedes/{id}` - Eliminar sede

### Talleres
- `GET /api/v1/talleres` - Listar talleres
- `POST /api/v1/talleres` - Crear taller
- `GET /api/v1/talleres/{id}` - Obtener taller
- `PUT /api/v1/talleres/{id}` - Actualizar taller
- `DELETE /api/v1/talleres/{id}` - Desactivar taller

### Puestos de Trabajo
- `GET /api/v1/puestos-trabajo` - Listar puestos
- `POST /api/v1/puestos-trabajo` - Crear puesto
- `GET /api/v1/puestos-trabajo/{id}` - Obtener puesto
- `PUT /api/v1/puestos-trabajo/{id}` - Actualizar puesto
- `POST /api/v1/puestos-trabajo/{id}/asignar-tecnico` - Asignar técnico
- `POST /api/v1/puestos-trabajo/{id}/desasignar-tecnico` - Desasignar técnico

### Técnicos
- `GET /api/v1/tecnicos` - Listar técnicos
- `POST /api/v1/tecnicos` - Crear técnico
- `GET /api/v1/tecnicos/{id}` - Obtener técnico
- `PUT /api/v1/tecnicos/{id}` - Actualizar técnico
- `PATCH /api/v1/tecnicos/{id}/disponibilidad` - Cambiar disponibilidad

### Propietarios
- `GET /api/v1/propietarios` - Listar propietarios
- `POST /api/v1/propietarios` - Crear propietario
- `GET /api/v1/propietarios/{id}` - Obtener propietario
- `PUT /api/v1/propietarios/{id}` - Actualizar propietario
- `GET /api/v1/propietarios/buscar/documento/{documento}` - Buscar por documento

### Vehículos
- `GET /api/v1/vehiculos` - Listar vehículos
- `POST /api/v1/vehiculos` - Crear vehículo
- `GET /api/v1/vehiculos/{id}` - Obtener vehículo
- `PUT /api/v1/vehiculos/{id}` - Actualizar vehículo
- `GET /api/v1/vehiculos/buscar/placa/{placa}` - Buscar por placa
- `GET /api/v1/vehiculos/{id}/citas` - Obtener citas del vehículo

### Citas
- `GET /api/v1/citas` - Listar citas (con filtros)
- `POST /api/v1/citas` - Crear cita
- `GET /api/v1/citas/{id}` - Obtener cita
- `PUT /api/v1/citas/{id}` - Actualizar cita
- `POST /api/v1/citas/{id}/confirmar` - Confirmar cita
- `POST /api/v1/citas/{id}/atender` - Marcar como atendida
- `POST /api/v1/citas/{id}/cancelar` - Cancelar cita
- `GET /api/v1/citas/horarios/disponibles` - Consultar horarios disponibles
- `GET /api/v1/citas/reporte/general` - Obtener reporte

## 📝 Ejemplos de Uso

### Crear una Cita

```bash
POST /api/v1/citas
Content-Type: application/json

{
  "puesto_trabajo_id": 1,
  "vehiculo_id": 1,
  "fecha": "2025-02-10",
  "hora_inicio": "09:00:00",
  "duracion_minutos": 120,
  "observaciones": "Cambio de aceite y revisión general"
}
```

**Respuesta exitosa:**
```json
{
  "success": true,
  "message": "Cita creada exitosamente.",
  "data": {
    "id": 1,
    "puesto_trabajo_id": 1,
    "vehiculo_id": 1,
    "fecha": "2025-02-10",
    "hora_inicio": "09:00:00",
    "hora_fin": "11:00:00",
    "duracion_minutos": 120,
    "estado": "programada",
    "created_at": "2025-02-04T10:30:00.000000Z"
  }
}
```

### Consultar Horarios Disponibles

```bash
GET /api/v1/citas/horarios/disponibles?puesto_trabajo_id=1&fecha=2025-02-10
```

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "inicio": "08:00:00",
      "fin": "09:00:00"
    },
    {
      "inicio": "11:00:00",
      "fin": "18:00:00"
    }
  ]
}
```

### Confirmar una Cita

```bash
POST /api/v1/citas/1/confirmar
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Cita confirmada exitosamente.",
  "data": {
    "id": 1,
    "estado": "confirmada",
    "confirmada_at": "2025-02-04T10:35:00.000000Z"
  }
}
```

## 🔒 Validaciones de Negocio

### Centro de Costo
- Exactamente 3 dígitos numéricos
- Puede iniciar en 0 (ejemplo: "001", "099")
- Debe ser único en todo el sistema

### Citas
1. **Horario Laboral**: 8:00 AM - 6:00 PM
2. **No Solapamiento**: No puede haber dos citas en el mismo puesto al mismo tiempo
3. **Días Laborales**: No se permiten domingos
4. **Fechas Válidas**: No se permiten fechas pasadas
5. **Duración**: Mínimo 15 minutos, máximo 8 horas

### Estados de Cita
```
PROGRAMADA → CONFIRMADA → ATENDIDA
    ↓            ↓
CANCELADA    CANCELADA
```

## 🧪 Testing

### Ejecutar Tests

```bash
# Ejecutar todos los tests
php artisan test

# Ejecutar tests específicos
php artisan test --filter CitaTest

# Con coverage
php artisan test --coverage
```

### Ejemplos de Test Cases

1. **Validar Centro de Costo**
   - Debe aceptar "001", "099", "123"
   - Debe rechazar "1", "12", "1234", "abc"

2. **Prevenir Solapamiento de Citas**
   - Cita 1: 9:00-11:00
   - Cita 2: 10:00-12:00 → RECHAZADA
   - Cita 3: 11:00-13:00 → ACEPTADA

3. **Validar Horario Laboral**
   - 7:00-9:00 → RECHAZADA
   - 9:00-11:00 → ACEPTADA
   - 17:00-19:00 → RECHAZADA

## 🔧 Configuración Avanzada

### Personalizar Horario Laboral

En `app/Models/Cita.php`:

```php
const HORA_APERTURA = '07:00:00'; // Cambiar hora de apertura
const HORA_CIERRE = '19:00:00';   // Cambiar hora de cierre
```

### Agregar Nuevos Estados de Cita

1. Modificar migración de citas
2. Actualizar constantes en `Cita.php`
3. Agregar métodos de transición

## 📚 Mejores Prácticas Implementadas

✅ **Separación de Responsabilidades**
- Controladores: Manejo de HTTP
- Servicios: Lógica de negocio
- Modelos: Lógica de datos y relaciones
- Requests: Validaciones

✅ **Validaciones en Múltiples Capas**
- Form Requests: Validación de entrada
- Servicios: Reglas de negocio
- Modelos: Integridad de datos
- Base de datos: Constraints

✅ **Manejo de Errores**
- Try-catch en controladores
- Logging de errores
- Respuestas JSON consistentes
- Mensajes descriptivos

✅ **Escalabilidad**
- Relaciones bien definidas
- Índices en campos de búsqueda frecuente
- Soft deletes para auditoría
- Diseño preparado para crecimiento

## 🎨 Consideraciones de Diseño

### Por qué esta Arquitectura

1. **Service Layer**: Centraliza lógica de negocio, facilita testing
2. **Form Requests**: Separa validación de controladores
3. **Eager Loading**: Previene N+1 queries
4. **Scopes**: Consultas reutilizables y semánticas
5. **Timestamps de Estado**: Auditoría completa de cambios

### Escalabilidad Horizontal

El sistema está preparado para:
- Agregar nuevas sedes sin modificar código
- Múltiples talleres por sede
- Crecimiento ilimitado de técnicos y puestos
- Alta concurrencia en creación de citas

## 📄 Licencia

Este proyecto fue desarrollado como prueba técnica para un proceso de selección.

## 👨‍💻 Autor

Desarrollado como parte de una prueba técnica para demostrar competencias en:
- Diseño de bases de datos
- Desarrollo en Laravel
- Implementación de reglas de negocio
- Buenas prácticas de programación
- API RESTful

---

**Nota**: Este sistema está completo y listo para producción con las siguientes recomendaciones adicionales:
- Implementar autenticación (Laravel Sanctum/Passport)
- Agregar rate limiting
- Implementar caché para consultas frecuentes
- Agregar notificaciones (email/SMS) para recordatorios de citas
- Implementar logs de auditoría más robustos
