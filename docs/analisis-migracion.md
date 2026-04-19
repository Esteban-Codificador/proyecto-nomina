# Análisis Completo: Migración aw.dataemunah.com → proyecto-nomina

## Resumen del Sistema Legacy

- **Framework:** Zend 1.12 / PHP 5.2 / MySQL
- **BD:** `dataemunah_aw_db` con prefijo `sfet_`
- **23 módulos**, **279 controladores**, **216+ tablas** identificadas
- **Dominio:** Sistema HRIS colombiano (nómina, PILA, seguridad social, gestión documental, inventarios, calidad)
- **Integraciones:** Firmaris (firma digital), Alcien, TMax, SendGrid/Mailgun, PHPExcel, mPDF/TCPDF

---

## 1. Clasificación de Módulos

### CRÍTICOS (Core del negocio - se usan activamente)

| Módulo | Controladores | Descripción |
|--------|:---:|-------------|
| **default** | 15 | Autenticación, ACL, sesión, sistema base |
| **admin** | 40 | Datos maestros: AFP, EPS, ARP, bancos, ciudades, PUC, parámetros |
| **clientes** | 44 | Gestión de empleados (asociados), contratos, turnos, novedades, cargos |
| **nomina** | 42 | Nómina mensual/quincenal, sábanas, liquidaciones, cesantías, prima, vacaciones |
| **zonatrabajador** | 23 | Portal del trabajador (autoservicio, desprendibles, certificados) |
| **api** | 16 | Endpoints REST para integraciones externas |

### SECUNDARIOS (Útiles pero no esenciales en primera fase)

| Módulo | Controladores | Descripción |
|--------|:---:|-------------|
| **contabilidad** | 7 | Perfiles contables, distribución de gastos, terceros |
| **informes** | 9 | Motor de reportes dinámicos |
| **inventario** | 12 | Activos fijos, mantenimientos, ubicaciones |
| **interventoria** | 18 | Auditorías, autoevaluación, estándares, ciclos |
| **compras** | 6 | Órdenes de compra, proveedores, productos |
| **documental** | 9 | Gestión documental (entrada/salida, bandejas, archivo) |
| **pagosenbancos** | 2 | Archivos planos para pagos bancarios |
| **importar** | 2 | Importación masiva de datos |

### CANDIDATOS A ELIMINAR (Código muerto o redundante)

| Módulo | Controladores | Razón |
|--------|:---:|-------|
| **ztest** | 1 | Módulo de pruebas |
| **landing** | 1 | Landing page estática, no es parte del sistema |
| **callcenter** | 1 | Solo 1 controlador, funcionalidad mínima |
| **inconvenientes** | 1 | Funcionalidad absorbible por helpdesk o zonatrabajador |
| **carnetizacion** | 1 | Funcionalidad muy simple, integrable en clientes |
| **helpdesk** | 5 | Gestión interna de TI, reemplazable con herramienta externa |
| **calidad** | 10 | SGC documental, no core de nómina |
| **produccion** | 10 | Producción diaria/lotes, no core de nómina |
| **otrosegresos** | 3 | Redundante con funcionalidad en nómina |

---

## 2. Tablas de la BD inferidas del código

Se identificaron **216+ tablas**. Aquí las agrupo por dominio con las relaciones clave:

### Sistema / ACL (~10 tablas)

| Tabla | Descripción | Relaciones clave |
|-------|-------------|-----------------|
| `sfet_aclusuarios` | Usuarios del sistema | → roles, empresacliente |
| `sfet_aclroles` | Roles | |
| `sfet_aclpermisos` | Permisos por rol | → roles, acciones |
| `sfet_aclacciones` | Acciones del sistema | |
| `sfet_aclhistorialusuarios` | Auditoría de accesos | → usuarios |
| `sfet_aclusuariosonline` | Sesiones activas | → usuarios |
| `sfet_permisosamodulos` | Permisos a módulos | → roles |
| `sfet_permisosporempresa` | Permisos por empresa | → empresacliente, roles |
| `sfet_parametros` | Parámetros del sistema | |
| `sfet_notificaciones` | Notificaciones | → usuarios |

### Datos Maestros / Configuración (~35 tablas)

