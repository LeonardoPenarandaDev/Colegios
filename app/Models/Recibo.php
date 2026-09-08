<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recibo extends Model
{
    protected $table = 'recibos';

    public const ESTADOS = ['Pendiente', 'Pagado', 'Anulado'];

    protected $fillable = [
        'estudiante_id', 'concepto_cobro_id', 'anio_lectivo', 'periodo_referencia',
        'valor_base', 'descuento_porcentaje', 'valor_final', 'fecha_emision', 'fecha_vencimiento', 'estado',
    ];

    protected function casts(): array
    {
        return [
            'valor_base' => 'decimal:2',
            'valor_final' => 'decimal:2',
            'fecha_emision' => 'date',
            'fecha_vencimiento' => 'date',
        ];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function conceptoCobro(): BelongsTo
    {
        return $this->belongsTo(ConceptoCobro::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }
}
