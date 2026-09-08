<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sede extends Model
{
    protected $fillable = ['nombre', 'direccion', 'telefono', 'principal'];

    protected function casts(): array
    {
        return ['principal' => 'boolean'];
    }

    public function cursos()
    {
        return $this->hasMany(Curso::class);
    }
}