| Tabla | Campos clave conocidos |
|-------|----------------------|
| `sfet_afp` | afp_id, afpnombre, afpcodigopila, afpnit, afpdigitoverificacion, afptercerocontable, puc |
| `sfet_eps` | eps_id, epsnombre, epscodigopila, epsnit, epsdigitoverificacion, epstercerocontable, puc |
| `sfet_arp` | arp_id, arpnombre, arpcodigopila, arpnit, arpdigitoverificacion, arptercerocontable, puc |
| `sfet_banco` | banco_id, bannombre, bancodigodelbanco, codigosudameris, codigobancolombia, codigodavivienda, puc |
| `sfet_cajascompensacion` | cajascompensacion_id, cajnombre, cajcodigopila, cajnit, cajtercerocontable, puc |
| `sfet_departamento` | departamento_id, depnombre, depcodigopila |
| `sfet_ciudad` | ciudad_id, ciunombre, ciucodigopila, ciudepartamento(FK) |
| `sfet_tiposdocumentos` | tiposdocumentos_id, nombre del tipo |
| `sfet_formasdepago` | formasdepago_id, forma de pago |
| `sfet_tiposdevinculacion` | tiposdevinculacion_id, tipo de vinculación |
| `sfet_tipocontratolaboral` | tipo de contrato laboral |
| `sfet_tipohoraextra` | tipos de hora extra |
| `sfet_riesgosprofesionales` | niveles de riesgo |
| `sfet_operadorespila` | operadores PILA |
| `sfet_festivos` | calendario de festivos |
| `sfet_horasalmes` | horas laborales al mes |
| `sfet_puc` | Plan Único de Cuentas |
| `sfet_codigospuc` | Códigos PUC |
| `sfet_tipopuc` | Tipos de PUC |
| `sfet_terceroscontables` | Terceros contables |
| `sfet_terceroscontablesclasificacion` | Clasificación de terceros |
| `sfet_profesiones` | Catálogo de profesiones |
| `sfet_insitucioneseducativas` | Instituciones educativas |
| `sfet_juzgados` | Juzgados |
| `sfet_motivoretiro` | Motivos de retiro |
| `sfet_tablaupc` | Tabla UPC |
| `sfet_cursos` | Cursos de capacitación |
| `sfet_tipodotacion` | Tipos de dotación |
| `sfet_tiponovedad` | Tipos de novedades |
| `sfet_tipolabor` | Tipos de labor |
| `sfet_tipoturno` | Tipos de turno |
| `sfet_tipoamortizacion` | Tipos de amortización |
| `sfet_tiposingresos` | Tipos de ingresos |
| `sfet_tiposegresos` | Tipos de egresos |
| `sfet_tiposdepagos` | Tipos de pagos |
| `sfet_tiposdepensionados` | Tipos de pensionados |

### Empleados / Capital Humano (~25 tablas)

| Tabla | Campos clave | FK principales |
|-------|-------------|----------------|
| `sfet_asociado` | 100+ campos: documento, nombres, apellidos, fecha nacimiento, dirección, contacto, salario, beneficios, verificaciones | → eps, afp, arp, banco, ciudad, departamento, empresacliente, cajascompensacion, tiposdocumentos |
| `sfet_contratoasociado` | sueldo base, fechas, tipo, verificado, hash | → asociado, contratoempresa, empresacliente |
| `sfet_contratoasociado_history` | audit trail de contratos | → contratoasociado |
| `sfet_cargoasociado` | cargo del trabajador | → asociado, serviciocargo |
| `sfet_estudios` | formación académica | → asociado |
| `sfet_hijosasociado` | hijos dependientes | → asociado |
| `sfet_cursosasociado` | cursos tomados | → asociado, cursos |
| `sfet_dotaciones` | dotaciones asignadas | → asociado |
| `sfet_entregadotacion` | entregas de dotación | → asociado |
| `sfet_novedades` | novedades laborales | → asociado, tiponovedad |
| `sfet_turnoasociado` | turnos asignados | → asociado, plantillahorario |
| `sfet_diagnosticos` | diagnósticos médicos | → asociado |
| `sfet_cobroincapacidad` | cobros de incapacidad | → asociado |
| `sfet_condicionesespecialestrabajador` | condiciones especiales | → asociado |
| `sfet_soporte` | soportes/documentos | → asociado |
| `sfet_comentarioscontratoasociado` | comentarios en contratos | → contratoasociado |
| `sfet_encuestapesv` | encuesta PESV | → asociado |

