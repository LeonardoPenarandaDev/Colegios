<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignacion extends Model
{
    protected $table = 'asignaciones';

    protected $fillable = ['grupo_id', 'area_id', 'docente_id'];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function docente()
    {
        return $this->belongsTo(User::class, 'docente_id');
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    public function label(): string
    {
        return "{$this->area->nombre} · {$this->grupo->nombre} ({$this->grupo->curso->grado->nombre}) · {$this->docente->name}";
    }
}
