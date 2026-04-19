<?php

namespace App\Http\Controllers\Nomina;

use App\Http\Controllers\Controller;
use App\Models\Admin\Banco;
use App\Models\Admin\TipoAmortizacion;
use App\Models\Admin\TipoEgreso;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Nomina\Amortizacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AmortizacionController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = Amortizacion::with(['asociado', 'tipoAmortizacion'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('descripcion', 'ilike', "%{$s}%")
                    ->orWhereHas('asociado', fn ($sub) => $sub
                        ->where('documento', 'ilike', "%{$s}%")
                        ->orWhere('nombres', 'ilike', "%{$s}%")
                        ->orWhere('apellidos', 'ilike', "%{$s}%")
                    );
            });
        }

        $items = $query->orderByDesc('id')->paginate(15)->withQueryString();

        return view('nomina.amortizaciones.index', compact('items'));
    }

    public function create(): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.amortizaciones.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'tipos_amortizacion' => TipoAmortizacion::orderBy('nombre')->get(),
            'tipos_egreso' => TipoEgreso::orderBy('nombre')->get(),
            'bancos' => Banco::orderBy('nombre')->get(),
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'tipo_amortizacion_id' => ['required', 'exists:tipos_amortizacion,id'],
            'valor_total' => ['required', 'numeric', 'min:0'],
            'valor_cuota' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'fecha' => ['required', 'date'],
            'infinito' => ['nullable', 'boolean'],
            'nombre' => ['nullable', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:20'],
            'banco_deposito_id' => ['nullable', 'exists:bancos,id'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['usuario_creacion_id'] = auth()->id();
        $validated['fecha_creacion'] = now();

        Amortizacion::create($validated);

        return redirect()->route('nomina.amortizaciones.index')
            ->with('success', 'Amortizacion creada correctamente.');
    }

    public function show(Amortizacion $amortizacion): View
    {
        $amortizacion->load(['asociado', 'tipoAmortizacion', 'bancoDeposito']);

        return view('nomina.amortizaciones.show', compact('amortizacion'));
    }

    public function edit(Amortizacion $amortizacion): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('nomina.amortizaciones.form', [
            'item' => $amortizacion,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'tipos_amortizacion' => TipoAmortizacion::orderBy('nombre')->get(),
            'tipos_egreso' => TipoEgreso::orderBy('nombre')->get(),
            'bancos' => Banco::orderBy('nombre')->get(),
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->get(),
        ]);
    }

    public function update(Request $request, Amortizacion $amortizacion): RedirectResponse
    {
        $validated = $request->validate([
            'tipo_amortizacion_id' => ['required', 'exists:tipos_amortizacion,id'],
            'valor_total' => ['required', 'numeric', 'min:0'],
            'valor_cuota' => ['required', 'numeric', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'fecha' => ['required', 'date'],
            'infinito' => ['nullable', 'boolean'],
            'nombre' => ['nullable', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:20'],
            'banco_deposito_id' => ['nullable', 'exists:bancos,id'],
        ]);

        $amortizacion->update($validated);

        return redirect()->route('nomina.amortizaciones.index')
            ->with('success', 'Amortizacion actualizada correctamente.');
    }

    public function destroy(Amortizacion $amortizacion): RedirectResponse
    {
        if ($amortizacion->pagada) {
            return back()->with('error', 'No se puede eliminar una amortizacion ya pagada.');
        }

        $amortizacion->delete();

        return redirect()->route('nomina.amortizaciones.index')
            ->with('success', 'Amortizacion eliminada correctamente.');
    }
}
