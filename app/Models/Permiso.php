<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permiso extends Model
{
    public const TIPOS_SOLICITANTE = ['Directivo', 'Administrativo', 'Docente', 'Estudiante'];
    public const ESTADOS = ['Pendiente', 'Aprobado', 'Rechazado'];

    protected $fillable = [
        'tipo_solicitante', 'nombre_solicitante', 'motivo',
        'fecha_inicio', 'fecha_fin', 'estado', 'registrado_por_id',
    ];

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
