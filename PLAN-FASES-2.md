# PLAN DE FASES 2 — Implementación Funcional

*Proyecto: proyecto-nomina (Laravel 13 / PostgreSQL / Blade + Tailwind)*
*Basado en: análisis del proyecto legacy aw.dataemunah.com (Zend 1.12)*
*Fecha: 2026-04-18*

---

## Prerequisito: Componentes Blade Reutilizables (Fase 8)

Antes de cualquier CRUD, crear un kit de componentes Blade que se usarán en todos los módulos. El legacy usaba jQuery DataTables, modales Bootstrap y formularios Zend_Form. En Laravel usaremos componentes Blade con Tailwind + Alpine.js.

### Componentes a crear en `resources/views/components/`:

| Componente | Archivo | Descripción |
|------------|---------|-------------|
| Layout de página | `page-header.blade.php` | Título de página + botones de acción (Crear, Exportar Excel, Imprimir) |
| Tabla de datos | `data-table.blade.php` | Tabla con ordenamiento, paginación, slot para filas |
| Formulario wrapper | `form-card.blade.php` | Card con título y slot para campos del formulario |
| Input text | `input.blade.php` | Label + input + error, soporta tipos: text, email, number, date, time |
| Select | `select.blade.php` | Label + select con opciones + error |
| Checkbox | `checkbox.blade.php` | Checkbox con label |
| Textarea | `textarea.blade.php` | Label + textarea + error |
| Modal | `modal.blade.php` | Modal reutilizable con Alpine.js |
| Alert/Flash | `alert.blade.php` | Mensajes de éxito/error/warning |
| Botón acción | `action-button.blade.php` | Botón con icono para tablas (editar, eliminar, ver) |
| Badge/Estado | `badge.blade.php` | Badge de estado (activo, inactivo, pendiente, etc.) |
| Stats card | `stats-card.blade.php` | Card de métricas para dashboards |
| Filtro/Búsqueda | `search-filter.blade.php` | Barra de búsqueda con filtros desplegables |
| Confirm delete | `confirm-delete.blade.php` | Modal de confirmación de eliminación |
| File upload | `file-upload.blade.php` | Input de archivo con preview |

### Archivos adicionales:
- `resources/views/components/layouts/sidebar-item.blade.php` — Item del menú lateral reutilizable con soporte para sub-menús
- Actualizar `resources/css/app.css` — Agregar variables de tema si se necesitan

---

## Fase 9: Navegación Completa y Dashboard Principal

El legacy tenía un menú principal con ~10 secciones jerárquicas (menuprincipal.xml). El dashboard mostraba un wizard de configuración inicial y después un buscador de empleados + widgets de vencimientos.

### 9.1 Sidebar completo

Reescribir `layouts/partials/sidebar-content.blade.php` para reflejar la estructura real del legacy:

```
Dashboard (inicio)
├── Talento Humano
│   ├── Trabajadores (asociados)
│   ├── Contratos
│   ├── Amortizaciones / Préstamos
│   ├── Ingresos Fijos
│   ├── Certificados Laborales
│   └── Traslados
├── Novedades y SS
│   ├── Novedades
│   ├── Verificar Novedades
│   ├── Traslado Administradora
│   └── Cobros Incapacidad
├── Nómina y Prestaciones
│   ├── Nómina Mensual
│   ├── Vacaciones
│   ├── Prima
│   ├── Cesantías
│   ├── Liquidaciones
│   ├── Liquidaciones Masivas
│   ├── Horas Extras y Recargos
│   └── Certificado Ingresos y Retención
├── Turnos
│   ├── Turnos por Trabajador
│   ├── Turnos Masivos
│   └── Importar Turnos
├── Informes
│   └── Reportes Dinámicos
├── Inventario
│   └── Activos Fijos
├── Documental
│   ├── Correspondencia Entrada
│   └── Correspondencia Salida
├── Compras
│   ├── Proveedores
│   ├── Productos
│   └── Órdenes de Compra
└── Configuración
    ├── Empresas / Proyectos
    ├── Datos Maestros (AFP, EPS, Bancos, etc.)
    ├── Usuarios y Roles
    ├── Parámetros del Sistema
    └── Festivos
```

