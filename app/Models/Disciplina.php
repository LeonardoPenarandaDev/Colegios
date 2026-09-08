<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    public const TIPOS_FALTA = ['Leve', 'Grave', 'Gravísima'];

    protected $fillable = ['estudiante_id', 'fecha', 'tipo_falta', 'descripcion', 'medida_pedagogica', 'registrado_por_id'];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
