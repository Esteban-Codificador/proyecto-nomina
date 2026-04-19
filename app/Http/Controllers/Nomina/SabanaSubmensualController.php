<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Nomina\OtroEgreso;
use App\Models\Nomina\OtroIngreso;
use App\Models\Nomina\SabanaSubmensual;
use App\Models\Nomina\SubNomina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SabanaSubmensualController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = SabanaSubmensual::with(['contratoAsociado.asociado', 'subNomina'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('sub_nomina_id')) {
            $query->where('sub_nomina_id', $request->sub_nomina_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('contratoAsociado.asociado', fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

        $items = $query->orderByDesc('fecha_inicio')->paginate(15)->withQueryString();

        $subNominas = SubNomina::where('empresa_cliente_id', $empresaId)
            ->orderByDesc('fecha_inicial')
            ->limit(24)
            ->get();

        return view('nomina.sabanas.index', compact('items', 'subNominas'));
    }

    public function show(SabanaSubmensual $sabana): View
    {
        $sabana->load(['contratoAsociado.asociado', 'subNomina']);

        $otrosIngresos = OtroIngreso::with('tipoIngreso')
            ->where('sabana_submensual_id', $sabana->id)
            ->get();

        $otrosEgresos = OtroEgreso::with('tipoEgreso')
            ->where('sabana_submensual_id', $sabana->id)
            ->get();

        return view('nomina.sabanas.show', compact('sabana', 'otrosIngresos', 'otrosEgresos'));
    }

    public function edit(SabanaSubmensual $sabana): View
    {
        $sabana->load(['contratoAsociado.asociado', 'subNomina']);

        if ($sabana->verificado) {
            return redirect()->route('nomina.sabanas.show', $sabana)
                ->with('error', 'No se puede editar una sabana verificada.');
        }

        return view('nomina.sabanas.edit', compact('sabana'));
    }

    public function update(Request $request, SabanaSubmensual $sabana): RedirectResponse
    {
        if ($sabana->verificado) {
            return back()->with('error', 'No se puede editar una sabana verificada.');
        }

        $validated = $request->validate([
            'dias_trabajados' => ['required', 'integer', 'min:0', 'max:31'],
            'auxilio_transporte' => ['required', 'numeric', 'min:0'],
            'otros_ingresos_salariales' => ['nullable', 'numeric', 'min:0'],
            'otros_ingresos_no_salariales' => ['nullable', 'numeric', 'min:0'],
            'otras_deducciones' => ['nullable', 'numeric', 'min:0'],
            'dias_permiso_no_remunerado' => ['nullable', 'integer', 'min:0'],
            'dias_inasistencia' => ['nullable', 'integer', 'min:0'],
            // Horas extras manuales
            'total_hora_extra_diurna' => ['nullable', 'numeric', 'min:0'],
            'total_hora_extra_nocturna' => ['nullable', 'numeric', 'min:0'],
            'total_hora_extra_diurna_festiva' => ['nullable', 'numeric', 'min:0'],
            'total_hora_extra_nocturna_festiva' => ['nullable', 'numeric', 'min:0'],
        ]);

        $sabana->update($validated);

        // TODO: Fase 15 — Recalcular totales con PayrollCalculationService

        return redirect()->route('nomina.sabanas.show', $sabana)
            ->with('success', 'Sabana actualizada. Recuerde compilar la nomina para recalcular totales.');
    }

    public function verificar(SabanaSubmensual $sabana): RedirectResponse
    {
        $sabana->update([
            'verificado' => !$sabana->verificado,
            'verificado_individual' => !$sabana->verificado_individual,
        ]);

        $estado = $sabana->verificado ? 'verificada' : 'des-verificada';

        return back()->with('success', "Sabana {$estado}.");
    }

    /**
     * Descargar tirilla individual (desprendible de pago) en PDF.
     */
    public function tirillaPdf(SabanaSubmensual $sabana)
    {
        $sabana->load([
            'contratoAsociado.asociado.tipoDocumento',
            'contratoAsociado.asociado.eps',
            'contratoAsociado.asociado.afp',
            'contratoAsociado.asociado.banco',
            'contratoAsociado.servicioCargo.cargoAsociado',
            'subNomina.empresaCliente',
        ]);

        $asociado = $sabana->contratoAsociado?->asociado;
        $contrato = $sabana->contratoAsociado;
        $empresa = $sabana->subNomina?->empresaCliente ?? $sabana->empresaCliente;

        $otrosIngresos = OtroIngreso::with('tipoIngreso')
            ->where('sabana_submensual_id', $sabana->id)->get();
        $otrosEgresos = OtroEgreso::with('tipoEgreso')
            ->where('sabana_submensual_id', $sabana->id)->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.tirilla', compact('sabana', 'asociado', 'contrato', 'empresa', 'otrosIngresos', 'otrosEgresos'));
        $pdf->setPaper('letter', 'portrait');

        $filename = "Tirilla_{$asociado->documento}_{$sabana->fecha_inicio?->format('Ymd')}.pdf";

        return $pdf->download($filename);
    }
}
