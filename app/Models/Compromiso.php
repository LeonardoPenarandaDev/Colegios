<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compromiso extends Model
{
    public const ESTADOS = ['Pendiente', 'Cumplido'];

    protected $fillable = ['titulo', 'descripcion', 'fecha', 'responsable_id', 'grupo_id', 'estado'];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }
}
