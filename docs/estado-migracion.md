# Estado de la Migración - proyecto-nomina

*Actualizado: 2026-04-19*

## Resumen Ejecutivo

Migración completada de **aw.dataemunah.com** (Zend 1.12 / PHP 5.2 / MySQL) a **proyecto-nomina** (Laravel 13 / PHP 8.4 / PostgreSQL). Todas las fases (0-18) implementadas.

### Totales del Proyecto

| Recurso | Cantidad |
|---------|:--------:|
| Migraciones | 25 |
| Tablas PostgreSQL | 166 |
| Modelos Eloquent | 141 |
| Controladores | 76 |
| Services | 7 |
| Exports Excel | 3 |
| Policies | 3 |
| Middleware | 1 |
| Form Requests | 1 |
| Traits | 1 |
| Vistas Blade | 66 |
| Componentes Blade | 17 |
| Seeders | 8 |
| Rutas | 456 |

### Paquetes Instalados
- laravel/framework 13.x
- spatie/laravel-permission 7.x
- maatwebsite/excel 3.x
- barryvdh/laravel-dompdf 3.x
- alpinejs + @alpinejs/collapse
- tailwindcss 4.x

---

## Fases Completadas

### Fase 0: Infraestructura Base
- PostgreSQL configurado (.env, config/database.php)
- Autenticación con LoginController + historial de login
- ACL con Spatie Permission (6 roles, 75+ permisos)
- Layout principal Blade + Tailwind + Alpine.js
- Tablas: users, sessions, password_reset_tokens, user_login_history, system_parameters, notifications, module_permissions, company_permissions, permission tables (Spatie)

### Fase 1: Datos Maestros (35 tablas)
- Geografía: departamentos, ciudades
- Seguridad social: afps, eps, arls, cajas_compensacion, operadores_pila, riesgos_profesionales, tabla_upc
- Financiero: bancos, puc, tipos_puc, codigos_puc, terceros_contables, terceros_contables_clasificacion, formas_pago, tipos_retencion
- Catálogos: tipos_documentos, tipos_empresa, tipos_contrato_laboral, tipos_vinculacion, tipos_labor, profesiones, motivos_retiro, festivos, horas_mes, tipos_hora_extra, tipos_turno, tipos_novedad, tipos_dotacion, tipos_amortizacion, tipos_pago, tipos_pensionado, instituciones_educativas, juzgados, cursos, tipos_ingreso, tipos_egreso
- Seeders con datos reales colombianos (33 departamentos, 45 ciudades, AFP, EPS, ARL, bancos, etc.)

### Fase 2: Capital Humano (24 tablas)
- empresas_cliente (60+ campos con parámetros de nómina)
- asociados (120+ campos: identidad, contacto, empleo, seguridad social, retención, bancario, checklist)
- contratos_asociado + history (70+ campos con firma digital, Ecopetrol)
- Estructura organizacional: oficios, subgerencias, cargos_asociado, servicios, servicios_cargo, contratos_empresa, prorrogas
- Dependientes: hijos_asociado, estudios, cursos_asociado, diagnosticos, condiciones_especiales, soportes, tipos_soporte, comentarios_contrato, encuestas_pesv
- Novedades y dotaciones: novedades, cobros_incapacidad, entregas_dotacion, dotaciones, carga_trabajadores_excel

### Fase 3: Turnos y Horarios (8 tablas)
- plantillas_horario, franjas_horarias
- turnos_masivos + trabajadores + días
- turnos_asociado (23 campos: programado vs real, horas diurnas/nocturnas/festivas)
- archivos_turnos, importar_turnos

### Fase 4: Nómina (31 tablas)
- nominas_mes + history, sub_nominas (50+ campos)
- sabanas_submensual (120+ campos con PILA completa)
- sabanas_mensual (130+ campos)
- totales_submensual
- Prestaciones: vacaciones, cesantias, primas, egresos_prima
- Liquidaciones: liquidaciones, liquidaciones_masivas, liquidaciones_estados
- Movimientos: horas_extras_recargos, amortizaciones (50+ campos), ingresos_fijos, otros_ingresos, otros_egresos, prestaciones_servicios
- Soporte: fondos_cesantias, periodos_cesantias, certificados_laborales, certificados_ingresos_retencion, envio_correo, soportes_nomina, formatos_desprendible
- Otros: upc_adicional, upc_sabana, traslados_administradora, migracion_vacaciones, excel_ingresos_egresos

### Fase 5: Zona del Trabajador (11 tablas)
- Portal self-service con layout dedicado (teal theme)
- Vistas: dashboard, desprendibles, detalle desprendible, certificados, vacaciones, turnos, perfil
- Evaluaciones: periodos_encuesta, satisfaccion, desempenio, desempenio_interventoria
- Evaluación 360: periodos_360, forms_360, competencias_360, preguntas_360, evaluaciones_360, respuestas_360
- Inconvenientes (solicitudes del trabajador)

### Fase 6: Contabilidad e Informes (8 tablas)
- Contabilidad: perfiles_contables, distribucion_gastos, programas_contables
- Motor de informes dinámicos: informes, informe_campos, informe_condiciones, informe_botones, informe_joins

### Fase 7: Módulos Secundarios (27 tablas)
- Inventario (12 tablas): tipos_activo, clasificaciones_activos, subclasificaciones_activos, estados_activos, campos_especificos_activos, activos_fijos, actas_entrega_activos, historial_ubicacion_activos, mantenimientos_activos, especificaciones_fisicas, especificaciones_software, especificaciones_tecnicas
- Documental (9 tablas): doc_areas, doc_asociaciones, doc_cpt, doc_tipos_documentos, doc_estantes, doc_bandejas, doc_az, doc_llegada, doc_salida
- Compras (6 tablas): tipos_producto, proveedores, productos, ordenes_compra, detalle_ordenes_compra, productos_a_comprar

---

## Modelos por Namespace

| Namespace | Modelos | Descripción |
|-----------|:-------:|-------------|
| App\Models | 6 | User, UserLoginHistory, SystemParameter, ModulePermission, CompanyPermission, Notification |
| App\Models\Admin | 38 | Catálogos y datos maestros |
| App\Models\Clientes | 21 | Capital humano, contratos, novedades |
| App\Models\Turnos | 8 | Horarios y turnos |
| App\Models\Nomina | 27 | Nómina, prestaciones, liquidaciones |
| App\Models\ZonaTrabajador | 11 | Portal del trabajador, evaluaciones 360 |
| App\Models\Contabilidad | 3 | Perfiles y distribución contable |
| App\Models\Informes | 5 | Motor de reportes dinámicos |
| App\Models\Inventario | 11 | Activos fijos y especificaciones |
| App\Models\Documental | 6 | Gestión documental |
| App\Models\Compras | 5 | Órdenes de compra y proveedores |

## Paquetes Instalados

- laravel/framework 13.x
- spatie/laravel-permission 7.x
- alpinejs (frontend)
- tailwindcss 4.x + @tailwindcss/vite

## Credenciales por Defecto

- **Email:** admin@nomina.local
- **Password:** password
- **Rol:** super-admin

## Próximos Pasos

1. Crear la base de datos PostgreSQL: `CREATE DATABASE nomina_db;`
2. Ejecutar migraciones: `php artisan migrate`
3. Ejecutar seeders: `php artisan db:seed`
4. Implementar controladores CRUD para cada módulo
5. Crear Form Requests para validación
6. Implementar Services para lógica de cálculo de nómina
7. Integrar generación de archivos PILA
8. Integrar exportación Excel (Laravel Excel) y PDF (DomPDF)
