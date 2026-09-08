<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eleccion extends Model
{
    protected $table = 'elecciones';

    public const TIPOS = [
        'personero' => 'Personero',
        'contralor' => 'Contralor',
        'representante-docente' => 'Representante docente',
        'representante-estudiante' => 'Representante estudiante',
    ];

    public const ESTADOS = ['Abierta', 'Cerrada'];

    protected $fillable = ['tipo', 'anio_lectivo', 'estado'];

    public function candidatos(): HasMany
    {
        return $this->hasMany(Candidato::class)->orderByDesc('votos');
    }
}
