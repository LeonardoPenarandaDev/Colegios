<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retardo extends Model
{
    protected $fillable = ['estudiante_id', 'fecha', 'hora_llegada', 'observacion'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }
}
