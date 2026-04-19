<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Nomina\LiquidacionMasiva;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LiquidacionMasivaController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = LiquidacionMasiva::where('empresa_cliente_id', $empresaId);

        $items = $query->orderByDesc('fecha_creacion')->paginate(15)->withQueryString();

        return view('nomina.liquidaciones-masivas.index', compact('items'));
    }

    public function create(): View
    {
        return view('nomina.liquidaciones-masivas.form', [
            'item' => null,
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fecha_min' => ['required', 'date'],
            'fecha_max' => ['required', 'date', 'after_or_equal:fecha_min'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['usuario_creacion_id'] = auth()->id();
        $validated['fecha_creacion'] = now();

        $liquidacionMasiva = LiquidacionMasiva::create($validated);

        return redirect()->route('nomina.liquidaciones-masivas.show', $liquidacionMasiva)
            ->with('success', 'Liquidacion masiva creada correctamente.');
    }

    public function show(LiquidacionMasiva $liquidacionMasiva): View
    {
        $liquidacionMasiva->load(['liquidaciones.asociado']);

        return view('nomina.liquidaciones-masivas.show', compact('liquidacionMasiva'));
    }

    public function destroy(LiquidacionMasiva $liquidacionMasiva): RedirectResponse
    {
        if ($liquidacionMasiva->pagada) {
            return back()->with('error', 'No se puede eliminar una liquidacion masiva ya pagada.');
        }

        $liquidacionMasiva->delete();

        return redirect()->route('nomina.liquidaciones-masivas.index')
            ->with('success', 'Liquidacion masiva eliminada correctamente.');
    }
}
