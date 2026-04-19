<p align="center">
  <img src="public/images/logo-nomina.svg" alt="Nomina Gestion" height="50">
</p>

<h3 align="center">Sistema de Nomina y Gestion de Talento Humano</h3>

<p align="center">
  Sistema HRIS colombiano para administracion de nomina, seguridad social, prestaciones y capital humano.
  <br>
  Construido con Laravel 13 + PostgreSQL + Tailwind CSS + Alpine.js
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql&logoColor=white" alt="PostgreSQL">
  <img src="https://img.shields.io/badge/Tailwind-4.x-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind">
</p>

---

## Capturas

<table>
  <tr>
    <td width="50%">
      <img src="public/images/captura_dashboard.png" alt="Dashboard">
      <p align="center"><em>Dashboard con metricas, buscador y widgets</em></p>
    </td>
    <td width="50%">
      <img src="public/images/captura_trabajador.png" alt="Ficha del Trabajador">
      <p align="center"><em>Ficha del trabajador con contratos y seguridad social</em></p>
    </td>
  </tr>
  <tr>
    <td width="50%">
      <img src="public/images/captura_subnomina.png" alt="Liquidacion de Nomina">
      <p align="center"><em>Sub-periodo liquidado con totales y sabanas</em></p>
    </td>
    <td width="50%">
      <img src="public/images/captura_sabana.png" alt="Detalle Sabana">
      <p align="center"><em>Detalle de sabana: ingresos, deducciones y neto</em></p>
    </td>
  </tr>
</table>

---

## Caracteristicas Principales

### Talento Humano

- Gestion completa de trabajadores (120+ campos por asociado)
- Contratos laborales con historial de cambios y auditoria
- Novedades laborales (incapacidades, permisos, retiros)
- Cobros de incapacidad a EPS/ARL
- Dotaciones, estudios, hijos y dependientes
- Importacion masiva desde Excel

### Nomina y Prestaciones

- Nomina mensual con sub-periodos flexibles (quincenal, mensual o custom)
- **Motor de liquidacion** que calcula automaticamente:
    - Sueldo proporcional y auxilio de transporte
    - Deducciones de seguridad social (salud, pension, ARL, FSP)
    - Retencion en la fuente (Procedimiento 1 y 2)
    - Provisiones (prima, vacaciones, cesantias, intereses)
    - Datos PILA completos
- Vacaciones con promedios salariales de 12 meses
- Prima semestral
- Cesantias e intereses
- Liquidaciones con flujo de aprobacion (Crear → Aprobar → Contabilizar → Pagar)
- Horas extras y recargos (6 tipos)
- Amortizaciones, prestamos y embargos judiciales

### Exportaciones

- **Sabana Completa Excel** (80+ columnas con todo el detalle de nomina)
- **Tirillas de pago PDF** (individual y consolidada)
- Exportacion de trabajadores a Excel
- Generacion de datos PILA

### Jerarquia Empresarial (3 niveles)

```
Empresa / Asociacion
  └── Proyecto / Centro de Costo
        └── Contrato / Licitacion
```

Selector global de empresa-proyecto-contrato con cascada dependiente.

### Modulos Adicionales

- **Turnos**: asignacion individual y masiva, plantillas de horario
- **Inventario**: activos fijos con clasificaciones, mantenimientos y trazabilidad
- **Documental**: correspondencia de entrada y salida con radicados
- **Compras**: proveedores, productos y ordenes de compra
- **Informes**: motor de reportes dinamicos
- **Zona del Trabajador**: portal self-service para empleados

### Seguridad

- Roles y permisos con Spatie Permission (super-admin, administrador, coordinador, analista, consulta, trabajador)
- Policies por recurso (Asociado, Liquidacion, NominaMes)
- Historial de login por usuario
- Middleware de seleccion de empresa obligatoria

---

## Stack Tecnologico

| Capa          | Tecnologia                         |
| ------------- | ---------------------------------- |
| Backend       | Laravel 13, PHP 8.4                |
| Base de Datos | PostgreSQL 16                      |
| Frontend      | Blade + Tailwind CSS 4 + Alpine.js |
| Autenticacion | Laravel Auth + Spatie Permission   |
| Excel         | Maatwebsite Excel 3.x              |
| PDF           | barryvdh/laravel-dompdf 3.x        |
| Build         | Vite                               |

---

## Instalacion

### Requisitos

- PHP 8.4+
- PostgreSQL 16+
- Composer 2.x
- Node.js 20+ y npm

### Pasos

```bash
# 1. Clonar el repositorio
git clone <url> proyecto-nomina
cd proyecto-nomina

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate
```

Editar `.env` con la conexion a PostgreSQL:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nomina_db
DB_USERNAME=postgres
DB_PASSWORD=tu_password
```

```bash
# 4. Crear base de datos
psql -U postgres -c "CREATE DATABASE nomina_db;"

# 5. Ejecutar migraciones y seeders
php artisan migrate
php artisan db:seed

# 6. Compilar assets
npm run build

