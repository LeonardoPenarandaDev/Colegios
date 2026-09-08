<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acta extends Model
{
    protected $fillable = ['categoria', 'titulo', 'fecha', 'asistentes', 'desarrollo', 'compromisos', 'registrado_por_id'];

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
