<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Profesion extends Model
{
    protected $table = 'profesiones';

    protected $fillable = ['nombre'];
}
