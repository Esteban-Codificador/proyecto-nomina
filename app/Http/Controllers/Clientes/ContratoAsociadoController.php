<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Models\Admin\RiesgoProfesional;
use App\Models\Admin\TipoContratoLaboral;
use App\Models\Admin\TipoLabor;
use App\Models\Admin\TipoVinculacion;
use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\ContratoAsociadoHistory;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\ServicioCargo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContratoAsociadoController extends Controller
{
    public function index(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        $query = ContratoAsociado::with(['asociado', 'tipoContratoLaboral'])
            ->where('empresa_cliente_id', $empresaId);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('asociado', fn ($q) => $q
                ->where('documento', 'ilike', "%{$s}%")
                ->orWhere('nombres', 'ilike', "%{$s}%")
                ->orWhere('apellidos', 'ilike', "%{$s}%")
            );
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $query->orderByDesc('fecha_inicio');
        $items = $query->paginate(15)->withQueryString();

        return view('clientes.contratos-asociado.index', compact('items'));
    }

    public function create(Request $request): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('clientes.contratos-asociado.form', [
            'item' => null,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->where('estado', 'activo')->get(),
            'tipos_contrato' => TipoContratoLaboral::orderBy('nombre')->get(),
            'tipos_labor' => TipoLabor::orderBy('nombre')->get(),
            'tipos_vinculacion' => TipoVinculacion::orderBy('nombre')->get(),
            'niveles_riesgo' => RiesgoProfesional::orderBy('nivel')->get(),
            'servicios_cargo' => ServicioCargo::with(['servicio', 'cargoAsociado'])->where('servicio_id', '>', 0)->get(),
            'preselected_asociado' => $request->get('asociado_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asociado_id' => ['required', 'exists:asociados,id'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'indefinido' => ['boolean'],
            'sueldo_base' => ['required', 'numeric', 'min:0'],
            'compensacion_basica' => ['nullable', 'numeric', 'min:0'],
            'salario_integral' => ['boolean'],
            'estado' => ['required', 'in:activo,inactivo,liquidado'],
            'pago_aux_transporte' => ['boolean'],
            'tipo_contrato_laboral_id' => ['nullable', 'exists:tipos_contrato_laboral,id'],
            'tipo_labor_id' => ['nullable', 'exists:tipos_labor,id'],
            'tipo_vinculacion_id' => ['nullable', 'exists:tipos_vinculacion,id'],
            'nivel_riesgo_id' => ['nullable', 'exists:riesgos_profesionales,id'],
            'servicio_cargo_id' => ['nullable', 'exists:servicios_cargo,id'],
            'centro_costos' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['empresa_cliente_id'] = session('empresa_cliente_id');
        $validated['contrato_empresa_id'] = session('contrato_empresa_id');
        $validated['fecha_creacion'] = now();

        $contrato = ContratoAsociado::create($validated);

        ContratoAsociadoHistory::create([
            'contrato_asociado_id' => $contrato->id,
            'action' => 'create',
            'user_id' => auth()->id(),
            'data' => $validated,
        ]);

        return redirect()->route('clientes.contratos-asociado.index')
            ->with('success', 'Contrato creado correctamente.');
    }

    public function show(ContratoAsociado $contratos_asociado): View
    {
        $contratos_asociado->load([
            'asociado', 'empresaCliente', 'contratoEmpresa', 'tipoContratoLaboral',
            'tipoLabor', 'tipoVinculacion', 'nivelRiesgo', 'servicioCargo.servicio',
            'historial' => fn ($q) => $q->with('user')->latest()->limit(10),
            'novedades' => fn ($q) => $q->with('tipoNovedad')->latest()->limit(5),
            'soportes',
        ]);

        return view('clientes.contratos-asociado.show', ['item' => $contratos_asociado]);
    }

    public function edit(ContratoAsociado $contratos_asociado): View
    {
        $empresaId = session('empresa_cliente_id');

        return view('clientes.contratos-asociado.form', [
            'item' => $contratos_asociado,
            'asociados' => Asociado::where('empresa_cliente_id', $empresaId)->orderBy('apellidos')->get(),
            'contratos_empresa' => ContratoEmpresa::where('empresa_cliente_id', $empresaId)->get(),
            'tipos_contrato' => TipoContratoLaboral::orderBy('nombre')->get(),
            'tipos_labor' => TipoLabor::orderBy('nombre')->get(),
            'tipos_vinculacion' => TipoVinculacion::orderBy('nombre')->get(),
            'niveles_riesgo' => RiesgoProfesional::orderBy('nivel')->get(),
            'servicios_cargo' => ServicioCargo::with(['servicio', 'cargoAsociado'])->get(),
        ]);
    }

    public function update(Request $request, ContratoAsociado $contratos_asociado): RedirectResponse
    {
        $validated = $request->validate([
            'fecha_inicio' => ['required', 'date'],
            'fecha_final' => ['nullable', 'date'],
            'indefinido' => ['boolean'],
            'sueldo_base' => ['required', 'numeric', 'min:0'],
            'compensacion_basica' => ['nullable', 'numeric', 'min:0'],
            'salario_integral' => ['boolean'],
            'estado' => ['required', 'in:activo,inactivo,liquidado'],
            'pago_aux_transporte' => ['boolean'],
            'tipo_contrato_laboral_id' => ['nullable', 'exists:tipos_contrato_laboral,id'],
            'tipo_labor_id' => ['nullable', 'exists:tipos_labor,id'],
            'tipo_vinculacion_id' => ['nullable', 'exists:tipos_vinculacion,id'],
            'nivel_riesgo_id' => ['nullable', 'exists:riesgos_profesionales,id'],
            'servicio_cargo_id' => ['nullable', 'exists:servicios_cargo,id'],
            'centro_costos' => ['nullable', 'string', 'max:50'],
        ]);

        ContratoAsociadoHistory::create([
            'contrato_asociado_id' => $contratos_asociado->id,
            'action' => 'update',
            'user_id' => auth()->id(),
            'data' => array_diff_assoc($validated, $contratos_asociado->only(array_keys($validated))),
        ]);

        $contratos_asociado->update($validated);

        return redirect()->route('clientes.contratos-asociado.index')
            ->with('success', 'Contrato actualizado correctamente.');
    }

    public function destroy(ContratoAsociado $contratos_asociado): RedirectResponse
    {
        $contratos_asociado->delete();

        return redirect()->route('clientes.contratos-asociado.index')
            ->with('success', 'Contrato eliminado correctamente.');
    }
}