Cada item usará `@can('permiso')` para mostrar/ocultar según rol. El legacy hacía lo mismo con ACL XML.

### 9.2 Selector de empresa activa

El legacy requería seleccionar una empresa/proyecto antes de acceder a cualquier módulo operativo. Implementar:
- Middleware `EnsureEmpresaSelected` — redirige a selector si no hay empresa en sesión
- Vista `clientes/select-empresa.blade.php` — lista de empresas del usuario
- Almacenar `empresa_cliente_id` en sesión
- Mostrar empresa activa en el sidebar (ya existe el espacio)

### 9.3 Dashboard principal

Reescribir `dashboard/index.blade.php` con la lógica del legacy:

**Si el sistema no está configurado** (0 empresas o 0 trabajadores):
- Wizard de 3 pasos: Crear Empresa → Agregar Trabajadores → Crear Nómina

**Si ya está configurado:**
- Buscador de empleados con autocompletado (Alpine.js + fetch)
- Stats cards: Empleados activos, Nóminas del mes, Contratos por vencer, Novedades pendientes
- Widget: Contratos próximos a vencer (próximos 30 días)
- Widget: Vencimientos de seguridad social
- Accesos rápidos a módulos principales

---

## Fase 10: CRUD Módulo Admin — Datos Maestros

El legacy tenía 40+ controladores admin con el mismo patrón CRUD. En Laravel usaremos controladores Resource con Form Requests.

### Patrón a replicar por cada entidad:

```
Controlador: Admin\AfpController (Resource)
Form Request: Admin\AfpRequest
Vistas: admin/afps/index.blade.php, create.blade.php, edit.blade.php
Ruta: Route::resource('admin/afps', AfpController::class)
```

### Entidades a implementar (en orden de dependencia):

**Grupo 1 — Sin dependencias:**
- Departamentos + Ciudades (anidado)
- Tipos de Documento
- Tipos de Empresa
- Tipos de Contrato Laboral
- Tipos de Vinculación
- Tipos de Labor
- Profesiones
- Motivos de Retiro
- Tipos de Turno
- Tipos de Novedad
- Tipos de Dotación
- Tipos de Amortización
- Tipos de Pago
- Tipos de Pensionado
- Instituciones Educativas
- Juzgados
- Horas al Mes
- Festivos (con calendario visual)
- Operadores PILA
- Riesgos Profesionales

**Grupo 2 — Dependen de PUC:**
- Tipos de PUC → PUC → Códigos PUC
- Tipos de Retención

**Grupo 3 — Dependen de PUC y otros:**
- AFP, EPS, ARL, Cajas de Compensación (todos tienen FK a PUC)
- Bancos
- Terceros Contables + Clasificación
- Formas de Pago
- Tipos de Ingreso (depende de PUC + Tipo Retención)
- Tipos de Egreso (depende de PUC)

**Grupo 4 — Parámetros del sistema:**
- SystemParameter CRUD (key/value con agrupación)

### Funcionalidad por vista (replica el legacy):

**index.blade.php:**
- Componente `<x-page-header>` con título + botones Crear/Exportar Excel
- Componente `<x-search-filter>` con campos de búsqueda
- Componente `<x-data-table>` con columnas ordenables
- Paginación Laravel
- Botones de acción por fila: Editar, Eliminar (con confirmación)

**create.blade.php / edit.blade.php:**
- Componente `<x-form-card>` con los campos del formulario
- Validación con Form Request
- Redirect a index con mensaje flash de éxito

### Exportación Excel:

