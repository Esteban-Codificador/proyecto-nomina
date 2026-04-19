<?php

namespace App\Models\Clientes;

use App\Models\Admin\Afp;
use App\Models\Admin\Arl;
use App\Models\Admin\Banco;
use App\Models\Admin\CajaCompensacion;
use App\Models\Admin\Ciudad;
use App\Models\Admin\Departamento;
use App\Models\Admin\Eps;
use App\Models\Admin\Profesion;
use App\Models\Admin\TipoDocumento;
use App\Models\Admin\TipoPensionado;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asociado extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'fecha_expedicion' => 'date', 'fecha_nacimiento' => 'date',
            'fecha_ingreso' => 'date', 'fecha_cfts' => 'date',
            'fecha_caja_compensacion' => 'date', 'fecha_eps' => 'date',
            'fecha_pension' => 'date', 'fecha_arl' => 'date',
            'fecha_examen' => 'date', 'fecha_limite_beneficios' => 'date',
            'date_security' => 'datetime',
            // Booleans
            'extranjero' => 'boolean', 'colombiano_exterior' => 'boolean',
            'discapacitado' => 'boolean', 'madre_cabeza_familia' => 'boolean',
            'fumador' => 'boolean', 'smartphone' => 'boolean',
            'pensionado' => 'boolean', 'extranjero_no_pension' => 'boolean',
            'salud_verificado' => 'boolean', 'declarante' => 'boolean',
            'aplicar_procedimiento_2' => 'boolean', 'rete_soporte_digital' => 'boolean',
            'paga_sena' => 'boolean', 'paga_icbf' => 'boolean', 'paga_caja' => 'boolean',
            'paga_cesantias' => 'boolean', 'paga_prima' => 'boolean',
            'paga_vacaciones' => 'boolean', 'paga_salud' => 'boolean',
            'paga_pension' => 'boolean', 'paga_riesgos' => 'boolean',
            'datos_llenos' => 'boolean', 'verificado' => 'boolean',
            'parametros_heredados' => 'boolean', 'competencias_certificadas' => 'boolean',
            'check_formato_hv' => 'boolean', 'check_titulo_profesional' => 'boolean',
            'check_tarjeta_profesional' => 'boolean', 'check_cedula_150' => 'boolean',
            'check_cursos' => 'boolean', 'check_experiencia_certificada' => 'boolean',
            'check_antecedentes_contraloria' => 'boolean', 'check_antecedentes_procuraduria' => 'boolean',
            'check_carnet_vacunas' => 'boolean', 'check_certificado_pension_salud' => 'boolean',
            'check_pasado_judicial' => 'boolean', 'check_hv_cd' => 'boolean',
            'check_libreta_militar' => 'boolean', 'check_carnet_pro_radiologia' => 'boolean',
            'check_certificado_social' => 'boolean', 'check_estudios_calidad' => 'boolean',
            'check_curso_cadaveres' => 'boolean', 'check_exp_ayu_quirur' => 'boolean',
            'check_hepatitis_b' => 'boolean',
        ];
    }

    protected $hidden = ['password', 'hash_security'];

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    // === RELACIONES ===
    public function empresaCliente(): BelongsTo { return $this->belongsTo(EmpresaCliente::class, 'empresa_cliente_id'); }
    public function tipoDocumento(): BelongsTo { return $this->belongsTo(TipoDocumento::class); }
    public function departamentoExpedicion(): BelongsTo { return $this->belongsTo(Departamento::class, 'departamento_expedicion_id'); }
    public function ciudadExpedicion(): BelongsTo { return $this->belongsTo(Ciudad::class, 'ciudad_expedicion_id'); }
    public function departamentoNacimiento(): BelongsTo { return $this->belongsTo(Departamento::class, 'departamento_nacimiento_id'); }
    public function ciudadNacimiento(): BelongsTo { return $this->belongsTo(Ciudad::class, 'ciudad_nacimiento_id'); }
    public function departamentoDomicilio(): BelongsTo { return $this->belongsTo(Departamento::class, 'departamento_domicilio_id'); }
    public function ciudadDomicilio(): BelongsTo { return $this->belongsTo(Ciudad::class, 'ciudad_domicilio_id'); }
    public function departamentoLabora(): BelongsTo { return $this->belongsTo(Departamento::class, 'departamento_labora_id'); }
    public function ciudadLabora(): BelongsTo { return $this->belongsTo(Ciudad::class, 'ciudad_labora_id'); }
    public function eps(): BelongsTo { return $this->belongsTo(Eps::class); }
    public function afp(): BelongsTo { return $this->belongsTo(Afp::class); }
    public function arl(): BelongsTo { return $this->belongsTo(Arl::class); }
    public function cajaCompensacion(): BelongsTo { return $this->belongsTo(CajaCompensacion::class); }
    public function fondoCesantias(): BelongsTo { return $this->belongsTo(Afp::class, 'fondo_cesantias_id'); }
    public function fondoPensionVoluntario(): BelongsTo { return $this->belongsTo(Afp::class, 'fondo_pension_voluntario_id'); }
    public function tipoPensionado(): BelongsTo { return $this->belongsTo(TipoPensionado::class); }
    public function banco(): BelongsTo { return $this->belongsTo(Banco::class); }
    public function bancoTransferencia(): BelongsTo { return $this->belongsTo(Banco::class, 'banco_transferencia_id'); }
    public function profesion(): BelongsTo { return $this->belongsTo(Profesion::class); }
    public function usuarioVerificador(): BelongsTo { return $this->belongsTo(User::class, 'usuario_verificador_id'); }

    // HasMany
    public function contratos(): HasMany { return $this->hasMany(ContratoAsociado::class); }
    public function contratoActivo(): HasMany { return $this->hasMany(ContratoAsociado::class)->where('estado', 'activo'); }
    public function hijos(): HasMany { return $this->hasMany(HijoAsociado::class); }
    public function estudios(): HasMany { return $this->hasMany(Estudio::class); }
    public function novedades(): HasMany { return $this->hasMany(Novedad::class); }
    public function dotaciones(): HasMany { return $this->hasMany(EntregaDotacion::class); }
    public function cobrosIncapacidad(): HasMany { return $this->hasMany(CobroIncapacidad::class); }
    public function condicionesEspeciales(): HasMany { return $this->hasMany(CondicionEspecialTrabajador::class); }
}
