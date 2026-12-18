<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Datos del boletín que llena el director de grupo por estudiante y período:
 * nota de comportamiento y observación general.
 */
class BoletinObservacion extends Model
{
    protected $table = 'boletin_observaciones';

    protected $fillable = ['matricula_id', 'periodo_id', 'nota_comportamiento', 'observacion', 'registrado_por_id'];

    public function matricula()
    {
        return $this->belongsTo(Matricula::class);
    }

    public function periodo()
    {
        return $this->belongsTo(Periodo::class);
    }
}
