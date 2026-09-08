<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grado extends Model
{
    protected $fillable = ['nombre', 'nivel', 'orden'];

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
