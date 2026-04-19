<?php

namespace App\Exports;

use App\Models\Nomina\Liquidacion;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LiquidacionesExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(protected int $empresaClienteId) {}

    public function query()
    {
        return Liquidacion::with(['asociado', 'contratoAsociado'])
            ->where('empresa_cliente_id', $this->empresaClienteId)
            ->orderByDesc('fecha_creacion');
    }

    public function headings(): array
    {
        return [
            'Documento', 'Nombre', 'Fecha Inicio', 'Fecha Final', 'Fecha Liquidacion',
            'Total Dias', 'Total Ingresos', 'Total Egresos', 'Indemnizacion',
            'Total Neto', 'Pagada', 'Aprobada',
        ];
    }

    public function map($row): array
    {
        return [
            $row->asociado?->documento, $row->asociado?->nombre_completo,
            $row->fecha_inicio->format('d/m/Y'), $row->fecha_final->format('d/m/Y'),
            $row->fecha_liquidacion?->format('d/m/Y'), $row->total_dias,
            $row->total_ingresos, $row->total_egresos, $row->indemnizacion,
            $row->total_neto, $row->pagada ? 'Si' : 'No', $row->verificado ? 'Si' : 'No',
        ];
    }
}
