<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmpresaSelected
{
    /**
     * Rutas que no requieren empresa seleccionada.
     */
    protected array $except = [
        'seleccionar-empresa',
        'set-empresa',
        'dashboard',
        'dashboard/*',
        'login',
        'logout',
        'admin/*',
        'trabajador/*',
        'clientes/empresas',
        'clientes/empresas/*',
        'clientes/contratos-empresa',
        'clientes/contratos-empresa/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        if (!session()->has('empresa_cliente_id')) {
            session(['url.intended' => $request->url()]);

            return redirect()->route('seleccionar-empresa')
                ->with('warning', 'Debe seleccionar una empresa para continuar.');
        }

        return $next($request);
    }

    protected function shouldSkip(Request $request): bool
    {
        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        return false;
    }
}
