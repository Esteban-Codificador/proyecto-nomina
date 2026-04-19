<?php

namespace App\Models\Clientes;

use App\Models\Admin\Arl;
use App\Models\Admin\Ciudad;
use App\Models\Admin\Departamento;
use App\Models\Admin\TipoContrato;
use App\Models\Admin\TipoEmpresa;
use App\Models\Admin\TipoPuc;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmpresaCliente extends Model
{
    use SoftDeletes;

    protected $table = 'empresas_cliente';

    protected $fillable = [
        'nombre', 'nombre_completo', 'razon_social', 'sigla', 'nit',
        'nit_empresa_cliente', 'digito_verificacion', 'representante',
        'representante_cliente', 'codigo', 'codigo_sucursal', 'nombre_sucursal',
        'ciiu', 'direccion', 'telefono', 'fax', 'centro_costos',
        'paga_sena', 'valor_sena', 'paga_icbf', 'valor_icbf',
        'paga_caja', 'valor_caja', 'paga_cesantias', 'paga_prima',
        'paga_vacaciones', 'paga_salud', 'valor_salud_empleado',
        'valor_salud_empresa', 'paga_pension', 'valor_pension_empleado',
        'valor_pension_empresa', 'paga_riesgos', 'paga_poliza',
        'valor_poliza_empresa', 'exonerado', 'pago_aux_transporte',
        'paga_dia_31', 'paga_prima_extra_servicio', 'porcentaje_prima_extra_servicio',
        'paga_prima_extra_vacaciones', 'porcentaje_prima_extra_vacaciones',
        'tipo_comprobante', 'codigo_comprobante', 'numero_documento',
        'multiple_perfil_contable', 'dotacion_mensual', 'check_subgerencia',
        'state_zona_trabajador', 'horas_jornada', 'logo_empresa',
        'logo_empresa_cliente', 'firma_digital',
        'tipo_empresa_id', 'departamento_id', 'ciudad_id', 'tipo_puc_id',
        'arl_id', 'tipo_contrato_laboral_id', 'clase_aportante',
        'naturaleza_juridica', 'tipo_aportante',
    ];

    protected function casts(): array
    {
        return [
            'paga_sena' => 'boolean', 'paga_icbf' => 'boolean', 'paga_caja' => 'boolean',
            'paga_cesantias' => 'boolean', 'paga_prima' => 'boolean', 'paga_vacaciones' => 'boolean',
            'paga_salud' => 'boolean', 'paga_pension' => 'boolean', 'paga_riesgos' => 'boolean',
            'paga_poliza' => 'boolean', 'exonerado' => 'boolean', 'pago_aux_transporte' => 'boolean',
            'paga_dia_31' => 'boolean', 'paga_prima_extra_servicio' => 'boolean',
            'paga_prima_extra_vacaciones' => 'boolean', 'multiple_perfil_contable' => 'boolean',
            'dotacion_mensual' => 'boolean', 'check_subgerencia' => 'boolean',
            'state_zona_trabajador' => 'boolean',
        ];
    }

    // Relaciones
    public function tipoEmpresa(): BelongsTo { return $this->belongsTo(TipoEmpresa::class); }
    public function departamento(): BelongsTo { return $this->belongsTo(Departamento::class); }
    public function ciudad(): BelongsTo { return $this->belongsTo(Ciudad::class); }
    public function arl(): BelongsTo { return $this->belongsTo(Arl::class); }
    public function tipoPuc(): BelongsTo { return $this->belongsTo(TipoPuc::class); }
    public function asociados(): HasMany { return $this->hasMany(Asociado::class, 'empresa_cliente_id'); }
    public function contratosEmpresa(): HasMany { return $this->hasMany(ContratoEmpresa::class, 'empresa_cliente_id'); }
    public function subgerencias(): HasMany { return $this->hasMany(Subgerencia::class, 'empresa_cliente_id'); }
    public function servicios(): HasMany { return $this->hasMany(Servicio::class, 'empresa_cliente_id'); }
    public function users(): HasMany { return $this->hasMany(User::class, 'empresa_cliente_id'); }
}
