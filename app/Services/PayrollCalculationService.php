<?php

namespace App\Services;

use App\Models\Clientes\Asociado;
use App\Models\Clientes\ContratoAsociado;
use App\Models\Clientes\EmpresaCliente;
use App\Models\Nomina\SabanaSubmensual;
use App\Models\Nomina\SubNomina;
use App\Models\SystemParameter;

/**
 * Motor principal de cálculo de nómina.
 *
 * Replica la lógica de LiquidarNominaHelper.php del legacy Zend.
 * Calcula ingresos, deducciones, aportes SS, PILA, retención y neto
 * para cada trabajador en un sub-período de nómina.
 */
class PayrollCalculationService
{
    protected float $salarioMinimo;
    protected float $auxilioTransporte;
    protected float $topeSmlvAuxilio;

    public function __construct()
    {
        $this->salarioMinimo = (float) SystemParameter::getValue('salario_minimo', 1423500);
        $this->auxilioTransporte = (float) SystemParameter::getValue('auxilio_transporte', 200000);
        $this->topeSmlvAuxilio = (float) SystemParameter::getValue('tope_salarios_auxilio_transporte', 2);
    }

    /**
     * Calcular la sábana de un trabajador para un sub-período.
     */
    public function calcularTrabajador(
        ContratoAsociado $contrato,
        SubNomina $subNomina,
        EmpresaCliente $empresa
    ): SabanaSubmensual {
        $asociado = $contrato->asociado;
        $diasNomina = $subNomina->dias_nomina ?: 15;

        // Determinar si hereda parámetros de empresa o usa los propios
        $params = $this->resolverParametros($asociado, $empresa);

        // Calcular sueldo proporcional
        $sueldoProporcional = ($contrato->sueldo_base / 30) * $diasNomina;
        $compensacion = ($contrato->compensacion_basica / 30) * $diasNomina;

        // Auxilio de transporte (solo si sueldo <= 2 SMLV)
        $recibeTransporte = $contrato->pago_aux_transporte
            && $contrato->sueldo_base <= ($this->salarioMinimo * $this->topeSmlvAuxilio)
            && !$contrato->salario_integral;
        $auxTransporte = $recibeTransporte ? ($this->auxilioTransporte / 30) * $diasNomina : 0;

        // Base para seguridad social
        $salarioCotizar = $contrato->salario_integral
            ? $contrato->sueldo_base * 0.7
            : $contrato->sueldo_base;

        // Aportes salud y pensión
        $saludEmpleado = $salarioCotizar * ($params['salud_empleado'] / 100);
        $saludEmpresa = $salarioCotizar * ($params['salud_empresa'] / 100);
        $pensionEmpleado = $salarioCotizar * ($params['pension_empleado'] / 100);
        $pensionEmpresa = $salarioCotizar * ($params['pension_empresa'] / 100);

        // ARL (a cargo del empleador)
        $nivelRiesgo = $contrato->nivelRiesgo;
        $riesgos = $nivelRiesgo ? $salarioCotizar * ($nivelRiesgo->porcentaje / 100) : 0;

        // Fondo de Solidaridad Pensional (salarios > 4 SMLV)
        $fspSolidaridad = 0;
        $fspSubsistencia = 0;
        if ($salarioCotizar >= $this->salarioMinimo * 4) {
            $fspSolidaridad = $salarioCotizar * 0.005; // 0.5%
            $fspSubsistencia = $salarioCotizar * 0.005; // 0.5%
            if ($salarioCotizar >= $this->salarioMinimo * 16) {
                $fspSubsistencia = $salarioCotizar * 0.01; // 1% adicional
            }
        }

        // Provisiones prestaciones
        $ibc = $sueldoProporcional + $compensacion; // Base para prestaciones
        $aproprima = $ibc * (8.33 / 100);
        $aprovacaciones = $ibc * (4.17 / 100);
        $aprocesantias = ($ibc + $auxTransporte) * (8.33 / 100);
        $aprointereses = $aprocesantias * (12 / 100) / 12;

        // Totalizar
        $totalIngresos = $sueldoProporcional + $compensacion + $auxTransporte;
        $totalDeducciones = $saludEmpleado + $pensionEmpleado + $fspSolidaridad + $fspSubsistencia;
        $totalNeto = $totalIngresos - $totalDeducciones;

        // Crear o actualizar sábana
        return SabanaSubmensual::updateOrCreate(
            [
                'sub_nomina_id' => $subNomina->id,
                'contrato_asociado_id' => $contrato->id,
            ],
            [
                'empresa_cliente_id' => $empresa->id,
                'fecha_inicio' => $subNomina->fecha_inicial,
                'fecha_final' => $subNomina->fecha_final,
                'sueldo_base' => $contrato->sueldo_base,
                'compensacion_basica' => $contrato->compensacion_basica,
                'salario_integral' => $contrato->salario_integral,
                'salario_cotizar' => $salarioCotizar,
                'dias_trabajados' => $diasNomina,
                'dias_laborales' => $diasNomina,
                'auxilio_transporte' => $auxTransporte,
                // Seguridad social
                'salud_empleado' => $saludEmpleado,
                'salud_empresa' => $saludEmpresa,
                'pension_empleado' => $pensionEmpleado,
                'pension_empresa' => $pensionEmpresa,
                'riesgos' => $riesgos,
                'fsp_solidaridad' => $fspSolidaridad,
                'fsp_subsistencia' => $fspSubsistencia,
                // Provisiones
                'apro_prima' => $aproprima,
                'apro_vacaciones' => $aprovacaciones,
                'apro_cesantias' => $aprocesantias,
                'apro_intereses_cesantias' => $aprointereses,
                'ibc_prima' => $ibc,
                'ibc_vacaciones' => $ibc,
                'ibc_cesantias' => $ibc + $auxTransporte,
                // Totales
                'total_ingresos' => $totalIngresos,
                'total_deducciones' => $totalDeducciones,
                'total_neto' => $totalNeto,
                // PILA
                'pila_sueldo_base' => $contrato->sueldo_base,
                'pila_dias_pension' => $diasNomina,
                'pila_dias_salud' => $diasNomina,
                'pila_dias_riesgos' => $diasNomina,
                'pila_dias_caja' => $diasNomina,
                'pila_ibc_pension' => $salarioCotizar,
                'pila_ibc_salud' => $salarioCotizar,
                'pila_ibc_riesgos' => $salarioCotizar,
                'pila_ibc_caja' => $salarioCotizar,
            ]
        );
    }

