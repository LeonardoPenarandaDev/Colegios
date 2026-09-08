<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccionMejora extends Model
{
    protected $table = 'acciones_mejora';

    public const TIPOS = ['Correctiva', 'Preventiva', 'Mejora'];

    public const ESTADOS = ['Abierta', 'En proceso', 'Cerrada'];

    protected $fillable = [
        'tipo', 'hallazgo', 'descripcion', 'responsable', 'fecha_compromiso', 'estado',
    ];

    protected function casts(): array
    {
        return ['fecha_compromiso' => 'date'];
    }
}