### Empresa / Contratos (~8 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_empresacliente` | Empresas cliente |
| `sfet_contratoempresa` | Contratos de empresa |
| `sfet_tipoempresas` | Tipos de empresa |
| `sfet_servicio` | Servicios |
| `sfet_serviciocargo` | Cargos por servicio |
| `sfet_oficio` | Oficios/cargos |
| `sfet_subgerencia` | Subgerencias/departamentos |
| `sfet_prorrogas` | Prórrogas de contrato |

### Nómina (~30 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_nominames` | Nómina mensual (encabezado) |
| `sfet_nominames_history` | Historial de nómina |
| `sfet_subnominames` | Sub-nómina |
| `sfet_sabanasubmensual` | Sábana quincenal (detalle por trabajador) |
| `sfet_sabanamensual` | Sábana mensual |
| `sfet_totalessubmensual` | Totales quincenales |
| `sfet_vacaciones` | Vacaciones |
| `sfet_migracionvacaciones` | Migración de vacaciones |
| `sfet_cesantias` | Cesantías |
| `sfet_fondocesantias` | Fondos de cesantías |
| `sfet_periodocesantias` | Períodos de cesantías |
| `sfet_prima` | Prima de servicios |
| `sfet_egresosprima` | Egresos de prima |
| `sfet_ingresosfijos` | Ingresos fijos |
| `sfet_otrosingresos` | Otros ingresos |
| `sfet_otrosegresos` | Otros egresos |
| `sfet_amortizaciones` | Amortizaciones/descuentos |
| `sfet_horasextrasyrecargos` | Horas extras y recargos |
| `sfet_liquidaciones` | Liquidaciones |
| `sfet_liquidacionesestados` | Estados de liquidación |
| `sfet_liquidacionesmasivas` | Liquidaciones masivas |
| `sfet_prestacionesservicios` | Prestaciones de servicios |
| `sfet_upcadicional` | UPC adicional |
| `sfet_upcsabana` | UPC en sábana |
| `sfet_trasladosadministradora` | Traslados entre administradoras |
| `sfet_translados` | Traslados generales |
| `sfet_certificadolaboral` | Certificados laborales |
| `sfet_certificadoingresosyretencion` | Certificados de ingresos y retención |
| `sfet_enviocorreo` | Envío de correos (desprendibles) |
| `sfet_soportesnomina` | Soportes de nómina |
| `sfet_excelingresosyegresos` | Importación Excel |
| `sfet_formatodesprendibledepago` | Formato del desprendible |

### Turnos / Horarios (~8 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_plantillahorario` | Plantillas de horario |
| `sfet_franjahoraria` | Franjas horarias |
| `sfet_importarturnos` | Importación de turnos |
| `sfet_archivoturnos` | Archivo de turnos |
| `sfet_turnosmasivos` | Turnos masivos |
| `sfet_turnosmasivostrabajadores` | Trabajadores en turnos masivos |
| `sfet_turnosmasivosdias` | Días de turnos masivos |

### Inventario (~12 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_activosfijos` | Activos fijos |
| `sfet_actadeentregaactivos` | Actas de entrega de activos |
| `sfet_camposespecificosactivos` | Campos específicos de activos |
| `sfet_clasificacionesactivos` | Clasificaciones de activos |
| `sfet_especificacionesfisicas` | Especificaciones físicas |
| `sfet_especificacionessoftware` | Especificaciones de software |
| `sfet_especificacionestecnicas` | Especificaciones técnicas |
| `sfet_estadosactivos` | Estados de activos |
| `sfet_historialdeubicacionactivos` | Historial de ubicación |
| `sfet_mantenimientosactivos` | Mantenimientos |
| `sfet_subclasificacionesactivos` | Sub-clasificaciones |
| `sfet_tiposdeactivo` | Tipos de activo |

