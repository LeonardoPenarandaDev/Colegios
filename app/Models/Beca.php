<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Beca extends Model
{
    protected $table = 'becas';

    protected $fillable = ['estudiante_id', 'porcentaje', 'motivo', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }
}
