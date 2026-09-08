<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Remision extends Model
{
    protected $table = 'remisiones';

    protected $fillable = [
        'estudiante_id', 'fecha', 'motivo', 'remitido_por_id',
        'atendida', 'fecha_atencion', 'observaciones_atencion',
    ];

    protected function casts(): array
    {
        return ['atendida' => 'boolean'];
    }

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function remitidoPor()
    {
        return $this->belongsTo(User::class, 'remitido_por_id');
    }
}