Instalar `maatwebsite/excel`. Cada index tendrá botón de descarga Excel con los filtros aplicados. El legacy hacía esto con PHPExcel enviando `download=1` en el form.

---

## Fase 11: CRUD Módulo Clientes — Capital Humano

Este es el módulo más grande y complejo. El legacy tenía 44 controladores.

### 11.1 Empresas Cliente (Proyectos/Centros de Costo)

```
Controlador: Clientes\EmpresaClienteController
Vistas: clientes/empresas-cliente/{index, create, edit, show}
```

**index:** Lista con NIT, nombre, estado, conteo de trabajadores, botón toggle zona trabajador
**create/edit:** Formulario con ~60 campos agrupados en secciones:
- Identificación (nombre, NIT, razón social, representante)
- Ubicación (departamento, ciudad, dirección)
- Parámetros de nómina (checkboxes + porcentajes para SENA, ICBF, Caja, Salud, Pensión, Riesgos)
- Prima extra y vacaciones adicionales
- Configuración contable
- Logos y firma digital (upload)

### 11.2 Asociados (Trabajadores)

```
Controlador: Clientes\AsociadoController
Vistas: clientes/asociados/{index, create, edit, show}
```

**index:** Tabla con documento, nombre, teléfonos, EPS, AFP, estado verificación. Botones: Excel, Excel detallado, Importar Excel, Agregar
**create/edit:** Formulario masivo (120+ campos) organizado en tabs/secciones:
- Tab 1: Datos personales (documento, nombres, fecha nacimiento, género, estado civil)
- Tab 2: Contacto (dirección, barrio, ciudad, teléfonos, email, contacto emergencia)
- Tab 3: Empleo (fecha ingreso, sucursal, profesión, CIIU)
- Tab 4: Seguridad social (EPS, AFP, ARL, Caja, fondos) — con toggle "heredar parámetros de empresa"
- Tab 5: Parámetros nómina (porcentajes SS, parafiscales) — condicional al toggle
- Tab 6: Retención en la fuente (declarante, aportes voluntarios, deducciones)
- Tab 7: Bancaria (banco, tipo cuenta, número)
- Tab 8: Tallas (pantalón, camisa, zapatos)
- Tab 9: Checklist de documentos (19 checkboxes de verificación)

**show:** Vista detalle del trabajador con toda su información + enlaces a contratos, novedades, turnos, hijos, estudios

### 11.3 Contratos de Asociado

```
Controlador: Clientes\ContratoAsociadoController
Vistas: clientes/contratos-asociado/{index, create, edit, show}
```

**index:** Lista de todos los contratos con: empleado, tipo, empresa, sueldo, fechas, estado. Filtros por empresa y estado.
**create:** Formulario con:
- Selección de asociado (autocompletado)
- Tipo de contrato (indefinido, fijo, obra, servicios, aprendizaje)
- Fechas inicio/fin (condicional al tipo)
- Sueldo base y compensación
- Servicio/Cargo asignado
- Configuración de extras y recargos
- Precios por hora (si aplica)
- Campos Ecopetrol (condicional)
**show:** Detalle completo + historial de cambios + soportes adjuntos + comentarios

### 11.4 Estructura Organizacional

```
Clientes\SubgerenciaController — CRUD simple
Clientes\CargoAsociadoController — CRUD simple
Clientes\ServicioController — CRUD con FK a subgerencia
Clientes\ServicioCargoController — CRUD con horarios de turno
Clientes\ContratoEmpresaController — Contratos de empresa con prórrogas
Clientes\OficioController — CRUD simple
Clientes\ProrrogaController — Anidado en contrato empresa
```

### 11.5 Dependientes del Asociado

Estos se manejan desde la vista show del asociado como sub-secciones:

