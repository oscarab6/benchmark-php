<?php

declare(strict_types=1);

namespace App\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * GET /health: indica que el servicio está arrancado y puede atender peticiones.
 *
 * Lo usarán el HEALTHCHECK de Docker y el despliegue (equivale al Actuator de Spring).
 */
final class HealthController
{
    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return Json::write($response, ['status' => 'UP']);
    }
}