### Documental (~9 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_docllegada` | Documentos de llegada |
| `sfet_docsalida` | Documentos de salida |
| `sfet_docasociaciones` | Asociaciones de documentos |
| `sfet_docbandeja` | Bandeja de documentos |
| `sfet_docestante` | Estante de documentos |
| `sfet_docaz` | Índice A-Z de documentos |
| `sfet_doccpt` | Clasificación CPT |
| `sfet_docareas` | Áreas documentales |
| `sfet_doctiposdocumentos` | Tipos de documentos |

### Compras (~6 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_ordenesdecompra` | Órdenes de compra |
| `sfet_detalleordenesdecompra` | Detalle de órdenes |
| `sfet_productosacomprar` | Productos a comprar |
| `sfet_productos` | Productos |
| `sfet_proveedores` | Proveedores |
| `sfet_tipodeproductos` | Tipos de productos |

### Calidad (~11 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_caracterizacion` | Caracterización de procesos |
| `sfet_guias` | Guías |
| `sfet_indicadores` | Indicadores |
| `sfet_instructivos` | Instructivos |
| `sfet_manuales` | Manuales |
| `sfet_politicas` | Políticas |
| `sfet_procedimientos` | Procedimientos |
| `sfet_procesos` | Procesos |
| `sfet_registros` | Registros |
| `sfet_gruposdeprocesos` | Grupos de procesos |
| `sfet_estandares` | Estándares |

### Interventoría (~17 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_accionesmejora` | Acciones de mejora |
| `sfet_accesogrupoestandar` | Acceso a grupo estándar |
| `sfet_autoevaluacion` | Autoevaluación |
| `sfet_ciclo` | Ciclos |
| `sfet_dimension` | Dimensiones |
| `sfet_dominioautoevaluacion` | Dominios de autoevaluación |
| `sfet_escala` | Escalas |
| `sfet_evidenciasinterventoria` | Evidencias |
| `sfet_fortalezas` | Fortalezas |
| `sfet_grupoestandar` | Grupos estándar |
| `sfet_historialaccionesmejora` | Historial de acciones |
| `sfet_itemdominio` | Ítems de dominio |
| `sfet_oportunidadesmejora` | Oportunidades de mejora |
| `sfet_operariosresponsables` | Operarios responsables |
| `sfet_procesoscliente` | Procesos de cliente |
| `sfet_tipodominio` | Tipos de dominio |
| `sfet_variable` | Variables |

### Producción (~10 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_actividadproduccion` | Actividades de producción |
| `sfet_administracion` | Administración |
| `sfet_desempenio` | Desempeño |
| `sfet_desempeniointerventoria` | Desempeño de interventoría |
| `sfet_diasdeproduccion` | Días de producción |
| `sfet_lotesproduccion` | Lotes de producción |
| `sfet_nivelesproduccion` | Niveles de producción |
| `sfet_producciondiaria` | Producción diaria |
| `sfet_produccionlotes` | Producción por lotes |

### Contabilidad (~3 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_perfilcontable` | Perfiles contables |
| `sfet_distribuciongasto` | Distribución de gastos |
| `sfet_programacontable` | Programas contables |

### Informes (~5 tablas)

| Tabla | Descripción |
|-------|-------------|
| `sfet_informes` | Definición de informes |
| `sfet_campos` | Campos de informes |
| `sfet_condiciones` | Condiciones/filtros |
| `sfet_botones` | Botones de acción |
| `sfet_joins` | Joins entre tablas |

### Otras tablas

