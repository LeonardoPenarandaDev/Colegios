<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColegioDato extends Model
{
    protected $table = 'colegio_datos';

    protected $fillable = [
        'nombre', 'resolucion', 'direccion', 'telefono', 'correo',
        'sitio_web', 'anio_lectivo_actual', 'nota_minima_aprobacion', 'logo_path',
    ];

    public static function actual(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'nombre' => config('app.name'),
            'anio_lectivo_actual' => date('Y'),
        ]);
    }
}
