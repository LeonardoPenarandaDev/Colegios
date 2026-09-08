<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeguimientoAcademico extends Model
{
    protected $table = 'seguimientos_academicos';

    public const TIPOS = [
        'general' => 'General',
        'falta-academica' => 'Falta académica',
    ];

    protected $fillable = ['estudiante_id', 'tipo', 'fecha', 'descripcion'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class);
    }
}
