<?php

namespace App\Models\Nomina;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NominaMesHistory extends Model
{
    protected $table = 'nominas_mes_history';
    protected $fillable = ['nomina_mes_id', 'action', 'user_id', 'data'];
    protected function casts(): array { return ['data' => 'array']; }

    public function nominaMes(): BelongsTo { return $this->belongsTo(NominaMes::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
