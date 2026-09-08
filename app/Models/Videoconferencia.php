<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Videoconferencia extends Model
{
    protected $fillable = ['titulo', 'fecha_hora', 'enlace', 'asignacion_id'];

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class);
    }
}
