<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CentroInteres extends Model
{
    protected $table = 'centros_interes';

    protected $fillable = ['nombre'];

    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class, 'estudiante_centro_interes');
    }
}