```
Clientes\HijoAsociadoController — CRUD inline (modal o sección)
Clientes\EstudioController — CRUD inline con upload de archivo
Clientes\CursoAsociadoController — Asignación de cursos
Clientes\DotacionController — Registro de entregas de dotación
Clientes\NovedadController — CRUD completo con filtros por tipo
Clientes\CobroIncapacidadController — Gestión de cobros a EPS
Clientes\CondicionEspecialController — CRUD simple
Clientes\SoporteController — Upload de documentos
```

### 11.6 Importación Masiva

```
Clientes\ImportarTrabajadoresController
- Vista con upload de Excel
- Validación en background (queue)
- Vista de errores y preview antes de confirmar
- Usa Laravel Excel con queued imports
```

---

## Fase 12: CRUD Módulo Nómina

El módulo más crítico del sistema. El legacy tenía un flujo complejo de creación → cálculo → verificación → pago.

### 12.1 Nómina Mensual

```
Controlador: Nomina\NominaMesController
Vistas: nomina/nominas-mes/{index, create, show}
```

**index:** Lista de nóminas por año/mes con: período, total empleados, estado PILA, acciones. Selector de año.
**create:** Wizard de creación:
1. Seleccionar empresa y período (mes/año)
2. Seleccionar contratos a incluir (checkboxes)
3. Configurar parámetros del período
4. Crear → ejecuta cálculo automático

**show:** Vista lateral (menú izquierdo como el legacy) con acceso a:
- Sub-nóminas del mes
- Sábanas submensual
- Soportes
- Acciones: Compilar, Enviar desprendibles, Exportar PILA

### 12.2 Sub-Nóminas

```
Controlador: Nomina\SubNominaController
Vistas: nomina/sub-nominas/{index, show, edit}
```

**index:** Lista de sub-períodos (quincenas) con fechas, estado, totales
**show:** Detalle con lista de sábanas por trabajador
**edit:** Configuración del período (fechas, forma de pago, contabilidad)

### 12.3 Sábana Submensual (Detalle de Nómina)

```
Controlador: Nomina\SabanaSubmensualController
Vistas: nomina/sabanas/{index, show, edit}
```

**index:** Tabla con todos los trabajadores del período: nombre, cargo, auxilio transporte, días no asistidos, total deducciones, total ingresos, neto. Filtros por perfil contable.
**show:** Detalle completo de un trabajador: secciones de ingresos, deducciones, seguridad social, PILA, totales.
**edit:** Edición manual de valores (solo si no está verificado)

Botones: Verificar, Enviar desprendible por email, Exportar Excel, Imprimir

### 12.4 Prestaciones Sociales

```
Nomina\VacacionController — CRUD + cálculo automático
Nomina\PrimaController — CRUD + cálculo semestral
Nomina\CesantiaController — CRUD + cálculo anual/parcial
Nomina\PeriodoCesantiasController — Gestión de períodos
```

Cada uno tiene:
- index con lista, filtros, totales
- show con detalle de cálculo (promedios, días, valores)
- El cálculo usa promedios de los últimos 3/6/12 meses según corresponda

### 12.5 Liquidaciones

```
Nomina\LiquidacionController — Flujo completo de liquidación individual
Nomina\LiquidacionMasivaController — Liquidaciones por lote
```

**Flujo de liquidación (del legacy):**
1. Crear → seleccionar trabajador y contrato
2. Calcular → automático basado en fechas y tipo de terminación
3. Aprobar → usuario con permiso aprueba
4. Contabilizar → genera asiento contable
5. Pagar → marca como pagada
6. Desaprobar → reversa (si hay error)

Cada paso tiene usuario y timestamp de auditoría.

### 12.6 Movimientos de Nómina

```
Nomina\HoraExtraRecargoController — Registro de horas extras
Nomina\AmortizacionController — CRUD de préstamos/embargos (50+ campos, con sección judicial)
Nomina\IngresoFijoController — CRUD de bonificaciones fijas
Nomina\OtroIngresoController — Ingresos por período
Nomina\OtroEgresoController — Egresos por período
Nomina\PrestacionServicioController — Prestaciones de servicios
```

