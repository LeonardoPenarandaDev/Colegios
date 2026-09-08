<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatosAcudiente extends Model
{
    public const PARENTESCOS = ['Padre', 'Madre', 'Hermano(a)', 'Abuelo(a)', 'Tío(a)', 'Tutor legal', 'Otro'];

    public const NIVELES_EDUCATIVOS = [
        'Ninguno', 'Primaria', 'Secundaria', 'Media', 'Técnico', 'Tecnólogo', 'Universitario', 'Posgrado',
    ];

    protected $fillable = [
        'user_id', 'tipo_documento', 'numero_documento', 'telefono', 'celular',
        'direccion', 'nivel_educativo', 'ocupacion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
