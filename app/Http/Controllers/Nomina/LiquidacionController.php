<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Nomina\Liquidacion;
use App\Models\Nomina\LiquidacionEstado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LiquidacionController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Liquidacion::with(['asociado', 'estado', 'contratoAsociado'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('asociado', fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

        $query->orderByDesc('fecha_creacion');
        $items = $query->paginate(15)->withQueryString();

        return view('nomina.liquidaciones.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.liquidaciones.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'estados' => LiquidacionEstado::orderBy('nombre')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'fecha_liquidacion' => ['required', 'date'],
            'concepto' => ['nullable', 'string'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        $validated['fecha_creacion'] = now();
        $validated['usuario_creacion_id'] = auth()->id();

        // TODO: Fase 15 — LiquidacionService->calcular() para llenar totales automáticamente

        $liquidacion = Liquidacion::create($validated);

        return redirect()->route('nomina.liquidaciones.show', $liquidacion)
            ->with('success', 'Liquidacion creada. Pendiente de calculo y aprobacion.');
    }

    public function show(Liquidacion $liquidacion): View
    {
        $liquidacion->load([
            'asociado', 'contratoAsociado.tipoContratoLaboral', 'contratoEmpresa',
            'estado', 'formaPago',
            'usuarioCreacion', 'usuarioAprobo',
            'vacaciones', 'cesantias', 'primas',
        ]);

        return view('nomina.liquidaciones.show', compact('liquidacion'));
    }

    public function edit(Liquidacion $liquidacion): View
    {
        if ($liquidacion->pagada) {
            return redirect()->route('nomina.liquidaciones.show', $liquidacion)
                ->with('error', 'No se puede editar una liquidacion pagada.');
        }

        $empresaId = session('empresa_cliente_id');

        return view('nomina.liquidaciones.form', [
            'item' => $liquidacion,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')->where('empresa_cliente_id', $empresaId)->get(),
            'estados' => LiquidacionEstado::orderBy('nombre')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Liquidacion $liquidacion): RedirectResponse
    {
        if ($liquidacion->pagada) {
            return back()->with('error', 'No se puede editar una liquidacion pagada.');
        }

        $validated = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'fecha_liquidacion' => ['required', 'date'],
            'concepto' => ['nullable', 'string'],
            'indemnizacion' => ['nullable', 'numeric', 'min:0'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $validated['ultima_modificacion'] = now();
        $liquidacion->update($validated);

        return redirect()->route('nomina.liquidaciones.show', $liquidacion)
            ->with('success', 'Liquidacion actualizada.');
    }

    public function destroy(Liquidacion $liquidacion): RedirectResponse
    {
        if ($liquidacion->pagada) {
            return back()->with('error', 'No se puede eliminar una liquidacion pagada.');
        }

        $liquidacion->delete();

        return redirect()->route('nomina.liquidaciones.index')
            ->with('success', 'Liquidacion eliminada.');
    }

    /**
     * Flujo: Aprobar liquidación.
     */
    public function aprobar(Liquidacion $liquidacion): RedirectResponse
    {
        if ($liquidacion->verificado) {
            return back()->with('error', 'La liquidacion ya esta aprobada.');
        }

        $liquidacion->update([
            'verificado' => true,
            'fecha_aprobo' => now(),
            'usuario_aprobo_id' => auth()->id(),
        ]);

        return back()->with('success', 'Liquidacion aprobada correctamente.');
    }

    /**
     * Flujo: Contabilizar liquidación.
     */
    public function contabilizar(Liquidacion $liquidacion): RedirectResponse
    {
        if (!$liquidacion->verificado) {
            return back()->with('error', 'Debe aprobar la liquidacion antes de contabilizar.');
        }

        $liquidacion->update([
            'fecha_contabilizacion' => now(),
            'usuario_contabilizo_id' => auth()->id(),
        ]);

        return back()->with('success', 'Liquidacion contabilizada correctamente.');
    }

    /**
     * Flujo: Pagar liquidación.
     */
    public function pagar(Liquidacion $liquidacion): RedirectResponse
    {
        if (!$liquidacion->fecha_contabilizacion) {
            return back()->with('error', 'Debe contabilizar la liquidacion antes de pagar.');
        }

        $liquidacion->update([
            'pagada' => true,
            'fecha_pago_liq' => now(),
            'usuario_pago_id' => auth()->id(),
        ]);

        // Marcar contrato como liquidado
        if ($liquidacion->contrato_asociado_id) {
            ContratoAsociado::where('id', $liquidacion->contrato_asociado_id)
                ->update(['estado' => 'liquidado']);
        }

        return back()->with('success', 'Liquidacion marcada como pagada. Contrato finalizado.');
    }

    /**
     * Flujo: Desaprobar (reversar) liquidación.
     */
    public function desaprobar(Liquidacion $liquidacion): RedirectResponse
    {
        if ($liquidacion->pagada) {
            return back()->with('error', 'No se puede desaprobar una liquidacion ya pagada.');
        }

        $liquidacion->update([
            'verificado' => false,
            'fecha_aprobo' => null,
            'usuario_aprobo_id' => null,
            'fecha_contabilizacion' => null,
            'usuario_contabilizo_id' => null,
            'fecha_desaprobo' => now(),
            'usuario_desaprobo_id' => auth()->id(),
        ]);

        return back()->with('warning', 'Liquidacion desaprobada. Puede ser editada nuevamente.');
    }
}
