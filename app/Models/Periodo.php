<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{
    protected $fillable = ['nombre', 'anio_lectivo', 'orden', 'fecha_inicio', 'fecha_fin', 'abierto', 'boletin_habilitado'];

    protected function casts(): array
    {
        return ['abierto' => 'boolean', 'boletin_habilitado' => 'boolean'];
    }

    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }
}
