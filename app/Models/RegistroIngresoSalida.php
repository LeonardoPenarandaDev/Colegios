<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroIngresoSalida extends Model
{
    protected $table = 'registros_ingreso_salida';

    protected $fillable = ['estudiante_id', 'fecha', 'hora_entrada', 'hora_salida', 'observacion'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
