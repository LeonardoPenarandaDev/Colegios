<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citacion extends Model
{
    protected $table = 'citaciones';

    protected $fillable = ['estudiante_id', 'motivo', 'fecha_citacion', 'hora_citacion', 'atendida', 'registrado_por_id'];

    protected function casts(): array
    {
        return ['atendida' => 'boolean'];
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