### 12.7 Otros

```
Nomina\CertificadoLaboralController — Solicitud y generación PDF
Nomina\CertificadoIngresosRetencionController — Generación anual PDF
Nomina\EnvioCorreoController — Log de envíos de desprendibles
Nomina\TrasladoAdministradoraController — Traslados de EPS/AFP
Nomina\MigracionVacacionesController — Importación de saldos históricos
Nomina\ExcelIngresosEgresosController — Importación masiva desde Excel
```

---

## Fase 13: CRUD Módulo Turnos

```
Turnos\PlantillaHorarioController — CRUD con franjas horarias anidadas
Turnos\TurnoAsociadoController — Vista tipo calendario o tabla con turnos por trabajador
Turnos\TurnoMasivoController — Asignación masiva: seleccionar mes, horarios, trabajadores, días
Turnos\ImportarTurnoController — Importación desde Excel
```

**Vista de turnos del legacy:** Calendario mensual o tabla con filas=trabajadores, columnas=días. Cada celda muestra el horario asignado.

---

## Fase 14: Módulos Secundarios (Inventario, Documental, Compras)

### 14.1 Inventario

```
Inventario\ActivoFijoController — CRUD completo con relaciones a clasificaciones
Inventario\TipoActivoController — CRUD catálogo
Inventario\ClasificacionActivoController — CRUD anidado en tipo
Inventario\MantenimientoActivoController — Registro de mantenimientos
Inventario\HistorialUbicacionController — Trazabilidad de ubicación
Inventario\ActaEntregaController — Generación de actas
```

### 14.2 Documental

```
Documental\DocLlegadaController — Correspondencia entrante con radicado
Documental\DocSalidaController — Correspondencia saliente con consecutivo
Documental\DocAreaController — CRUD catálogo
Documental\DocAsociacionController — CRUD catálogo
Documental\DocCptController — CRUD catálogo
Documental\DocTipoDocumentoController — CRUD catálogo
```

### 14.3 Compras

```
Compras\ProveedorController — CRUD proveedores
Compras\ProductoController — CRUD productos con FK a proveedor y tipo
Compras\TipoProductoController — CRUD catálogo
Compras\OrdenCompraController — Crear OC con detalle (líneas de producto)
```

---

## Fase 15: Services para Lógica Compleja

Basado en `LiquidarNominaHelper.php` y la lógica dispersa en controladores del legacy.

### Services a crear en `app/Services/`:

| Service | Descripción | Lógica del Legacy |
|---------|-------------|-------------------|
| `PayrollCalculationService` | Motor principal de cálculo de nómina | `LiquidarNominaHelper.php` — calcula salario, deducciones SS, retención, parafiscales, neto |
| `PilaService` | Generación de archivo PILA (planilla SS colombiana) | Cálculo de IBC, días cotizados, aportes por entidad |
| `LiquidacionService` | Cálculo de liquidación de contrato | Proporcionales de prima, cesantías, vacaciones, indemnización |
| `VacacionService` | Cálculo de vacaciones | Promedios salariales, días hábiles, compensación |
| `PrimaService` | Cálculo de prima semestral | Promedio 6 meses, proporcionalidad |
| `CesantiaService` | Cálculo de cesantías + intereses | Promedio anual, intereses 12% |
| `RetencionFuenteService` | Cálculo de retención en la fuente | Procedimientos 1 y 2, UVT, deducciones |
| `SabanaCalculationService` | Consolidación de sábana mensual | Agrupa sub-mensuales en mensual |
| `DesprendiblePdfService` | Generación de desprendible de pago PDF | Layout del recibo con ingresos/deducciones |
| `CertificadoLaboralPdfService` | Generación de certificado laboral PDF | Datos del contrato y empresa |
| `CertificadoIngresosRetencionPdfService` | Certificado anual de ingresos y retención | Consolidado anual con formato DIAN |
| `ArchivoPlanoService` | Generación de archivos planos bancarios | Formato por banco (Bancolombia, Davivienda, etc.) |
| `ExcelExportService` | Servicio base de exportación Excel | Reutilizable por todos los módulos |

