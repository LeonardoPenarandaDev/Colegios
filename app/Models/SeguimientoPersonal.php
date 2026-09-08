<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoPersonal extends Model
{
    protected $table = 'seguimientos_personal';

    protected $fillable = ['user_id', 'fecha', 'descripcion', 'registrado_por_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por_id');
    }
}
