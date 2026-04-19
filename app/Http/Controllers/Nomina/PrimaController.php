<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\Prima;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrimaController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Prima::with('asociado')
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

        return view('nomina.primas.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.primas.form', [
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

        Prima::create($validated);

        return redirect()->route('nomina.primas.index')
            ->with('success', 'Prima creada correctamente.');
    }

    public function show(Prima $prima): View
    {
        $prima->load(['asociado', 'contratoAsociado', 'formaPago']);

        return view('nomina.primas.show', compact('prima'));
    }

    public function edit(Prima $prima): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.primas.form', [
            'item' => $prima,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos' => ContratoAsociado::with('asociado')
                ->where('empresa_cliente_id', $empresaId)
                ->where('estado', 'activo')->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Prima $prima): RedirectResponse
    {
        $validated = $request->validate([
            'contrato_asociado_id' => ['required', 'exists:contratos_asociado,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['required', 'date'],
            'dias_vacaciones' => ['required', 'integer', 'min:0'],
            'forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $prima->update($validated);

        return redirect()->route('nomina.primas.index')
            ->with('success', 'Prima actualizada correctamente.');
    }

    public function destroy(Prima $prima): RedirectResponse
    {
        $prima->delete();

        return redirect()->route('nomina.primas.index')
            ->with('success', 'Prima eliminada correctamente.');
    }
}