### Patrón de cada Service:

```php
class PayrollCalculationService
{
    public function calculate(ContratoAsociado $contrato, SubNomina $subNomina, EmpresaCliente $empresa): SabanaSubmensual
    {
        // 1. Obtener parámetros (salario mínimo, porcentajes)
        // 2. Calcular días trabajados
        // 3. Calcular ingresos (sueldo, extras, auxilio transporte)
        // 4. Calcular deducciones (salud, pensión, FSP, retención)
        // 5. Calcular aportes empresa (salud, pensión, ARL, parafiscales)
        // 6. Calcular provisiones (prima, cesantías, vacaciones)
        // 7. Calcular PILA
        // 8. Retornar sábana calculada
    }
}
```

---

## Fase 16: Exportaciones Excel y PDF

### Paquetes a instalar:

```bash
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
```

### Exports Excel a crear en `app/Exports/`:

| Export | Módulo | Descripción |
|--------|--------|-------------|
| `AsociadosExport` | Clientes | Lista de trabajadores con filtros |
| `AsociadosDetalladoExport` | Clientes | Todos los campos del trabajador |
| `ContratosExport` | Clientes | Lista de contratos |
| `SabanaSubmensualExport` | Nómina | Detalle de nómina por período |
| `SabanaMensualExport` | Nómina | Consolidado mensual |
| `NominaMesExport` | Nómina | Resumen de nómina del mes |
| `VacacionesExport` | Nómina | Vacaciones por período |
| `PrimasExport` | Nómina | Primas por semestre |
| `CesantiasExport` | Nómina | Cesantías por período |
| `LiquidacionesExport` | Nómina | Liquidaciones |
| `AmortizacionesExport` | Nómina | Préstamos y embargos |
| `PilaExport` | Nómina | Archivo plano PILA |
| `TurnosExport` | Turnos | Turnos por trabajador/período |
| `ActivosFijosExport` | Inventario | Lista de activos |

### Imports Excel a crear en `app/Imports/`:

| Import | Módulo | Descripción |
|--------|--------|-------------|
| `AsociadosImport` | Clientes | Carga masiva de trabajadores |
| `TurnosImport` | Turnos | Importación de turnos |
| `IngresosEgresosImport` | Nómina | Importación de ingresos/egresos |

### PDFs a crear:

| PDF | Service | Descripción |
|-----|---------|-------------|
| Desprendible de pago | `DesprendiblePdfService` | Recibo de nómina individual |
| Certificado laboral | `CertificadoLaboralPdfService` | Certificación de vínculo laboral |
| Certificado ingresos y retención | `CertificadoIngresosRetencionPdfService` | Formato DIAN anual |
| Acta entrega activos | Vista PDF | Acta de entrega de inventario |
| Orden de compra | Vista PDF | Orden de compra con detalle |

---

## Fase 17: Zona del Trabajador — Funcionalidad Completa

Ampliar el portal del trabajador (ya tiene layout + vistas básicas) con la funcionalidad completa del legacy:

### Nuevas funcionalidades:

- **Login separado** por documento + contraseña (el legacy usaba auth independiente para trabajadores)
- **Actualizar datos personales** — formulario de contacto editable
- **Solicitar certificado laboral** — con flujo de aprobación
- **Solicitar certificado ingresos** — por año, con descarga PDF
- **Ver desprendibles** — ya existe, agregar descarga PDF
- **Ver prima** — lista de primas con detalle
- **Ver cesantías** — lista de cesantías
- **Ver liquidación** — si aplica
- **Evaluación de desempeño** — ver mis evaluaciones, responder compromisos
- **Evaluación 360** — evaluar compañeros asignados, ver resultados
- **Encuesta de satisfacción** — responder encuestas activas
- **Reportar inconvenientes** — formulario de solicitudes/quejas

