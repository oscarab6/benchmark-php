<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use App\Http\AppFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;

/**
 * Base de los tests de integración: crea la misma aplicación que public/index.php
 * y le pasa peticiones sin levantar ningún servidor.
 */
abstract class IntegrationTestCase extends TestCase
{
    protected App $app;

    protected function setUp(): void
    {
        $this->app = AppFactory::create(logErrors: false);
    }

    /**
     * @param string|null $body        cuerpo de la petición tal cual (puede ser JSON mal formado)
     * @param string|null $contentType cabecera Content-Type que se envía con el cuerpo
     */
    protected function request(
        string $method,
        string $path,
        ?string $body = null,
        ?string $contentType = 'application/json',
    ): ResponseInterface {
        $request = (new ServerRequestFactory())->createServerRequest($method, $path);

        if ($body !== null) {
            $request->getBody()->write($body);
            if ($contentType !== null) {
                $request = $request->withHeader('Content-Type', $contentType);
            }
        }

        return $this->app->handle($request);
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function postJson(string $path, array $data): ResponseInterface
    {
        return $this->request('POST', $path, json_encode($data, JSON_THROW_ON_ERROR));
    }

    /**
     * Comprueba que la respuesta es JSON y devuelve su contenido.
     *
     * @return array<string, mixed>
     */
    protected function json(ResponseInterface $response): array
    {
        $this->assertStringStartsWith('application/json', $response->getHeaderLine('Content-Type'));

        $data = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($data);

        return $data;
    }
}
