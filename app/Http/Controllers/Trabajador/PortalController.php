<?php

namespace App\Http\Controllers\Trabajador;

use App\Http\Controllers\Controller;
use App\Models\Clientes\Asociado;
use App\Models\Nomina\SabanaSubmensual;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $asociado = $this->getAsociado($request);

        $ultimaSabana = SabanaSubmensual::where('contrato_asociado_id',
            $asociado->contratoActivo()->first()?->id
        )->latest('fecha_inicio')->first();

        return view('trabajador.dashboard', compact('asociado', 'ultimaSabana'));
    }

    public function perfil(Request $request): View
    {
        $asociado = $this->getAsociado($request);
        $asociado->load([
            'tipoDocumento', 'eps', 'afp', 'arl', 'cajaCompensacion',
            'banco', 'profesion', 'ciudadDomicilio.departamento',
        ]);

        return view('trabajador.perfil', compact('asociado'));
    }

    public function desprendibles(Request $request): View
    {
        $asociado = $this->getAsociado($request);
        $contratoIds = $asociado->contratos()->pluck('id');

        $sabanas = SabanaSubmensual::whereIn('contrato_asociado_id', $contratoIds)
            ->with('subNomina')
            ->orderByDesc('fecha_inicio')
            ->paginate(12);

        return view('trabajador.desprendibles', compact('asociado', 'sabanas'));
    }

    public function verDesprendible(Request $request, SabanaSubmensual $sabana): View
    {
        $asociado = $this->getAsociado($request);
        $sabana->load('subNomina');

        return view('trabajador.ver-desprendible', compact('asociado', 'sabana'));
    }

    public function certificados(Request $request): View
    {
        $asociado = $this->getAsociado($request);

        return view('trabajador.certificados', compact('asociado'));
    }

    public function vacaciones(Request $request): View
    {
        $asociado = $this->getAsociado($request);
        $contratoIds = $asociado->contratos()->pluck('id');

        $vacaciones = \App\Models\Nomina\Vacacion::whereIn('contrato_asociado_id', $contratoIds)
            ->where('visible', true)
            ->orderByDesc('fecha_inicio')
            ->paginate(10);

        return view('trabajador.vacaciones', compact('asociado', 'vacaciones'));
    }

    public function turnos(Request $request): View
    {
        $asociado = $this->getAsociado($request);

        $turnos = \App\Models\Turnos\TurnoAsociado::where('asociado_id', $asociado->id)
            ->orderByDesc('fecha_inicio')
            ->paginate(20);

        return view('trabajador.turnos', compact('asociado', 'turnos'));
    }

    protected function getAsociado(Request $request): Asociado
    {
        // El asociado se resuelve a través del middleware o del usuario autenticado
        return Asociado::where('documento', $request->user()->document_number)
            ->where('empresa_cliente_id', $request->user()->empresa_cliente_id)
            ->firstOrFail();
    }
}
