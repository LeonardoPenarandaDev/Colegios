<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidato extends Model
{
    protected $table = 'candidatos';

    protected $fillable = ['eleccion_id', 'nombre', 'propuesta', 'votos'];

    public function eleccion(): BelongsTo
    {
        return $this->belongsTo(Eleccion::class);
    }
}
