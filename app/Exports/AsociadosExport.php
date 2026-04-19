<?php

namespace App\Exports;

use App\Models\Clientes\Asociado;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AsociadosExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(protected int $empresaClienteId, protected ?string $search = null) {}

    public function query()
    {
        $query = Asociado::with(['tipoDocumento', 'eps', 'afp', 'arl', 'cajaCompensacion', 'banco'])
            ->where('empresa_cliente_id', $this->empresaClienteId);

        if ($this->search) {
            $query->where(fn ($q) => $q
                ->where('documento', 'ilike', "%{$this->search}%")
                ->orWhere('nombres', 'ilike', "%{$this->search}%")
                ->orWhere('apellidos', 'ilike', "%{$this->search}%")
            );
        }

        return $query->orderBy('apellidos');
    }

    public function headings(): array
    {
        return ['Documento', 'Tipo Doc.', 'Apellidos', 'Nombres', 'Fecha Nacimiento', 'Email', 'Celular', 'Direccion', 'EPS', 'AFP', 'ARL', 'Caja', 'Banco', 'Tipo Cuenta', 'No. Cuenta', 'Fecha Ingreso', 'Verificado'];
    }

    public function map($row): array
    {
        return [
            $row->documento, $row->tipoDocumento?->nombre, $row->apellidos, $row->nombres,
            $row->fecha_nacimiento?->format('d/m/Y'), $row->email, $row->telefono_movil,
            $row->direccion, $row->eps?->nombre, $row->afp?->nombre, $row->arl?->nombre,
            $row->cajaCompensacion?->nombre, $row->banco?->nombre, $row->tipo_cuenta_bancaria,
            $row->cuenta_bancaria, $row->fecha_ingreso?->format('d/m/Y'),
            $row->verificado ? 'Si' : 'No',
        ];
    }
}
