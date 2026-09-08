<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nomina extends Model
{
    protected $table = 'nominas';

    public const ESTADOS = ['Pendiente', 'Pagada'];

    protected $fillable = ['user_id', 'mes', 'anio', 'salario_base', 'deducciones', 'estado', 'fecha_pago'];

    protected function casts(): array
    {
        return [
            'salario_base' => 'decimal:2',
            'deducciones' => 'decimal:2',
            'fecha_pago' => 'date',
        ];
    }

    public function neto(): float
    {
        return (float) $this->salario_base - (float) $this->deducciones;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
