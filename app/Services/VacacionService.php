<?php

namespace App\Services;

use App\Models\Clientes\ContratoAsociado;
use App\Models\Nomina\SabanaSubmensual;
use App\Models\Nomina\Vacacion;

/**
 * Calcula vacaciones de un trabajador.
 *
 * Legislación colombiana: 15 días hábiles por año trabajado.
 * Compensación basada en promedio salarial de últimos 12 meses.
 */
class VacacionService
{
    /**
     * Calcular valores de una vacación.
     */
    public function calcular(Vacacion $vacacion): Vacacion
    {
        $contrato = $vacacion->contratoAsociado;

        if (!$contrato) {
            return $vacacion;
        }

        $promedios = $this->calcularPromedios($contrato);

        $compensacionPromedio = $promedios['sueldo']
            + $promedios['recargo_nocturno']
            + $promedios['horas_extras']
            + $promedios['festivos_dominicales']
            + $promedios['otros_salariales'];

        // Valor diario de vacación (sin auxilio de transporte)
        $valorDia = $compensacionPromedio / 30;
        $totalLegal = $valorDia * $vacacion->dias_vacaciones;

        // Seguridad social sobre vacaciones
        $salarioCotizar = $compensacionPromedio;
        $saludEmpleado = $salarioCotizar * 0.04;
        $saludEmpresa = $salarioCotizar * 0.085;
        $pensionEmpleado = $salarioCotizar * 0.04;
        $pensionEmpresa = $salarioCotizar * 0.12;

        $totalDeducciones = $saludEmpleado + $pensionEmpleado;
        $totalIngresos = $totalLegal;
        $totalNeto = $totalIngresos - $totalDeducciones;

        $vacacion->update([
            'compensacion_promedio' => $compensacionPromedio,
            'salario_cotizar' => $salarioCotizar,
            'total_legal' => $totalLegal,
            'salud_empleado' => $saludEmpleado,
            'salud_empresa' => $saludEmpresa,
            'pension_empleado' => $pensionEmpleado,
            'pension_empresa' => $pensionEmpresa,
            'total_deducciones' => $totalDeducciones,
            'total_ingresos' => $totalIngresos,
            'total_neto' => $totalNeto,
            'ultimo_sueldo' => $contrato->sueldo_base,
            'pro_sueldo' => $promedios['sueldo'],
            'pro_recargo_nocturno' => $promedios['recargo_nocturno'],
            'pro_horas_extras' => $promedios['horas_extras'],
            'pro_festivos_dominicales' => $promedios['festivos_dominicales'],
            'pro_otros_salariales' => $promedios['otros_salariales'],
            'pro_otros_no_salariales' => $promedios['otros_no_salariales'],
            'pro_auxilio_transporte' => $promedios['auxilio_transporte'],
        ]);

        return $vacacion;
    }

    /**
     * Calcula promedios salariales de los últimos 12 meses.
     */
    protected function calcularPromedios(ContratoAsociado $contrato): array
    {
        $sabanas = SabanaSubmensual::where('contrato_asociado_id', $contrato->id)
            ->where('fecha_inicio', '>=', now()->subYear())
            ->get();

        if ($sabanas->isEmpty()) {
            return [
                'sueldo' => $contrato->sueldo_base,
                'recargo_nocturno' => 0, 'horas_extras' => 0,
                'festivos_dominicales' => 0, 'otros_salariales' => 0,
                'otros_no_salariales' => 0, 'auxilio_transporte' => 0,
            ];
        }

        $meses = max($sabanas->count(), 1);

        return [
            'sueldo' => $sabanas->avg('sueldo_base') ?? $contrato->sueldo_base,
            'recargo_nocturno' => $sabanas->sum('precio_hora_recargo_nocturno') / $meses,
            'horas_extras' => $sabanas->sum('total_ingreso_extra') / $meses,
            'festivos_dominicales' => ($sabanas->sum('precio_trabajo_dominical_diurno') + $sabanas->sum('precio_trabajo_dominical_nocturno')) / $meses,
            'otros_salariales' => $sabanas->sum('otros_ingresos_salariales') / $meses,
            'otros_no_salariales' => $sabanas->sum('otros_ingresos_no_salariales') / $meses,
            'auxilio_transporte' => $sabanas->avg('auxilio_transporte') ?? 0,
        ];
    }
}
