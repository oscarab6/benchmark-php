<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Algorithm\AlgorithmRegistry;
use PHPUnit\Framework\Attributes\DataProvider;

final class BenchmarkEndpointTest extends IntegrationTestCase
{
    private const URL = '/api/v1/benchmark';

    public function testUnaPeticionValidaDevuelveElResultadoConLosCamposDelContrato(): void
    {
        $response = $this->postJson(self::URL, ['algorithm' => 'mergesort', 'size' => 1000]);

        $this->assertSame(200, $response->getStatusCode());
        $data = $this->json($response);
        $this->assertSame(['language', 'algorithm', 'size', 'timeMs', 'runs'], array_keys($data));
        $this->assertSame('php', $data['language']);
        $this->assertSame('mergesort', $data['algorithm']);
        $this->assertSame(1000, $data['size']);
        $this->assertSame(5, $data['runs']);
        // El valor exacto ya lo comprueba BenchmarkServiceTest con el reloj falso.
        $this->assertIsFloat($data['timeMs']);
        $this->assertGreaterThanOrEqual(0.0, $data['timeMs']);
    }

    public function testDevuelveElNombreDelAlgoritmoNormalizado(): void
    {
        $response = $this->postJson(self::URL, ['algorithm' => 'MergeSort', 'size' => 10]);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('mergesort', $this->json($response)['algorithm']);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function peticionesInvalidas(): iterable
    {
        yield 'JSON mal formado' => ['{"algorithm": "mergesort", ', 'debe ser un objeto JSON'];
        yield 'JSON que no es un objeto' => ['[1, 2, 3]', 'debe ser un objeto JSON'];
        yield 'objeto vacío' => ['{}', 'El campo "algorithm" es obligatorio'];
        yield 'falta algorithm' => ['{"size": 10}', 'El campo "algorithm" es obligatorio'];
        yield 'algorithm no es texto' => ['{"algorithm": 5, "size": 10}', 'El campo "algorithm" es obligatorio'];
        yield 'falta size' => ['{"algorithm": "mergesort"}', 'El campo "size" es obligatorio'];
        yield 'size es texto' => ['{"algorithm": "mergesort", "size": "abc"}', 'El campo "size" es obligatorio'];
        yield 'size es un número en texto' => ['{"algorithm": "mergesort", "size": "100"}', 'El campo "size" es obligatorio'];
        yield 'size decimal' => ['{"algorithm": "mergesort", "size": 10.5}', 'El campo "size" es obligatorio'];
        yield 'size cero' => ['{"algorithm": "mergesort", "size": 0}', 'El tamaño debe estar entre 1 y 1000000'];
        yield 'size negativo' => ['{"algorithm": "mergesort", "size": -3}', 'El tamaño debe estar entre 1 y 1000000'];
        yield 'size mayor que el máximo' => ['{"algorithm": "mergesort", "size": 1000001}', 'El tamaño debe estar entre 1 y 1000000'];
        yield 'algoritmo desconocido' => ['{"algorithm": "burbuja", "size": 10}', 'Algoritmo desconocido: "burbuja"'];
    }

    #[DataProvider('peticionesInvalidas')]
    public function testUnaPeticionInvalidaDevuelve400ConElMotivo(string $body, string $mensaje): void
    {
        $response = $this->request('POST', self::URL, $body);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertStringContainsString($mensaje, $this->json($response)['error']);
    }

    public function testSinLaCabeceraContentTypeJsonDevuelve400(): void
    {
        $response = $this->request('POST', self::URL, '{"algorithm": "mergesort", "size": 10}', contentType: null);

        $this->assertSame(400, $response->getStatusCode());
        $this->assertStringContainsString('Content-Type: application/json', $this->json($response)['error']);
    }

    /**
     * Un caso por cada algoritmo registrado en AlgorithmRegistry::withDefaults().
     * Cuando otro grupo registre su algoritmo, entrará aquí solo, sin tocar este test.
     *
     * @return iterable<string, array{string}>
     */
    public static function algoritmosImplementados(): iterable
    {
        foreach (AlgorithmRegistry::withDefaults()->implemented() as $name) {
            yield $name => [$name];
        }
    }

    #[DataProvider('algoritmosImplementados')]
    public function testCadaAlgoritmoImplementadoRespondeConSuMedicion(string $algoritmo): void
    {
        $response = $this->postJson(self::URL, ['algorithm' => $algoritmo, 'size' => 10]);

        $this->assertSame(200, $response->getStatusCode());
        $data = $this->json($response);
        $this->assertSame($algoritmo, $data['algorithm']);
        $this->assertSame(10, $data['size']);
        $this->assertIsFloat($data['timeMs']);
    }

    public function testUnAlgoritmoDelContratoSinImplementarDevuelve501(): void
    {
        // Elige uno de los que siguen pendientes, así nadie tiene que cambiar este test
        // al implementar un algoritmo. Si ya están todos, no queda nada que probar.
        $pendientes = array_values(array_diff(
            AlgorithmRegistry::KNOWN_ALGORITHMS,
            AlgorithmRegistry::withDefaults()->implemented(),
        ));
        if ($pendientes === []) {
            $this->markTestSkipped('Todos los algoritmos del contrato están implementados');
        }
        $algoritmo = $pendientes[0];

        $response = $this->postJson(self::URL, ['algorithm' => $algoritmo, 'size' => 10]);

        $this->assertSame(501, $response->getStatusCode());
        $this->assertSame(
            ['error' => sprintf('El algoritmo "%s" todavía no está implementado en el microservicio PHP', $algoritmo)],
            $this->json($response),
        );
    }

    public function testUnGetAlEndpointDevuelve405(): void
    {
        $response = $this->request('GET', self::URL);

        $this->assertSame(405, $response->getStatusCode());
        $this->assertSame('POST', $response->getHeaderLine('Allow'));
    }
}
