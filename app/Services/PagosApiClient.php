<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Cliente de la API de estados de cuenta de app_pagos (sistema de pagos externo).
 *
 * El alumno se identifica por su número de documento (Estudiante::numero_documento),
 * que en app_pagos corresponde a student.id_no.
 *
 * estadoDeCuenta() siempre devuelve ['estado' => ..., 'datos' => ?array], donde estado es:
 *   - ok              : datos contiene el estado de cuenta
 *   - sin_registros   : el alumno no existe en el sistema de pagos
 *   - sin_documento   : el estudiante no tiene número de documento en Colegios
 *   - sin_configurar  : faltan PAGOS_API_URL / PAGOS_API_KEY
 *   - no_disponible   : error de red, clave inválida o error del servidor de pagos
 */
class PagosApiClient
{
    public const OK = 'ok';
    public const SIN_REGISTROS = 'sin_registros';
    public const SIN_DOCUMENTO = 'sin_documento';
    public const SIN_CONFIGURAR = 'sin_configurar';
    public const NO_DISPONIBLE = 'no_disponible';

    private string $baseUrl;
    private string $key;
    private int $timeout;
    private int $cacheSegundos;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.pagos.url'), '/');
        $this->key = (string) config('services.pagos.key');
        $this->timeout = (int) config('services.pagos.timeout', 8);
        $this->cacheSegundos = (int) config('services.pagos.cache_seconds', 120);
    }

    public function configurado(): bool
    {
        return $this->baseUrl !== '' && $this->key !== '';
    }

    /**
     * Misma normalización que app_pagos (Action::normalize_document).
     */
    public static function normalizarDocumento(?string $documento): string
    {
        return strtoupper((string) preg_replace('/[\s.\-,]/u', '', (string) $documento));
    }

    /**
     * @return array{estado: string, datos: ?array}
     */
    public function estadoDeCuenta(?string $documento): array
    {
        if (! $this->configurado()) {
            return $this->resultado(self::SIN_CONFIGURAR);
        }

        $documento = self::normalizarDocumento($documento);
        if ($documento === '') {
            return $this->resultado(self::SIN_DOCUMENTO);
        }

        $cacheKey = 'pagos_api.estado_cuenta.'.sha1($documento);
        if ($cacheado = Cache::get($cacheKey)) {
            return $cacheado;
        }

        $resultado = $this->consultar($documento);

        // Solo se cachean respuestas válidas; los errores se reintentan en la siguiente visita.
        if (in_array($resultado['estado'], [self::OK, self::SIN_REGISTROS], true)) {
            Cache::put($cacheKey, $resultado, $this->cacheSegundos);
        }

        return $resultado;
    }

    private function consultar(string $documento): array
    {
        try {
            $respuesta = Http::baseUrl($this->baseUrl)
                ->withToken($this->key)
                ->acceptJson()
                ->connectTimeout(3)
                ->timeout($this->timeout)
                ->retry(2, 300, fn ($e) => $e instanceof ConnectionException, throw: false)
                ->get('v1/students/'.rawurlencode($documento).'/statement');
        } catch (ConnectionException $e) {
            Log::warning('API de pagos no disponible', ['error' => $e->getMessage()]);

            return $this->resultado(self::NO_DISPONIBLE);
        }

        if ($respuesta->successful() && is_array($respuesta->json('data'))) {
            return $this->resultado(self::OK, $respuesta->json('data'));
        }

        if ($respuesta->status() === 404 && $respuesta->json('error.code') === 'student_not_found') {
            return $this->resultado(self::SIN_REGISTROS);
        }

        Log::warning('API de pagos respondió con error', [
            'status' => $respuesta->status(),
            'code' => $respuesta->json('error.code'),
        ]);

        return $this->resultado(self::NO_DISPONIBLE);
    }

    private function resultado(string $estado, ?array $datos = null): array
    {
        return ['estado' => $estado, 'datos' => $datos];
    }
}
