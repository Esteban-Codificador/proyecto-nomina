<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\FormaPago;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Nomina\NominaMes;
use App\Models\Nomina\NominaMesHistory;
use App\Models\Nomina\SubNomina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NominaMesController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');
        $anio = $request->get('anio', now()->year);

        $items = NominaMes::with('contratoEmpresa')
            ->where('empresa_cliente_id', $empresaId)
            ->where('anio', $anio)
            ->orderByDesc('mes')
            ->orderByDesc('secuencia')
            ->paginate(12)
            ->withQueryString();

        $anios = NominaMes::where('empresa_cliente_id', $empresaId)
            ->selectRaw('DISTINCT anio')
            ->orderByDesc('anio')
            ->pluck('anio');

        if ($anios->isEmpty()) {
            $anios = collect([now()->year]);
        }

        return view('nomina.nominas-mes.index', compact('items', 'anio', 'anios'));
    }

    public function create(): View
    {
        return view('nomina.nominas-mes.create', [
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'anio' => ['required', 'integer', 'min:2000', 'max:2100'],
            'mes' => ['required', 'integer', 'min:1', 'max:12'],
            'fecha_pago' => ['nullable', 'date'],
            'codigo_operador' => ['nullable', 'string', 'max:20'],
            'codigo_periodo' => ['nullable', 'string', 'max:20'],
        ]);

        $empresaId = session('empresa_cliente_id');
        $validated['empresa_cliente_id'] = $empresaId;
        $validated['contrato_empresa_id'] = session('contrato_empresa_id');

        // Calcular secuencia (auto-incremental por año/mes/empresa)
        $validated['secuencia'] = NominaMes::where('empresa_cliente_id', $empresaId)
            ->where('anio', $validated['anio'])
            ->where('mes', $validated['mes'])
            ->max('secuencia') + 1;

        $nomina = NominaMes::create($validated);

        NominaMesHistory::create([
            'nomina_mes_id' => $nomina->id,
            'action' => 'create',
            'user_id' => auth()->id(),
            'data' => $validated,
        ]);

        return redirect()->route('nomina.nominas-mes.show', $nomina)
            ->with('success', "Nomina {$nomina->anio}-{$nomina->mes} creada. Ahora cree los sub-periodos.");
    }

    public function show(NominaMes $nominas_me): View
    {
        $nominas_me->load(['contratoEmpresa', 'soportes']);

        $subNominas = $nominas_me->subNominas()
            ->withCount('sabanas')
            ->orderBy('fecha_inicial')
            ->get();

        return view('nomina.nominas-mes.show', [
            'nomina' => $nominas_me,
            'subNominas' => $subNominas,
        ]);
    }

    public function edit(NominaMes $nominas_me): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.nominas-mes.edit', [
            'item' => $nominas_me,
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->get(),
            'formas_pago' => FormaPago::orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, NominaMes $nominas_me): RedirectResponse
    {
        $validated = $request->validate([
            'fecha_pago' => ['nullable', 'date'],
            'codigo_operador' => ['nullable', 'string', 'max:20'],
            'codigo_periodo' => ['nullable', 'string', 'max:20'],
            'numero_radicacion' => ['nullable', 'string', 'max:50'],
            'pila_pagada' => ['boolean'],
            'contrato_empresa_id' => ['nullable', 'exists:contratos_empresa,id'],
            'vac_forma_pago_id' => ['nullable', 'exists:formas_pago,id'],
        ]);

        $nominas_me->update($validated);

        NominaMesHistory::create([
            'nomina_mes_id' => $nominas_me->id,
            'action' => 'update',
            'user_id' => auth()->id(),
            'data' => $validated,
        ]);

        return redirect()->route('nomina.nominas-mes.show', $nominas_me)
            ->with('success', 'Nomina actualizada correctamente.');
    }

    public function destroy(NominaMes $nominas_me): RedirectResponse
    {
        $nominas_me->delete();

        return redirect()->route('nomina.nominas-mes.index')
            ->with('success', 'Nomina eliminada.');
    }

}
