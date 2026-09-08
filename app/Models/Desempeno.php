<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Desempeno extends Model
{
    protected $table = 'desempenos';

    public const NIVELES = ['Superior', 'Alto', 'Básico', 'Bajo'];

    protected $fillable = ['area_id', 'grado_id', 'periodo_id', 'nivel', 'descripcion'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class);
    }

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class);
    }
}
