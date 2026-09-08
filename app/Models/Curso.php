<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = ['grado_id', 'sede_id', 'jornada_id', 'anio_lectivo'];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function jornada()
    {
        return $this->belongsTo(Jornada::class);
    }

    public function grupos()
    {
        return $this->hasMany(Grupo::class);
    }

    public function label(): string
    {
        return "{$this->grado->nombre} · {$this->sede->nombre} · {$this->jornada->nombre} ({$this->anio_lectivo})";
    }
}
