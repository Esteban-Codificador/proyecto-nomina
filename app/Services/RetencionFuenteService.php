<?php

namespace App\Services;

use App\Models\Clientes\Asociado;
use App\Models\SystemParameter;

/**
 * Calcula retención en la fuente para asalariados.
 *
 * Implementa Procedimiento 1 (Art. 383 ET) y Procedimiento 2 (Art. 386 ET).
 * Legislación colombiana vigente.
 */
class RetencionFuenteService
{
    protected float $uvt;

    public function __construct()
    {
        // UVT vigente (se actualiza anualmente por DIAN)
        $this->uvt = (float) SystemParameter::getValue('uvt', 47065);
    }

    /**
     * Calcular retención con Procedimiento 1 (Art. 383 ET).
     * Tabla de rangos sobre ingreso laboral gravable en UVT.
     */
    public function procedimiento1(float $ingresoMensual, Asociado $asociado): float
    {
        // Deducciones permitidas
        $aportesSalud = $ingresoMensual * 0.04;
        $aportesPension = $ingresoMensual * 0.04;
        $aportesVoluntarios = $asociado->aporte_voluntario_pension;
        $aportesAfc = $asociado->aporte_voluntario_afc;
        $dependientes = min($ingresoMensual * 0.10, 32 * $this->uvt); // Máx 32 UVT
        $interesVivienda = min($asociado->interes_vivienda, 100 * $this->uvt);
        $saludPrepagada = min($asociado->promedio_salud_anterior, 16 * $this->uvt);

        // Ingreso neto
        $ingresoNeto = $ingresoMensual - $aportesSalud - $aportesPension;

        // Renta exenta 25% (limitada a 240 UVT)
        $rentaExenta25 = min($ingresoNeto * 0.25, 240 * $this->uvt);

        // Deducciones totales
        $totalDeducciones = $aportesVoluntarios + $aportesAfc + $dependientes
            + $interesVivienda + $saludPrepagada;

        // Base gravable
        $baseGravable = $ingresoNeto - $rentaExenta25 - $totalDeducciones;
        $baseGravable = max($baseGravable, 0);

        // Convertir a UVT
        $baseUvt = $baseGravable / $this->uvt;

        // Tabla Art. 383 ET (rangos en UVT)
        $retencionUvt = $this->tablaRetencion383($baseUvt);

        return $retencionUvt * $this->uvt;
    }

    /**
     * Calcular retención con Procedimiento 2 (Art. 386 ET).
     * Usa porcentaje fijo calculado en junio y diciembre.
     */
    public function procedimiento2(float $ingresoMensual, float $porcentajeFijo): float
    {
        return $ingresoMensual * ($porcentajeFijo / 100);
    }

    /**
     * Tabla de retención Art. 383 ET (simplificada).
     */
    protected function tablaRetencion383(float $baseUvt): float
    {
        return match (true) {
            $baseUvt <= 95 => 0,
            $baseUvt <= 150 => ($baseUvt - 95) * 0.19,
            $baseUvt <= 360 => (($baseUvt - 150) * 0.28) + 10.45,
            $baseUvt <= 640 => (($baseUvt - 360) * 0.33) + 69.25,
            $baseUvt <= 945 => (($baseUvt - 640) * 0.35) + 161.65,
            $baseUvt <= 2300 => (($baseUvt - 945) * 0.37) + 268.40,
            default => (($baseUvt - 2300) * 0.39) + 769.75,
        };
    }
}
