<?php

declare(strict_types=1);

namespace App\Http;

use App\Benchmark\BenchmarkService;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpBadRequestException;

/**
 * POST /api/v1/benchmark
 *
 * Petición:  {"algorithm": "mergesort", "size": 10000}
 * Respuesta: {"language": "php", "algorithm": "mergesort", "size": 10000, "timeMs": 12.345, "runs": 5}
 */
final class BenchmarkController
{
    public function __construct(private readonly BenchmarkService $service)
    {
    }

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // El middleware de Slim ya ha leído el JSON. Si no era JSON válido, si no era
        // un objeto o si faltaba la cabecera Content-Type: application/json, aquí llega null.
        $body = $request->getParsedBody();
        if (!is_array($body) || ($body !== [] && array_is_list($body))) {
            throw new HttpBadRequestException(
                $request,
                'El cuerpo debe ser un objeto JSON con los campos "algorithm" y "size", '
                . 'enviado con la cabecera Content-Type: application/json',
            );
        }

        $algorithm = $body['algorithm'] ?? null;
        if (!is_string($algorithm) || trim($algorithm) === '') {
            throw new HttpBadRequestException($request, 'El campo "algorithm" es obligatorio y debe ser un texto');
        }

        // is_int rechaza también "100" (texto) y 100.5 (decimal).
        $size = $body['size'] ?? null;
        if (!is_int($size)) {
            throw new HttpBadRequestException($request, 'El campo "size" es obligatorio y debe ser un número entero');
        }

        // Si el algoritmo o el tamaño no son válidos, el servicio lanza una excepción
        // que JsonErrorHandler convierte en 400 o 501.
        $result = $this->service->run($algorithm, $size);

        return Json::write($response, $result->toArray());
    }
}
