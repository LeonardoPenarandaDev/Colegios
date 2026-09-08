<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    public const DIAS = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];

    protected $fillable = ['asignacion_id', 'dia_semana', 'hora_inicio', 'hora_fin'];

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class);
    }
}