| Tabla | Descripción |
|-------|-------------|
| `sfet_cronjobs` | Tareas programadas |
| `sfet_cronjobroles` | Roles de tareas programadas |
| `sfet_cronjobusuarios` | Usuarios de tareas programadas |
| `sfet_cuentasbancarias` | Cuentas bancarias |
| `sfet_formatodocumentos` | Formatos de documentos |
| `sfet_manejoincapacidad` | Manejo de incapacidades |
| `sfet_oficinaagrario` | Oficina agraria |
| `sfet_tiposderetencion` | Tipos de retención |
| `sfet_vencimientosgss` | Vencimientos GSS |
| `sfet_ecopetrolbonos` | Bonos Ecopetrol |
| `sfet_ecopetrolescalasalarial` | Escala salarial Ecopetrol |
| `sfet_cargartrabajadoresexcel` | Carga masiva Excel |
| `sfet_cargartrabajadoresasociado` | Carga de trabajadores |
| `sfet_vatest` | Tests de validación |
| `sfet_llamadasrecibidas` | Llamadas recibidas |
| `sfet_regcontrol_bdavivienda` | Control Banco Davivienda |
| `sfet_semestre` | Semestres |
| `sfet_competencia360` | Competencias 360 |
| `sfet_periodo360` | Periodos 360 |
| `sfet_satisfaccion` | Encuestas de satisfacción |
| `sfet_periodoencuesta` | Periodos de encuesta |
| `sfet_inconvenientes` | Inconvenientes |
| `sfet_estadosolicitud` | Estados de solicitud |
| `sfet_modulos` | Módulos del sistema |
| `sfet_revisionesyentregas` | Revisiones y entregas |
| `sfet_solicitudesdemejorasydesarrollos` | Solicitudes de mejoras |
| `sfet_usuariosdepartamentos` | Usuarios por departamento |
| `sfet_tipoagrupacion` | Tipos de agrupación |
| `sfet_agrupacion` | Agrupaciones |
| `sfet_controldecambios` | Control de cambios |

---

## 3. Relaciones Clave (Foreign Keys identificadas)

```
sfet_ciudad.ciudepartamento → sfet_departamento.departamento_id
sfet_asociado.asotipodocumento → sfet_tiposdocumentos.tiposdocumentos_id
sfet_asociado.asodepartamentoexpedicion → sfet_departamento.departamento_id
sfet_asociado.asociudadexpedicion → sfet_ciudad.ciudad_id
sfet_asociado.asodepartamentonacimiento → sfet_departamento.departamento_id
sfet_asociado.asociudadnacimiento → sfet_ciudad.ciudad_id
sfet_asociado.asodepartamentodomicilio → sfet_departamento.departamento_id
sfet_asociado.asociudaddomicilio → sfet_ciudad.ciudad_id
sfet_asociado.asoeps → sfet_eps.eps_id
sfet_asociado.asoafp → sfet_afp.afp_id
sfet_asociado.asobanco → sfet_banco.banco_id
sfet_asociado.asoarp → sfet_arp.arp_id
sfet_asociado.asoempresacliente → sfet_empresacliente.empresacliente_id
sfet_asociado.asocajacompensacion → sfet_cajascompensacion.cajascompensacion_id
sfet_asociado.asofondocesantias → sfet_fondocesantias.fondocesantias_id
sfet_asociado.asobancotransferencia → sfet_banco.banco_id
sfet_contratoasociado.casoasociado → sfet_asociado.asociado_id
sfet_contratoasociado.casocontratoempresa → sfet_contratoempresa.contratoempresa_id
sfet_contratoasociado.empresacliente → sfet_empresacliente.empresacliente_id
sfet_nominames.nomcontratoempresa → sfet_contratoempresa.contratoempresa_id
sfet_nominames.empresacliente → sfet_empresacliente.empresacliente_id
sfet_nominames.nomvacformadepago → sfet_formasdepago.formasdepago_id
sfet_afp.puc → sfet_puc.puc_id
sfet_eps.puc → sfet_puc.puc_id
sfet_arp.puc → sfet_puc.puc_id
sfet_banco.puc → sfet_puc.puc_id
sfet_cajascompensacion.puc → sfet_puc.puc_id
```

---

## 4. Campos detallados de sfet_asociado (tabla principal)

### Identidad y Documentación
- asodocumento, asotipodocumento, asodepartamentoexpedicion, asociudadexpedicion, asofechaexpedicion

### Información Personal
- asonombres, asoapellidos, asofechanacimiento, asodepartamentonacimiento, asociudadnacimiento, asobarrio, asodireccion, asogenero, asoestadocivil, asonivelescolar, asoprofesion, asoorigenetnico, asotipodesangre, asotratamiento

### Contacto
- asoemail, asotelefono, asotelefonomovil, asonombrecontacto, asotelefonocontacto

