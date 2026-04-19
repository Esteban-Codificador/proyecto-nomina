<?php

namespace App\Http\Controllers;

use App\Models\Admin\TipoEmpresa;
use App\Models\Clientes\ContratoEmpresa;
use App\Models\Clientes\EmpresaCliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmpresaSelectorController extends Controller
{
    public function index(Request $request): View
    {
        $empresas = TipoEmpresa::where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'sigla', 'nit', 'razon_social']);

        return view('empresa.seleccionar', [
            'empresas' => $empresas,
            'currentEmpresaId' => session('empresa_id'),
            'currentProyectoId' => session('empresa_cliente_id'),
            'currentContratoId' => session('contrato_empresa_id'),
        ]);
    }

    public function set(Request $request): RedirectResponse
    {
        $request->validate([
            'empresa_id' => ['required', 'exists:tipos_empresa,id'],
            'proyecto_id' => ['required', 'exists:empresas_cliente,id'],
            'contrato_id' => ['required', 'exists:contratos_empresa,id'],
        ]);

        $empresa = TipoEmpresa::findOrFail($request->empresa_id);
        $proyecto = EmpresaCliente::findOrFail($request->proyecto_id);
        $contrato = ContratoEmpresa::findOrFail($request->contrato_id);

        session([
            'empresa_id' => $empresa->id,
            'empresa_nombre' => $empresa->nombre_completo,
            'empresa_cliente_id' => $proyecto->id,
            'proyecto_nombre' => $proyecto->nombre,
            'contrato_empresa_id' => $contrato->id,
            'contrato_empresa_numero' => $contrato->numero,
        ]);

        $label = "{$empresa->nombre_completo} - {$proyecto->nombre} - CTO {$contrato->numero}";
        $intended = session()->pull('url.intended', route('dashboard'));

        return redirect($intended)->with('success', "Seleccionado: {$label}");
    }
}
