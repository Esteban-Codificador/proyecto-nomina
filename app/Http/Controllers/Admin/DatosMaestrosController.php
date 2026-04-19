<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DatosMaestrosController extends Controller
{
    public function index(): View
    {
        $catalogos = [
            'Seguridad Social' => [
                ['label' => 'AFP (Fondos de Pension)', 'route' => 'admin.afps.index', 'icon' => 'shield'],
                ['label' => 'EPS (Salud)', 'route' => 'admin.eps.index', 'icon' => 'shield'],
                ['label' => 'ARL (Riesgos Laborales)', 'route' => 'admin.arls.index', 'icon' => 'shield'],
                ['label' => 'Cajas de Compensacion', 'route' => 'admin.cajas-compensacion.index', 'icon' => 'shield'],
                ['label' => 'Operadores PILA', 'route' => 'admin.operadores-pila.index', 'icon' => 'shield'],
                ['label' => 'Riesgos Profesionales', 'route' => 'admin.riesgos-profesionales.index', 'icon' => 'shield'],
            ],
            'Geografia' => [
                ['label' => 'Departamentos', 'route' => 'admin.departamentos.index', 'icon' => 'map'],
                ['label' => 'Ciudades', 'route' => 'admin.ciudades.index', 'icon' => 'map'],
            ],
            'Financiero' => [
                ['label' => 'Bancos', 'route' => 'admin.bancos.index', 'icon' => 'currency'],
                ['label' => 'Tipos de Ingreso', 'route' => 'admin.tipos-ingreso.index', 'icon' => 'currency'],
                ['label' => 'Tipos de Egreso', 'route' => 'admin.tipos-egreso.index', 'icon' => 'currency'],
            ],
            'Catalogos Generales' => [
                ['label' => 'Tipos de Documento', 'route' => 'admin.tipos-documento.index'],
                ['label' => 'Empresas / Asociaciones', 'route' => 'admin.tipos-empresa.index'],
                ['label' => 'Tipos de Contrato Laboral', 'route' => 'admin.tipos-contrato-laboral.index'],
                ['label' => 'Tipos de Vinculacion', 'route' => 'admin.tipos-vinculacion.index'],
                ['label' => 'Tipos de Labor', 'route' => 'admin.tipos-labor.index'],
                ['label' => 'Profesiones', 'route' => 'admin.profesiones.index'],
                ['label' => 'Motivos de Retiro', 'route' => 'admin.motivos-retiro.index'],
                ['label' => 'Instituciones Educativas', 'route' => 'admin.instituciones-educativas.index'],
                ['label' => 'Juzgados', 'route' => 'admin.juzgados.index'],
            ],
            'Nomina' => [
                ['label' => 'Tipos de Turno', 'route' => 'admin.tipos-turno.index'],
                ['label' => 'Tipos de Novedad', 'route' => 'admin.tipos-novedad.index'],
                ['label' => 'Tipos de Dotacion', 'route' => 'admin.tipos-dotacion.index'],
                ['label' => 'Tipos de Amortizacion', 'route' => 'admin.tipos-amortizacion.index'],
                ['label' => 'Tipos de Pago', 'route' => 'admin.tipos-pago.index'],
                ['label' => 'Tipos de Pensionado', 'route' => 'admin.tipos-pensionado.index'],
                ['label' => 'Horas al Mes', 'route' => 'admin.horas-mes.index'],
            ],
        ];

        return view('admin.datos-maestros', compact('catalogos'));
    }
}
