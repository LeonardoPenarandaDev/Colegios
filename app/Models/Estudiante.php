<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    public const TIPOS_DOCUMENTO = ['RC', 'TI', 'CC', 'CE', 'PA', 'PPT', 'NES'];
    public const GENEROS = ['Masculino', 'Femenino', 'Otro'];

    public const ZONAS_RESIDENCIA = ['Urbana', 'Rural'];
    public const ESTRATOS = ['1', '2', '3', '4', '5', '6', 'No aplica'];
    public const REGIMENES_SALUD = ['Contributivo', 'Subsidiado', 'Excepción', 'Especial', 'No asegurado'];

    public const DISCAPACIDADES = [
        'Ninguna', 'Sordera', 'Baja visión diagnosticada', 'Ceguera', 'Discapacidad motora',
        'Sordoceguera', 'Discapacidad intelectual (cognitiva)', 'Discapacidad psicosocial (mental)',
        'Discapacidad múltiple', 'Otra',
    ];

    public const TALENTOS_EXCEPCIONALES = [
        'Ninguno', 'Superdotación intelectual', 'Talento excepcional artístico',
        'Talento excepcional deportivo', 'Talento excepcional académico', 'Talento excepcional tecnológico', 'Otro',
    ];

    public const ETNIAS = [
        'Ninguna', 'Indígena', 'Rrom (Gitano)', 'Raizal del archipiélago',
        'Palenquero de San Basilio', 'Negro, mulato o afrocolombiano',
    ];

    public const CON_QUIEN_VIVE = [
        'Padre y madre', 'Solo con la madre', 'Solo con el padre',
        'Con acudiente', 'Con otro familiar', 'Hogar sustituto', 'Solo',
    ];

    protected $fillable = [
        'tipo_documento', 'numero_documento', 'fecha_expedicion_documento', 'nombres', 'apellidos',
        'fecha_nacimiento', 'pais_nacimiento', 'departamento_nacimiento', 'municipio_nacimiento',
        'genero', 'direccion', 'zona_residencia', 'departamento_residencia', 'municipio_residencia',
        'estrato', 'telefono', 'email',
        'tipo_sangre', 'regimen_salud', 'eps', 'sisben_nivel',
        'discapacidad', 'discapacidad_otra', 'talento_excepcional', 'etnia', 'nombre_comunidad_etnica',
        'victima_conflicto', 'transporte_escolar', 'restaurante_escolar', 'internado', 'repitente',
        'institucion_procedencia', 'con_quien_vive',
        'acudiente_nombre', 'acudiente_telefono', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matriculas()
    {
        return $this->hasMany(Matricula::class);
    }

    public function centrosInteres()
    {
        return $this->belongsToMany(CentroInteres::class, 'estudiante_centro_interes');
    }

    public function acudientesUsuarios()
    {
        return $this->belongsToMany(User::class, 'acudientes_estudiantes', 'estudiante_id', 'acudiente_user_id')
            ->withPivot('parentesco')
            ->withTimestamps();
    }

    public function nombreCompleto(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    public function matriculaVigente(): ?Matricula
    {
        return $this->matriculas()
            ->where('anio_lectivo', now()->year)
            ->where('estado', 'Activo')
            ->first();
    }

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_expedicion_documento' => 'date',
            'victima_conflicto' => 'boolean',
            'transporte_escolar' => 'boolean',
            'restaurante_escolar' => 'boolean',
            'internado' => 'boolean',
            'repitente' => 'boolean',
        ];
    }
}
