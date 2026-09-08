<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jornada extends Model
{
    protected $fillable = ['nombre', 'hora_inicio', 'hora_fin'];

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
