# Flujo Real de Nómina (basado en legacy aw.dataemunah.com)

## Jerarquía de datos

```
NominaMes (período mensual: año + mes)
  └── SubNomina (sub-período: puede ser quincenal, mensual o custom)
        └── SabanaSubmensual (una por cada trabajador activo en ese sub-período)
```

## Paso a paso del flujo

### PASO 1: Crear NominaMes
- **Quién:** El usuario desde Nómina > Nómina Mensual > Crear
- **Datos:** Año y Mes
- **Resultado:** Se crea el registro `nominas_mes` y opcionalmente se crea una sub-nómina automática

### PASO 2: Crear SubNomina (MANUAL por el usuario)
- **Quién:** El usuario desde la vista de detalle de la nómina del mes
- **Datos del formulario:**
  - Fecha inicial del período (ej: 01/04/2026)
  - Fecha final del período (ej: 30/04/2026)
  - Fecha inicial de recargos
  - Fecha final de recargos
  - Límite de horas extra
  - Datos contables (tipo comprobante, código, número documento)
  - Forma de pago
  - Si es adicional/extraordinaria (checkbox)
  - Período de cesantías asociado (opcional)
- **IMPORTANTE:** El usuario puede crear UNA sub-nómina que cubra todo el mes, o DOS quincenas, o N períodos custom. NO es automático.
- **Estado inicial:** `verificado = false`

### PASO 3: LIQUIDAR la SubNomina (el botón clave)
- **Quién:** El usuario desde la lista de sub-nóminas, haciendo click en el botón "Liquidar"
- **Condición:** La sub-nómina NO debe estar verificada
- **Lo que hace internamente:**
  1. Borra sábanas anteriores de esa sub-nómina (si se re-liquida)
  2. Borra egresos/ingresos automáticos anteriores
  3. Para CADA contrato activo del proyecto:
     a. Obtiene horas trabajadas del período (de turnos)
     b. Obtiene novedades/ausencias del período
     c. Calcula horas extras y recargos
     d. Llama a `LiquidarNominaHelper->calcular()` con:
        - Contrato del trabajador
        - Horas y recargos
        - Empresa/proyecto
        - Sub-nómina (período)
     e. El helper calcula:
        - Sueldo proporcional a los días
        - Auxilio de transporte (si aplica)
        - Deducciones SS (salud, pensión, ARL, FSP)
        - Retención en la fuente
        - Provisiones (prima, vacaciones, cesantías)
        - Otros ingresos fijos automáticos
        - Amortizaciones automáticas (préstamos, embargos)
        - PILA completa
     f. Guarda la sábana calculada en `sabanas_submensual`
  4. Calcula totales de la sub-nómina
  5. Compila la sábana mensual (agrega todas las sub-nóminas del mes)
- **Resultado:** Se generan N registros en `sabanas_submensual` (uno por trabajador)

### PASO 4: Revisar y verificar
- **Quién:** El usuario desde la lista de sábanas
- **Puede:** Ver detalle de cada trabajador, editar manualmente si algo está mal
- **Verificar:** Marcar la sub-nómina como verificada (bloquea re-liquidación)

### PASO 5: Exportar
- Desprendibles de pago (PDF/email)
- Archivos bancarios (dispersión)
- PILA (archivo plano de seguridad social)
- Contabilización (asientos contables)

---

## Qué hay que cambiar en el proyecto actual

### SubNominaController
- [x] El usuario debe poder CREAR sub-nóminas manualmente (no se crean al compilar)
- [x] Agregar botón "Liquidar" en la lista de sub-nóminas
- [x] El botón "Liquidar" llama al PayrollCalculationService
- [x] Quitar el texto "Quincenas" — son sub-períodos, no necesariamente quincenas
- [x] Agregar formulario create con: fecha_inicial, fecha_final, fecha_inicial_recargo, fecha_final_recargo, limite_horas_extra, forma_pago, etc.

### NominaMesController
- [x] Quitar el botón "Compilar Nómina" del show
- [x] En el show, mostrar sub-nóminas con botón "Crear Sub-período" y "Liquidar" por cada una
- [x] Agregar indicador de estado por sub-nómina (liquidada / pendiente / verificada)

### PayrollCalculationService
- [x] El método `compilarSubNomina()` debe ser llamado desde SubNominaController::liquidar()
- [x] Debe limpiar sábanas anteriores antes de re-calcular
- [x] Después de calcular todos los empleados, debe compilar la sábana mensual
