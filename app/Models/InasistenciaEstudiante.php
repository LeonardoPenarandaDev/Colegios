<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InasistenciaEstudiante extends Model
{
    protected $table = 'inasistencias_estudiantes';

    protected $fillable = ['estudiante_id', 'fecha', 'justificada', 'motivo_justificacion'];

    protected function casts(): array
    {
        return ['justificada' => 'boolean'];
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
