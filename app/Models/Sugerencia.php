<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sugerencia extends Model
{
    protected $table = 'sugerencias';

    public const TIPOS = ['Sugerencia', 'Queja', 'Reclamo', 'Felicitación'];

    public const ESTADOS = ['Pendiente', 'En proceso', 'Resuelta'];

    protected $fillable = [
        'tipo', 'nombre_sugerente', 'fecha', 'descripcion', 'estado', 'respuesta',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }
}
