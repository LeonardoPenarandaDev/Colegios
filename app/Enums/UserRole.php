<?php

namespace App\Enums;

enum UserRole: string
{
    case Directivo = 'directivo';
    case Administrativo = 'administrativo';
    case Docente = 'docente';
    case Estudiante = 'estudiante';
    case Acudiente = 'acudiente';

    public function label(): string
    {
        return match ($this) {
            self::Directivo => 'Directivo',
            self::Administrativo => 'Administrativo',
            self::Docente => 'Docente',
            self::Estudiante => 'Estudiante',
            self::Acudiente => 'Acudiente',
        };
    }
}
