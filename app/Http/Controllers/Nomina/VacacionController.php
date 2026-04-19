<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\Vacacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacacionController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Vacacion::with('asociado')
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

        return view('nomina.vacaciones.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.vacaciones.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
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
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');

        if (session('contrato_empresa_id')) {
            $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        }

        Vacacion::create($validated);

        return redirect()->route('nomina.vacaciones.index')
            ->with('success', 'Vacacion creada correctamente.');
    }

    public function show(Vacacion $vacacion): View
    {
        $vacacion->load(['asociado', 'contratoAsociado', 'formaPago']);

        return view('nomina.vacaciones.show', compact('vacacion'));
    }

    public function edit(Vacacion $vacacion): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.vacaciones.form', [
            'item' => $vacacion,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Vacacion $vacacion): RedirectResponse
    {
        $validated = $request->validate([
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'dias_vacaciones' => ['required', 'integer', 'min:0'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $vacacion->update($validated);

        return redirect()->route('nomina.vacaciones.index')
            ->with('success', 'Vacacion actualizada correctamente.');
    }

    public function destroy(Vacacion $vacacion): RedirectResponse
    {
        $vacacion->delete();

        return redirect()->route('nomina.vacaciones.index')
            ->with('success', 'Vacacion eliminada correctamente.');
    }
}
