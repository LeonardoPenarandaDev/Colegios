<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalidaPedagogica extends Model
{
    public const ESTADOS = ['Pendiente', 'Aprobada', 'Rechazada', 'Realizada'];

    protected $table = 'salidas_pedagogicas';

    protected $fillable = ['titulo', 'destino', 'grupo_id', 'docente_responsable_id', 'fecha', 'estado'];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function docenteResponsable()
    {
        return $this->belongsTo(User::class, 'docente_responsable_id');
    }
}
