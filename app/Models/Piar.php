<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Piar extends Model
{
    protected $table = 'piars';

    protected $fillable = [
        'estudiante_id', 'diagnostico', 'ajustes_razonables', 'responsable', 'fecha', 'archivo_path',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }
}
