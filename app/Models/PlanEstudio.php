<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanEstudio extends Model
{
    protected $table = 'plan_estudios';

    protected $fillable = ['grado_id', 'area_id', 'intensidad_horaria'];

    public function grado()
    {
        return $this->belongsTo(Grado::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
