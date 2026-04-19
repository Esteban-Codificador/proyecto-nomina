<?php

namespace App\Exports;

use App\Models\Nomina\SabanaSubmensual;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SabanaSubmensualExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(protected int $subNominaId) {}

    public function query()
    {
        return SabanaSubmensual::with(['contratoAsociado.asociado'])
            ->where('sub_nomina_id', $this->subNominaId)
            ->orderBy('contrato_asociado_id');
    }

    public function headings(): array
    {
        return [
            'Documento', 'Apellidos', 'Nombres', 'Sueldo Base', 'Dias Trabajados',
            'Aux. Transporte', 'HE Diurna', 'HE Nocturna', 'Otros Ing. Sal.',
            'Total Ingresos', 'Salud Empl.', 'Pension Empl.', 'Ret. Fuente',
            'Otras Deduc.', 'Total Deducciones', 'Neto a Pagar', 'Verificado',
        ];
    }

    public function map($row): array
    {
        $a = $row->contratoAsociado?->asociado;
        return [
            $a?->documento, $a?->apellidos, $a?->nombres,
            $row->sueldo_base, $row->dias_trabajados, $row->auxilio_transporte,
            $row->precio_hora_extra_diurna, $row->precio_hora_extra_nocturna,
            $row->otros_ingresos_salariales, $row->total_ingresos,
            $row->salud_empleado, $row->pension_empleado, $row->rete_fuente,
            $row->otras_deducciones, $row->total_deducciones, $row->total_neto,
            $row->verificado ? 'Si' : 'No',
        ];
    }
}
