<?php

declare(strict_types=1);

namespace App\Tests\Integration;

final class HealthEndpointTest extends IntegrationTestCase
{
    public function testHealthDevuelveUp(): void
    {
        $response = $this->request('GET', '/health');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame(['status' => 'UP'], $this->json($response));
    }

    public function testUnaRutaInexistenteDevuelve404EnJson(): void
    {
        $response = $this->request('GET', '/no-existe');

        $this->assertSame(404, $response->getStatusCode());
        $this->assertSame(['error' => 'Ruta no encontrada: GET /no-existe'], $this->json($response));
    }

    public function testUnMetodoNoPermitidoDevuelve405EnJsonConLaCabeceraAllow(): void
    {
        $response = $this->request('POST', '/health');

        $this->assertSame(405, $response->getStatusCode());
        $this->assertSame('GET', $response->getHeaderLine('Allow'));
        $this->assertSame(
            ['error' => 'Método POST no permitido en /health. Métodos admitidos: GET'],
            $this->json($response),
        );
    }

    public function testUnErrorInesperadoDevuelve500SinDetallesInternos(): void
    {
        // Ruta solo para este test: simula un fallo no previsto en un controlador.
        $this->app->get('/test/fallo', function (): never {
            throw new \RuntimeException('detalle interno que no debe salir');
        });

        $response = $this->request('GET', '/test/fallo');

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame(['error' => 'Error interno del servidor'], $this->json($response));
        $this->assertStringNotContainsString('detalle interno', (string) $response->getBody());
    }
}
