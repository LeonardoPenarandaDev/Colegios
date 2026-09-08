<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventoAcademico extends Model
{
    protected $table = 'eventos_academicos';

    protected $fillable = ['categoria', 'titulo', 'descripcion', 'fecha_inicio', 'fecha_fin', 'responsable_id'];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }
}
