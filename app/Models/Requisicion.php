<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Requisicion extends Model
{
    protected $table = 'requisiciones';

    public const ESTADOS = ['Pendiente', 'Aprobada', 'Rechazada'];

    protected $fillable = ['solicitante', 'fecha', 'descripcion', 'valor_estimado', 'estado'];

    protected function casts(): array
    {
        return ['fecha' => 'date', 'valor_estimado' => 'decimal:2'];
    }

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class);
    }
}
