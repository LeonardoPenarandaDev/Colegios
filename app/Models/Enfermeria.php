<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermeria extends Model
{
    protected $fillable = ['estudiante_id', 'fecha', 'motivo', 'atencion_brindada', 'remitido_a_casa'];

    protected function casts(): array
    {
        return ['remitido_a_casa' => 'boolean'];
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
