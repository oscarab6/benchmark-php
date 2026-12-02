<?php

declare(strict_types=1);

namespace App\Http;

use App\Algorithm\AlgorithmNotImplementedException;
use App\Algorithm\UnknownAlgorithmException;
use App\Benchmark\InvalidSizeException;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpException;
use Slim\Exception\HttpMethodNotAllowedException;
use Slim\Exception\HttpNotFoundException;
use Slim\Interfaces\ErrorHandlerInterface;
use Throwable;

/**
 * Convierte cualquier error en una respuesta JSON {"error": "..."} con su código HTTP.
 *
 * Es el equivalente al @RestControllerAdvice de Spring. Sin él, Slim devolvería
 * los errores como una página HTML.
 */
final class JsonErrorHandler implements ErrorHandlerInterface
{
    public function __construct(private readonly ResponseFactoryInterface $responseFactory)
    {
    }

    public function __invoke(
        ServerRequestInterface $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails,
    ): ResponseInterface {
        $method = $request->getMethod();
        $path = $request->getUri()->getPath();
        $headers = [];

        [$status, $message] = match (true) {
            $exception instanceof UnknownAlgorithmException,
            $exception instanceof InvalidSizeException => [400, $exception->getMessage()],
            $exception instanceof AlgorithmNotImplementedException => [501, $exception->getMessage()],
            $exception instanceof HttpNotFoundException => [
                404,
                sprintf('Ruta no encontrada: %s %s', $method, $path),
            ],
            $exception instanceof HttpMethodNotAllowedException => [
                405,
                sprintf(
                    'Método %s no permitido en %s. Métodos admitidos: %s',
                    $method,
                    $path,
                    implode(', ', $exception->getAllowedMethods()),
                ),
            ],
            $exception instanceof HttpException => [$exception->getCode(), $exception->getMessage()],
            default => [500, 'Error interno del servidor'],
        };

        if ($exception instanceof HttpMethodNotAllowedException) {
            $headers['Allow'] = implode(', ', $exception->getAllowedMethods());
        }

        // Los errores inesperados se registran en el log del servidor, pero el cliente
        // nunca recibe el mensaje ni la traza: podrían revelar detalles internos.
        if ($status === 500 && $logErrors) {
            error_log(sprintf(
                '%s: %s en %s:%d%s',
                $exception::class,
                $exception->getMessage(),
                $exception->getFile(),
                $exception->getLine(),
                $logErrorDetails ? PHP_EOL . $exception->getTraceAsString() : '',
            ));
        }

        $response = Json::write($this->responseFactory->createResponse(), ['error' => $message], $status);
        foreach ($headers as $name => $value) {
            $response = $response->withHeader($name, $value);
        }

        return $response;
    }
}