### Empleo
- asoempresacliente, asofechaingreso, asosucursal, asopensionado

### Seguridad Social y Beneficios
- asopagasena, asovalorsena, asopagaicbf, asovaloricbf, asopagacaja, asovalorcaja
- asopagacesantias, asopagaprima, asopagavacaciones
- asopagasalud, asovalorsaludempleado, asovalorsaludempresa
- asopagapension, asovalorpensionempleado, asovalorpensionempresa
- asopagariesgos
- asosaludprepagada, asosaludobligatorio, asosaludverificado
- asopromediosaludanterior
- asofechacfts, asofechacajacompensacion, asofechaeps, asofechapension, asofechaarl, asofechaexamen

### Información Bancaria
- asotipocuentabancaria, asocuenta, asobancotransferencia

### Tallas (dotación)
- asotallapantalon, asotallacamisa, asotallazapatos

### Campos Especiales
- asoextranjero, asociudadextranjero, asocolombianoexterior
- asodiscapacitado, asomadrecabezadefamilia, asofumador, asosmartphone
- asotercerocontable, asotarjetaprofesional, asoregistrosecretariasalud
- asodeclarante, asocodigociiu, asoalergias
- asodatosllenos, asoverificado, asoparametrosheredados
- asoaportevoluntariopension, asogastosentierro, asointeresvivienda
- asodeduccionpordependientes, asoavpvalidoretencion
- asoaportevoluntarioafc, asoafcvalidoretencion
- asocompetenciascertificadas, asofoto, password

### Verificaciones (checklist de documentos)
- checkformatohv, checktituloprofesional, checktarjetaprofesional
- checkcedula150, checkcursos, checkexperienciacertificada
- checkantecedentsecontraloria, checkantecedentesprocuraduria
- checkcarnetvacunas, checkcertificadopensionysalud
- checkpasadojudicial, checkhvcd, checklibretamilitar

---

## 5. Plan de Migración por Fases

### FASE 0: Infraestructura Base
**Prioridad: Bloqueante**

- Configurar PostgreSQL en `proyecto-nomina`
- Migraciones para tablas del sistema: `users`, `roles`, `permissions`, `actions`, `user_history`
- Implementar autenticación (Laravel Breeze/Fortify)
- Implementar ACL con Spatie Permission o Policies
- Seeders para roles y permisos base
- Layout principal con Blade + Tailwind

### FASE 1: Datos Maestros
**Prioridad: Alta — son FK de todo lo demás**

Migraciones para ~35 tablas de catálogos:
- Geografía: `departamentos`, `ciudades`
- Seguridad social: `afps`, `eps`, `arps`, `cajas_compensacion`, `operadores_pila`
- Financiero: `bancos`, `puc`, `codigos_puc`, `tipos_puc`, `terceros_contables`
- Catálogos: `tipos_documentos`, `formas_pago`, `tipos_vinculacion`, `tipos_contrato_laboral`, `tipos_hora_extra`, `riesgos_profesionales`, `profesiones`, `motivos_retiro`, `festivos`, `horas_mes`, `tipos_dotacion`, `tipos_novedad`, `tipos_turno`, `tipos_amortizacion`, `tipos_ingresos`, `tipos_egresos`

Modelos Eloquent con relaciones. Seeders con datos base colombianos.

### FASE 2: Capital Humano — Core
**Prioridad: Alta — módulo central**

- `empresas_cliente` + `tipos_empresa` + `contratos_empresa`
- `asociados` (tabla principal, 100+ campos) — modelar con cuidado
- `contratos_asociado` + `contratos_asociado_history`
- `cargos_asociado`, `servicios`, `servicios_cargo`, `oficios`, `subgerencias`
- `estudios`, `hijos_asociado`, `cursos_asociado`
- `dotaciones`, `entregas_dotacion`
- `novedades` + `tipos_novedad`
- `diagnosticos`, `cobros_incapacidad`, `condiciones_especiales`
- `soportes`, `comentarios_contrato`

Controladores CRUD completos. Form Requests. Portal de búsqueda de empleados.

### FASE 3: Turnos y Horarios
**Prioridad: Alta — prerequisito de nómina**

