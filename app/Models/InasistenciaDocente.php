<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InasistenciaDocente extends Model
{
    protected $table = 'inasistencias_docentes';

    protected $fillable = ['user_id', 'fecha', 'motivo', 'justificada'];

    protected function casts(): array
    {
        return ['justificada' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
