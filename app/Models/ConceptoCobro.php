<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConceptoCobro extends Model
{
    protected $table = 'conceptos_cobro';

    public const PERIODICIDADES = ['Único', 'Mensual', 'Anual'];

    protected $fillable = ['nombre', 'periodicidad', 'valor', 'activo'];

    protected function casts(): array
    {
        return ['valor' => 'decimal:2', 'activo' => 'boolean'];
    }
}
