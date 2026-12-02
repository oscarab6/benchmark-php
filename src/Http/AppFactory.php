<?php

declare(strict_types=1);

namespace App\Http;

use App\Algorithm\AlgorithmRegistry;
use App\Benchmark\BenchmarkService;
use Slim\App;
use Slim\Factory\AppFactory as SlimAppFactory;

/**
 * Crea la aplicación de Slim con sus middlewares y rutas.
 *
 * La usan public/index.php (servidor real) y los tests de integración, así que
 * los tests prueban exactamente la misma aplicación que se despliega.
 */
final class AppFactory
{
    /**
     * @param bool $logErrors si se escriben en el log los errores inesperados (500);
     *                        los tests lo desactivan para no ensuciar su salida
     */
    public static function create(bool $logErrors = true): App
    {
        $app = SlimAppFactory::create();

        // Lee el cuerpo JSON de las peticiones y lo deja en $request->getParsedBody().
        $app->addBodyParsingMiddleware();
        // Decide qué ruta atiende cada petición (y lanza 404/405 si no hay ninguna).
        $app->addRoutingMiddleware();
        // Se añade el último para que envuelva a todo lo demás y capture cualquier error.
        $errorMiddleware = $app->addErrorMiddleware(false, $logErrors, $logErrors);
        $errorMiddleware->setDefaultErrorHandler(new JsonErrorHandler($app->getResponseFactory()));

        self::registerRoutes($app);

        return $app;
    }

    private static function registerRoutes(App $app): void
    {
        $app->get('/health', new HealthController());

        $benchmarkService = new BenchmarkService(AlgorithmRegistry::withDefaults());
        $app->post('/api/v1/benchmark', new BenchmarkController($benchmarkService));
    }
}
