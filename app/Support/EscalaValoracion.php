<?php

namespace App\Support;

/**
 * Escala nacional de valoración (Decreto 1290 de 2009) aplicada a notas de 1.0 a 5.0.
 * El límite inferior de "Básico" es la nota mínima de aprobación configurada en Datos generales.
 */
class EscalaValoracion
{
    public const SUPERIOR = 4.6;

    public const ALTO = 4.0;

    public function __construct(private float $notaMinima) {}

    public function nivel(?float $nota): ?string
    {
        return match (true) {
            $nota === null => null,
            $nota >= self::SUPERIOR => 'Superior',
            $nota >= self::ALTO => 'Alto',
            $nota >= $this->notaMinima => 'Básico',
            default => 'Bajo',
        };
    }

    /**
     * @return array<string, string> nivel => rango legible
     */
    public function rangos(): array
    {
        $antesDe = fn (float $v) => number_format(round($v - 0.1, 1), 1);

        return [
            'Superior' => number_format(self::SUPERIOR, 1).' – 5.0',
            'Alto' => number_format(self::ALTO, 1).' – '.$antesDe(self::SUPERIOR),
            'Básico' => number_format($this->notaMinima, 1).' – '.$antesDe(self::ALTO),
            'Bajo' => '1.0 – '.$antesDe($this->notaMinima),
        ];
    }
}
