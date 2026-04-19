<?php

namespace Database\Seeders;

use App\Models\Admin\TipoDocumento;
use App\Models\Admin\TipoContratoLaboral;
use App\Models\Admin\TipoVinculacion;
use App\Models\Admin\TipoLabor;
use App\Models\Admin\TipoEmpresa;
use App\Models\Admin\TipoPensionado;
use App\Models\Admin\TipoTurno;
use App\Models\Admin\TipoNovedad;
use App\Models\Admin\TipoDotacion;
use App\Models\Admin\TipoAmortizacion;
use App\Models\Admin\TipoPago;
use App\Models\Admin\HoraMes;
use App\Models\Admin\TipoHoraExtra;
use App\Models\Admin\MotivoRetiro;
use Illuminate\Database\Seeder;

class CatalogosGeneralesSeeder extends Seeder
{
    public function run(): void
    {
        // Tipos de documento
        $docs = ['Cédula de Ciudadanía', 'Cédula de Extranjería', 'Tarjeta de Identidad', 'Pasaporte', 'NIT', 'Permiso Especial de Permanencia', 'PPT'];
        foreach ($docs as $doc) {
            TipoDocumento::updateOrCreate(['nombre' => $doc]);
        }

        // Tipos de contrato laboral
        $contratos = ['Término Indefinido', 'Término Fijo', 'Obra o Labor', 'Prestación de Servicios', 'Aprendizaje'];
        foreach ($contratos as $c) {
            TipoContratoLaboral::updateOrCreate(['nombre' => $c]);
        }

        // Tipos de vinculación
        $vinculaciones = ['Empleado', 'Contratista', 'Aprendiz', 'Pasante', 'Temporal'];
        foreach ($vinculaciones as $v) {
            TipoVinculacion::updateOrCreate(['nombre' => $v]);
        }

        // Tipos de labor
        $labores = ['Administrativo', 'Operativo', 'Comercial', 'Técnico', 'Profesional', 'Directivo'];
        foreach ($labores as $l) {
            TipoLabor::updateOrCreate(['nombre' => $l]);
        }

        // Tipos de empresa
        $empresas = [
            ['sigla' => 'SAS', 'nombre' => 'Sociedad por Acciones Simplificada'],
            ['sigla' => 'SA', 'nombre' => 'Sociedad Anónima'],
            ['sigla' => 'LTDA', 'nombre' => 'Sociedad Limitada'],
            ['sigla' => 'EU', 'nombre' => 'Empresa Unipersonal'],
            ['sigla' => 'SCA', 'nombre' => 'Sociedad en Comandita por Acciones'],
            ['sigla' => 'PN', 'nombre' => 'Persona Natural'],
            ['sigla' => 'ESAL', 'nombre' => 'Entidad Sin Ánimo de Lucro'],
        ];
        foreach ($empresas as $e) {
            TipoEmpresa::updateOrCreate(['sigla' => $e['sigla']], $e);
        }

        // Tipos de pensionado
        $pensionados = ['Vejez', 'Invalidez', 'Sobreviviente'];
        foreach ($pensionados as $p) {
            TipoPensionado::updateOrCreate(['nombre' => $p]);
        }

        // Tipos de turno
        $turnos = ['Diurno', 'Nocturno', 'Mixto', 'Rotativo', 'Libre'];
        foreach ($turnos as $t) {
            TipoTurno::updateOrCreate(['nombre' => $t]);
        }

        // Tipos de novedad
        $novedades = [
            'Incapacidad General', 'Incapacidad Laboral', 'Licencia de Maternidad',
            'Licencia de Paternidad', 'Licencia No Remunerada', 'Licencia Remunerada',
            'Suspensión', 'Vacaciones', 'Ausencia Injustificada', 'Permiso',
            'Traslado', 'Cambio de Cargo', 'Cambio de Salario',
        ];
        foreach ($novedades as $n) {
            TipoNovedad::updateOrCreate(['nombre' => $n]);
        }

        // Tipos de dotación
        $dotaciones = [
            ['nombre' => 'Camisa', 'unidad' => 'unidad'],
            ['nombre' => 'Pantalón', 'unidad' => 'unidad'],
            ['nombre' => 'Zapatos', 'unidad' => 'par'],
            ['nombre' => 'Overol', 'unidad' => 'unidad'],
            ['nombre' => 'Botas', 'unidad' => 'par'],
            ['nombre' => 'Casco', 'unidad' => 'unidad'],
            ['nombre' => 'Guantes', 'unidad' => 'par'],
            ['nombre' => 'Gafas de seguridad', 'unidad' => 'unidad'],
        ];
        foreach ($dotaciones as $d) {
            TipoDotacion::updateOrCreate(['nombre' => $d['nombre']], $d);
        }

        // Tipos de amortización
        $amortizaciones = ['Préstamo', 'Libranza', 'Embargo Judicial', 'Cuota Sindical', 'Ahorro Voluntario', 'Descuento Cooperativa'];
        foreach ($amortizaciones as $a) {
            TipoAmortizacion::updateOrCreate(['nombre' => $a]);
        }

        // Tipos de pago
        $pagos = [
            ['nombre' => 'Transferencia Bancaria', 'descripcion' => 'Pago por transferencia electrónica', 'activo' => true],
            ['nombre' => 'Cheque', 'descripcion' => 'Pago con cheque', 'activo' => true],
            ['nombre' => 'Efectivo', 'descripcion' => 'Pago en efectivo', 'activo' => true],
        ];
        foreach ($pagos as $p) {
            TipoPago::updateOrCreate(['nombre' => $p['nombre']], $p);
        }

        // Horas al mes
        $horas = [
            ['nombre' => 'Jornada Completa (240h)', 'horas' => 240, 'activo' => true],
            ['nombre' => 'Media Jornada (120h)', 'horas' => 120, 'activo' => true],
        ];
        foreach ($horas as $h) {
            HoraMes::updateOrCreate(['nombre' => $h['nombre']], $h);
        }

        // Tipos de hora extra (legislación colombiana)
        $horasExtra = [
            ['nombre' => 'Hora Extra Diurna', 'porcentaje_recargo' => 25.0000],
            ['nombre' => 'Hora Extra Nocturna', 'porcentaje_recargo' => 75.0000],
            ['nombre' => 'Hora Extra Diurna Dominical/Festivo', 'porcentaje_recargo' => 100.0000],
            ['nombre' => 'Hora Extra Nocturna Dominical/Festivo', 'porcentaje_recargo' => 150.0000],
            ['nombre' => 'Recargo Nocturno', 'porcentaje_recargo' => 35.0000],
            ['nombre' => 'Recargo Dominical/Festivo Diurno', 'porcentaje_recargo' => 75.0000],
            ['nombre' => 'Recargo Dominical/Festivo Nocturno', 'porcentaje_recargo' => 110.0000],
        ];
        foreach ($horasExtra as $he) {
            TipoHoraExtra::updateOrCreate(['nombre' => $he['nombre']], $he);
        }

        // Motivos de retiro
        $motivos = [
            'Renuncia Voluntaria', 'Terminación sin Justa Causa', 'Terminación con Justa Causa',
            'Vencimiento del Plazo', 'Finalización de Obra o Labor', 'Mutuo Acuerdo',
            'Pensión', 'Fallecimiento', 'Periodo de Prueba',
        ];
        foreach ($motivos as $m) {
            MotivoRetiro::updateOrCreate(['nombre' => $m]);
        }
    }
}
