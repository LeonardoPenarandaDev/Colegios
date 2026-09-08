<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesionOrientacion extends Model
{
    protected $table = 'sesiones_orientacion';

    protected $fillable = ['estudiante_id', 'fecha', 'motivo', 'notas', 'orientador_id'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function orientador()
    {
        return $this->belongsTo(User::class, 'orientador_id');
    }
}
