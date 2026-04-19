<?php

namespace App\Exports;

use App\Models\Nomina\SabanaSubmensual;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SabanaCompletaExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function __construct(protected int $subNominaId) {}

    public function query()
    {
        return SabanaSubmensual::with([
                'contratoAsociado.asociado.tipoDocumento',
                'contratoAsociado.asociado.eps',
                'contratoAsociado.asociado.afp',
                'contratoAsociado.asociado.arl',
                'contratoAsociado.asociado.cajaCompensacion',
                'contratoAsociado.tipoContratoLaboral',
            ])
            ->where('sub_nomina_id', $this->subNominaId)
            ->orderBy('contrato_asociado_id');
    }

    public function headings(): array
    {
        return [
            // Identificación
            'Tipo Doc.', 'Documento', 'Apellidos', 'Nombres',
            // Contrato
            'Tipo Contrato', 'Fecha Inicio', 'Fecha Final',
            // Salario
            'Sueldo Base', 'Compensacion', 'Sal. Integral', 'Sal. Cotizar',
            'Dias Trabajados', 'Aux. Transporte',
            // Incapacidades
            'Dias Inc. 100%', 'Valor Inc. 100%', 'Dias Inc. 66%', 'Valor Inc. 66%',
            // Horas extras
            'HE Diurna', '$ HE Diurna', 'HE Nocturna', '$ HE Nocturna',
            'HE Diurna Fest.', '$ HE Diurna Fest.', 'HE Noct. Fest.', '$ HE Noct. Fest.',
            // Recargos
            'Rec. Nocturno', '$ Rec. Nocturno', 'Rec. Noct. Fest.', '$ Rec. Noct. Fest.',
            'Rec. Diurno Fest.', '$ Rec. Diurno Fest.',
            'Total Horas', 'Total Recargos Ord.', 'Total Ingreso Extra',
            // Novedades
            'Dias Maternidad', '$ Maternidad', 'Dias Paternidad', '$ Paternidad',
            'Dias Vacaciones', '$ Vacaciones', 'Dias Luto', '$ Luto',
            'Dias Suspension', '$ Suspension', 'Dias Calamidad', '$ Calamidad',
            // Permisos / Inasistencia
            'Dias PNR', 'Dias Perm. Rem.', '$ Perm. Rem.', 'Dias Inasistencia', '$ Ded. Inasistencia',
            // Otros
            'Otros Ing. Sal.', 'Otros Ing. No Sal.', 'Otras Deducciones',
            // Seguridad Social
            'Salud Empl.', 'Salud Empresa', 'Pension Empl.', 'Pension Empresa',
            'ARL', 'FSP Solidaridad', 'FSP Subsistencia',
            'Aporte Vol. Pension', 'Aporte Vol. AFC',
            // Retención
            'Ret. Fuente', 'Base Ret. 383', 'Base Ret. 384',
            // Totales
            'Total Ingresos', 'Total Deducciones', 'NETO A PAGAR',
            // Provisiones
            'Prov. Prima', 'Prov. Vacaciones', 'Prov. Cesantias', 'Prov. Int. Cesantias',
            'IBC Prima', 'IBC Vacaciones', 'IBC Cesantias',
            // Seguridad Social entidades
            'EPS', 'AFP', 'ARL', 'Caja Compensacion',
            // PILA
            'PILA Dias Pension', 'PILA Dias Salud', 'PILA Dias ARL', 'PILA Dias Caja',
            'PILA IBC Pension', 'PILA IBC Salud', 'PILA IBC ARL', 'PILA IBC Caja',
            // Estado
            'Verificado',
        ];
    }

    public function map($row): array
    {
        $a = $row->contratoAsociado?->asociado;
        $c = $row->contratoAsociado;

        return [
            $a?->tipoDocumento?->nombre ?? '', $a?->documento ?? '', $a?->apellidos ?? '', $a?->nombres ?? '',
            $c?->tipoContratoLaboral?->nombre ?? '', $c?->fecha_inicio?->format('d/m/Y') ?? '', $c?->fecha_final?->format('d/m/Y') ?? '',
            $row->sueldo_base, $row->compensacion_basica, $row->salario_integral ? 'Si' : 'No', $row->salario_cotizar,
            $row->dias_trabajados, $row->auxilio_transporte,
            $row->dias_inca_100, $row->precio_inca_100, $row->dias_inca_66, $row->precio_inca_66,
            $row->total_hora_extra_diurna, $row->precio_hora_extra_diurna,
            $row->total_hora_extra_nocturna, $row->precio_hora_extra_nocturna,
            $row->total_hora_extra_diurna_festiva, $row->precio_hora_extra_diurna_festiva,
            $row->total_hora_extra_nocturna_festiva, $row->precio_hora_extra_nocturna_festiva,
            $row->total_hora_recargo_nocturno, $row->precio_hora_recargo_nocturno,
            $row->total_hora_recargo_nocturno_festivo, $row->precio_hora_recargo_nocturno_festivo,
            $row->total_hora_recargo_diurna_festivo, $row->precio_hora_recargo_diurna_festivo,
            $row->total_horas, $row->total_recargos_ordinarios, $row->total_ingreso_extra,
            $row->dias_maternidad, $row->precio_maternidad, $row->dias_paternidad, $row->precio_paternidad,
            $row->dias_vacaciones, $row->precio_vacaciones, $row->dias_luto, $row->precio_luto,
            $row->dias_suspension, $row->precio_suspension, $row->dias_calamidad, $row->precio_calamidad,
            $row->dias_permiso_no_remunerado, $row->dias_permiso_remunerado, $row->valor_permiso_remunerado,
            $row->dias_inasistencia, $row->deduccion_inasistencia,
            $row->otros_ingresos_salariales, $row->otros_ingresos_no_salariales, $row->otras_deducciones,
            $row->salud_empleado, $row->salud_empresa, $row->pension_empleado, $row->pension_empresa,
            $row->riesgos, $row->fsp_solidaridad, $row->fsp_subsistencia,
            $row->aporte_voluntario_pension, $row->aporte_voluntario_afc,
            $row->rete_fuente, $row->base_retencion_383, $row->base_retencion_384,
            $row->total_ingresos, $row->total_deducciones, $row->total_neto,
            $row->apro_prima, $row->apro_vacaciones, $row->apro_cesantias, $row->apro_intereses_cesantias,
            $row->ibc_prima, $row->ibc_vacaciones, $row->ibc_cesantias,
            $a?->eps?->nombre ?? '', $a?->afp?->nombre ?? '', $a?->arl?->nombre ?? '', $a?->cajaCompensacion?->nombre ?? '',
            $row->pila_dias_pension, $row->pila_dias_salud, $row->pila_dias_riesgos, $row->pila_dias_caja,
            $row->pila_ibc_pension, $row->pila_ibc_salud, $row->pila_ibc_riesgos, $row->pila_ibc_caja,
            $row->verificado ? 'Si' : 'No',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 10],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0E55B9']],
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            ],
        ];
    }
}
