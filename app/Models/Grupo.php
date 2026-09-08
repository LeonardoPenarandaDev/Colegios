<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grupo extends Model
{
    protected $fillable = ['curso_id', 'nombre', 'director_id', 'cupo_maximo'];

    public function curso()
    {
        return $this->belongsTo(Curso::class);
    }

    public function director()
    {
        return $this->belongsTo(User::class, 'director_id');
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function asignaciones()
    {
        return $this->hasMany(Asignacion::class);
    }
}
