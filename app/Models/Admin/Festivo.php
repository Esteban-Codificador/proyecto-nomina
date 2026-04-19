<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Festivo extends Model
{
    protected $fillable = ['fecha', 'descripcion'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }
}
