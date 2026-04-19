<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Nomina\NominaMes;
use App\Models\Nomina\OtroEgreso;
use App\Models\Nomina\OtroIngreso;
use App\Models\Nomina\PeriodoCesantias;
use App\Models\Nomina\SabanaSubmensual;
use App\Models\Nomina\SubNomina;
use App\Services\PayrollCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubNominaController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $items = SubNomina::where('empresa_cliente_id', $empresaId)
            ->withCount(['sabanas'])
            ->orderByDesc('fecha_inicial')
            ->paginate(15)
            ->withQueryString();

        return view('nomina.sub-nominas.index', compact('items'));
    }

    /**
     * Formulario para crear un sub-período dentro de una nómina mensual.
     */
    public function create(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');
        $nominaMesId = $request->get('nomina_mes_id');

        $nominaMes = $nominaMesId ? NominaMes::findOrFail($nominaMesId) : null;

        // Pre-calcular fechas sugeridas basadas en el mes de la nómina
        $fechaSugerida = null;
        $fechaFinSugerida = null;
        if ($nominaMes) {
            $fechaSugerida = sprintf('%d-%02d-01', $nominaMes->anio, $nominaMes->mes);
            $fechaFinSugerida = date('Y-m-t', strtotime($fechaSugerida));
        }

        return view('nomina.sub-nominas.create', [
            'nominaMes' => $nominaMes,
            'fechaSugerida' => $fechaSugerida,
            'fechaFinSugerida' => $fechaFinSugerida,
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
            'periodos_cesantias' => PeriodoCesantias::where('empresa_cliente_id', $empresaId)
                ->orderByDesc('fecha_inicio')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomina_mes_id' => ['required', 'exists:nominas_mes,id'],
            'fecha_inicial' => ['required', 'date'],
            'fecha_final' => ['required', 'date', 'after_or_equal:fecha_inicial'],
            'fecha_inicial_recargo' => ['nullable', 'date'],
            'fecha_final_recargo' => ['nullable', 'date'],
            'limite_horas_extra' => ['nullable', 'integer', 'min:0'],
            'dias_nomina' => ['nullable', 'integer', 'min:1', 'max:31'],
            'fecha_pago' => ['nullable', 'date'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
            'adicional' => ['boolean'],
            'periodo_cesantias_id' => ['nullable', 'exists:periodos_cesantias,id'],
            // Contabilidad
            'tipo_comprobante' => ['nullable', 'string', 'max:20'],
            'codigo_comprobante' => ['nullable', 'string', 'max:20'],
            'numero_documento' => ['nullable', 'string', 'max:30'],
        ]);

        // Calcular días si no se proporcionaron
        if (empty($validated['dias_nomina'])) {
            $inicio = \Carbon\Carbon::parse($validated['fecha_inicial']);
            $fin = \Carbon\Carbon::parse($validated['fecha_final']);
            $validated['dias_nomina'] = min($inicio->diffInDays($fin) + 1, 30);
        }

        // Calcular proporción del mes
        $validated['dias_del_mes'] = 30;
        $validated['proporcion_mes'] = $validated['dias_nomina'] / 30;
        $validated['mes'] = (int) date('m', strtotime($validated['fecha_inicial']));

        // Datos de sesión
        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        // Fechas recargo = mismas del período si no se especifican
        $validated['fecha_inicial_recargo'] ??= $validated['fecha_inicial'];
        $validated['fecha_final_recargo'] ??= $validated['fecha_final'];

        $validated = array_filter($validated, fn ($v) => $v !== null);

        $subNomina = SubNomina::create($validated);

        $nominaMes = NominaMes::find($request->nomina_mes_id);

        return redirect()->route('nomina.nominas-mes.show', $nominaMes)
            ->with('success', 'Sub-periodo creado. Ahora puede liquidarlo para generar las sabanas.');
    }

    /**
     * Ver detalle de sub-nómina con sus sábanas (resultado de la liquidación).
     */
    public function show(SubNomina $sub_nomina): View
    {
        $sabanas = SabanaSubmensual::with('contratoAsociado.asociado')
            ->where('sub_nomina_id', $sub_nomina->id)
            ->orderBy('contrato_asociado_id')
            ->get();

        $totales = [
            'ingresos' => $sabanas->sum('total_ingresos'),
            'deducciones' => $sabanas->sum('total_deducciones'),
            'neto' => $sabanas->sum('total_neto'),
            'trabajadores' => $sabanas->count(),
        ];

        return view('nomina.sub-nominas.show', compact('sub_nomina', 'sabanas', 'totales'));
    }

    public function edit(SubNomina $sub_nomina): View
    {
        if ($sub_nomina->verificado) {
            return redirect()->route('nomina.sub-nominas.show', $sub_nomina)
                ->with('error', 'No se puede editar un sub-periodo verificado.');
        }

        return view('nomina.sub-nominas.edit', [
            'item' => $sub_nomina,
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, SubNomina $sub_nomina): RedirectResponse
    {
        if ($sub_nomina->verificado) {
            return back()->with('error', 'No se puede editar un sub-periodo verificado.');
        }

        $validated = $request->validate([
            'fecha_inicial' => ['required', 'date'],
            'fecha_final' => ['required', 'date', 'after_or_equal:fecha_inicial'],
            'fecha_inicial_recargo' => ['nullable', 'date'],
            'fecha_final_recargo' => ['nullable', 'date'],
            'limite_horas_extra' => ['nullable', 'integer', 'min:0'],
            'dias_nomina' => ['required', 'integer', 'min:1', 'max:31'],
            'fecha_pago' => ['nullable', 'date'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $sub_nomina->update($validated);

        return redirect()->route('nomina.sub-nominas.show', $sub_nomina)
            ->with('success', 'Sub-periodo actualizado.');
    }

    public function destroy(SubNomina $sub_nomina): RedirectResponse
    {
        if ($sub_nomina->verificado) {
            return back()->with('error', 'No se puede eliminar un sub-periodo verificado.');
        }

        $nominaMesId = $sub_nomina->nomina_mes_id ?? null;

        // Limpiar sábanas asociadas
        SabanaSubmensual::where('sub_nomina_id', $sub_nomina->id)->delete();
        $sub_nomina->delete();

        if ($nominaMesId) {
            return redirect()->route('nomina.nominas-mes.show', $nominaMesId)
                ->with('success', 'Sub-periodo eliminado.');
        }

        return redirect()->route('nomina.sub-nominas.index')
            ->with('success', 'Sub-periodo eliminado.');
    }

    /**
     * LIQUIDAR: Ejecuta el cálculo de nómina para todos los trabajadores activos.
     * Este es el botón más importante del módulo de nómina.
     */
    public function liquidar(SubNomina $sub_nomina): RedirectResponse
    {
        if ($sub_nomina->verificado) {
            return back()->with('error', 'No se puede liquidar un sub-periodo verificado. Desverifique primero.');
        }

        $empresa = $sub_nomina->empresaCliente;

        if (!$empresa) {
            return back()->with('error', 'No se encontro la empresa asociada al sub-periodo.');
        }

        // 1. Limpiar sábanas anteriores (permite re-liquidar)
        SabanaSubmensual::where('sub_nomina_id', $sub_nomina->id)->delete();
        OtroIngreso::where('sub_nomina_id', $sub_nomina->id)->where('automatico', true)->delete();
        OtroEgreso::where('sub_nomina_id', $sub_nomina->id)->where('automatico', true)->delete();

        // 2. Ejecutar el cálculo para cada trabajador activo
        $service = app(PayrollCalculationService::class);
        $count = $service->compilarSubNomina($sub_nomina, $empresa);

        // 3. Marcar como procesada (pero no verificada)
        $sub_nomina->update(['obligado_procesar' => false]);

        return redirect()->route('nomina.sub-nominas.show', $sub_nomina)
            ->with('success', "Liquidacion completada: {$count} trabajadores procesados.");
    }

    /**
     * Verificar/des-verificar un sub-período.
     * Una vez verificado, no se puede re-liquidar ni editar.
     */
    public function verificar(SubNomina $sub_nomina): RedirectResponse
    {
        $sub_nomina->update(['verificado' => !$sub_nomina->verificado]);

        $estado = $sub_nomina->verificado ? 'verificado' : 'des-verificado';

        return back()->with('success', "Sub-periodo {$estado}.");
    }

    /**
     * Descargar sábana completa en Excel.
     */
    public function sabanaCompleta(SubNomina $sub_nomina)
    {
        $fecha = $sub_nomina->fecha_inicial->format('Ymd');
        $filename = "SabanaCompleta_{$fecha}.xlsx";

        return (new \App\Exports\SabanaCompletaExport($sub_nomina->id))->download($filename);
    }

    /**
     * Descargar tirillas (desprendibles) de todos los trabajadores en un solo PDF.
     */
    public function tirillasPdf(SubNomina $sub_nomina)
    {
        $sabanas = SabanaSubmensual::with([
                'contratoAsociado.asociado.tipoDocumento',
                'contratoAsociado.asociado.eps',
                'contratoAsociado.asociado.afp',
                'contratoAsociado.asociado.banco',
                'contratoAsociado.servicioCargo.cargoAsociado',
            ])
            ->where('sub_nomina_id', $sub_nomina->id)
            ->orderBy('contrato_asociado_id')
            ->get();

        if ($sabanas->isEmpty()) {
            return back()->with('error', 'No hay sabanas para generar tirillas. Liquide primero.');
        }

        $empresa = $sub_nomina->empresaCliente;
        $pdf = app('dompdf.wrapper');
        $html = '';

        foreach ($sabanas as $i => $sabana) {
            $asociado = $sabana->contratoAsociado?->asociado;
            $contrato = $sabana->contratoAsociado;
            $otrosIngresos = \App\Models\Nomina\OtroIngreso::with('tipoIngreso')
                ->where('sabana_submensual_id', $sabana->id)->get();
            $otrosEgresos = \App\Models\Nomina\OtroEgreso::with('tipoEgreso')
                ->where('sabana_submensual_id', $sabana->id)->get();

            $html .= view('pdf.tirilla', compact('sabana', 'asociado', 'contrato', 'empresa', 'otrosIngresos', 'otrosEgresos'))->render();

            if ($i < $sabanas->count() - 1) {
                $html .= '<div style="page-break-after: always;"></div>';
            }
        }

        $pdf->loadHTML($html);
        $pdf->setPaper('letter', 'portrait');

        $fecha = $sub_nomina->fecha_inicial->format('Ymd');

        return $pdf->download("Tirillas_{$fecha}.pdf");
    }
}
