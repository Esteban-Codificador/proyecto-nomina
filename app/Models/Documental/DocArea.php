<?php

namespace App\Models\Documental;

use Illuminate\Database\Eloquent\Model;

class DocArea extends Model
{
    protected $table = 'doc_areas';
    protected $fillable = ['nombre', 'abreviatura'];
}
