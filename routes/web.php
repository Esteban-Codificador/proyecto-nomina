<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaSelectorController;
use App\Http\Controllers\Trabajador\PortalController;
use Illuminate\Support\Facades\Route;

// Redirigir raíz al dashboard o login
Route::get('/', fn () => redirect()->route('dashboard'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas autenticadas
Route::middleware('auth')->group(function () {
    // Dashboard y selector de empresa (no requieren empresa seleccionada)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/seleccionar-empresa', [EmpresaSelectorController::class, 'index'])->name('seleccionar-empresa');
    Route::post('/set-empresa', [EmpresaSelectorController::class, 'set'])->name('set-empresa');
    Route::get('/dashboard/buscar-empleado', [DashboardController::class, 'buscarEmpleado'])->name('dashboard.buscar-empleado');

    // API interna para selects dependientes
    Route::get('/api/ciudades', function (\Illuminate\Http\Request $request) {
        $request->validate(['departamento_id' => 'required|exists:departamentos,id']);

        return \App\Models\Admin\Ciudad::where('departamento_id', $request->departamento_id)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);
    })->name('api.ciudades');

    Route::get('/api/proyectos', function (\Illuminate\Http\Request $request) {
        $request->validate(['empresa_id' => 'required|exists:tipos_empresa,id']);

        return \App\Models\Clientes\EmpresaCliente::where('tipo_empresa_id', $request->empresa_id)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'nit']);
    })->name('api.proyectos');

    Route::get('/api/contratos-empresa', function (\Illuminate\Http\Request $request) {
        $request->validate(['proyecto_id' => 'required|exists:empresas_cliente,id']);

        return \App\Models\Clientes\ContratoEmpresa::where('empresa_cliente_id', $request->proyecto_id)
            ->where('estado', 'activo')
            ->orderByDesc('fecha_inicio')
            ->get(['id', 'numero', 'fecha_inicio', 'fecha_final', 'estado']);
    })->name('api.contratos-empresa');

    // Rutas que requieren empresa seleccionada
    Route::middleware('empresa')->group(function () {
        // Clientes / Talento Humano
        Route::prefix('clientes')->name('clientes.')->group(function () {
            Route::resource('empresas', \App\Http\Controllers\Clientes\EmpresaClienteController::class);
            Route::resource('asociados', \App\Http\Controllers\Clientes\AsociadoController::class);
            Route::resource('contratos-asociado', \App\Http\Controllers\Clientes\ContratoAsociadoController::class);
            Route::resource('novedades', \App\Http\Controllers\Clientes\NovedadController::class);
            Route::resource('cobros-incapacidad', \App\Http\Controllers\Clientes\CobroIncapacidadController::class);
            Route::resource('subgerencias', \App\Http\Controllers\Clientes\SubgerenciaController::class)->except('show');
            Route::resource('cargos-asociado', \App\Http\Controllers\Clientes\CargoAsociadoController::class)->except('show');
            Route::resource('servicios', \App\Http\Controllers\Clientes\ServicioController::class)->except('show');
            Route::resource('oficios', \App\Http\Controllers\Clientes\OficioController::class)->except('show');
            Route::resource('contratos-empresa', \App\Http\Controllers\Clientes\ContratoEmpresaController::class);
        });

        // Nómina
        Route::prefix('nomina')->name('nomina.')->group(function () {
            // Core nómina
            Route::resource('nominas-mes', \App\Http\Controllers\Nomina\NominaMesController::class);
            Route::resource('sub-nominas', \App\Http\Controllers\Nomina\SubNominaController::class);
            Route::post('sub-nominas/{sub_nomina}/liquidar', [\App\Http\Controllers\Nomina\SubNominaController::class, 'liquidar'])->name('sub-nominas.liquidar');
            Route::post('sub-nominas/{sub_nomina}/verificar', [\App\Http\Controllers\Nomina\SubNominaController::class, 'verificar'])->name('sub-nominas.verificar');
            Route::get('sub-nominas/{sub_nomina}/sabana-completa', [\App\Http\Controllers\Nomina\SubNominaController::class, 'sabanaCompleta'])->name('sub-nominas.sabana-completa');
            Route::get('sub-nominas/{sub_nomina}/tirillas-pdf', [\App\Http\Controllers\Nomina\SubNominaController::class, 'tirillasPdf'])->name('sub-nominas.tirillas-pdf');
            Route::resource('sabanas', \App\Http\Controllers\Nomina\SabanaSubmensualController::class)->only(['index', 'show', 'edit', 'update']);
            Route::post('sabanas/{sabana}/verificar', [\App\Http\Controllers\Nomina\SabanaSubmensualController::class, 'verificar'])->name('sabanas.verificar');
            Route::get('sabanas/{sabana}/tirilla-pdf', [\App\Http\Controllers\Nomina\SabanaSubmensualController::class, 'tirillaPdf'])->name('sabanas.tirilla-pdf');

            // Prestaciones sociales
            Route::resource('vacaciones', \App\Http\Controllers\Nomina\VacacionController::class);
            Route::resource('primas', \App\Http\Controllers\Nomina\PrimaController::class);
            Route::resource('cesantias', \App\Http\Controllers\Nomina\CesantiaController::class);
            Route::resource('periodos-cesantias', \App\Http\Controllers\Nomina\PeriodoCesantiasController::class)->except('show');

            // Liquidaciones (con flujo de estados)
            Route::resource('liquidaciones', \App\Http\Controllers\Nomina\LiquidacionController::class);
            Route::post('liquidaciones/{liquidacion}/aprobar', [\App\Http\Controllers\Nomina\LiquidacionController::class, 'aprobar'])->name('liquidaciones.aprobar');
            Route::post('liquidaciones/{liquidacion}/contabilizar', [\App\Http\Controllers\Nomina\LiquidacionController::class, 'contabilizar'])->name('liquidaciones.contabilizar');
            Route::post('liquidaciones/{liquidacion}/pagar', [\App\Http\Controllers\Nomina\LiquidacionController::class, 'pagar'])->name('liquidaciones.pagar');
            Route::post('liquidaciones/{liquidacion}/desaprobar', [\App\Http\Controllers\Nomina\LiquidacionController::class, 'desaprobar'])->name('liquidaciones.desaprobar');
            Route::resource('liquidaciones-masivas', \App\Http\Controllers\Nomina\LiquidacionMasivaController::class);

            // Movimientos
            Route::resource('horas-extras', \App\Http\Controllers\Nomina\HoraExtraRecargoController::class)->except('show');
            Route::resource('amortizaciones', \App\Http\Controllers\Nomina\AmortizacionController::class);
            Route::resource('ingresos-fijos', \App\Http\Controllers\Nomina\IngresoFijoController::class)->except('show');
            Route::resource('otros-ingresos', \App\Http\Controllers\Nomina\OtroIngresoController::class)->except('show');
            Route::resource('otros-egresos', \App\Http\Controllers\Nomina\OtroEgresoController::class)->except('show');

            // Certificados y soporte
            Route::resource('certificados-laborales', \App\Http\Controllers\Nomina\CertificadoLaboralController::class)->except('edit', 'update');
            Route::resource('certificados-ir', \App\Http\Controllers\Nomina\CertificadoIngresosRetencionController::class)->except('edit', 'update');
            Route::resource('traslados', \App\Http\Controllers\Nomina\TrasladoAdministradoraController::class)->except('show');
        });

        // Turnos
        Route::prefix('turnos')->name('turnos.')->group(function () {
            Route::resource('asociado', \App\Http\Controllers\Turnos\TurnoAsociadoController::class);
            Route::resource('masivos', \App\Http\Controllers\Turnos\TurnoMasivoController::class);
            Route::resource('plantillas', \App\Http\Controllers\Turnos\PlantillaHorarioController::class)->except('show');
        });

        // Informes
        Route::prefix('informes')->name('informes.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Informes\InformeController::class, 'index'])->name('index');
        });

        // Inventario
        Route::prefix('inventario')->name('inventario.')->group(function () {
            Route::resource('activos-fijos', \App\Http\Controllers\Inventario\ActivoFijoController::class);
            Route::resource('tipos-activo', \App\Http\Controllers\Inventario\TipoActivoController::class)->except('show');
            Route::resource('clasificaciones', \App\Http\Controllers\Inventario\ClasificacionActivoController::class)->except('show');
        });

        // Documental
        Route::prefix('documental')->name('documental.')->group(function () {
            Route::resource('llegada', \App\Http\Controllers\Documental\DocLlegadaController::class);
            Route::resource('salida', \App\Http\Controllers\Documental\DocSalidaController::class);
            Route::resource('areas', \App\Http\Controllers\Documental\DocAreaController::class)->except('show');
        });

        // Compras
        Route::prefix('compras')->name('compras.')->group(function () {
            Route::resource('proveedores', \App\Http\Controllers\Compras\ProveedorController::class);
            Route::resource('productos', \App\Http\Controllers\Compras\ProductoController::class)->except('show');
            Route::resource('ordenes', \App\Http\Controllers\Compras\OrdenCompraController::class);
        });
    });

    // Admin (no requiere empresa seleccionada)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('datos-maestros', [\App\Http\Controllers\Admin\DatosMaestrosController::class, 'index'])->name('datos-maestros');

        // Catálogos simples
        Route::resource('tipos-documento', \App\Http\Controllers\Admin\TipoDocumentoController::class)->except('show');
        Route::resource('tipos-contrato-laboral', \App\Http\Controllers\Admin\TipoContratoLaboralController::class)->except('show');
        Route::resource('tipos-vinculacion', \App\Http\Controllers\Admin\TipoVinculacionController::class)->except('show');
        Route::resource('tipos-labor', \App\Http\Controllers\Admin\TipoLaborController::class)->except('show');
        Route::resource('tipos-turno', \App\Http\Controllers\Admin\TipoTurnoController::class)->except('show');
        Route::resource('tipos-novedad', \App\Http\Controllers\Admin\TipoNovedadController::class)->except('show');
        Route::resource('tipos-dotacion', \App\Http\Controllers\Admin\TipoDotacionController::class)->except('show');
        Route::resource('tipos-amortizacion', \App\Http\Controllers\Admin\TipoAmortizacionController::class)->except('show');
        Route::resource('tipos-pago', \App\Http\Controllers\Admin\TipoPagoController::class)->except('show');
        Route::resource('tipos-pensionado', \App\Http\Controllers\Admin\TipoPensionadoController::class)->except('show');
        Route::resource('tipos-empresa', \App\Http\Controllers\Admin\TipoEmpresaController::class)->except('show');
        Route::resource('profesiones', \App\Http\Controllers\Admin\ProfesionController::class)->except('show');
        Route::resource('motivos-retiro', \App\Http\Controllers\Admin\MotivoRetiroController::class)->except('show');
        Route::resource('horas-mes', \App\Http\Controllers\Admin\HoraMesController::class)->except('show');
        Route::resource('riesgos-profesionales', \App\Http\Controllers\Admin\RiesgoProfesionalController::class)->except('show');
        Route::resource('operadores-pila', \App\Http\Controllers\Admin\OperadorPilaController::class)->except('show');
        Route::resource('instituciones-educativas', \App\Http\Controllers\Admin\InstitucionEducativaController::class)->except('show');
        Route::resource('juzgados', \App\Http\Controllers\Admin\JuzgadoController::class)->except('show');

        // Entidades complejas
        Route::resource('afps', \App\Http\Controllers\Admin\AfpController::class)->except('show');
        Route::resource('eps', \App\Http\Controllers\Admin\EpsController::class)->except('show');
        Route::resource('arls', \App\Http\Controllers\Admin\ArlController::class)->except('show');
        Route::resource('cajas-compensacion', \App\Http\Controllers\Admin\CajaCompensacionController::class)->except('show');
        Route::resource('bancos', \App\Http\Controllers\Admin\BancoController::class)->except('show');
        Route::resource('departamentos', \App\Http\Controllers\Admin\DepartamentoController::class)->except('show');
        Route::resource('ciudades', \App\Http\Controllers\Admin\CiudadController::class)->except('show');
        Route::resource('festivos', \App\Http\Controllers\Admin\FestivoController::class)->except('show');
        Route::resource('parametros', \App\Http\Controllers\Admin\ParametroController::class)->except('show');
        Route::resource('tipos-ingreso', \App\Http\Controllers\Admin\TipoIngresoController::class)->except('show');
        Route::resource('tipos-egreso', \App\Http\Controllers\Admin\TipoEgresoController::class)->except('show');
        Route::resource('usuarios', \App\Http\Controllers\Admin\UsuarioController::class);
    });
});

// Zona del trabajador
Route::middleware(['auth', 'role:trabajador'])->prefix('trabajador')->name('trabajador.')->group(function () {
    Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/perfil', [PortalController::class, 'perfil'])->name('perfil');
    Route::get('/desprendibles', [PortalController::class, 'desprendibles'])->name('desprendibles');
    Route::get('/desprendibles/{sabana}', [PortalController::class, 'verDesprendible'])->name('desprendibles.ver');
    Route::get('/certificados', [PortalController::class, 'certificados'])->name('certificados');
    Route::get('/vacaciones', [PortalController::class, 'vacaciones'])->name('vacaciones');
    Route::get('/turnos', [PortalController::class, 'turnos'])->name('turnos');
});