- `plantillas_horario`, `franjas_horarias`, `tipos_turno`
- `turnos_asociado`
- `turnos_masivos`, `turnos_masivos_trabajadores`, `turnos_masivos_dias`
- `importar_turnos`, `archivo_turnos`

### FASE 4: Nómina
**Prioridad: Crítica — core del negocio**

- `nominas_mes` + `nominas_mes_history`
- `sub_nominas`
- `sabanas_submensual`, `sabanas_mensual`, `totales_submensual`
- `ingresos_fijos`, `otros_ingresos`, `otros_egresos`
- `horas_extras_recargos`
- `amortizaciones` + `tipos_amortizacion`
- `vacaciones`, `migracion_vacaciones`
- `cesantias`, `fondos_cesantias`, `periodos_cesantias`
- `prima`, `egresos_prima`
- `liquidaciones`, `liquidaciones_estados`, `liquidaciones_masivas`
- `prestaciones_servicios`
- `upc_adicional`, `upc_sabana`
- `traslados_administradora`, `traslados`
- `certificados_laborales`, `certificados_ingresos_retencion`
- `envio_correo`, `soportes_nomina`, `formato_desprendible`

Services para cálculos de nómina (la lógica más compleja). Generación de PILA.

### FASE 5: Zona del Trabajador
**Prioridad: Alta**

- Portal self-service para empleados
- Consulta de desprendibles, certificados, turnos
- Solicitudes de vacaciones, novedades
- `encuestas_pesv`, `satisfaccion`, `periodos_encuesta`

### FASE 6: Contabilidad e Informes
**Prioridad: Media**

- `perfiles_contables`, `distribucion_gastos`, `programas_contables`
- Motor de reportes dinámicos
- Integración con archivos planos bancarios
- Exportación Excel/PDF (Laravel Excel + DomPDF)

### FASE 7: Módulos Secundarios
**Prioridad: Baja — migrar según necesidad**

- **Inventario:** Activos fijos, mantenimientos, ubicaciones (12 tablas)
- **Documental:** Gestión documental entrada/salida (9 tablas)
- **Compras:** Órdenes de compra, proveedores (6 tablas)
- **Interventoría:** Auditorías, autoevaluación (17 tablas)

### FASE 8: Módulos Opcionales
**Prioridad: Evaluar si se migran**

- Calidad (SGC) — posiblemente reemplazable con herramienta externa
- Producción — solo si el cliente lo requiere
- Helpdesk — reemplazable con herramienta externa
- Call center, carnetización, inconvenientes — absorber funcionalidad o descartar

---

## 6. Decisiones Técnicas para Laravel

| Aspecto | Decisión |
|---------|----------|
| **BD** | PostgreSQL — migraciones sin prefijo `sfet_`, nombres en snake_case plural |
| **Auth** | Laravel Breeze + Spatie Permission para roles/permisos |
| **Modelos** | Eloquent con relaciones, SoftDeletes en tablas con historial |
| **Validación** | Form Requests por cada formulario |
| **Lógica compleja** | Services (ej: `PayrollCalculationService`, `PilaService`, `LiquidacionService`) |
| **Autorización** | Policies por recurso |
| **API** | API Resources si se mantiene módulo API |
| **Vistas** | Blade + Tailwind + Alpine.js para interactividad |
| **Reportes** | Laravel Excel + DomPDF/Snappy |
| **Auditoría** | Spatie Activity Log para historial de cambios |
| **Multi-empresa** | Scope global por `empresa_cliente_id` (como el sistema actual) |
| **Imports masivos** | Laravel Excel con queued imports |

---

## 7. Integraciones Externas

| Servicio | Uso | Estrategia Laravel |
|----------|-----|-------------------|
| **Firmaris** | Firma digital | HTTP Client + Service |
| **Alcien** | API externa | HTTP Client + Service |
| **TMax** | API con key | HTTP Client + Service |
| **SendGrid/Mailgun** | Email | Laravel Mail (ya soportado) |
| **PHPExcel** | Excel | Laravel Excel (Maatwebsite) |
| **mPDF/TCPDF** | PDF | DomPDF o Snappy |

---

*Documento generado el 2026-04-18 mediante análisis del código fuente de aw.dataemunah.com*
