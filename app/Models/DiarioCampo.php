<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiarioCampo extends Model
{
    protected $table = 'diarios_campo';

    protected $fillable = ['docente_id', 'grupo_id', 'fecha', 'contenido'];

    public function docente()
    {
        return $this->belongsTo(User::class, 'docente_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }
}
