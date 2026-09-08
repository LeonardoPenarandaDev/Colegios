<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresupuestoGasto extends Model
{
    protected $table = 'presupuestos_gasto';

    protected $fillable = ['categoria_gasto_id', 'anio', 'valor_presupuestado'];

    protected function casts(): array
    {
        return ['valor_presupuestado' => 'decimal:2'];
    }

    public function categoriaGasto(): BelongsTo
    {
        return $this->belongsTo(CategoriaGasto::class);
    }
}
