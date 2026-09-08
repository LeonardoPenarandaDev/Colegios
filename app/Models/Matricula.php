<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    public const ESTADOS = ['Activo', 'Retirado', 'Graduado', 'Trasladado'];

    protected $fillable = ['estudiante_id', 'grupo_id', 'anio_lectivo', 'estado', 'puesto', 'fecha_matricula'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }
}
