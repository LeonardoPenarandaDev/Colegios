<?php

namespace Tests\Feature;

use App\Services\PagosApiClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PagosApiClientTest extends TestCase
{
    private const BASE = 'https://pagos.test/api';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.pagos.url' => self::BASE,
            'services.pagos.key' => 'ap_clave_de_prueba',
            'services.pagos.cache_seconds' => 120,
        ]);
        Cache::flush();
    }

    private function estadoDeCuentaEjemplo(): array
    {
        return [
            'student' => ['document' => '1094000000', 'name' => 'ALUMNO DE PRUEBA', 'email' => 'a@a.co', 'phone' => '300'],
            'currency' => 'COP',
            'generated_at' => '2026-11-18T09:25:05-05:00',
            'summary' => ['charged' => 1533600, 'discount' => 50000, 'paid' => 129600, 'balance' => 1404000],
            'enrollments' => [[
                'enrollment_no' => '1', 'course' => 'SEGUNDO', 'level' => 'SEGUNDO',
                'enrolled_at' => '2026-01-03T12:46:34-05:00',
                'original_fee' => 1583600, 'discount' => 50000, 'total_fee' => 1533600,
                'paid' => 129600, 'balance' => 1404000, 'status' => 'partial',
                'payments' => [['receipt_id' => 1193, 'receipt_no' => 'RC-000001', 'amount' => 129600, 'remarks' => 'EFECTIVO', 'date' => '2026-01-03T12:47:10-05:00']],
            ]],
            'miscellaneous_payments' => [['receipt_id' => 1, 'concept' => 'certificado', 'amount' => 15000, 'remarks' => '', 'date' => '2026-01-03T13:11:25-05:00']],
        ];
    }

    public function test_devuelve_el_estado_de_cuenta_y_envia_la_clave(): void
    {
        Http::fake([self::BASE.'/v1/students/1094000000/statement' => Http::response(['data' => $this->estadoDeCuentaEjemplo()])]);

        $resultado = (new PagosApiClient)->estadoDeCuenta('1.094.000.000');

        $this->assertSame(PagosApiClient::OK, $resultado['estado']);
        $this->assertSame(1404000, $resultado['datos']['summary']['balance']);
        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer ap_clave_de_prueba')
            && str_ends_with($r->url(), '/v1/students/1094000000/statement'));
    }

    public function test_usa_cache_para_no_repetir_la_consulta(): void
    {
        Http::fake(['*' => Http::response(['data' => $this->estadoDeCuentaEjemplo()])]);

        $cliente = new PagosApiClient;
        $cliente->estadoDeCuenta('1094000000');
        $cliente->estadoDeCuenta('1094000000');

        Http::assertSentCount(1);
    }

    public function test_alumno_inexistente_devuelve_sin_registros(): void
    {
        Http::fake(['*' => Http::response(['error' => ['code' => 'student_not_found', 'message' => 'x']], 404)]);

        $this->assertSame(PagosApiClient::SIN_REGISTROS, (new PagosApiClient)->estadoDeCuenta('999')['estado']);
    }

    public function test_clave_invalida_o_error_del_servidor_devuelve_no_disponible_sin_cachear(): void
    {
        Http::fake(['*' => Http::sequence()
            ->push(['error' => ['code' => 'unauthorized']], 401)
            ->push(['data' => $this->estadoDeCuentaEjemplo()])]);

        $cliente = new PagosApiClient;
        $this->assertSame(PagosApiClient::NO_DISPONIBLE, $cliente->estadoDeCuenta('1094000000')['estado']);
        $this->assertSame(PagosApiClient::OK, $cliente->estadoDeCuenta('1094000000')['estado']);
    }

    public function test_error_de_conexion_devuelve_no_disponible(): void
    {
        Http::fake(['*' => Http::failedConnection()]);

        $this->assertSame(PagosApiClient::NO_DISPONIBLE, (new PagosApiClient)->estadoDeCuenta('1094000000')['estado']);
    }

    public function test_sin_documento_no_consulta_la_api(): void
    {
        Http::fake();

        $this->assertSame(PagosApiClient::SIN_DOCUMENTO, (new PagosApiClient)->estadoDeCuenta('  ')['estado']);
        Http::assertNothingSent();
    }

    public function test_sin_configuracion_no_consulta_la_api(): void
    {
        config(['services.pagos.key' => null]);
        Http::fake();

        $this->assertSame(PagosApiClient::SIN_CONFIGURAR, (new PagosApiClient)->estadoDeCuenta('1094000000')['estado']);
        Http::assertNothingSent();
    }

    public function test_la_vista_muestra_resumen_pagos_y_mensajes(): void
    {
        $html = view('shared.estado-cuenta-pagos', [
            'estadoPagos' => ['estado' => PagosApiClient::OK, 'datos' => $this->estadoDeCuentaEjemplo()],
        ])->render();

        $this->assertStringContainsString('$1.404.000', $html);
        $this->assertStringContainsString('Abonado', $html);
        $this->assertStringContainsString('EFECTIVO', $html);
        $this->assertStringContainsString('RC-000001', $html);
        $this->assertStringContainsString('Certificado', $html);
        $this->assertStringContainsString('Incluye descuento de $50.000', $html);

        $html = view('shared.estado-cuenta-pagos', [
            'estadoPagos' => ['estado' => PagosApiClient::NO_DISPONIBLE, 'datos' => null],
        ])->render();
        $this->assertStringContainsString('No fue posible consultar', $html);
    }
}