    /**
     * Compilar toda una sub-nómina (todos los contratos activos).
     */
    public function compilarSubNomina(SubNomina $subNomina, EmpresaCliente $empresa): int
    {
        $contratos = ContratoAsociado::with(['asociado', 'nivelRiesgo'])
            ->where('empresa_cliente_id', $empresa->id)
            ->where('estado', 'activo')
            ->get();

        $count = 0;
        foreach ($contratos as $contrato) {
            $this->calcularTrabajador($contrato, $subNomina, $empresa);
            $count++;
        }

        return $count;
    }

    /**
     * Resolver parámetros: del asociado si no hereda, de la empresa si hereda.
     */
    protected function resolverParametros(Asociado $asociado, EmpresaCliente $empresa): array
    {
        if ($asociado->parametros_heredados) {
            return [
                'salud_empleado' => $empresa->valor_salud_empleado,
                'salud_empresa' => $empresa->valor_salud_empresa,
                'pension_empleado' => $empresa->valor_pension_empleado,
                'pension_empresa' => $empresa->valor_pension_empresa,
            ];
        }

        return [
            'salud_empleado' => $asociado->valor_salud_empleado,
            'salud_empresa' => $asociado->valor_salud_empresa,
            'pension_empleado' => $asociado->valor_pension_empleado,
            'pension_empresa' => $asociado->valor_pension_empresa,
        ];
    }
}
