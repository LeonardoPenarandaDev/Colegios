<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccesoRapido extends Model
{
    protected $table = 'accesos_rapidos';

    protected $fillable = ['icono', 'etiqueta', 'href', 'orden', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