# 7. Iniciar servidor
php artisan serve
```

### Credenciales por defecto

| Campo    | Valor                |
| -------- | -------------------- |
| Email    | `admin@nomina.local` |
| Password | `password`           |
| Rol      | `super-admin`        |

---

## Estructura del Proyecto

```
app/
├── Exports/              # 4 exports Excel (Sabana, Asociados, Liquidaciones)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/        # 31 controladores de datos maestros
│   │   ├── Clientes/     # 10 controladores de capital humano
│   │   ├── Nomina/       # 17 controladores de nomina
│   │   ├── Turnos/       # 3 controladores de turnos
│   │   ├── Inventario/   # 3 controladores
│   │   ├── Documental/   # 3 controladores
│   │   ├── Compras/      # 3 controladores
│   │   └── Trabajador/   # Portal del trabajador
│   ├── Middleware/        # EnsureEmpresaSelected
│   ├── Requests/          # Form Requests con validacion
│   └── Traits/            # CrudControllerTrait reutilizable
├── Models/
│   ├── Admin/            # 38 modelos (AFP, EPS, ARL, Bancos, etc.)
│   ├── Clientes/         # 21 modelos (Asociado, Contrato, Novedad, etc.)
│   ├── Nomina/           # 27 modelos (Sabana, Liquidacion, Prima, etc.)
│   ├── Turnos/           # 8 modelos
│   ├── ZonaTrabajador/   # 11 modelos (Desempenio, Evaluacion 360, etc.)
│   ├── Contabilidad/     # 3 modelos
│   ├── Informes/         # 5 modelos
│   ├── Inventario/       # 11 modelos
│   ├── Documental/       # 6 modelos
│   └── Compras/          # 5 modelos
├── Policies/              # Asociado, Liquidacion, NominaMes
└── Services/              # 7 servicios de logica de negocio
    ├── PayrollCalculationService.php
    ├── LiquidacionService.php
    ├── VacacionService.php
    ├── PrimaService.php
    ├── CesantiaService.php
    ├── RetencionFuenteService.php
    └── PilaService.php

database/
├── migrations/           # 27 migraciones → 166 tablas
└── seeders/              # 8 seeders con datos reales colombianos

resources/views/
├── components/           # 18 componentes Blade reutilizables
├── layouts/              # app, guest, trabajador + sidebars
├── admin/                # Vistas de administracion
├── clientes/             # Asociados, contratos, novedades
├── nomina/               # Nomina mensual, sabanas, liquidaciones
├── trabajador/           # Portal del trabajador
├── pdf/                  # Templates de tirillas
└── empresa/              # Selector 3 niveles
```

---

## Flujo de Nomina

```
1. Crear Nomina Mensual (ano + mes)
          │
2. Crear Sub-periodo (fechas + config)
          │
3. Click "Liquidar"
          │
    ┌─────┴─────┐
    │  Por cada  │
    │ trabajador │
    │   activo   │
    └─────┬─────┘
          │
    PayrollCalculationService
    ├── Sueldo proporcional
    ├── Auxilio transporte
    ├── Seguridad social
    ├── Retencion fuente
    ├── Provisiones
    └── Datos PILA
          │
4. Sabanas generadas (1 por trabajador)
          │
5. Revisar → Verificar → Exportar
   ├── Sabana Completa (Excel)
   └── Tirillas de Pago (PDF)
```

---

## Datos Maestros Incluidos (Seeders)

Los seeders cargan datos reales del sistema colombiano:

- **33 departamentos** y **45+ ciudades** principales
- **22 AFP** (Porvenir, Proteccion, Colfondos, etc.)
- **20 EPS** (Sanitas, Sura, Nueva EPS, etc.)
- **12 ARL** (Sura, Positiva, Colmena, etc.)
- **30+ bancos** colombianos con codigos interbancarios
- **12 cajas de compensacion** (Compensar, Cafam, Comfama, etc.)
- **Tipos de documento**: CC, CE, TI, PA, NIT, etc.
- **Festivos 2026** del calendario colombiano
- **Parametros**: salario minimo, auxilio transporte, UVT, porcentajes SS

---

## Numeros del Proyecto

| Recurso           | Cantidad |
| ----------------- | :------: |
| Migraciones       |    27    |
| Tablas PostgreSQL |   166    |
| Modelos Eloquent  |   141    |
| Controladores     |    76    |
| Services          |    7     |
| Exports Excel     |    4     |
| Policies          |    3     |
| Componentes Blade |    18    |
| Vistas            |   70+    |
| Rutas             |   460+   |

---

## Legislacion Colombiana Implementada

- Calculo de auxilio de transporte (solo para salarios <= 2 SMLV)
- Aportes a seguridad social: salud 12.5% (4% empleado + 8.5% empresa), pension 16% (4% + 12%)
- Fondo de Solidaridad Pensional (salarios > 4 SMLV)
- Retencion en la fuente Art. 383 ET con tabla de rangos UVT
- Prima de servicios: 8.33% semestral
- Cesantias: 8.33% anual + intereses 12%
- Vacaciones: 15 dias habiles por ano
- Salario integral: cotizacion sobre 70% del salario
- Generacion de datos PILA (Planilla Integrada de Liquidacion de Aportes)

---

## Licencia

Proyecto privado. Todos los derechos reservados.