---

## Fase 18: Roles, Permisos y Middleware

Refinar el sistema ACL basado en lo que el legacy implementaba:

### Roles (ya creados en seeder, ahora implementar lógica):

| Rol | Acceso |
|-----|--------|
| super-admin | Todo, sin restricciones |
| administrador | Todo excepto configuración de sistema |
| coordinador | Clientes (ver/editar), Nómina (ver), Informes |
| analista_nomina | Clientes (ver/editar), Nómina completa, Informes |
| consulta | Solo lectura en todos los módulos |
| trabajador | Solo zona del trabajador |

### Middleware a crear:

| Middleware | Descripción |
|------------|-------------|
| `EnsureEmpresaSelected` | Requiere empresa activa en sesión (como el legacy con `/clientes/setempresa`) |
| `EnsureActiveUser` | Verifica que el usuario está activo |

### Policies a crear:

Una Policy por recurso principal:
- `AsociadoPolicy` — CRUD + verificar + exportar
- `ContratoAsociadoPolicy` — CRUD + liquidar
- `NominaMesPolicy` — CRUD + compilar + enviar desprendibles
- `LiquidacionPolicy` — crear + aprobar + contabilizar + pagar + desaprobar
- `VacacionPolicy` — CRUD + aprobar
- `EmpresaClientePolicy` — CRUD + toggle zona trabajador

---

## Orden de Ejecución Recomendado

| Fase | Nombre | Dependencias | Prioridad |
|:----:|--------|:------------:|:---------:|
| 8 | Componentes Blade Reutilizables | Ninguna | Bloqueante |
| 9 | Navegación + Dashboard + Selector Empresa | Fase 8 | Alta |
| 10 | CRUD Admin (Datos Maestros) | Fase 8 | Alta |
| 11 | CRUD Clientes (Capital Humano) | Fases 8, 9, 10 | Crítica |
| 12 | CRUD Nómina | Fases 8, 9, 11 | Crítica |
| 13 | CRUD Turnos | Fases 8, 11 | Alta |
| 14 | CRUD Secundarios (Inventario, Documental, Compras) | Fase 8 | Media |
| 15 | Services (cálculos de nómina) | Fase 12 | Crítica |
| 16 | Exportaciones Excel/PDF | Fases 11, 12, 15 | Alta |
| 17 | Zona Trabajador completa | Fases 12, 16 | Alta |
| 18 | Roles, Permisos y Middleware | Fases 9-17 | Alta |

---

## Estimación de Archivos por Fase

| Fase | Controladores | Form Requests | Vistas Blade | Services | Exports | Total aprox |
|:----:|:-------------:|:-------------:|:------------:|:--------:|:-------:|:-----------:|
| 8 | 0 | 0 | 15 componentes | 0 | 0 | 15 |
| 9 | 1 | 0 | 5 | 0 | 0 | 6 |
| 10 | ~25 | ~25 | ~75 (index+create+edit) | 0 | 0 | 125 |
| 11 | ~15 | ~15 | ~50 | 0 | 0 | 80 |
| 12 | ~15 | ~10 | ~45 | 0 | 0 | 70 |
| 13 | 4 | 4 | 12 | 0 | 0 | 20 |
| 14 | ~10 | ~8 | ~30 | 0 | 0 | 48 |
| 15 | 0 | 0 | 0 | 13 | 0 | 13 |
| 16 | 0 | 0 | 5 PDF views | 0 | 17 | 22 |
| 17 | 3 | 3 | 8 | 0 | 0 | 14 |
| 18 | 0 | 0 | 0 | 0 | 0 | ~8 (middleware+policies) |
| **Total** | **~73** | **~65** | **~245** | **13** | **17** | **~421** |
