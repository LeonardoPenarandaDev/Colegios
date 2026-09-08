<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $table = 'pagos';

    public const METODOS = ['Efectivo', 'Transferencia', 'Tarjeta', 'Otro'];

    protected $fillable = ['recibo_id', 'fecha_pago', 'monto', 'metodo_pago', 'pagado_por', 'observacion', 'registrado_por_id'];

    protected function casts(): array
    {
        return ['fecha_pago' => 'date', 'monto' => 'decimal:2'];
    }

    public function recibo(): BelongsTo
    {
        return $this->belongsTo(Recibo::class);
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
