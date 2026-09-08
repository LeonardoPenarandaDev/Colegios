<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiesgoOportunidad extends Model
{
    protected $table = 'riesgos_oportunidades';

    public const TIPOS = ['Riesgo', 'Oportunidad'];

    public const IMPACTOS = ['Bajo', 'Medio', 'Alto'];

    public const PROBABILIDADES = ['Baja', 'Media', 'Alta'];

    public const ESTADOS = ['Abierto', 'Cerrado'];

    protected $fillable = [
        'tipo', 'proceso', 'descripcion', 'impacto', 'probabilidad', 'acciones_mitigacion', 'estado',
    ];
}
