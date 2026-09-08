<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitioSugerido extends Model
{
    protected $table = 'sitios_sugeridos';

    protected $fillable = ['titulo', 'url', 'descripcion', 'area_id'];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
