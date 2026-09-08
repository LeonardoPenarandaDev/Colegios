<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CajaMenor extends Model
{
    protected $table = 'caja_menor';

    public const TIPOS = ['Entrada', 'Salida'];

    protected $fillable = ['fecha', 'concepto', 'tipo', 'valor'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'valor' => 'decimal:2'];
    }
}
