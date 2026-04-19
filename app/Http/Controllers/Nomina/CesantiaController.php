<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FondoCesantias;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\Cesantia;
use App\Models\Nomina\PeriodoCesantias;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CesantiaController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Cesantia::with('asociado')
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('asociado', fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

        $items = $query->orderByDesc('fecha_inicio')->paginate(15)->withQueryString();

        return view('nomina.cesantias.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.cesantias.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
            'periodos_cesantias' => PeriodoCesantias::orderBy('nombre')->get(),
            'fondos_cesantias' => FondoCesantias::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'dias_vacaciones' => ['required', 'integer', 'min:0'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
            'periodo_cesantias_id' => ['nullable', 'exists:periodos_cesantias,id'],
            'fondo_cesantias_id' => ['nullable', 'exists:fondos_cesantias,id'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        if (session('contrato_empresa_id')) {
            $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        }

        Cesantia::create($validated);

        return redirect()->route('nomina.cesantias.index')
            ->with('success', 'Cesantia creada correctamente.');
    }

    public function show(Cesantia $cesantia): View
    {
        $cesantia->load(['asociado', 'contratoAsociado', 'formaPago']);

        return view('nomina.cesantias.show', compact('cesantia'));
    }

    public function edit(Cesantia $cesantia): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.cesantias.form', [
            'item' => $cesantia,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
            'periodos_cesantias' => PeriodoCesantias::orderBy('nombre')->get(),
            'fondos_cesantias' => FondoCesantias::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Cesantia $cesantia): RedirectResponse
    {
        $validated = $request->validate([
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'dias_vacaciones' => ['required', 'integer', 'min:0'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
            'periodo_cesantias_id' => ['nullable', 'exists:periodos_cesantias,id'],
            'fondo_cesantias_id' => ['nullable', 'exists:fondos_cesantias,id'],
        ]);

        $cesantia->update($validated);

        return redirect()->route('nomina.cesantias.index')
            ->with('success', 'Cesantia actualizada correctamente.');
    }

    public function destroy(Cesantia $cesantia): RedirectResponse
    {
        $cesantia->delete();

        return redirect()->route('nomina.cesantias.index')
            ->with('success', 'Cesantia eliminada correctamente.');
    }
}
