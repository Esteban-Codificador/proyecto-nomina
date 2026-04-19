<?php

namespace App\Models\Nomina;

use App\Models\Clientes\Asociado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnvioCorreo extends Model
{
    protected $table = 'envio_correo';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime', 'api_fecha' => 'datetime'];
    }

    public function asociado(): BelongsTo { return $this->belongsTo(Asociado::class); }
    public function subNomina(): BelongsTo { return $this->belongsTo(SubNomina::class, 'sub_nomina_id'); }
    public function prima(): BelongsTo { return $this->belongsTo(Prima::class); }
    public function liquidacion(): BelongsTo { return $this->belongsTo(Liquidacion::class); }
    public function liquidacionMasiva(): BelongsTo { return $this->belongsTo(LiquidacionMasiva::class, 'liquidacion_masiva_id'); }
    public function sabanaSubmensual(): BelongsTo { return $this->belongsTo(SabanaSubmensual::class, 'sabana_submensual_id'); }
}
