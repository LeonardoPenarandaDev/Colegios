<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $fillable = ['categoria', 'titulo', 'descripcion', 'archivo_path', 'area_id', 'asignacion_id'];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function asignacion()
    {
        return $this->belongsTo(Asignacion::class);
    }
}
